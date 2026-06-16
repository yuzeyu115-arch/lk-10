<?php

namespace App\Http\Controllers\Todo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::orderBy('created_at', 'desc')->get();
        return view('todo.app', compact('todos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'task' => 'required|min:5|max:25'
        ], [
            'task.required' => 'Task Wajib Diisi',
            'task.min' => 'Task Minimal 5 Karakter',
            'task.max' => 'Task Maksimum 25 Karakter',
        ]);
        $data = [
            'task' => $request->input('task'),
            'is_done' => false
        ];

        Todo::create($data);

        return redirect()->route('todo')->with('success', 'Data Berhasil Disimpan');
    }

    /**
     * Mark a todo as done.
     */
    public function markDone(string $id)
    {
        $todo = Todo::findOrFail($id);
        $todo->is_done = true;
        $todo->save();
        return redirect()->route('todo')->with('success', 'Todo marked as done');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // We will handle editing inline via query parameter in index()
        return redirect()->route('todo', ['edit' => $id]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'task' => 'required|min:5|max:25'
        ], [
            'task.required' => 'Task Wajib Diisi',
            'task.min' => 'Task Minimal 5 Karakter',
            'task.max' => 'Task Maksimum 25 Karakter',
        ]);

        $todo = Todo::findOrFail($id);
        $todo->update([
            'task' => $request->input('task')
        ]);

        return redirect()->route('todo')->with('success', 'Data Berhasil Diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete();

        return redirect()->route('todo')->with('success', 'Data Berhasil Dihapus');
    }
}
