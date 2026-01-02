<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tags mr-2"></i>Daftar Kategori
                </h3>
            </div>
            <div class="card-body p-0">
                <?php if (empty($categories)): ?>
                    <div class="empty-state py-5">
                        <i class="fas fa-tags"></i>
                        <h5>Belum ada kategori</h5>
                        <p class="text-muted">Buat kategori baru untuk mengelompokkan tugas Anda</p>
                    </div>
                <?php else: ?>
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th>Nama Kategori</th>
                                <th width="15%">Warna</th>
                                <th width="15%">Jumlah Tugas</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($categories as $category): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <i class="fas fa-circle mr-2" style="color: <?= $category['color'] ?>"></i>
                                    <span class="category-name"><?= esc($category['name']) ?></span>
                                </td>
                                <td>
                                    <span class="badge" style="background-color: <?= $category['color'] ?>; color: white;">
                                        <?= $category['color'] ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-secondary"><?= $category['task_count'] ?> tugas</span>
                                </td>
                                <td>
                                    <button class="btn btn-xs btn-info" onclick="editCategory(<?= htmlspecialchars(json_encode($category)) ?>)" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-xs btn-danger" onclick="deleteCategory(<?= $category['id'] ?>)" title="Hapus">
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
    </div>
    
    <div class="col-md-4">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title" id="formTitle">
                    <i class="fas fa-plus mr-2"></i>Tambah Kategori
                </h3>
            </div>
            <form id="categoryForm" action="<?= base_url('categories') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" id="categoryId" name="id">
                
                <div class="card-body">
                    <div class="form-group">
                        <label for="categoryName">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="categoryName" name="name" required 
                               placeholder="Contoh: Pekerjaan, Pribadi, dll">
                    </div>
                    
                    <div class="form-group">
                        <label for="categoryColor">Warna</label>
                        <div class="input-group">
                            <input type="color" class="form-control" id="categoryColor" name="color" 
                                   value="#3B82F6" style="height: 38px; padding: 3px;">
                            <div class="input-group-append">
                                <span class="input-group-text" id="colorPreview" style="background-color: #3B82F6; width: 50px;"></span>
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
                                <button type="button" class="btn btn-sm color-picker-btn" 
                                        style="background-color: <?= $color ?>; width: 30px; height: 30px; border-radius: 50%;"
                                        onclick="setColor('<?= $color ?>')"></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm()" id="cancelBtn" style="display: none;">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Color picker preview
document.getElementById('categoryColor').addEventListener('input', function() {
    document.getElementById('colorPreview').style.backgroundColor = this.value;
});

function setColor(color) {
    document.getElementById('categoryColor').value = color;
    document.getElementById('colorPreview').style.backgroundColor = color;
}

function editCategory(category) {
    document.getElementById('categoryId').value = category.id;
    document.getElementById('categoryName').value = category.name;
    document.getElementById('categoryColor').value = category.color;
    document.getElementById('colorPreview').style.backgroundColor = category.color;
    
    document.getElementById('formTitle').innerHTML = '<i class="fas fa-edit mr-2"></i>Edit Kategori';
    document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save mr-1"></i> Update';
    document.getElementById('cancelBtn').style.display = 'inline-block';
    
    document.getElementById('categoryForm').action = `${BASE_URL}categories/${category.id}`;
    
    // Add hidden method field for PUT
    let methodField = document.getElementById('_method');
    if (!methodField) {
        methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.id = '_method';
        document.getElementById('categoryForm').appendChild(methodField);
    }
    methodField.value = 'PUT';
    
    document.getElementById('categoryName').focus();
}

function resetForm() {
    document.getElementById('categoryForm').reset();
    document.getElementById('categoryId').value = '';
    document.getElementById('colorPreview').style.backgroundColor = '#3B82F6';
    
    document.getElementById('formTitle').innerHTML = '<i class="fas fa-plus mr-2"></i>Tambah Kategori';
    document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save mr-1"></i> Simpan';
    document.getElementById('cancelBtn').style.display = 'none';
    
    document.getElementById('categoryForm').action = `${BASE_URL}categories`;
    
    const methodField = document.getElementById('_method');
    if (methodField) methodField.remove();
}

function deleteCategory(id) {
    confirmDelete(() => {
        fetch(`${BASE_URL}categories/${id}`, {
            method: 'DELETE',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(result => {
            if (result.success) {
                showToast('success', result.message);
                location.reload();
            } else {
                showToast('error', 'Gagal menghapus kategori');
            }
        });
    });
}
</script>
<?= $this->endSection() ?>


