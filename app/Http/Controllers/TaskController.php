<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct() { $this->middleware('api'); }
    public function index() { return Task::all(); }
    public function store(Request $request) { return Task::create($request->validate(['title'=>'required','description'=>'nullable'])); }
    public function show(Task $task) { return $task; }
    public function update(Request $request, Task $task) { $task->update($request->validate(['title'=>'sometimes','description'=>'nullable','is_completed'=>'boolean'])); return $task; }
    public function destroy(Task $task) { $task->delete(); return response()->noContent(); }
}
