<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Auth;

class TodoController extends Controller
{
    public function index() {
        $todos = Todo::where('user_id', Auth::id())->get();
        return view('todos.index', compact('todos'));
    }

    public function create() {
        return view('todos.create');
    }

   public function store(Request $request) {
    $request->validate([
        'title' => 'required',
        'description' => 'nullable'
    ]);

    Todo::create([
        'user_id' => Auth::id(),
        'title' => $request->title,
        'description' => $request->description,
    ]);

    return redirect()->route('todos.index')->with('success', 'Task added!');
}


    public function edit(Todo $todo) {
        $this->authorizeTodo($todo);
        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, Todo $todo) {
        $this->authorizeTodo($todo);

       $request->validate([
        'title' => 'required',
        'description' => 'nullable'
    ]);

    $todo->update([
        'title' => $request->title,
        'description' => $request->description,
        'is_done' => $request->has('is_done')
    ]);


        return redirect()->route('todos.index')->with('success', 'Task updated!');
    }

    public function destroy(Todo $todo) {
        $this->authorizeTodo($todo);

        $todo->delete();
        return back()->with('success', 'Task deleted!');
    }

    private function authorizeTodo($todo) {
        if ($todo->user_id !== Auth::id()) abort(403);
    }
}


