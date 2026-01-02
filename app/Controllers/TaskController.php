<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Models\CategoryModel;
use App\Models\ActivityLogModel;
use App\Models\StatusModel;
use CodeIgniter\API\ResponseTrait;

class TaskController extends BaseController
{
    use ResponseTrait;

    protected TaskModel $taskModel;
    protected CategoryModel $categoryModel;
    protected ActivityLogModel $activityLogModel;
    protected StatusModel $statusModel;

    public function __construct()
    {
        $this->taskModel = new TaskModel();
        $this->categoryModel = new CategoryModel();
        $this->activityLogModel = new ActivityLogModel();
        $this->statusModel = new StatusModel();
    }

    public function index()
    {
        return redirect()->to('/tasks/kanban');
    }

    public function kanban()
    {
        $userId = session()->get('user_id');
        $filters = $this->getFilters();
        $statuses = $this->statusModel->getByUser($userId);

        $data = [
            'title'      => 'Tugas - Kanban',
            'view'       => 'kanban',
            'tasks'      => $this->taskModel->getGroupedByStatus($userId, $statuses, $filters),
            'categories' => $this->categoryModel->getByUser($userId),
            'statuses'   => $statuses,
            'filters'    => $filters,
        ];

        return view('tasks/index', $data);
    }

    public function list()
    {
        $userId = session()->get('user_id');
        $filters = $this->getFilters();
        $statuses = $this->statusModel->getByUser($userId);

        $data = [
            'title'      => 'Tugas - List',
            'view'       => 'list',
            'tasks'      => $this->taskModel->getByUser($userId, $filters),
            'categories' => $this->categoryModel->getByUser($userId),
            'statuses'   => $statuses,
            'filters'    => $filters,
        ];

        return view('tasks/index', $data);
    }

    public function table()
    {
        $userId = session()->get('user_id');
        $filters = $this->getFilters();
        $statuses = $this->statusModel->getByUser($userId);

        $data = [
            'title'      => 'Tugas - Tabel',
            'view'       => 'table',
            'tasks'      => $this->taskModel->getByUser($userId, $filters),
            'categories' => $this->categoryModel->getByUser($userId),
            'statuses'   => $statuses,
            'filters'    => $filters,
        ];

        return view('tasks/index', $data);
    }

    private function getFilters(): array
    {
        return [
            'status'      => $this->request->getGet('status'),
            'priority'    => $this->request->getGet('priority'),
            'category_id' => $this->request->getGet('category_id'),
            'search'      => $this->request->getGet('search'),
        ];
    }

    public function show($id)
    {
        $userId = session()->get('user_id');

        $task = $this->taskModel->select('tasks.*, categories.name as category_name, categories.color as category_color')
                                ->join('categories', 'categories.id = tasks.category_id', 'left')
                                ->where('tasks.id', $id)
                                ->where('tasks.user_id', $userId)
                                ->first();

        if (!$task) {
            if ($this->request->isAJAX()) {
                return $this->failNotFound('Tugas tidak ditemukan');
            }
            return redirect()->back()->with('error', 'Tugas tidak ditemukan');
        }

        if ($this->request->isAJAX()) {
            return $this->respond(['success' => true, 'task' => $task]);
        }

        return view('tasks/show', ['task' => $task, 'title' => $task['title']]);
    }

    public function store()
    {
        $userId = session()->get('user_id');
        
        // Get data from JSON or POST
        $json = $this->request->getJSON(true);
        $title = $json['title'] ?? $this->request->getPost('title');
        
        if (empty($title) || strlen($title) < 3) {
            if ($this->request->isAJAX()) {
                return $this->fail(['title' => 'Judul tugas harus diisi (minimal 3 karakter)']);
            }
            return redirect()->back()->withInput()->with('error', 'Judul tugas harus diisi');
        }

        $data = [
            'user_id'     => $userId,
            'category_id' => $json['category_id'] ?? $this->request->getPost('category_id') ?: null,
            'title'       => $title,
            'description' => $json['description'] ?? $this->request->getPost('description'),
            'status'      => $json['status'] ?? $this->request->getPost('status') ?: 'todo',
            'priority'    => $json['priority'] ?? $this->request->getPost('priority') ?: 'medium',
            'due_date'    => $json['due_date'] ?? $this->request->getPost('due_date') ?: null,
            'position'    => 0,
        ];

        $taskId = $this->taskModel->insert($data);

        if ($taskId) {
            // Log activity
            $this->activityLogModel->logActivity(
                $userId,
                ActivityLogModel::ACTION_CREATE,
                'Membuat tugas baru: ' . $data['title'],
                $taskId
            );

            if ($this->request->isAJAX()) {
                $task = $this->taskModel->find($taskId);
                return $this->respondCreated([
                    'success' => true,
                    'message' => 'Tugas berhasil ditambahkan',
                    'task'    => $task,
                ]);
            }

            return redirect()->back()->with('success', 'Tugas berhasil ditambahkan');
        }

        if ($this->request->isAJAX()) {
            return $this->fail('Gagal menambahkan tugas');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan tugas');
    }

    public function update($id)
    {
        $userId = session()->get('user_id');

        $task = $this->taskModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$task) {
            if ($this->request->isAJAX()) {
                return $this->failNotFound('Tugas tidak ditemukan');
            }
            return redirect()->back()->with('error', 'Tugas tidak ditemukan');
        }

        // Get data from JSON or POST
        $json = $this->request->getJSON(true) ?? [];
        
        $data = [
            'category_id' => $json['category_id'] ?? $this->request->getPost('category_id') ?? $task['category_id'],
            'title'       => $json['title'] ?? $this->request->getPost('title') ?? $task['title'],
            'description' => $json['description'] ?? $this->request->getPost('description') ?? $task['description'],
            'status'      => $json['status'] ?? $this->request->getPost('status') ?? $task['status'],
            'priority'    => $json['priority'] ?? $this->request->getPost('priority') ?? $task['priority'],
            'due_date'    => $json['due_date'] ?? $this->request->getPost('due_date') ?? $task['due_date'],
        ];

        // Check if status is a "completed" status
        $statusInfo = $this->statusModel->where('user_id', $userId)->where('slug', $data['status'])->first();
        $isCompletedStatus = $statusInfo && $statusInfo['is_completed'];
        $oldStatusInfo = $this->statusModel->where('user_id', $userId)->where('slug', $task['status'])->first();
        $wasCompletedStatus = $oldStatusInfo && $oldStatusInfo['is_completed'];

        if ($isCompletedStatus && !$wasCompletedStatus) {
            $data['completed_at'] = date('Y-m-d H:i:s');
        } elseif (!$isCompletedStatus) {
            $data['completed_at'] = null;
        }

        $updated = $this->taskModel->update($id, $data);

        if ($updated) {
            // Log activity
            $this->activityLogModel->logActivity(
                $userId,
                ActivityLogModel::ACTION_UPDATE,
                'Mengupdate tugas: ' . $data['title'],
                $id
            );

            if ($this->request->isAJAX()) {
                return $this->respond([
                    'success' => true,
                    'message' => 'Tugas berhasil diupdate',
                ]);
            }

            return redirect()->back()->with('success', 'Tugas berhasil diupdate');
        }

        if ($this->request->isAJAX()) {
            return $this->fail('Gagal mengupdate tugas');
        }

        return redirect()->back()->with('error', 'Gagal mengupdate tugas');
    }

    public function updateStatus($id)
    {
        $userId = session()->get('user_id');

        $task = $this->taskModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$task) {
            return $this->failNotFound('Tugas tidak ditemukan');
        }

        $json = $this->request->getJSON(true) ?? [];
        $newStatus = $json['status'] ?? $this->request->getPost('status');

        $data = ['status' => $newStatus];

        // Check if new status is a "completed" status
        $statusInfo = $this->statusModel->where('user_id', $userId)->where('slug', $newStatus)->first();
        $isCompletedStatus = $statusInfo && $statusInfo['is_completed'];

        if ($isCompletedStatus) {
            $data['completed_at'] = date('Y-m-d H:i:s');
        } else {
            $data['completed_at'] = null;
        }

        $updated = $this->taskModel->update($id, $data);

        if ($updated) {
            // Log activity
            $statusName = $statusInfo['name'] ?? $newStatus;

            $this->activityLogModel->logActivity(
                $userId,
                ActivityLogModel::ACTION_STATUS_CHANGE,
                'Mengubah status tugas "' . $task['title'] . '" menjadi ' . $statusName,
                $id,
                $task['status'],
                $newStatus
            );

            return $this->respond([
                'success' => true,
                'message' => 'Status tugas berhasil diupdate',
            ]);
        }

        return $this->fail('Gagal mengupdate status tugas');
    }

    public function reorder()
    {
        $json = $this->request->getJSON(true) ?? [];
        $userId = session()->get('user_id');

        if (empty($json['tasks'])) {
            return $this->fail('Data tidak valid');
        }

        // Get completed status slugs
        $completedStatuses = $this->statusModel
            ->where('user_id', $userId)
            ->where('is_completed', 1)
            ->findAll();
        $completedSlugs = array_column($completedStatuses, 'slug');

        foreach ($json['tasks'] as $item) {
            $task = $this->taskModel->where('id', $item['id'])->where('user_id', $userId)->first();
            if ($task) {
                $data = [
                    'status'   => $item['status'],
                    'position' => $item['position'],
                ];

                // Check if new status is a "completed" status
                $isCompletedStatus = in_array($item['status'], $completedSlugs);
                $wasCompletedStatus = in_array($task['status'], $completedSlugs);

                if ($isCompletedStatus && !$wasCompletedStatus) {
                    $data['completed_at'] = date('Y-m-d H:i:s');
                } elseif (!$isCompletedStatus) {
                    $data['completed_at'] = null;
                }

                $this->taskModel->update($item['id'], $data);
            }
        }

        return $this->respond([
            'success' => true,
            'message' => 'Urutan tugas berhasil diupdate',
        ]);
    }

    public function delete($id)
    {
        $userId = session()->get('user_id');

        $task = $this->taskModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$task) {
            if ($this->request->isAJAX()) {
                return $this->failNotFound('Tugas tidak ditemukan');
            }
            return redirect()->back()->with('error', 'Tugas tidak ditemukan');
        }

        // Log before delete
        $this->activityLogModel->logActivity(
            $userId,
            ActivityLogModel::ACTION_DELETE,
            'Menghapus tugas: ' . $task['title'],
            null // Task will be deleted, so set to null
        );

        $deleted = $this->taskModel->delete($id);

        if ($this->request->isAJAX()) {
            if ($deleted) {
                return $this->respondDeleted([
                    'success' => true,
                    'message' => 'Tugas berhasil dihapus',
                ]);
            }
            return $this->fail('Gagal menghapus tugas');
        }

        if ($deleted) {
            return redirect()->back()->with('success', 'Tugas berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus tugas');
    }
}

