<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Models\CategoryModel;
use App\Models\ActivityLogModel;

class ReportController extends BaseController
{
    protected TaskModel $taskModel;
    protected CategoryModel $categoryModel;
    protected ActivityLogModel $activityLogModel;

    public function __construct()
    {
        $this->taskModel = new TaskModel();
        $this->categoryModel = new CategoryModel();
        $this->activityLogModel = new ActivityLogModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');

        // Get filters
        $period = $this->request->getGet('period') ?? 'week';
        $categoryId = $this->request->getGet('category_id');

        // Calculate days based on period
        $days = match ($period) {
            'today' => 1,
            'week'  => 7,
            'month' => 30,
            default => 7,
        };

        $filters = [];
        if ($categoryId) {
            $filters['category_id'] = $categoryId;
        }

        $data = [
            'title'           => 'Laporan',
            'stats'           => $this->taskModel->getStats($userId),
            'priorityStats'   => $this->taskModel->getByPriorityCount($userId),
            'overdueTasks'    => $this->taskModel->getOverdue($userId),
            'completedPerDay' => $this->taskModel->getCompletedPerDay($userId, $days),
            'categories'      => $this->categoryModel->getWithTaskCount($userId),
            'allTasks'        => $this->taskModel->getByUser($userId, $filters),
            'period'          => $period,
            'categoryId'      => $categoryId,
        ];

        return view('reports/index', $data);
    }

    public function exportPdf()
    {
        $userId = session()->get('user_id');

        $data = [
            'title'         => 'Laporan Tugas',
            'stats'         => $this->taskModel->getStats($userId),
            'priorityStats' => $this->taskModel->getByPriorityCount($userId),
            'overdueTasks'  => $this->taskModel->getOverdue($userId),
            'allTasks'      => $this->taskModel->getByUser($userId),
            'categories'    => $this->categoryModel->getWithTaskCount($userId),
            'exportDate'    => date('d F Y H:i'),
            'userName'      => session()->get('user_name'),
        ];

        // For now, return HTML that can be printed
        return view('reports/export_pdf', $data);
    }

    public function exportExcel()
    {
        $userId = session()->get('user_id');
        $tasks = $this->taskModel->getByUser($userId);

        // Set headers for Excel download
        $filename = 'laporan_tugas_' . date('Y-m-d_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // Add UTF-8 BOM for Excel
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Header row
        fputcsv($output, [
            'No',
            'Judul',
            'Deskripsi',
            'Kategori',
            'Status',
            'Prioritas',
            'Deadline',
            'Dibuat',
            'Selesai',
        ], ';');

        // Data rows
        $no = 1;
        foreach ($tasks as $task) {
            $statusLabels = [
                'todo'        => 'Belum Dikerjakan',
                'in_progress' => 'Dalam Proses',
                'done'        => 'Selesai',
            ];

            $priorityLabels = [
                'low'    => 'Rendah',
                'medium' => 'Sedang',
                'high'   => 'Tinggi',
                'urgent' => 'Mendesak',
            ];

            fputcsv($output, [
                $no++,
                $task['title'],
                $task['description'] ?? '-',
                $task['category_name'] ?? '-',
                $statusLabels[$task['status']] ?? $task['status'],
                $priorityLabels[$task['priority']] ?? $task['priority'],
                $task['due_date'] ? date('d/m/Y', strtotime($task['due_date'])) : '-',
                date('d/m/Y H:i', strtotime($task['created_at'])),
                $task['completed_at'] ? date('d/m/Y H:i', strtotime($task['completed_at'])) : '-',
            ], ';');
        }

        fclose($output);
        exit;
    }
}


