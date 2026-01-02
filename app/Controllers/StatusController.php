<?php

namespace App\Controllers;

use App\Models\StatusModel;
use CodeIgniter\API\ResponseTrait;

class StatusController extends BaseController
{
    use ResponseTrait;

    protected StatusModel $statusModel;

    public function __construct()
    {
        $this->statusModel = new StatusModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');

        if ($this->request->isAJAX()) {
            $statuses = $this->statusModel->getWithTaskCount($userId);
            return $this->respond(['success' => true, 'statuses' => $statuses]);
        }

        $data = [
            'title'    => 'Kelola Status',
            'statuses' => $this->statusModel->getWithTaskCount($userId),
        ];

        return view('statuses/index', $data);
    }

    public function store()
    {
        $userId = session()->get('user_id');
        
        // Get data from JSON or POST
        $json = $this->request->getJSON(true);
        $name = $json['name'] ?? $this->request->getPost('name');
        $color = $json['color'] ?? $this->request->getPost('color') ?? '#6B7280';
        $isCompleted = $json['is_completed'] ?? $this->request->getPost('is_completed') ?? 0;

        if (empty($name) || strlen($name) < 2) {
            if ($this->request->isAJAX()) {
                return $this->fail(['name' => 'Nama status harus diisi (minimal 2 karakter)']);
            }
            return redirect()->back()->withInput()->with('error', 'Nama status harus diisi');
        }

        // Get max position
        $maxPosition = $this->statusModel->where('user_id', $userId)->selectMax('position')->first();
        $position = ($maxPosition['position'] ?? -1) + 1;

        $data = [
            'user_id'      => $userId,
            'name'         => $name,
            'slug'         => $this->statusModel->generateSlug($name, $userId),
            'color'        => $color,
            'position'     => $position,
            'is_default'   => 0,
            'is_completed' => $isCompleted ? 1 : 0,
        ];

        $statusId = $this->statusModel->insert($data);

        if ($this->request->isAJAX()) {
            if ($statusId) {
                $status = $this->statusModel->find($statusId);
                return $this->respondCreated([
                    'success' => true,
                    'message' => 'Status berhasil ditambahkan',
                    'status'  => $status,
                ]);
            }
            return $this->fail('Gagal menambahkan status');
        }

        if ($statusId) {
            return redirect()->back()->with('success', 'Status berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan status');
    }

    public function update($id)
    {
        $userId = session()->get('user_id');

        $status = $this->statusModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$status) {
            if ($this->request->isAJAX()) {
                return $this->failNotFound('Status tidak ditemukan');
            }
            return redirect()->back()->with('error', 'Status tidak ditemukan');
        }

        // Get data from JSON or POST
        $json = $this->request->getJSON(true);
        $name = $json['name'] ?? $this->request->getPost('name') ?? $status['name'];
        $color = $json['color'] ?? $this->request->getPost('color') ?? $status['color'];
        $isCompleted = $json['is_completed'] ?? $this->request->getPost('is_completed') ?? $status['is_completed'];
        
        $data = [
            'name'         => $name,
            'color'        => $color,
            'is_completed' => $isCompleted ? 1 : 0,
        ];

        // Update slug if name changed
        if ($data['name'] !== $status['name']) {
            $data['slug'] = $this->statusModel->generateSlug($data['name'], $userId);
            
            // Update tasks with old slug to new slug
            $db = \Config\Database::connect();
            $db->table('tasks')
               ->where('user_id', $userId)
               ->where('status', $status['slug'])
               ->update(['status' => $data['slug']]);
        }

        $updated = $this->statusModel->update($id, $data);

        if ($this->request->isAJAX()) {
            if ($updated) {
                return $this->respond([
                    'success' => true,
                    'message' => 'Status berhasil diupdate',
                ]);
            }
            return $this->fail('Gagal mengupdate status');
        }

        if ($updated) {
            return redirect()->back()->with('success', 'Status berhasil diupdate');
        }

        return redirect()->back()->with('error', 'Gagal mengupdate status');
    }

    public function delete($id)
    {
        $userId = session()->get('user_id');

        $status = $this->statusModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$status) {
            if ($this->request->isAJAX()) {
                return $this->failNotFound('Status tidak ditemukan');
            }
            return redirect()->back()->with('error', 'Status tidak ditemukan');
        }

        // Check if status has tasks
        $db = \Config\Database::connect();
        $taskCount = $db->table('tasks')
                        ->where('user_id', $userId)
                        ->where('status', $status['slug'])
                        ->countAllResults();

        if ($taskCount > 0) {
            if ($this->request->isAJAX()) {
                return $this->fail('Tidak dapat menghapus status yang masih memiliki tugas. Pindahkan tugas terlebih dahulu.');
            }
            return redirect()->back()->with('error', 'Tidak dapat menghapus status yang masih memiliki tugas');
        }

        // Cannot delete default status
        if ($status['is_default']) {
            if ($this->request->isAJAX()) {
                return $this->fail('Tidak dapat menghapus status default');
            }
            return redirect()->back()->with('error', 'Tidak dapat menghapus status default');
        }

        $deleted = $this->statusModel->delete($id);

        if ($this->request->isAJAX()) {
            if ($deleted) {
                return $this->respondDeleted([
                    'success' => true,
                    'message' => 'Status berhasil dihapus',
                ]);
            }
            return $this->fail('Gagal menghapus status');
        }

        if ($deleted) {
            return redirect()->back()->with('success', 'Status berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus status');
    }

    public function reorder()
    {
        $json = $this->request->getJSON(true);
        $userId = session()->get('user_id');

        if (empty($json['positions'])) {
            return $this->fail('Data tidak valid');
        }

        foreach ($json['positions'] as $position => $statusId) {
            $status = $this->statusModel->where('id', $statusId)->where('user_id', $userId)->first();
            if ($status) {
                $this->statusModel->update($statusId, ['position' => $position]);
            }
        }

        return $this->respond([
            'success' => true,
            'message' => 'Urutan status berhasil diupdate',
        ]);
    }

    public function setDefault($id)
    {
        $userId = session()->get('user_id');

        $status = $this->statusModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$status) {
            return $this->failNotFound('Status tidak ditemukan');
        }

        // Remove default from all statuses
        $this->statusModel->where('user_id', $userId)->set('is_default', 0)->update();
        
        // Set this as default
        $this->statusModel->update($id, ['is_default' => 1]);

        return $this->respond([
            'success' => true,
            'message' => 'Status default berhasil diubah',
        ]);
    }
}
