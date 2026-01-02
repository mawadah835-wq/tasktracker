<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-sliders-h mr-2"></i>Daftar Status
                </h3>
            </div>
            <div class="card-body p-0">
                <?php if (empty($statuses)): ?>
                    <div class="empty-state py-5">
                        <i class="fas fa-sliders-h"></i>
                        <h5>Belum ada status</h5>
                        <p class="text-muted">Buat status baru untuk mengatur alur kerja tugas Anda</p>
                    </div>
                <?php else: ?>
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th>Nama Status</th>
                                <th width="12%">Warna</th>
                                <th width="12%">Jumlah Tugas</th>
                                <th width="10%">Default</th>
                                <th width="10%">Selesai</th>
                                <th width="12%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="statusList">
                            <?php $no = 1; foreach ($statuses as $status): ?>
                            <tr data-id="<?= $status['id'] ?>">
                                <td><?= $no++ ?></td>
                                <td>
                                    <i class="fas fa-grip-vertical text-muted mr-2 drag-handle" style="cursor: move;"></i>
                                    <i class="fas fa-circle mr-2" style="color: <?= $status['color'] ?>"></i>
                                    <span><?= esc($status['name']) ?></span>
                                </td>
                                <td>
                                    <span class="badge" style="background-color: <?= $status['color'] ?>; color: white;">
                                        <?= $status['color'] ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-secondary"><?= $status['task_count'] ?> tugas</span>
                                </td>
                                <td>
                                    <?php if ($status['is_default']): ?>
                                        <span class="badge badge-primary"><i class="fas fa-check"></i> Ya</span>
                                    <?php else: ?>
                                        <button class="btn btn-xs btn-outline-secondary" onclick="setDefaultStatus(<?= $status['id'] ?>)">
                                            Set Default
                                        </button>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($status['is_completed']): ?>
                                        <span class="badge badge-success"><i class="fas fa-check"></i> Ya</span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-xs btn-info" onclick="editStatusPage(<?= htmlspecialchars(json_encode($status)) ?>)" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if (!$status['is_default']): ?>
                                    <button class="btn btn-xs btn-danger" onclick="deleteStatusPage(<?= $status['id'] ?>)" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title" id="formTitlePage">
                    <i class="fas fa-plus mr-2"></i>Tambah Status
                </h3>
            </div>
            <form id="statusFormPage">
                <input type="hidden" id="statusIdPage" name="id">
                
                <div class="card-body">
                    <div class="form-group">
                        <label for="statusNamePage">Nama Status <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="statusNamePage" name="name" required 
                               placeholder="Contoh: Review, Testing, dll">
                    </div>
                    
                    <div class="form-group">
                        <label for="statusColorPage">Warna</label>
                        <div class="input-group">
                            <input type="color" class="form-control" id="statusColorPage" name="color" 
                                   value="#6B7280" style="height: 38px; padding: 3px;">
                            <div class="input-group-append">
                                <span class="input-group-text" id="colorPreviewPage" style="background-color: #6B7280; width: 50px;"></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Color Palette -->
                    <div class="form-group">
                        <label>Pilih Warna Cepat</label>
                        <div class="d-flex flex-wrap" style="gap: 5px;">
                            <?php 
                            $colors = ['#EF4444', '#F97316', '#F59E0B', '#10B981', '#3B82F6', '#6366F1', '#8B5CF6', '#EC4899', '#6B7280'];
                            foreach ($colors as $color): 
                            ?>
                                <button type="button" class="btn btn-sm" 
                                        style="background-color: <?= $color ?>; width: 30px; height: 30px; border-radius: 50%;"
                                        onclick="setColorPage('<?= $color ?>')"></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="form-group mb-0">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="statusIsCompletedPage" name="is_completed">
                            <label class="custom-control-label" for="statusIsCompletedPage">
                                Tandai sebagai status "Selesai"
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer">
                    <button type="button" class="btn btn-primary" id="submitBtnPage" onclick="saveStatusPage()">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="resetFormPage()" id="cancelBtnPage" style="display: none;">
                        Batal
                    </button>
                </div>
            </form>
        </div>
        
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i>Tips</h3>
            </div>
            <div class="card-body">
                <ul class="mb-0 pl-3">
                    <li>Drag & drop baris tabel untuk mengubah urutan status</li>
                    <li>Status "Default" akan digunakan untuk tugas baru</li>
                    <li>Status "Selesai" akan menandai tugas sebagai complete</li>
                    <li>Status default tidak bisa dihapus</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Color picker preview
document.getElementById('statusColorPage').addEventListener('input', function() {
    document.getElementById('colorPreviewPage').style.backgroundColor = this.value;
});

function setColorPage(color) {
    document.getElementById('statusColorPage').value = color;
    document.getElementById('colorPreviewPage').style.backgroundColor = color;
}

function editStatusPage(status) {
    document.getElementById('statusIdPage').value = status.id;
    document.getElementById('statusNamePage').value = status.name;
    document.getElementById('statusColorPage').value = status.color;
    document.getElementById('colorPreviewPage').style.backgroundColor = status.color;
    document.getElementById('statusIsCompletedPage').checked = status.is_completed == 1;
    
    document.getElementById('formTitlePage').innerHTML = '<i class="fas fa-edit mr-2"></i>Edit Status';
    document.getElementById('submitBtnPage').innerHTML = '<i class="fas fa-save mr-1"></i> Update';
    document.getElementById('cancelBtnPage').style.display = 'inline-block';
    
    document.getElementById('statusNamePage').focus();
}

function resetFormPage() {
    document.getElementById('statusFormPage').reset();
    document.getElementById('statusIdPage').value = '';
    document.getElementById('colorPreviewPage').style.backgroundColor = '#6B7280';
    document.getElementById('statusColorPage').value = '#6B7280';
    
    document.getElementById('formTitlePage').innerHTML = '<i class="fas fa-plus mr-2"></i>Tambah Status';
    document.getElementById('submitBtnPage').innerHTML = '<i class="fas fa-save mr-1"></i> Simpan';
    document.getElementById('cancelBtnPage').style.display = 'none';
}

function saveStatusPage() {
    const statusId = document.getElementById('statusIdPage').value;
    const name = document.getElementById('statusNamePage').value.trim();
    const color = document.getElementById('statusColorPage').value;
    const isCompleted = document.getElementById('statusIsCompletedPage').checked ? 1 : 0;
    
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

function deleteStatusPage(statusId) {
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

function setDefaultStatus(statusId) {
    fetch(`${BASE_URL}statuses/${statusId}/default`, {
        method: 'PUT',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            showToast('success', result.message);
            location.reload();
        } else {
            showToast('error', 'Gagal mengubah status default');
        }
    });
}

// Sortable for reordering
document.addEventListener('DOMContentLoaded', function() {
    const statusList = document.getElementById('statusList');
    if (statusList) {
        new Sortable(statusList, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function() {
                const positions = [];
                statusList.querySelectorAll('tr').forEach((row, index) => {
                    positions.push(row.dataset.id);
                });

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
                        showToast('success', 'Urutan status berhasil diubah');
                    }
                });
            }
        });
    }
});
</script>
<?= $this->endSection() ?>


