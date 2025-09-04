<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the tasks.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Task::where('user_id', Auth::id())->select(['tasks.*']);

            if ($request->status) {
                $query->where('status', $request->status);
            }

            return DataTables::of($query)
                ->addColumn('action', function ($row) {
                    return '
        <div class="flex space-x-2">
            <button data-id="' . $row->id . '"
                class="edit-btn inline-flex items-center px-2 py-1 text-xs font-semibold rounded border border-yellow-500 text-yellow-600 hover:bg-yellow-50">
                ✏️ Edit
            </button>
            <button data-id="' . $row->id . '"
                class="delete-btn inline-flex items-center px-2 py-1 text-xs font-semibold rounded border border-red-500 text-red-600 hover:bg-red-50">
                🗑️ Hapus
            </button>
        </div>
    ';
                })
                ->editColumn('deadline', function ($row) {
                    return $row->deadline
                        ? \Carbon\Carbon::parse($row->deadline)->format('d-m-Y H:i')
                        : '-';
                })
                ->rawColumns(['action'])
                ->toJson(); // ⬅️ pakai ini
        }

        return view('tasks.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status'      => 'required|in:To-Do,In Progress,Done',
            'deadline'    => 'nullable|date|after_or_equal:today',
        ]);



        $data['user_id'] = Auth::id();
        Task::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully',
        ]);
    }


    public function show(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        return response()->json($task);
    }


    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        // Validasi fleksibel: title hanya wajib kalau dikirim
        $data = $request->validate([
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status'      => 'required|in:To-Do,In Progress,Done',
            'deadline'    => 'nullable|date|after_or_equal:today',
        ]);

        $task->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Task berhasil diperbarui',
            'task'    => $task
        ]);
    }


    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully',
        ]);
    }
}
