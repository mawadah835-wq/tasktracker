<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'name', 'color'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'name'  => 'required|min_length[2]|max_length[100]',
        'color' => 'required|max_length[7]',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Nama kategori harus diisi',
            'min_length' => 'Nama kategori minimal 2 karakter',
        ],
    ];

    protected $skipValidation = false;

    /**
     * Get categories by user
     */
    public function getByUser(int $userId): array
    {
        return $this->where('user_id', $userId)
                    ->orderBy('name', 'ASC')
                    ->findAll();
    }

    /**
     * Get category with task count
     */
    public function getWithTaskCount(int $userId): array
    {
        return $this->select('categories.*, COUNT(tasks.id) as task_count')
                    ->join('tasks', 'tasks.category_id = categories.id', 'left')
                    ->where('categories.user_id', $userId)
                    ->groupBy('categories.id')
                    ->orderBy('categories.name', 'ASC')
                    ->findAll();
    }
}


