<?php
$isOverdue = $task['due_date'] && $task['status'] !== 'done' && strtotime($task['due_date']) < strtotime('today');

$priorityLabels = [
    'urgent' => 'Mendesak',
    'high' => 'Tinggi',
    'medium' => 'Sedang',
    'low' => 'Rendah',
];
?>
<div class="kanban-task priority-<?= $task['priority'] ?>" data-id="<?= $task['id'] ?>">
    <div class="d-flex justify-content-between align-items-start mb-2">
        <span class="task-title"><?= esc($task['title']) ?></span>
        <div class="dropdown">
            <button class="btn btn-link btn-sm p-0 text-muted" data-toggle="dropdown">
                <i class="fas fa-ellipsis-v"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="#" onclick="openTaskModal(<?= $task['id'] ?>); return false;">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="#" onclick="deleteTask(<?= $task['id'] ?>); return false;">
                    <i class="fas fa-trash mr-2"></i>Hapus
                </a>
            </div>
        </div>
    </div>
    
    <?php if ($task['description']): ?>
        <p class="text-muted small mb-2" style="line-height: 1.4;">
            <?= esc(strlen($task['description']) > 80 ? substr($task['description'], 0, 80) . '...' : $task['description']) ?>
        </p>
    <?php endif; ?>
    
    <div class="task-meta">
        <div>
            <?php if ($task['category_name']): ?>
                <span class="task-category" style="background-color: <?= $task['category_color'] ?>">
                    <?= esc($task['category_name']) ?>
                </span>
            <?php endif; ?>
            <span class="priority-badge priority-<?= $task['priority'] ?> ml-1">
                <?= $priorityLabels[$task['priority']] ?? $task['priority'] ?>
            </span>
        </div>
        
        <?php if ($task['due_date']): ?>
            <span class="task-due <?= $isOverdue ? 'overdue' : '' ?>">
                <i class="fas fa-calendar-alt"></i>
                <?= date('d M', strtotime($task['due_date'])) ?>
            </span>
        <?php endif; ?>
    </div>
</div>


