<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="get" class="row align-items-center">
            <div class="col-md-3">
                <select name="period" class="form-control form-control-sm">
                    <option value="today" <?= $period === 'today' ? 'selected' : '' ?>>Hari Ini</option>
                    <option value="week" <?= $period === 'week' ? 'selected' : '' ?>>Minggu Ini</option>
                    <option value="month" <?= $period === 'month' ? 'selected' : '' ?>>Bulan Ini</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-control form-control-sm">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $categoryId == $cat['id'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="fas fa-filter mr-1"></i> Filter
                </button>
                <a href="<?= base_url('reports') ?>" class="btn btn-sm btn-secondary">
                    <i class="fas fa-undo mr-1"></i> Reset
                </a>
            </div>
            <div class="col-md-2 text-right">
                <div class="btn-group">
                    <a href="<?= base_url('reports/export/pdf') ?>" class="btn btn-sm btn-danger" target="_blank">
                        <i class="fas fa-file-pdf mr-1"></i> PDF
                    </a>
                    <a href="<?= base_url('reports/export/excel') ?>" class="btn btn-sm btn-success">
                        <i class="fas fa-file-excel mr-1"></i> Excel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-lg-2 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $stats['total'] ?></h3>
                <p>Total Tugas</p>
            </div>
            <div class="icon"><i class="fas fa-tasks"></i></div>
        </div>
    </div>
    <div class="col-lg-2 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= $stats['todo'] ?></h3>
                <p>Belum Dikerjakan</p>
            </div>
            <div class="icon"><i class="fas fa-clipboard-list"></i></div>
        </div>
    </div>
    <div class="col-lg-2 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3><?= $stats['in_progress'] ?></h3>
                <p>Dalam Proses</p>
            </div>
            <div class="icon"><i class="fas fa-spinner"></i></div>
        </div>
    </div>
    <div class="col-lg-2 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $stats['done'] ?></h3>
                <p>Selesai</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
        </div>
    </div>
    <div class="col-lg-2 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?= $stats['overdue'] ?></h3>
                <p>Terlambat</p>
            </div>
            <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
        </div>
    </div>
    <div class="col-lg-2 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3><?= $stats['completion'] ?>%</h3>
                <p>Penyelesaian</p>
            </div>
            <div class="icon"><i class="fas fa-chart-pie"></i></div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Status Chart -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-pie mr-2"></i>Tugas per Status</h3>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Priority Chart -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-bar mr-2"></i>Tugas per Prioritas</h3>
            </div>
            <div class="card-body">
                <canvas id="priorityChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Productivity Chart -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-line mr-2"></i>Produktivitas</h3>
            </div>
            <div class="card-body">
                <canvas id="productivityChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Overdue Tasks -->
    <div class="col-md-6">
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Tugas Terlambat (<?= count($overdueTasks) ?>)
                </h3>
            </div>
            <div class="card-body p-0" style="max-height: 300px; overflow-y: auto;">
                <?php if (empty($overdueTasks)): ?>
                    <div class="p-4 text-center text-success">
                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                        <p class="mb-0">Tidak ada tugas terlambat! 🎉</p>
                    </div>
                <?php else: ?>
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Tugas</th>
                                <th>Deadline</th>
                                <th>Terlambat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($overdueTasks as $task): 
                                $daysLate = floor((time() - strtotime($task['due_date'])) / 86400);
                            ?>
                            <tr>
                                <td>
                                    <strong><?= esc($task['title']) ?></strong>
                                    <?php if ($task['category_name']): ?>
                                        <br><small class="text-muted"><?= esc($task['category_name']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d M Y', strtotime($task['due_date'])) ?></td>
                                <td><span class="badge badge-danger"><?= $daysLate ?> hari</span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Category Progress -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tags mr-2"></i>Progress per Kategori
                </h3>
            </div>
            <div class="card-body">
                <?php if (empty($categories)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-tags fa-2x mb-2"></i>
                        <p>Belum ada kategori</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($categories as $cat): 
                        $percentage = $cat['task_count'] > 0 ? 0 : 0;
                        // Calculate done tasks for this category
                        $doneTasks = 0;
                        foreach ($allTasks as $task) {
                            if ($task['category_id'] == $cat['id'] && $task['status'] === 'done') {
                                $doneTasks++;
                            }
                        }
                        $percentage = $cat['task_count'] > 0 ? round(($doneTasks / $cat['task_count']) * 100) : 0;
                    ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span>
                                <i class="fas fa-circle" style="color: <?= $cat['color'] ?>"></i>
                                <?= esc($cat['name']) ?>
                            </span>
                            <span class="small text-muted"><?= $doneTasks ?>/<?= $cat['task_count'] ?> tugas</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" role="progressbar" 
                                 style="width: <?= $percentage ?>%; background-color: <?= $cat['color'] ?>"
                                 aria-valuenow="<?= $percentage ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- All Tasks Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-list mr-2"></i>Daftar Semua Tugas
        </h3>
    </div>
    <div class="card-body">
        <table id="reportTable" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Prioritas</th>
                    <th>Deadline</th>
                    <th>Selesai</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $statusLabels = ['todo' => 'Belum Dikerjakan', 'in_progress' => 'Dalam Proses', 'done' => 'Selesai'];
                $priorityLabels = ['low' => 'Rendah', 'medium' => 'Sedang', 'high' => 'Tinggi', 'urgent' => 'Mendesak'];
                
                foreach ($allTasks as $task): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($task['title']) ?></td>
                    <td>
                        <?php if ($task['category_name']): ?>
                            <span class="badge" style="background-color: <?= $task['category_color'] ?>; color: white;">
                                <?= esc($task['category_name']) ?>
                            </span>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><span class="badge status-<?= $task['status'] ?>"><?= $statusLabels[$task['status']] ?></span></td>
                    <td><span class="priority-badge priority-<?= $task['priority'] ?>"><?= $priorityLabels[$task['priority']] ?></span></td>
                    <td><?= $task['due_date'] ? date('d M Y', strtotime($task['due_date'])) : '-' ?></td>
                    <td><?= $task['completed_at'] ? date('d M Y', strtotime($task['completed_at'])) : '-' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#reportTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        },
        pageLength: 10
    });
});

// Status Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Belum Dikerjakan', 'Dalam Proses', 'Selesai'],
        datasets: [{
            data: [<?= $stats['todo'] ?>, <?= $stats['in_progress'] ?>, <?= $stats['done'] ?>],
            backgroundColor: ['#F59E0B', '#3B82F6', '#10B981'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Priority Chart
const priorityCtx = document.getElementById('priorityChart').getContext('2d');
new Chart(priorityCtx, {
    type: 'bar',
    data: {
        labels: ['Mendesak', 'Tinggi', 'Sedang', 'Rendah'],
        datasets: [{
            label: 'Jumlah Tugas',
            data: [
                <?= $priorityStats['urgent'] ?>,
                <?= $priorityStats['high'] ?>,
                <?= $priorityStats['medium'] ?>,
                <?= $priorityStats['low'] ?>
            ],
            backgroundColor: ['#EF4444', '#F97316', '#F59E0B', '#10B981']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Productivity Chart
const productivityCtx = document.getElementById('productivityChart').getContext('2d');
const completedData = <?= json_encode($completedPerDay) ?>;

new Chart(productivityCtx, {
    type: 'line',
    data: {
        labels: completedData.map(d => d.label),
        datasets: [{
            label: 'Tugas Selesai',
            data: completedData.map(d => d.count),
            borderColor: '#3B82F6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>
<?= $this->endSection() ?>


