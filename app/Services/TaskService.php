<?php

namespace App\Services;

use App\Repositories\TaskRepository;
use App\Http\Resources\TaskResource;
use Auth ;

class TaskService
{
    public $tasksRep;

    public function __construct(TaskRepository $tasks)
    {
        $this->tasksRep = $tasks;
    }

     public function addTask(array $data)
    {
        $task = $this->tasksRep->create($data);
        return new TaskResource($task->fresh());
    }

      public function updateTask(int $id, array $data)
    {
        $task = $this->tasksRep->findById($id);
        $this->tasksRep->update($id, $data);
        return new TaskResource($task->fresh());
    }

    public function showTask(int $id)
    {
        $task = $this->tasksRep->findWithRelations($id, ["employee:id,full_name,email", "dependencies"]);
        if ($task->employee_id !== Auth::id() && ! Auth::user()->hasRole('Manager')) {
            throw new \Exception("You cannot check this task since it is not assigned to you.");
        }
        return new TaskResource($task);
    }

    public function listAllTasks(array $filters)
    {
        return $this->tasksRep->filterTasks($filters);
    }

    public function listEmployeeTasks()
    {
        return $this->tasksRep->tasksByEmployee(Auth::id());
    }

    public function assignTasks(array $taskIds, int $employeeId)
    {
        $updated = $this->tasksRep->assignTasks($employeeId, $taskIds);

        if (! $updated) {
            throw new \Exception("Tasks could not be assigned.");
        }

        return TaskResource::collection($this->tasksRep->tasksByEmployee($employeeId)->fresh());
    }

    public function updateTaskStatus(int $id, string $status)
    {
        $task = $this->tasksRep->findById($id);

        if ($status === 'completed' && ! $task->allDependenciesCompleted()) {
            return  [ "data" => [] ,"msg" => "Cannot complete this task until all dependencies are completed." , "code" => 400];
        }

        if ($task->employee_id !== Auth::id()) {
            return  [ "data" => [] ,"msg" => "You cannot update this task since it is not assigned to you." , "code" => 401];
        }

        $this->tasksRep->update($id, ['status' => $status]);

        return ["data" => new TaskResource($task->fresh()) , "msg" => "Success" , "code" => 200];
    }

    public function addDependencies(int $taskId , array $dependencies)
    {
         $task = $this->tasksRep->findById($taskId);
        
        // Prevent circular dependencies
        if (in_array($taskId, $dependencies)) {
            return ["data" => [] ,"message" =>'A task cannot depend on itself', "code" => 422];
        }

        $task->dependencies()->syncWithoutDetaching($dependencies);
        return [ 'data' => new TaskResource($task->load('dependencies')) , "message" => "success" , "code" => 200];
    }
}