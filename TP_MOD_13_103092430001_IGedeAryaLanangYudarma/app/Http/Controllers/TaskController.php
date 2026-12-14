<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Menampilkan semua task
    public function index()
    {
        $tasks = Task::latest()->get();
        return view('index', ['tasks' => $tasks]);
    }

    // Menyimpan task baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Task::create($data);

        return redirect('/')->with('success', 'Task berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('edit', ['task' => $task]);
    }

    // Memperbarui task
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,completed',
        ]);

        Task::findOrFail($id)->update($data);

        return redirect('/')->with('success', 'Task berhasil diperbarui!');
    }

    // Menghapus task
    public function delete($id)
    {
        Task::findOrFail($id)->delete();

        return redirect('/')->with('success', 'Task berhasil dihapus!');
    }
}