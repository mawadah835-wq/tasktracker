<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table            = 'tasks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id', 'category_id', 'title', 'description', 
        'status', 'priority', 'position', 'due_date', 'completed_at'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'title' => 'required|min_length[3]|max_length[255]',
    ];

    protected $validationMessages = [
        'title' => [
            'required'   => 'Judul tugas harus diisi',
            'min_length' => 'Judul tugas minimal 3 karakter',
        ],
    ];

    protected $skipValidation = false;

    /**
     * Get tasks by user with category
     */
    public function getByUser(int $userId, array $filters = []): array
    {
        $builder = $this->select('tasks.*, categories.name as category_name, categories.color as category_color')
                        ->join('categories', 'categories.id = tasks.category_id', 'left')
                        ->where('tasks.user_id', $userId);

        // Apply filters
        if (!empty($filters['status'])) {
            $builder->where('tasks.status', $filters['status']);
        }
        if (!empty($filters['priority'])) {
            $builder->where('tasks.priority', $filters['priority']);
        }
        if (!empty($filters['category_id'])) {
            $builder->where('tasks.category_id', $filters['category_id']);
        }
        if (!empty($filters['search'])) {
            $builder->groupStart()
                    ->like('tasks.title', $filters['search'])
                    ->orLike('tasks.description', $filters['search'])
                    ->groupEnd();
        }

        return $builder->orderBy('tasks.position', 'ASC')
                       ->orderBy('tasks.created_at', 'DESC')
                       ->findAll();
    }

    /**
     * Get tasks grouped by status (for Kanban)
     */
    public function getGroupedByStatus(int $userId, array $statuses = [], array $filters = []): array
    {
        $tasks = $this->getByUser($userId, $filters);

        // Initialize grouped array with custom statuses
        $grouped = [];
        foreach ($statuses as $status) {
            $grouped[$status['slug']] = [];
        }

        // If no custom statuses, use defaults
        if (empty($grouped)) {
            $grouped = [
                'todo'        => [],
                'in_progress' => [],
                'done'        => [],
            ];
        }

        foreach ($tasks as $task) {
            if (isset($grouped[$task['status']])) {
                $grouped[$task['status']][] = $task;
            }
        }

        return $grouped;
    }

    /**
     * Get task statistics
     */
    public function getStats(int $userId): array
    {
        $db = \Config\Database::connect();
        
        $total = $db->table('tasks')->where('user_id', $userId)->countAllResults();
        $todo = $db->table('tasks')->where('user_id', $userId)->where('status', 'todo')->countAllResults();
        $inProgress = $db->table('tasks')->where('user_id', $userId)->where('status', 'in_progress')->countAllResults();
        $done = $db->table('tasks')->where('user_id', $userId)->where('status', 'done')->countAllResults();
        
        $overdue = $db->table('tasks')
                      ->where('user_id', $userId)
                      ->where('status !=', 'done')
                      ->where('due_date <', date('Y-m-d'))
                      ->where('due_date IS NOT NULL')
                      ->countAllResults();

        return [
            'total'       => $total,
            'todo'        => $todo,
            'in_progress' => $inProgress,
            'done'        => $done,
            'overdue'     => $overdue,
            'completion'  => $total > 0 ? round(($done / $total) * 100) : 0,
        ];
    }

    /**
     * Get overdue tasks
     */
    public function getOverdue(int $userId): array
    {
        return $this->select('tasks.*, categories.name as category_name, categories.color as category_color')
                    ->join('categories', 'categories.id = tasks.category_id', 'left')
                    ->where('tasks.user_id', $userId)
                    ->where('tasks.status !=', 'done')
                    ->where('tasks.due_date <', date('Y-m-d'))
                    ->where('tasks.due_date IS NOT NULL')
                    ->orderBy('tasks.due_date', 'ASC')
                    ->findAll();
    }

    /**
     * Update task position (for drag & drop)
     */
    public function updatePosition(int $taskId, string $status, int $position): bool
    {
        return $this->update($taskId, [
            'status'   => $status,
            'position' => $position,
        ]);
    }

    /**
     * Mark task as done
     */
    public function markAsDone(int $taskId): bool
    {
        return $this->update($taskId, [
            'status'       => 'done',
            'completed_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Get tasks completed per day (for chart)
     */
    public function getCompletedPerDay(int $userId, int $days = 7): array
    {
        $db = \Config\Database::connect();
        $result = [];
        
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $count = $db->table('tasks')
                        ->where('user_id', $userId)
                        ->where('DATE(completed_at)', $date)
                        ->countAllResults();
            
            $result[] = [
                'date'  => $date,
                'label' => date('D', strtotime($date)),
                'count' => $count,
            ];
        }

        return $result;
    }

    /**
     * Get tasks by priority count
     */
    public function getByPriorityCount(int $userId): array
    {
        $db = \Config\Database::connect();
        
        return [
            'urgent' => $db->table('tasks')->where('user_id', $userId)->where('priority', 'urgent')->countAllResults(),
            'high'   => $db->table('tasks')->where('user_id', $userId)->where('priority', 'high')->countAllResults(),
            'medium' => $db->table('tasks')->where('user_id', $userId)->where('priority', 'medium')->countAllResults(),
            'low'    => $db->table('tasks')->where('user_id', $userId)->where('priority', 'low')->countAllResults(),
        ];
    }
}

