<div class="kanban-board" id="kanbanBoard">
    <?php foreach ($statuses as $status): ?>
    <div class="kanban-column" data-status-id="<?= $status['id'] ?>">
        <div class="kanban-column-header d-flex justify-content-between align-items-center" style="background: <?= $status['color'] ?>20; color: <?= $status['color'] ?>;">
            <span class="column-drag-handle" style="cursor: grab;">
                <i class="fas fa-grip-vertical mr-2" style="opacity: 0.5;"></i>
                <?php if ($status['is_completed']): ?>
                    <i class="fas fa-check-circle mr-1"></i>
                <?php elseif ($status['is_default']): ?>
                    <i class="fas fa-clipboard-list mr-1"></i>
                <?php else: ?>
                    <i class="fas fa-tasks mr-1"></i>
                <?php endif; ?>
                <?= esc($status['name']) ?>
                <span class="badge ml-1" style="background: <?= $status['color'] ?>; color: white;">
                    <?= count($tasks[$status['slug']] ?? []) ?>
                </span>
            </span>
            <div class="dropdown">
                <button class="btn btn-sm btn-link p-0" style="color: <?= $status['color'] ?>;" data-toggle="dropdown">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="#" onclick="editStatus(<?= htmlspecialchars(json_encode($status)) ?>); return false;">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <?php if (!$status['is_default']): ?>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="#" onclick="deleteStatus(<?= $status['id'] ?>); return false;">
                        <i class="fas fa-trash mr-2"></i>Hapus
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="kanban-tasks" id="kanban-<?= $status['slug'] ?>" data-status="<?= $status['slug'] ?>">
            <?php if (empty($tasks[$status['slug']])): ?>
                <div class="empty-state py-3">
                    <i class="fas fa-inbox" style="font-size: 2rem;"></i>
                    <p class="mb-0 mt-2">Tidak ada tugas</p>
                </div>
            <?php else: ?>
                <?php foreach ($tasks[$status['slug']] as $task): ?>
                    <?= view('tasks/_card', ['task' => $task, 'statuses' => $statuses]) ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <button type="button" class="add-task-btn" onclick="openTaskModal(null, '<?= $status['slug'] ?>')">
            <i class="fas fa-plus mr-1"></i> Tambah Tugas
        </button>
    </div>
    <?php endforeach; ?>
    
    <!-- Add Status Button -->
    <div class="kanban-column add-status-column" style="background: transparent; border: 2px dashed #d1d5db; min-height: 200px; flex: 0 0 200px;">
        <button type="button" class="btn btn-link text-muted w-100 h-100 d-flex flex-column align-items-center justify-content-center" onclick="openStatusModal()">
            <i class="fas fa-plus fa-2x mb-2"></i>
            <span>Tambah Status</span>
        </button>
    </div>
</div>

<!-- Status Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusModalLabel">Tambah Status Baru</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form id="statusForm">
                    <input type="hidden" id="statusId" name="id">
                    
                    <div class="form-group">
                        <label for="statusName">Nama Status <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="statusName" name="name" required 
                               placeholder="Contoh: Review, Testing, dll">
                    </div>
                    
                    <div class="form-group">
                        <label for="statusColor">Warna</label>
                        <div class="input-group">
                            <input type="color" class="form-control" id="statusColor" name="color" 
                                   value="#6B7280" style="height: 38px; padding: 3px;">
                            <div class="input-group-append">
                                <span class="input-group-text" id="statusColorPreview" style="background-color: #6B7280; width: 50px;"></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Color Palette -->
                    <div class="form-group">
                        <label>Pilihan Warna Cepat</label>
                        <div class="d-flex flex-wrap" style="gap: 5px;">
                            <?php 
                            $colors = ['#EF4444', '#F97316', '#F59E0B', '#10B981', '#3B82F6', '#6366F1', '#8B5CF6', '#EC4899', '#6B7280'];
                            foreach ($colors as $color): 
                            ?>
                                <button type="button" class="btn btn-sm" 
                                        style="background-color: <?= $color ?>; width: 32px; height: 32px; border-radius: 50%; border: 2px solid transparent;"
                                        onclick="setStatusColor('<?= $color ?>')"></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="form-group mb-0">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="statusIsCompleted" name="is_completed">
                            <label class="custom-control-label" for="statusIsCompleted">
                                Tandai sebagai status "Selesai" (tugas akan dianggap complete)
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="saveStatus()">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Sortable for each task column
    const columns = document.querySelectorAll('.kanban-tasks');
    columns.forEach(column => {
        new Sortable(column, {
            group: 'kanban',
            animation: 150,
            ghostClass: 'dragging',
            dragClass: 'dragging',
            onEnd: function(evt) {
                const tasks = [];
                document.querySelectorAll('.kanban-tasks').forEach(col => {
                    const colStatus = col.dataset.status;
                    col.querySelectorAll('.kanban-task').forEach((card, index) => {
                        tasks.push({
                            id: parseInt(card.dataset.id),
                            status: colStatus,
                            position: index
                        });
                    });
                });

                fetch(`${BASE_URL}tasks/reorder`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ tasks: tasks })
                })
                .then(res => res.json())
                .then(result => {
                    if (result.success) {
                        updateColumnCounts();
                    }
                });
            }
        });
    });

    // Initialize Sortable for status columns (drag & drop columns)
    const kanbanBoard = document.getElementById('kanbanBoard');
    new Sortable(kanbanBoard, {
        animation: 150,
        handle: '.column-drag-handle',
        ghostClass: 'column-dragging',
        filter: '.add-status-column', // Don't include "Add Status" button in drag
        onEnd: function(evt) {
            // Get the new order of status columns
            const positions = [];
            kanbanBoard.querySelectorAll('.kanban-column:not(.add-status-column)').forEach((col, index) => {
                const statusId = col.dataset.statusId;
                if (statusId) {
                    positions.push(parseInt(statusId));
                }
            });

            // Send reorder request to server
            fetch(`${BASE_URL}statuses/reorder`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ positions: positions })
            })
            .then(res => res.json())
            .then(result => {
                if (result.success) {
                    showToast('success', 'Urutan kolom berhasil diupdate');
                }
            })
            .catch(err => {
                console.error('Error reordering columns:', err);
                showToast('error', 'Gagal mengubah urutan kolom');
            });
        }
    });
});

function updateColumnCounts() {
    document.querySelectorAll('.kanban-tasks').forEach(column => {
        const count = column.querySelectorAll('.kanban-task').length;
        const badge = column.closest('.kanban-column').querySelector('.badge');
        if (badge) badge.textContent = count;
        
        const emptyState = column.querySelector('.empty-state');
        if (emptyState) {
            emptyState.style.display = count === 0 ? 'block' : 'none';
        }
    });
}

// Status color picker
document.getElementById('statusColor').addEventListener('input', function() {
    document.getElementById('statusColorPreview').style.backgroundColor = this.value;
});

function setStatusColor(color) {
    document.getElementById('statusColor').value = color;
    document.getElementById('statusColorPreview').style.backgroundColor = color;
}

let editingStatusId = null;

function openStatusModal(statusId = null) {
    editingStatusId = null;
    document.getElementById('statusForm').reset();
    document.getElementById('statusId').value = '';
    document.getElementById('statusColor').value = '#6B7280';
    document.getElementById('statusColorPreview').style.backgroundColor = '#6B7280';
    document.getElementById('statusModalLabel').textContent = 'Tambah Status Baru';
    document.getElementById('statusIsCompleted').checked = false;
    
    // Open modal
    $('#statusModal').modal('show');
}

function editStatus(status) {
    editingStatusId = status.id;
    document.getElementById('statusId').value = status.id;
    document.getElementById('statusName').value = status.name;
    document.getElementById('statusColor').value = status.color;
    document.getElementById('statusColorPreview').style.backgroundColor = status.color;
    document.getElementById('statusIsCompleted').checked = status.is_completed == 1;
    document.getElementById('statusModalLabel').textContent = 'Edit Status';
    
    $('#statusModal').modal('show');
}

function saveStatus() {
    const statusId = document.getElementById('statusId').value;
    const name = document.getElementById('statusName').value.trim();
    const color = document.getElementById('statusColor').value;
    const isCompleted = document.getElementById('statusIsCompleted').checked ? 1 : 0;
    
    if (!name) {
        showToast('error', 'Nama status harus diisi');
        return;
    }

    const data = { name, color, is_completed: isCompleted };
    const url = statusId ? `${BASE_URL}statuses/${statusId}` : `${BASE_URL}statuses`;
    const method = statusId ? 'PUT' : 'POST';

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
            $('#statusModal').modal('hide');
            location.reload();
        } else {
            const errorMsg = result.messages ? 
                (typeof result.messages === 'object' ? Object.values(result.messages).join(', ') : result.messages) : 
                'Terjadi kesalahan';
            showToast('error', errorMsg);
        }
    })
    .catch(err => {
        console.error('Error:', err);
        showToast('error', 'Terjadi kesalahan jaringan');
    });
}

function deleteStatus(statusId) {
    confirmDelete(() => {
        fetch(`${BASE_URL}statuses/${statusId}`, {
            method: 'DELETE',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(result => {
            if (result.success) {
                showToast('success', result.message);
                location.reload();
            } else {
                const errorMsg = result.messages ? 
                    (typeof result.messages === 'object' ? Object.values(result.messages).join(', ') : result.messages) : 
                    'Gagal menghapus status';
                showToast('error', errorMsg);
            }
        })
        .catch(err => {
            console.error('Error:', err);
            showToast('error', 'Terjadi kesalahan jaringan');
        });
    });
}
</script>
