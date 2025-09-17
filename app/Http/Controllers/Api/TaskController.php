<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tasks = $request->user()->tasks()->get();
        return response()->json($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date_format:Y-m-d\TH:i',
        ]);
        $task = $request->user()->tasks()->create($validatedData);

        return response()->json([
            'message'=>' Task Created Successfully',
            'data'=>$task
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::find($id);
        if(!$task){
            return response()->json([
                'message' => 'search not found'
            ]);
        }
        return response()->json([
            'message'=>'Search Found',
            'data'=> $task,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try{
            $task = Task::findOrFail($id);
            $task -> update($request->all());
           
            return response()->json([
                'message'=>'Update Successfully',
                'data' => $task,
            ]);
        
        }catch(ModelNotFoundException $e){
            return response()->json(['message'=>'Cannot find Product'],404);
        }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::find($id);
        if($task){
            $task->delete();
            return response()->json([
                'message' => 'Delete Successfully',
            ]);
        }return response()->json(['message'=>'Task not found']);
    }
}
