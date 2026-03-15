<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:Administrador|Editor|Usuario')->only(['index', 'show']);
        $this->middleware('role:Administrador|Editor')->except(['index', 'show']);
    }

    public function index()
    {
        $tasks = Task::latest()->paginate(8);
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:120',
            'descripcion' => 'nullable|string|max:1000',
            'estado' => 'required|in:pendiente,en progreso,completada',
        ]);

        Task::create($request->only('titulo', 'descripcion', 'estado'));

        return redirect()->route('tasks.index')->with('ok', 'Tarea creada correctamente.');
    }

    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'titulo' => 'required|string|max:120',
            'descripcion' => 'nullable|string|max:1000',
            'estado' => 'required|in:pendiente,en progreso,completada',
        ]);

        $task->update($request->only('titulo', 'descripcion', 'estado'));

        return redirect()->route('tasks.index')->with('ok', 'Tarea actualizada correctamente.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('ok', 'Tarea eliminada correctamente.');
    }
}
