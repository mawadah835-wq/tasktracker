<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use CodeIgniter\API\ResponseTrait;

class CategoryController extends BaseController
{
    use ResponseTrait;

    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');

        $data = [
            'title'      => 'Kategori',
            'categories' => $this->categoryModel->getWithTaskCount($userId),
        ];

        return view('categories/index', $data);
    }

    public function store()
    {
        $rules = [
            'name'  => 'required|min_length[2]|max_length[100]',
            'color' => 'required|max_length[7]',
        ];

        if (!$this->validate($rules)) {
            if ($this->request->isAJAX()) {
                return $this->fail($this->validator->getErrors());
            }
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'user_id' => session()->get('user_id'),
            'name'    => $this->request->getPost('name'),
            'color'   => $this->request->getPost('color'),
        ];

        $categoryId = $this->categoryModel->insert($data);

        if ($this->request->isAJAX()) {
            if ($categoryId) {
                $category = $this->categoryModel->find($categoryId);
                return $this->respondCreated([
                    'success'  => true,
                    'message'  => 'Kategori berhasil ditambahkan',
                    'category' => $category,
                ]);
            }
            return $this->fail('Gagal menambahkan kategori');
        }

        if ($categoryId) {
            return redirect()->back()->with('success', 'Kategori berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan kategori');
    }

    public function update($id)
    {
        $userId = session()->get('user_id');

        // Check ownership
        $category = $this->categoryModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$category) {
            if ($this->request->isAJAX()) {
                return $this->failNotFound('Kategori tidak ditemukan');
            }
            return redirect()->back()->with('error', 'Kategori tidak ditemukan');
        }

        $rules = [
            'name'  => 'required|min_length[2]|max_length[100]',
            'color' => 'required|max_length[7]',
        ];

        if (!$this->validate($rules)) {
            if ($this->request->isAJAX()) {
                return $this->fail($this->validator->getErrors());
            }
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'  => $this->request->getPost('name') ?? $this->request->getJSON()->name ?? $category['name'],
            'color' => $this->request->getPost('color') ?? $this->request->getJSON()->color ?? $category['color'],
        ];

        $updated = $this->categoryModel->update($id, $data);

        if ($this->request->isAJAX()) {
            if ($updated) {
                return $this->respond([
                    'success' => true,
                    'message' => 'Kategori berhasil diupdate',
                ]);
            }
            return $this->fail('Gagal mengupdate kategori');
        }

        if ($updated) {
            return redirect()->back()->with('success', 'Kategori berhasil diupdate');
        }

        return redirect()->back()->with('error', 'Gagal mengupdate kategori');
    }

    public function delete($id)
    {
        $userId = session()->get('user_id');

        // Check ownership
        $category = $this->categoryModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$category) {
            if ($this->request->isAJAX()) {
                return $this->failNotFound('Kategori tidak ditemukan');
            }
            return redirect()->back()->with('error', 'Kategori tidak ditemukan');
        }

        $deleted = $this->categoryModel->delete($id);

        if ($this->request->isAJAX()) {
            if ($deleted) {
                return $this->respondDeleted([
                    'success' => true,
                    'message' => 'Kategori berhasil dihapus',
                ]);
            }
            return $this->fail('Gagal menghapus kategori');
        }

        if ($deleted) {
            return redirect()->back()->with('success', 'Kategori berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus kategori');
    }
}


