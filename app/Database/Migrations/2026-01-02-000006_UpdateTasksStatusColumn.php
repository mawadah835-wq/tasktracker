<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateTasksStatusColumn extends Migration
{
    public function up()
    {
        // Change status from ENUM to VARCHAR to support custom statuses
        $this->forge->modifyColumn('tasks', [
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'todo',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('tasks', [
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['todo', 'in_progress', 'done'],
                'default'    => 'todo',
            ],
        ]);
    }
}


