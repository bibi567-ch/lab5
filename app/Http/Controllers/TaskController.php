<?php

namespace App\Http\Controllers;

use App\Repositories\TaskRepositoryInterface;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(private TaskRepositoryInterface $taskRepository)
    {
    }

    public function index()
    {
        return response()->json($this->taskRepository->all());
    }

    public function show($id)
    {
        $task = $this->taskRepository->find($id);
        if (!$task) {
            return response()->json(['error' => 'Task not found'], 404);
        }
        return response()->json($task);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'completed' => 'boolean',
        ]);
        $task = $this->taskRepository->create($data);
        return response()->json($task, 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'string',
            'completed' => 'boolean',
        ]);
        $task = $this->taskRepository->update($id, $data);
        if (!$task) {
            return response()->json(['error' => 'Task not found'], 404);
        }
        return response()->json($task);
    }

    public function destroy($id)
    {
        $deleted = $this->taskRepository->delete($id);
        if (!$deleted) {
            return response()->json(['error' => 'Task not found'], 404);
        }
        return response()->json(['message' => 'Task deleted']);
    }
}