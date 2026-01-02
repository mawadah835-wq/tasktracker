<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Stats Cards -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info stats-card">
            <div class="inner">
                <h3><?= $stats['total'] ?></h3>
                <p>Total Tugas</p>
            </div>
            <div class="icon">
                <i class="fas fa-tasks"></i>
            </div>
            <a href="<?= base_url('tasks') ?>" class="small-box-footer">
                Lihat semua <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning stats-card">
            <div class="inner">
                <h3><?= $stats['todo'] ?></h3>
                <p>Belum Dikerjakan</p>
            </div>
            <div class="icon">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <a href="<?= base_url('tasks/kanban?status=todo') ?>" class="small-box-footer">
                Lihat detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary stats-card">
            <div class="inner">
                <h3><?= $stats['in_progress'] ?></h3>
                <p>Dalam Proses</p>
            </div>
            <div class="icon">
                <i class="fas fa-spinner"></i>
            </div>
            <a href="<?= base_url('tasks/kanban?status=in_progress') ?>" class="small-box-footer">
                Lihat detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success stats-card">
            <div class="inner">
                <h3><?= $stats['done'] ?></h3>
                <p>Selesai</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <a href="<?= base_url('tasks/kanban?status=done') ?>" class="small-box-footer">
                Lihat detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Progress Chart -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-line mr-2"></i>
                    Produktivitas Minggu Ini
                </h3>
            </div>
            <div class="card-body">
                <canvas id="productivityChart" height="100"></canvas>
            </div>
        </div>

        <!-- Overdue Tasks -->
        <?php if (!empty($overdueTasks)): ?>
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Tugas Terlambat (<?= count($overdueTasks) ?>)
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Tugas</th>
                            <th>Kategori</th>
                            <th>Deadline</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($overdueTasks as $task): ?>
                        <tr>
                            <td>
                                <strong><?= esc($task['title']) ?></strong>
                                <br>
                                <span class="priority-badge priority-<?= $task['priority'] ?>">
                                    <?= ucfirst($task['priority']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($task['category_name']): ?>
                                    <span class="badge" style="background-color: <?= $task['category_color'] ?>">
                                        <?= esc($task['category_name']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="text-danger">
                                    <i class="fas fa-calendar-times mr-1"></i>
                                    <?= date('d M Y', strtotime($task['due_date'])) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= base_url('tasks/kanban') ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Right Sidebar -->
    <div class="col-lg-4">
        <!-- Completion Progress -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-pie mr-2"></i>
                    Progress Keseluruhan
                </h3>
            </div>
            <div class="card-body text-center">
                <div class="position-relative" style="height: 150px;">
                    <canvas id="progressChart"></canvas>
                </div>
                <h2 class="mt-3 mb-0"><?= $stats['completion'] ?>%</h2>
                <p class="text-muted">Tugas Selesai</p>
            </div>
        </div>

        <!-- Categories -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tags mr-2"></i>
                    Kategori
                </h3>
                <div class="card-tools">
                    <a href="<?= base_url('categories') ?>" class="btn btn-tool">
                        <i class="fas fa-cog"></i>
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php if (empty($categories)): ?>
                        <li class="list-group-item text-center text-muted">
                            Belum ada kategori
                        </li>
                    <?php else: ?>
                        <?php foreach ($categories as $category): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>
                                <i class="fas fa-circle mr-2" style="color: <?= $category['color'] ?>"></i>
                                <?= esc($category['name']) ?>
                            </span>
                            <span class="badge badge-secondary"><?= $category['task_count'] ?> tugas</span>
                        </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history mr-2"></i>
                    Aktivitas Terbaru
                </h3>
                <div class="card-tools">
                    <a href="<?= base_url('activities') ?>" class="btn btn-tool">
                        Lihat Semua
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentActivities)): ?>
                    <div class="p-3 text-center text-muted">
                        Belum ada aktivitas
                    </div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($recentActivities as $activity): ?>
                        <li class="list-group-item">
                            <div class="d-flex align-items-start">
                                <?php
                                $iconClass = match($activity['action']) {
                                    'create' => 'fa-plus-circle text-success',
                                    'update' => 'fa-edit text-primary',
                                    'delete' => 'fa-trash text-danger',
                                    'status_change' => 'fa-exchange-alt text-info',
                                    'complete' => 'fa-check-circle text-success',
                                    default => 'fa-circle text-secondary',
                                };
                                ?>
                                <i class="fas <?= $iconClass ?> mr-2 mt-1"></i>
                                <div>
                                    <small class="text-muted">
                                        <?= date('d M H:i', strtotime($activity['created_at'])) ?>
                                    </small>
                                    <p class="mb-0 small"><?= esc($activity['description']) ?></p>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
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
            tension: 0.4,
            pointBackgroundColor: '#3B82F6',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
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

// Progress Chart
const progressCtx = document.getElementById('progressChart').getContext('2d');
const stats = {
    todo: <?= $stats['todo'] ?>,
    in_progress: <?= $stats['in_progress'] ?>,
    done: <?= $stats['done'] ?>
};

new Chart(progressCtx, {
    type: 'doughnut',
    data: {
        labels: ['Belum Dikerjakan', 'Dalam Proses', 'Selesai'],
        datasets: [{
            data: [stats.todo, stats.in_progress, stats.done],
            backgroundColor: ['#F59E0B', '#3B82F6', '#10B981'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    boxWidth: 12,
                    padding: 15
                }
            }
        }
    }
});
</script>
<?= $this->endSection() ?>


