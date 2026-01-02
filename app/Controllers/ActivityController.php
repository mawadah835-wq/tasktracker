<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;

class ActivityController extends BaseController
{
    protected ActivityLogModel $activityLogModel;

    public function __construct()
    {
        $this->activityLogModel = new ActivityLogModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');

        $data = [
            'title'      => 'Riwayat Aktivitas',
            'activities' => $this->activityLogModel->getRecentByUser($userId, 50),
        ];

        return view('activities/index', $data);
    }
}


