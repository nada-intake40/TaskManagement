<?php

namespace App\Services;

use App\Repositories\TaskRepository;
use App\Http\Resources\TaskResource;

class TaskService
{
    protected $tasksRep;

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
        return new TaskResource($task);
    }

    public function showTask(int $id)
    {
        $task = $this->tasksRep->findWithRelations($id, ["employee:id,full_name,email", "dependencies.employee:id,full_name"]);
         if ($task->employee_id !== Auth::id()) {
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
        $updated = $this->tasksRep->model->whereIn("id", $taskIds)->update(['employee_id' => $employeeId]);

        if (! $updated) {
            throw new \Exception("Tasks could not be assigned.");
        }

        return TaskResource::collection($this->tasksRep->tasksByEmployee($employeeId));
    }

    public function updateTaskStatus(int $id, string $status)
    {
        $task = $this->tasksRep->findById($id);

        if ($status === 'completed' && ! $task->allDependenciesCompleted()) {
            throw new \Exception("Cannot complete this task until all dependencies are completed.");
        }

        if ($task->employee_id !== Auth::id() && Auth::role() !== "Manager") {
            throw new \Exception("You cannot update this task since it is not assigned to you.");
        }

        $this->tasksRep->update($id, ['status' => $status]);

        return new TaskResource($task->fresh());
    }
}