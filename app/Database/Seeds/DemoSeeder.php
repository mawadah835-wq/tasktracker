<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run()
    {
        // Create demo user
        $this->db->table('users')->insert([
            'name'       => 'Demo User',
            'email'      => 'demo@example.com',
            'password'   => password_hash('password', PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $userId = $this->db->insertID();

        // Create categories
        $categories = [
            ['user_id' => $userId, 'name' => 'Pekerjaan', 'color' => '#3B82F6'],
            ['user_id' => $userId, 'name' => 'Pribadi', 'color' => '#10B981'],
            ['user_id' => $userId, 'name' => 'Belajar', 'color' => '#F59E0B'],
            ['user_id' => $userId, 'name' => 'Proyek', 'color' => '#8B5CF6'],
        ];

        foreach ($categories as $cat) {
            $cat['created_at'] = date('Y-m-d H:i:s');
            $cat['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('categories')->insert($cat);
        }

        // Get category IDs
        $catPekerjaan = $this->db->table('categories')->where('name', 'Pekerjaan')->where('user_id', $userId)->get()->getRow()->id;
        $catPribadi = $this->db->table('categories')->where('name', 'Pribadi')->where('user_id', $userId)->get()->getRow()->id;
        $catBelajar = $this->db->table('categories')->where('name', 'Belajar')->where('user_id', $userId)->get()->getRow()->id;
        $catProyek = $this->db->table('categories')->where('name', 'Proyek')->where('user_id', $userId)->get()->getRow()->id;

        // Create tasks
        $tasks = [
            // Todo
            [
                'user_id'     => $userId,
                'category_id' => $catPekerjaan,
                'title'       => 'Membuat laporan bulanan',
                'description' => 'Menyiapkan laporan keuangan untuk bulan ini',
                'status'      => 'todo',
                'priority'    => 'high',
                'position'    => 0,
                'due_date'    => date('Y-m-d', strtotime('+3 days')),
            ],
            [
                'user_id'     => $userId,
                'category_id' => $catBelajar,
                'title'       => 'Belajar CodeIgniter 4',
                'description' => 'Menyelesaikan tutorial CI4 dari dokumentasi resmi',
                'status'      => 'todo',
                'priority'    => 'medium',
                'position'    => 1,
                'due_date'    => date('Y-m-d', strtotime('+7 days')),
            ],
            [
                'user_id'     => $userId,
                'category_id' => $catPribadi,
                'title'       => 'Belanja bulanan',
                'description' => 'Membeli kebutuhan rumah tangga',
                'status'      => 'todo',
                'priority'    => 'low',
                'position'    => 2,
                'due_date'    => date('Y-m-d', strtotime('+2 days')),
            ],
            
            // In Progress
            [
                'user_id'     => $userId,
                'category_id' => $catProyek,
                'title'       => 'Mengembangkan fitur baru',
                'description' => 'Implementasi fitur drag and drop untuk kanban board',
                'status'      => 'in_progress',
                'priority'    => 'urgent',
                'position'    => 0,
                'due_date'    => date('Y-m-d', strtotime('+1 day')),
            ],
            [
                'user_id'     => $userId,
                'category_id' => $catPekerjaan,
                'title'       => 'Review code dari tim',
                'description' => 'Melakukan code review untuk pull request terbaru',
                'status'      => 'in_progress',
                'priority'    => 'high',
                'position'    => 1,
                'due_date'    => date('Y-m-d', strtotime('+2 days')),
            ],
            
            // Done
            [
                'user_id'      => $userId,
                'category_id'  => $catBelajar,
                'title'        => 'Menyelesaikan kursus online',
                'description'  => 'Kursus PHP Advanced di platform online',
                'status'       => 'done',
                'priority'     => 'medium',
                'position'     => 0,
                'due_date'     => date('Y-m-d', strtotime('-2 days')),
                'completed_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
            ],
            [
                'user_id'      => $userId,
                'category_id'  => $catPekerjaan,
                'title'        => 'Meeting dengan klien',
                'description'  => 'Diskusi requirement proyek baru',
                'status'       => 'done',
                'priority'     => 'high',
                'position'     => 1,
                'due_date'     => date('Y-m-d', strtotime('-3 days')),
                'completed_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
            ],
            [
                'user_id'      => $userId,
                'category_id'  => $catPribadi,
                'title'        => 'Olahraga pagi',
                'description'  => 'Jogging di taman selama 30 menit',
                'status'       => 'done',
                'priority'     => 'low',
                'position'     => 2,
                'due_date'     => date('Y-m-d', strtotime('-1 day')),
                'completed_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
            ],
            
            // Overdue task
            [
                'user_id'     => $userId,
                'category_id' => $catProyek,
                'title'       => 'Dokumentasi API',
                'description' => 'Menulis dokumentasi untuk REST API',
                'status'      => 'todo',
                'priority'    => 'urgent',
                'position'    => 3,
                'due_date'    => date('Y-m-d', strtotime('-2 days')),
            ],
        ];

        foreach ($tasks as $task) {
            $task['created_at'] = date('Y-m-d H:i:s');
            $task['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('tasks')->insert($task);
        }

        // Create activity logs
        $activities = [
            [
                'user_id'     => $userId,
                'task_id'     => null,
                'action'      => 'create',
                'description' => 'Membuat tugas baru: Membuat laporan bulanan',
                'created_at'  => date('Y-m-d H:i:s', strtotime('-2 hours')),
            ],
            [
                'user_id'     => $userId,
                'task_id'     => null,
                'action'      => 'status_change',
                'description' => 'Mengubah status tugas "Mengembangkan fitur baru" menjadi Dalam Proses',
                'old_value'   => 'todo',
                'new_value'   => 'in_progress',
                'created_at'  => date('Y-m-d H:i:s', strtotime('-1 hour')),
            ],
            [
                'user_id'     => $userId,
                'task_id'     => null,
                'action'      => 'complete',
                'description' => 'Menyelesaikan tugas: Meeting dengan klien',
                'created_at'  => date('Y-m-d H:i:s', strtotime('-30 minutes')),
            ],
        ];

        foreach ($activities as $activity) {
            $this->db->table('activity_logs')->insert($activity);
        }

        echo "Demo data created successfully!\n";
        echo "Login with: demo@example.com / password\n";
    }
}


