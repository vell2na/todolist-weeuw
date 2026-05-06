<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Menampilkan semua tugas
    public function index() {
        $tasks = Task::orderBy('created_at', 'desc')->get();
        return view('tasks', compact('tasks'));
    }

    // Menyimpan tugas baru
    public function store(Request $request) {
        $request->validate([
            'title' => 'required|max:255',
            'due_date' => 'nullable|date',
            'category' => 'nullable|string|max:100'
        ]);

        Task::create($request->all()); 
        return back();
    }

    // Update tugas (contoh: centang selesai)
    public function update($id)
    {
        $task = Task::findOrFail($id);
        $task->is_completed = true;  // menandai selesai
        $task->save();

        return back();
    }

    // Hapus tugas
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();
        return back();
    }
}