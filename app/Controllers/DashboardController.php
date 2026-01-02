<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Models\CategoryModel;
use App\Models\ActivityLogModel;

class DashboardController extends BaseController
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

        $data = [
            'title'            => 'Dashboard',
            'stats'            => $this->taskModel->getStats($userId),
            'recentTasks'      => $this->taskModel->getByUser($userId),
            'overdueTasks'     => $this->taskModel->getOverdue($userId),
            'categories'       => $this->categoryModel->getWithTaskCount($userId),
            'recentActivities' => $this->activityLogModel->getRecentByUser($userId, 5),
            'completedPerDay'  => $this->taskModel->getCompletedPerDay($userId),
        ];

        return view('dashboard/index', $data);
    }
}

