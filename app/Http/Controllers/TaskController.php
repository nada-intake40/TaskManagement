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

    public function addDependencies(Request $request, $id)
    {
        $request->validate([
            "dependencies"   => "array|required",
            "dependencies.*" => "integer|exists:tasks,id",
        ]);

        $result = $this->tasks->addDependencies($id , $request->dependencies);
       
        return self::jsonResponse(data: [$result['data']] , message:$result['message'] , statusCode: $result['code'] );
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

        $result =  $this->tasks->updateTaskStatus($id,$request->status);
        return self::jsonResponse(data : ["task" => $result['data'] ] , message: $result['msg'] , statusCode: $result['code']);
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
