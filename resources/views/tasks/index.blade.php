<x-app-layout>
    <div class="max-w-7xl mx-auto mt-8">
        <h2 class="text-2xl font-bold mb-6">To-Do List Board</h2>
        <!-- Progress Bar -->
        <div class="mb-6">
            <h3 class="font-semibold mb-2">Progress</h3>
            <div class="w-full bg-gray-200 rounded-full h-4">
                <div id="progress-bar" class="bg-green-500 h-4 rounded-full text-xs text-white text-center leading-4"
                    style="width:0%">
                    0%
                </div>
            </div>
        </div>
        <!-- Filter -->
        <div class="mb-4">
            <label class="font-medium mr-2">Filter Status:</label>
            <select id="filterStatus" class="border rounded px-3 py-1">
                <option value="">Semua</option>
                <option value="To-Do">To-Do</option>
                <option value="In Progress">In Progress</option>
                <option value="Done">Done</option>
            </select>
        </div>

        <!-- Form Tambah/Edit Task -->
        <form id="taskForm" method="POST" class="mb-6 bg-white p-4 rounded shadow">
            @csrf
            <input type="hidden" id="task_id">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium">Judul Tugas</label>
                    <input type="text" id="title" name="title" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block font-medium">Status</label>
                    <select id="status" name="status" class="w-full border rounded px-3 py-2" required>
                        <option value="To-Do">To-Do</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Done">Done</option>
                    </select>
                </div>
                {{-- <div>
                    <label class="block font-medium">Prioritas</label>
                    <select id="priority" name="priority" class="w-full border rounded px-3 py-2">
                        <option value="Low">Low</option>
                        <option value="Medium" selected>Medium</option>
                        <option value="High">High</option>
                        <option value="Critical">Critical</option>
                    </select>
                </div> --}}
                <div class="md:col-span-2">
                    <label class="block font-medium">Deskripsi</label>
                    <textarea id="description" name="description" class="w-full border rounded px-3 py-2"></textarea>
                </div>
                <div>
                    <label class="block font-medium">Batas Waktu</label>
                    <input type="datetime-local" id="deadline" name="deadline" class="w-full border rounded px-3 py-2">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Simpan
                </button>
            </div>
        </form>



        <!-- Board  -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6" id="taskBoard">
            <div>
                <h3 class="text-lg font-semibold mb-2">📝 To-Do (<span id="count-todo">0</span>)</h3>
                <div id="todo" class="task-column space-y-3 min-h-[200px] p-2 bg-gray-50 rounded"
                    data-status="To-Do"></div>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-2">🚧 In Progress (<span id="count-inprogress">0</span>)</h3>
                <div id="inprogress" class="task-column space-y-3 min-h-[200px] p-2 bg-gray-50 rounded"
                    data-status="In Progress"></div>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-2">✅ Done (<span id="count-done">0</span>)</h3>
                <div id="done" class="task-column space-y-3 min-h-[200px] p-2 bg-gray-50 rounded"
                    data-status="Done"></div>
            </div>
        </div>



    </div>

    @push('scripts')
        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- jQuery UI untuk drag & drop -->
        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

        <script>
            $(document).ready(function() {
                // === LOAD DATA ===
                function loadTasks(filterStatus = '') {
                    $.get("{{ route('tasks.index') }}", {
                        ajax: 1,
                        status: filterStatus
                    }, function(res) {
                        renderBoard(res.data);
                    });
                }

                // === RENDER BOARD ===
                function renderBoard(tasks) {
                    $("#todo, #inprogress, #done").empty();

                    // reset counter
                    $("#count-todo").text(0);
                    $("#count-inprogress").text(0);
                    $("#count-done").text(0);

                    // === Hitung Progress ===
                    let total = tasks.length;
                    let done = tasks.filter(t => t.status === "Done").length;
                    let percent = total > 0 ? Math.round((done / total) * 100) : 0;

                    $("#progress-bar").css("width", percent + "%").text(percent + "%");

                    // === Group by status ===
                    let grouped = {
                        "To-Do": [],
                        "In Progress": [],
                        "Done": []
                    };
                    tasks.forEach(t => {
                        if (grouped[t.status]) grouped[t.status].push(t);
                    });

                    // === Sort by deadline ===
                    Object.keys(grouped).forEach(status => {
                        grouped[status].sort((a, b) => {
                            if (!a.deadline) return 1;
                            if (!b.deadline) return -1;
                            return new Date(a.deadline) - new Date(b.deadline);
                        });
                    });

                    // === Render tiap kolom ===
                    Object.keys(grouped).forEach(status => {
                        grouped[status].forEach(task => {
                            // Badge status
                            let badgeClass = '';
                            if (task.status === 'To-Do') badgeClass = 'bg-gray-200 text-gray-800';
                            if (task.status === 'In Progress') badgeClass =
                                'bg-yellow-200 text-yellow-800';
                            if (task.status === 'Done') badgeClass = 'bg-green-200 text-green-800';

                            // Badge prioritas
                            // let priorityClass = '';
                            // if (task.priority === 'Low') priorityClass = 'bg-green-100 text-green-800';
                            // if (task.priority === 'Medium') priorityClass = 'bg-blue-100 text-blue-800';
                            // if (task.priority === 'High') priorityClass =
                            //     'bg-orange-100 text-orange-800';
                            // if (task.priority === 'Critical') priorityClass = 'bg-red-100 text-red-800';

                            // Deadline highlight
                            let deadlineClass = '';
                            if (task.deadline) {
                                let now = new Date();
                                let d = new Date(task.deadline);
                                if (d < now) {
                                    deadlineClass = 'text-red-600 font-semibold';
                                } else if ((d - now) / (1000 * 60 * 60) < 24) {
                                    deadlineClass = 'text-orange-600 font-semibold';
                                } else {
                                    deadlineClass = 'text-green-600 font-semibold';
                                }
                            }

                            // Card
                            let card = `
                            <div class="task-card p-3 bg-white rounded shadow cursor-move" data-id="${task.id}">
                                <div class="flex justify-between items-center mb-2">
                                    <h4 class="font-bold">${task.title}</h4>
                                    <span class="px-2 py-1 text-xs font-semibold rounded ${badgeClass}">
                                        ${task.status}
                                    </span>
                                </div>

                                <p class="text-sm text-gray-600">${task.description ?? ''}</p>
                                <p class="text-xs mt-1 ${deadlineClass}">Deadline: ${task.deadline ?? '-'}</p>
                                <div class="flex space-x-2 mt-2">
                                    <button class="edit-btn text-blue-600 text-sm" data-id="${task.id}">✏️ Edit</button>
                                    <button class="delete-btn text-red-600 text-sm" data-id="${task.id}">🗑️ Hapus</button>
                                </div>
                            </div>`;

                            if (status === 'To-Do') $("#todo").append(card);
                            if (status === 'In Progress') $("#inprogress").append(card);
                            if (status === 'Done') $("#done").append(card);
                        });

                        // update counter jumlah
                        if (status === 'To-Do') $("#count-todo").text(grouped[status].length);
                        if (status === 'In Progress') $("#count-inprogress").text(grouped[status].length);
                        if (status === 'Done') $("#count-done").text(grouped[status].length);
                    });

                    // === Draggable ===
                    $(".task-card").draggable({
                        revert: "invalid",
                        helper: "original",
                        start: function() {
                            $(this).css("opacity", "0.5");
                        },
                        stop: function() {
                            $(this).css("opacity", "1");
                        }
                    });

                    // === Droppable ===
                    $(".task-column").droppable({
                        accept: ".task-card",
                        hoverClass: "bg-green-100",
                        drop: function(event, ui) {
                            let taskId = $(ui.draggable).data("id");
                            let newStatus = $(this).data("status");

                            $.ajax({
                                url: '/tasks/' + taskId,
                                type: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    _method: 'PUT',
                                    status: newStatus
                                },
                                success: function(res) {
                                    Swal.fire("Updated!", "Status berhasil diubah", "success");
                                    loadTasks($('#filterStatus').val());
                                },
                                error: function() {
                                    Swal.fire("Error!", "Gagal update status", "error");
                                }
                            });
                        }
                    });
                }

                // === INIT LOAD ===
                loadTasks();

                // === FILTER STATUS ===
                $('#filterStatus').on('change', function() {
                    loadTasks($(this).val());
                });

                // === FORM SUBMIT ===
                $('#taskForm').on('submit', function(e) {
                    e.preventDefault();

                    // Validasi judul wajib
                    if (!$('#title').val().trim()) {
                        return Swal.fire("Oops!", "Judul tugas wajib diisi!", "warning");
                    }

                    let id = $('#task_id').val();
                    let url = id ? '/tasks/' + id : '{{ route('tasks.store') }}';
                    let method = id ? 'PUT' : 'POST';

                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: method,
                            title: $('#title').val(),
                            description: $('#description').val(),
                            status: $('#status').val(),
                            deadline: $('#deadline').val(),
                            priority: $('#priority').val(),
                        },
                        success: function(res) {
                            Swal.fire("Berhasil!", res.message, "success");
                            $('#taskForm')[0].reset();
                            $('#task_id').val('');
                            loadTasks($('#filterStatus').val());
                        },
                        error: function(xhr) {
                            Swal.fire("Error!", xhr.responseText, "error");
                        }
                    });
                });

                // === EDIT ===
                $(document).on('click', '.edit-btn', function() {
                    let id = $(this).data('id');
                    $.get('/tasks/' + id, function(task) {
                        $('#task_id').val(task.id);
                        $('#title').val(task.title);
                        $('#description').val(task.description);
                        $('#status').val(task.status);
                        $('#priority').val(task.priority);
                        $('#deadline').val(task.deadline ? task.deadline.replace(" ", "T") : '');
                        Swal.fire("Mode Edit", "Silakan ubah data lalu simpan.", "info");
                    });
                });

                // === DELETE ===
                $(document).on('click', '.delete-btn', function() {
                    let id = $(this).data('id');
                    Swal.fire({
                        title: "Yakin hapus?",
                        text: "Data tidak bisa dikembalikan!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: "Ya, hapus!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '/tasks/' + id,
                                type: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    _method: 'DELETE'
                                },
                                success: function(res) {
                                    Swal.fire("Terhapus!", res.message, "success");
                                    loadTasks($('#filterStatus').val());
                                }
                            });
                        }
                    });
                });
            });
        </script>
    @endpush
</x-app-layout>
