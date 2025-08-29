<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function showTasks(Request $req)
    {
        $userId = Auth::id(); 

        if (!$userId) {
            return redirect('/login')->with('error', 'Please login first');
        }

        // Using model instead of DB::table
       $tasks = Task::where('user_id', $userId)->get();

        return view('dashboard',  compact('tasks'));
    }

    public function addTask(Request $req)
    {
        $req->validate([
            'title' => 'required',
            'description' => 'required',
            'last_date' => 'required|date',
        ]);

        Task::create([
            'user_id' =>Auth::id(),
            'title' => $req->title,
            'description' => $req->description,
            'last_date' => $req->last_date,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Task added successfully!');
    }

    public function markComplete($id)
    {
        $task = Task::findOrFail($id);
        $task->update([
            'status' => 'done',
        ]);

        return back()->with('success', 'Task marked as complete');
    }

    public function update(Request $req, $id)
    {
        $task = Task::findOrFail($id);
        $task->update([
            'title' => $req->title,
            'description' => $req->description,
            'last_date' => $req->last_date,
        ]);

        return redirect('/dashboard');
    }

    public function deleteTask($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return back()->with('success', 'Task deleted');
    }
}
