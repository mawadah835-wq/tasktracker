<?php
$priorityLabels = [
    'urgent' => 'Mendesak',
    'high' => 'Tinggi',
    'medium' => 'Sedang',
    'low' => 'Rendah',
];

$statusLabels = [
    'todo' => 'Belum Dikerjakan',
    'in_progress' => 'Dalam Proses',
    'done' => 'Selesai',
];
?>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($tasks)): ?>
            <div class="empty-state py-5">
                <i class="fas fa-tasks"></i>
                <h5>Belum ada tugas</h5>
                <p class="text-muted">Klik tombol "Tambah Tugas" untuk membuat tugas baru</p>
            </div>
        <?php else: ?>
            <ul class="list-group list-group-flush">
                <?php foreach ($tasks as $task): 
                    $isOverdue = $task['due_date'] && $task['status'] !== 'done' && strtotime($task['due_date']) < strtotime('today');
                ?>
                <li class="list-group-item">
                    <div class="d-flex align-items-center">
                        <!-- Checkbox -->
                        <div class="mr-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="task-<?= $task['id'] ?>" 
                                       <?= $task['status'] === 'done' ? 'checked' : '' ?>
                                       onchange="updateTaskStatus(<?= $task['id'] ?>, this.checked ? 'done' : 'todo')">
                                <label class="custom-control-label" for="task-<?= $task['id'] ?>"></label>
                            </div>
                        </div>
                        
                        <!-- Task Info -->
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center mb-1">
                                <span class="font-weight-bold <?= $task['status'] === 'done' ? 'text-muted text-decoration-line-through' : '' ?>">
                                    <?= esc($task['title']) ?>
                                </span>
                                <span class="priority-badge priority-<?= $task['priority'] ?> ml-2">
                                    <?= $priorityLabels[$task['priority']] ?>
                                </span>
                                <span class="badge status-<?= $task['status'] ?> ml-2">
                                    <?= $statusLabels[$task['status']] ?>
                                </span>
                            </div>
                            <div class="small text-muted">
                                <?php if ($task['category_name']): ?>
                                    <span class="mr-3">
                                        <i class="fas fa-tag mr-1" style="color: <?= $task['category_color'] ?>"></i>
                                        <?= esc($task['category_name']) ?>
                                    </span>
                                <?php endif; ?>
                                
                                <?php if ($task['due_date']): ?>
                                    <span class="<?= $isOverdue ? 'text-danger' : '' ?>">
                                        <i class="fas fa-calendar-alt mr-1"></i>
                                        <?= date('d M Y', strtotime($task['due_date'])) ?>
                                        <?php if ($isOverdue): ?>
                                            <span class="badge badge-danger ml-1">Terlambat</span>
                                        <?php endif; ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="ml-3">
                            <button class="btn btn-sm btn-outline-primary mr-1" onclick="openTaskModal(<?= $task['id'] ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteTask(<?= $task['id'] ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>


