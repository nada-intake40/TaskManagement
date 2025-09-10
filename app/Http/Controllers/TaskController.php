<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Carbon\Carbon;
use App\Helpers\ApiResponse;
use Illuminate\Validation\Rule;
use App\Http\Requests\TaskRequest;
use App\Http\Requests\FilterRequest;
use App\Services\TaskService;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    use ApiResponse ;

    public function __construct(TaskService $tasks)
    {
        $this->tasks = $tasks;
    }

    public function createTask(TaskRequest $request)
    {
        return self::ResponseSuccess(data: ["task" => $this->tasks->addTask($request->validated())]);
    }

    public function addDependencies(Request $request, $taskId)
    {
        $request->validate([
            "dependencies"   => "array|required",
            "dependencies.*" => "integer|exists:tasks,id",
        ]);

        $task = $this->tasks->tasksRep->findById($taskId);

        // Prevent circular dependencies
        if (in_array($taskId, $request->dependencies)) {
            return self::ResponseFail(message: 'A task cannot depend on itself',statusCode: 422);
        }

        $task->dependencies()->syncWithoutDetaching($request->dependencies);

        return self::ResponseSuccess(data: [
                'task' => new TaskResource($task->load('dependencies'))
        ]);
    }

    public function updateTask(TaskRequest $request , $id)
    { 
        return self::jsonResponse(data: ["task" => $this->tasks->updateTask($id , $request->validated())],
                                  message:"success" ,
                                  statusCode: 200);
    }

    public function showTask($id)
    {
        return self::ResponseSuccess(data: ["task" => $this->tasks->showTask($id)]);
    }

    public function listAllTasks(FilterRequest $request)
    {
        return self::ResponseSuccess(data: ["tasks" => $this->tasks->listAllTasks($request->validated())]);
    }

    public function myTasks()
    {
        return self::ResponseSuccess(data : ["tasks" => $this->tasks->listEmployeeTasks()]);
    }

    public function updateTaskStatus(Request $request , $id)
    {
        $request->validate([
            'status' => ["required" , "string" ,Rule::in(["cancelled" , "completed"])],
        ]);

        return self::ResponseSuccess(data : ["task" => $this->tasks->updateTaskStatus($id,)]);
    }

    public function assign(Request $request)
    {
         $request->validate([
            "tasks" => "array|required" ,
            "tasks.*" => "integer|exists:tasks,id" ,
            'employee_id' => 'required|integer|exists:users,id' , 
        ]);       
          
        return self::ResponseSuccess(data: ["task" => $this->tasks->assignTasks($request->tasks, $request->employee_id)]);
    }
}
