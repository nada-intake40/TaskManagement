<?php

namespace App\Repositories;

use App\Models\Task;

class TaskRepository extends BaseRepository
{
    public function __construct(Task $model)
    {
        parent::__construct($model);
    }

    public function tasksByEmployee(int $userId)
    {
        return $this->model->where('employee_id', $userId)  
                        ->select("id", "title", "description", "due_date", "status")
                        ->orderBy("created_at", 'desc')->get();
    }

    public function findWithRelations(int $taskId, array $relations = [])
    {
        return $this->model->with($relations)->findOrFail($taskId);
    }
                     
    public function filterTasks(array $filters)
    {
        return $this->model->with("employee:id,full_name,email")
            ->when(!empty($filters['status']), fn($q) => $q->where('status', $filters['status']))
            ->when(!empty($filters['assigned_name']), function ($q) use ($filters) {
                $q->whereHas('employee', fn($q) => $q->where("full_name", "LIKE", "%{$filters['assigned_name']}%"));
            })
            ->when(!empty($filters['assigned_user_id']), fn($q) => $q->where('employee_id', $assigned_user_id))
            ->when(!empty($filters['from']) && !empty($filters['to']), fn($q) => $q->whereBetween('due_date', [$filters['from'], $filters['to']]))
            ->when(!empty($filters['from']) && empty($filters['to']), fn($q) => $q->where('due_date', '>=', $filters['from']))
            ->when(empty($filters['from']) && !empty($filters['to']), fn($q) => $q->where('due_date', '<=', $filters['to']))
            ->orderBy('created_at','desc')
            ->get();
    }

    public function assignTasks(int $employeeId , array $taskIds)
    {
        return $this->model->whereIn("id", $taskIds)->update(['employee_id' => $employeeId]);
    }
}
