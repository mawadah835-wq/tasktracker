<?php

namespace App\Models;

use CodeIgniter\Model;

class StatusModel extends Model
{
    protected $table            = 'statuses';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'name', 'slug', 'color', 'position', 'is_default', 'is_completed'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[50]',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Nama status harus diisi',
            'min_length' => 'Nama status minimal 2 karakter',
        ],
    ];

    protected $skipValidation = false;

    /**
     * Get statuses by user ordered by position
     */
    public function getByUser(int $userId): array
    {
        return $this->where('user_id', $userId)
                    ->orderBy('position', 'ASC')
                    ->findAll();
    }

    /**
     * Get status with task count
     */
    public function getWithTaskCount(int $userId): array
    {
        $db = \Config\Database::connect();
        
        $statuses = $this->getByUser($userId);
        
        foreach ($statuses as &$status) {
            $status['task_count'] = $db->table('tasks')
                                       ->where('user_id', $userId)
                                       ->where('status', $status['slug'])
                                       ->countAllResults();
        }
        
        return $statuses;
    }

    /**
     * Create default statuses for new user
     */
    public function createDefaultStatuses(int $userId): void
    {
        $defaults = [
            [
                'user_id'      => $userId,
                'name'         => 'Belum Dikerjakan',
                'slug'         => 'todo',
                'color'        => '#F59E0B',
                'position'     => 0,
                'is_default'   => 1,
                'is_completed' => 0,
            ],
            [
                'user_id'      => $userId,
                'name'         => 'Dalam Proses',
                'slug'         => 'in_progress',
                'color'        => '#3B82F6',
                'position'     => 1,
                'is_default'   => 0,
                'is_completed' => 0,
            ],
            [
                'user_id'      => $userId,
                'name'         => 'Selesai',
                'slug'         => 'done',
                'color'        => '#10B981',
                'position'     => 2,
                'is_default'   => 0,
                'is_completed' => 1,
            ],
        ];

        foreach ($defaults as $status) {
            $this->insert($status);
        }
    }

    /**
     * Get default status for new tasks
     */
    public function getDefaultStatus(int $userId): ?array
    {
        return $this->where('user_id', $userId)
                    ->where('is_default', 1)
                    ->first();
    }

    /**
     * Get completed status
     */
    public function getCompletedStatus(int $userId): ?array
    {
        return $this->where('user_id', $userId)
                    ->where('is_completed', 1)
                    ->first();
    }

    /**
     * Generate unique slug
     */
    public function generateSlug(string $name, int $userId): string
    {
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $name));
        $originalSlug = $slug;
        $counter = 1;

        while ($this->where('user_id', $userId)->where('slug', $slug)->first()) {
            $slug = $originalSlug . '_' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Update positions after reorder
     */
    public function updatePositions(array $positions): void
    {
        foreach ($positions as $position => $statusId) {
            $this->update($statusId, ['position' => $position]);
        }
    }
}


