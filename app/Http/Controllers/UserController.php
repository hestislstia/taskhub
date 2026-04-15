<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class UserController extends Controller
{

    // function dashboard user method pada controller di Laravel yang berfungsi untuk menampilkan halaman dashboard khusus untuk user yang sedang login, beserta daftar task miliknya.
    public function dashboard()
    {
        $tasks = Task::where('user_id', auth()->id())->get();

        return view('dashboard', compact('tasks'));
    }

    // uodate status task method pada controller di Laravel yang berfungsi untuk mengubah status task milik user yang sedang login.
    public function updateStatus(Request $request, $id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'status' => 'required|in:open,in_progress,done'
        ]);

        $task->status = $request->status;
        $task->save();

        return back()->with('success', 'Status berhasil diupdate!');
    }
}
