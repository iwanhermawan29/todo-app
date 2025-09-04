<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Statistik Ringkas -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-sm text-gray-500">📝 To-Do</h3>
                    <p class="text-2xl font-bold" id="count-todo">0</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-sm text-gray-500">🚧 In Progress</h3>
                    <p class="text-2xl font-bold" id="count-inprogress">0</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-sm text-gray-500">✅ Done</h3>
                    <p class="text-2xl font-bold" id="count-done">0</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-sm text-gray-500">⚠️ Overdue</h3>
                    <p class="text-2xl font-bold text-red-600" id="count-overdue">0</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-sm text-gray-500">📅 Due Today</h3>
                    <p class="text-2xl font-bold text-yellow-600" id="count-today">0</p>
                </div>
            </div>

            <!-- Progress Global -->
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-semibold mb-2">Progress</h3>
                <div class="w-full bg-gray-200 rounded-full h-4">
                    <div id="progress-bar"
                        class="bg-green-500 h-4 rounded-full text-xs text-white text-center leading-4" style="width:0%">
                        0%
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Grafik -->
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-lg font-semibold mb-4">Distribusi Task</h3>
                    <canvas id="taskChart" height="150"></canvas>
                </div>

                <!-- Task Terbaru -->
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-lg font-semibold mb-4">Task Terbaru</h3>
                    <ul id="latest-tasks" class="space-y-2 text-sm text-gray-700"></ul>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            $(document).ready(function() {
                function loadDashboard() {
                    $.get("{{ route('tasks.index') }}", {
                        ajax: 1
                    }, function(res) {
                        let tasks = res.data;

                        // === Hitung jumlah per status ===
                        let todo = tasks.filter(t => t.status === "To-Do").length;
                        let inprogress = tasks.filter(t => t.status === "In Progress").length;
                        let done = tasks.filter(t => t.status === "Done").length;

                        $("#count-todo").text(todo);
                        $("#count-inprogress").text(inprogress);
                        $("#count-done").text(done);

                        // === Progress global ===
                        let total = tasks.length;
                        let percent = total > 0 ? Math.round((done / total) * 100) : 0;
                        $("#progress-bar").css("width", percent + "%").text(percent + "%");


                        let now = new Date();
                        let today = now.toISOString().split("T")[0];
                        let overdue = 0,
                            dueToday = 0;

                        tasks.forEach(t => {
                            if (t.deadline) {

                                let deadlineRaw = t.deadline.replace(" ", "T");
                                let deadlineDate = new Date(deadlineRaw);

                                if (!isNaN(deadlineDate.getTime())) {
                                    let deadlineStr = deadlineDate.toISOString().split("T")[0];
                                    if (deadlineDate < now && t.status !== "Done") overdue++;
                                    if (deadlineStr === today && t.status !== "Done") dueToday++;
                                }
                            }
                        });

                        $("#count-overdue").text(overdue);
                        $("#count-today").text(dueToday);

                        // === Dataset chart ===
                        let dataset = [todo, inprogress, done];
                        if (todo + inprogress + done === 0) {
                            dataset = [1, 1, 1];
                        }

                        // === Render chart ===
                        let ctx = document.getElementById('taskChart').getContext('2d');
                        if (window.taskChart && typeof window.taskChart.destroy === 'function') {
                            window.taskChart.destroy();
                        }
                        window.taskChart = new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: ['To-Do', 'In Progress', 'Done'],
                                datasets: [{
                                    data: dataset,
                                    backgroundColor: ['#9CA3AF', '#FBBF24', '#10B981']
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                let label = context.label || '';
                                                let value = context.parsed || 0;
                                                return label + ": " + value;
                                            }
                                        }
                                    }
                                }
                            }
                        });

                        // === Task terbaru ===
                        $("#latest-tasks").empty();
                        tasks.slice(-5).reverse().forEach(t => {
                            $("#latest-tasks").append(
                                `<li>• <strong>${t.title}</strong> — ${t.status}</li>`);
                        });
                    });
                }

                loadDashboard();
            });
        </script>
    @endpush
</x-app-layout>
