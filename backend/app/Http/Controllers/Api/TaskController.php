<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // GET /api/tasks
    public function index(Request $request)
    {
        return response()->json(
            $request->user()->tasks()->with('category')->get()
        );
    }

    // POST /api/tasks
    public function store(Request $request)
    {
        $task = $request->user()->tasks()->create(
            $request->validate([
                'title'       => 'required|string|max:255',
                'description' => 'nullable|string',
                'category_id' => 'nullable|exists:categories,id',
                'due_date'    => 'nullable|date',
            ])
        );
        return response()->json($task->load('category'), 201);
    }

    // PUT /api/tasks/{id}
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);
        $task->update($request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'completed'   => 'sometimes|boolean',
            'category_id' => 'nullable|exists:categories,id',
            'due_date'    => 'nullable|date',
        ]));
        return response()->json($task->load('category'));
    }

    // DELETE /api/tasks/{id}
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();
        return response()->json(null, 204);
    }
}