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
    <div class="card-body">
        <?php if (empty($tasks)): ?>
            <div class="empty-state py-5">
                <i class="fas fa-tasks"></i>
                <h5>Belum ada tugas</h5>
                <p class="text-muted">Klik tombol "Tambah Tugas" untuk membuat tugas baru</p>
            </div>
        <?php else: ?>
            <table id="tasksTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th>Judul</th>
                        <th width="12%">Kategori</th>
                        <th width="10%">Status</th>
                        <th width="10%">Prioritas</th>
                        <th width="12%">Deadline</th>
                        <th width="12%">Dibuat</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($tasks as $task): 
                        $isOverdue = $task['due_date'] && $task['status'] !== 'done' && strtotime($task['due_date']) < strtotime('today');
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <strong><?= esc($task['title']) ?></strong>
                            <?php if ($task['description']): ?>
                                <br><small class="text-muted"><?= esc(substr($task['description'], 0, 50)) ?>...</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($task['category_name']): ?>
                                <span class="badge" style="background-color: <?= $task['category_color'] ?>; color: white;">
                                    <?= esc($task['category_name']) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge status-<?= $task['status'] ?>">
                                <?= $statusLabels[$task['status']] ?>
                            </span>
                        </td>
                        <td>
                            <span class="priority-badge priority-<?= $task['priority'] ?>">
                                <?= $priorityLabels[$task['priority']] ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($task['due_date']): ?>
                                <span class="<?= $isOverdue ? 'text-danger font-weight-bold' : '' ?>">
                                    <?= date('d M Y', strtotime($task['due_date'])) ?>
                                    <?php if ($isOverdue): ?>
                                        <br><small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Terlambat</small>
                                    <?php endif; ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small><?= date('d M Y', strtotime($task['created_at'])) ?></small>
                        </td>
                        <td>
                            <button class="btn btn-xs btn-info" onclick="openTaskModal(<?= $task['id'] ?>)" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-xs btn-danger" onclick="deleteTask(<?= $task['id'] ?>)" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>


