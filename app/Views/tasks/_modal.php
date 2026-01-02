<!-- Task Modal -->
<div class="modal fade" id="taskModal" tabindex="-1" aria-labelledby="taskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="taskModalLabel">Tambah Tugas Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="taskForm">
                    <input type="hidden" id="taskId" name="id">
                    
                    <div class="form-group">
                        <label for="taskTitle">Judul Tugas <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="taskTitle" name="title" required 
                               placeholder="Masukkan judul tugas">
                    </div>
                    
                    <div class="form-group">
                        <label for="taskDescription">Deskripsi</label>
                        <textarea class="form-control" id="taskDescription" name="description" rows="3" 
                                  placeholder="Masukkan deskripsi tugas (opsional)"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="taskCategory">Kategori</label>
                                <select class="form-control" id="taskCategory" name="category_id">
                                    <option value="">Pilih Kategori</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= esc($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="taskPriority">Prioritas</label>
                                <select class="form-control" id="taskPriority" name="priority">
                                    <option value="low">Rendah</option>
                                    <option value="medium" selected>Sedang</option>
                                    <option value="high">Tinggi</option>
                                    <option value="urgent">Mendesak</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="taskDueDate">Deadline</label>
                                <input type="date" class="form-control" id="taskDueDate" name="due_date">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="taskStatus">Status</label>
                                <select class="form-control" id="taskStatus" name="status">
                                    <?php if (!empty($statuses)): ?>
                                        <?php foreach ($statuses as $status): ?>
                                            <option value="<?= $status['slug'] ?>"><?= esc($status['name']) ?></option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="todo">Belum Dikerjakan</option>
                                        <option value="in_progress">Dalam Proses</option>
                                        <option value="done">Selesai</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="saveTask()">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>
