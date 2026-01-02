<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Header with View Toggle -->
<div class="row mb-3">
    <div class="col-md-6">
        <div class="btn-group view-toggle" role="group">
            <a href="<?= base_url('tasks/kanban') ?>" class="btn btn-outline-secondary <?= $view === 'kanban' ? 'active' : '' ?>">
                <i class="fas fa-columns mr-1"></i> Kanban
            </a>
            <a href="<?= base_url('tasks/list') ?>" class="btn btn-outline-secondary <?= $view === 'list' ? 'active' : '' ?>">
                <i class="fas fa-list mr-1"></i> List
            </a>
            <a href="<?= base_url('tasks/table') ?>" class="btn btn-outline-secondary <?= $view === 'table' ? 'active' : '' ?>">
                <i class="fas fa-table mr-1"></i> Tabel
            </a>
        </div>
    </div>
    <div class="col-md-6 text-right">
        <button type="button" class="btn btn-primary" onclick="openTaskModal()">
            <i class="fas fa-plus mr-1"></i> Tambah Tugas
        </button>
    </div>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="get" class="row align-items-center">
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                    </div>
                    <input type="text" name="search" class="form-control" placeholder="Cari tugas..." 
                           value="<?= esc($filters['search'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-2">
                <select name="category_id" class="form-control form-control-sm">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($filters['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="priority" class="form-control form-control-sm">
                    <option value="">Semua Prioritas</option>
                    <option value="urgent" <?= ($filters['priority'] ?? '') === 'urgent' ? 'selected' : '' ?>>Mendesak</option>
                    <option value="high" <?= ($filters['priority'] ?? '') === 'high' ? 'selected' : '' ?>>Tinggi</option>
                    <option value="medium" <?= ($filters['priority'] ?? '') === 'medium' ? 'selected' : '' ?>>Sedang</option>
                    <option value="low" <?= ($filters['priority'] ?? '') === 'low' ? 'selected' : '' ?>>Rendah</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-filter mr-1"></i> Filter
                </button>
                <a href="<?= base_url('tasks/' . $view) ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Content based on view -->
<?php if ($view === 'kanban'): ?>
    <?= $this->include('tasks/_kanban') ?>
<?php elseif ($view === 'list'): ?>
    <?= $this->include('tasks/_list') ?>
<?php else: ?>
    <?= $this->include('tasks/_table') ?>
<?php endif; ?>

<!-- Task Modal -->
<?= $this->include('tasks/_modal') ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let editingTaskId = null;

function openTaskModal(taskId = null, status = null) {
    editingTaskId = taskId;
    
    // Reset form
    document.getElementById('taskForm').reset();
    document.getElementById('taskId').value = '';
    
    // Get default status (first option in select) if not provided
    const statusSelect = document.getElementById('taskStatus');
    if (status) {
        statusSelect.value = status;
    } else if (statusSelect.options.length > 0) {
        statusSelect.value = statusSelect.options[0].value;
    }
    
    if (taskId) {
        // Load task data for editing
        document.getElementById('taskModalLabel').textContent = 'Edit Tugas';
        
        fetch(`${BASE_URL}tasks/${taskId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const task = data.task;
                document.getElementById('taskId').value = task.id;
                document.getElementById('taskTitle').value = task.title;
                document.getElementById('taskDescription').value = task.description || '';
                document.getElementById('taskCategory').value = task.category_id || '';
                document.getElementById('taskPriority').value = task.priority;
                document.getElementById('taskStatus').value = task.status;
                document.getElementById('taskDueDate').value = task.due_date || '';
                
                // Open modal after data loaded
                $('#taskModal').modal('show');
            }
        })
        .catch(err => {
            console.error('Error loading task:', err);
            showToast('error', 'Gagal memuat data tugas');
        });
    } else {
        document.getElementById('taskModalLabel').textContent = 'Tambah Tugas Baru';
        // Open modal for new task
        $('#taskModal').modal('show');
    }
}

function saveTask() {
    const form = document.getElementById('taskForm');
    const formData = new FormData(form);
    const taskId = document.getElementById('taskId').value;
    
    const data = {
        title: formData.get('title'),
        description: formData.get('description'),
        category_id: formData.get('category_id') || null,
        priority: formData.get('priority'),
        status: formData.get('status'),
        due_date: formData.get('due_date') || null,
    };

    const url = taskId ? `${BASE_URL}tasks/${taskId}` : `${BASE_URL}tasks`;
    const method = taskId ? 'PUT' : 'POST';

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            showToast('success', result.message);
            $('#taskModal').modal('hide');
            location.reload();
        } else {
            showToast('error', result.messages ? Object.values(result.messages).join(', ') : 'Terjadi kesalahan');
        }
    })
    .catch(err => {
        showToast('error', 'Terjadi kesalahan');
        console.error(err);
    });
}

function deleteTask(taskId) {
    confirmDelete(() => {
        fetch(`${BASE_URL}tasks/${taskId}`, {
            method: 'DELETE',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(result => {
            if (result.success) {
                showToast('success', result.message);
                location.reload();
            } else {
                showToast('error', 'Gagal menghapus tugas');
            }
        });
    });
}

function updateTaskStatus(taskId, status) {
    fetch(`${BASE_URL}tasks/${taskId}/status`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({ status: status })
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            showToast('success', result.message);
        }
    });
}

// Initialize DataTable for table view
$(document).ready(function() {
    if ($('#tasksTable').length) {
        $('#tasksTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            },
            order: [[5, 'asc']],
            pageLength: 25
        });
    }
});
</script>
<?= $this->endSection() ?>

