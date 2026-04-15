<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AdminController extends Controller
{

    // function dashboard admin
    public function index()
    {
        $tasks = Task::with('user')->orderBy('created_at', 'DESC')->paginate(10);

        $users = User::count();
        $admins = User::where('utype', 'ADM')->count();

        $totalTasks = Task::count();
        $openTasks = Task::where('status', 'open')->count();
        $inProgressTasks = Task::where('status', 'in_progress')->count();
        $doneTasks = Task::where('status', 'done')->count();

        return view('admin.index', compact(
            'tasks',
            'users',
            'admins',
            'totalTasks',
            'openTasks',
            'inProgressTasks',
            'doneTasks'
        ));
    }

    // function task method pada controller di Laravel yang berfungsi untuk mengambil data tugas (task) dari database lalu menampilkannya ke halaman admin.
    public function tasks()
    {
        $tasks = Task::with('user')->orderBy('created_at', 'DESC')->paginate(10);

        return view('admin.tasks', compact('tasks'));
    }

    // add task method pada controller di Laravel yang berfungsi untuk menampilkan halaman form tambah task (tugas) sekaligus menyiapkan data user yang akan dipilih saat membuat task.
    public function task_add()
    {
        $users = User::select('id', 'name')->orderBy('name')->get();

        return view('admin.task-add', compact('users'));
    }

    // save task ni adalah method pada controller di Laravel yang berfungsi untuk menyimpan data task baru ke database berdasarkan input dari form.
    public function task_store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:2048',
            'due_date' => 'required|date|after_or_equal:now',
            'user_id' => 'required|exists:users,id'
        ]);

        $task = new Task();
        $task->title = $request->title;
        $task->description = $request->description;
        $task->status ='open';
        $task->due_date = $request->due_date;
        $task->user_id = $request->user_id;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('uploads', $attachmentName, 'public');
            $task->attachment = 'uploads/' . $attachmentName;
        }

        $task->save();

        return redirect()->route('admin.tasks')->with('success', 'Task berhasil ditambahkan!');
    }

    // edit task ini adalah method pada controller di Laravel yang berfungsi untuk menampilkan halaman edit task berdasarkan ID tertentu, sekaligus menyiapkan data user untuk pilihan di form.
    public function task_edit($id)
    {
        $task = Task::findOrFail($id);
        $users = User::select('id', 'name')->orderBy('name')->get();
    
        return view('admin.task-edit', compact('task', 'users'));
    }
    
    // update task method pada controller di Laravel yang berfungsi untuk memperbarui (update) data task yang sudah ada di database, termasuk menangani perubahan file lampiran (attachment).
    public function task_update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'status' => 'required',
            'due_date' => 'required',
            'user_id' => 'required',
            'attachment' => 'nullable|file|max:2048'
        ]);

        $task = Task::findOrFail($id);

        if ($request->hasFile('attachment')) {

            if ($task->attachment && Storage::disk('public')->exists($task->attachment)) {
                Storage::disk('public')->delete($task->attachment);
            }

            $file = $request->file('attachment');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('uploads', $filename, 'public');
            $task->attachment = 'uploads/'.$filename;
        }

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'due_date' => $request->due_date,
            'user_id' => $request->user_id,
        ]);

        $task->save();

        return redirect()->route('admin.tasks')->with('success', 'Task berhasil diupdate!');
    }

    // delete task method pada controller di Laravel yang berfungsi untuk menghapus data task dari database sekaligus menghapus file lampiran (attachment) jika ada.
    public function task_delete($id)
    {
        $task = Task::findOrFail($id);

        if ($task->attachment && Storage::disk('public')->exists($task->attachment)) {
            Storage::disk('public')->delete($task->attachment);
        }

        $task->delete();

        return redirect()->route('admin.tasks')->with('success', 'Task berhasil dihapus!');
    }
}