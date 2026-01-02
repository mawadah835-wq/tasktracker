<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table            = 'activity_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id', 'task_id', 'action', 'description', 'old_value', 'new_value', 'created_at'
    ];

    // Dates - disable auto timestamps since we only have created_at
    protected $useTimestamps = false;

    protected $skipValidation = true;

    /**
     * Log an activity
     */
    public function logActivity(int $userId, string $action, string $description, ?int $taskId = null, ?string $oldValue = null, ?string $newValue = null): bool
    {
        $result = $this->insert([
            'user_id'     => $userId,
            'task_id'     => $taskId,
            'action'      => $action,
            'description' => $description,
            'old_value'   => $oldValue,
            'new_value'   => $newValue,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
        
        return $result !== false;
    }

    /**
     * Get recent activities by user
     */
    public function getRecentByUser(int $userId, int $limit = 10): array
    {
        return $this->select('activity_logs.*, tasks.title as task_title')
                    ->join('tasks', 'tasks.id = activity_logs.task_id', 'left')
                    ->where('activity_logs.user_id', $userId)
                    ->orderBy('activity_logs.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Get activities for a specific task
     */
    public function getByTask(int $taskId): array
    {
        return $this->where('task_id', $taskId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get activity count per day
     */
    public function getCountPerDay(int $userId, int $days = 7): array
    {
        $result = [];
        $db = \Config\Database::connect();
        
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $count = $db->table('activity_logs')
                        ->where('user_id', $userId)
                        ->where('DATE(created_at)', $date)
                        ->countAllResults();
            
            $result[] = [
                'date'  => $date,
                'label' => date('D', strtotime($date)),
                'count' => $count,
            ];
        }

        return $result;
    }

    // Action constants
    const ACTION_CREATE = 'create';
    const ACTION_UPDATE = 'update';
    const ACTION_DELETE = 'delete';
    const ACTION_STATUS_CHANGE = 'status_change';
    const ACTION_COMPLETE = 'complete';
}

