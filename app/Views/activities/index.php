<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-history mr-2"></i>Riwayat Aktivitas
        </h3>
    </div>
    <div class="card-body">
        <?php if (empty($activities)): ?>
            <div class="empty-state py-5">
                <i class="fas fa-history"></i>
                <h5>Belum ada aktivitas</h5>
                <p class="text-muted">Aktivitas Anda akan muncul di sini</p>
            </div>
        <?php else: ?>
            <div class="timeline">
                <?php 
                $currentDate = '';
                foreach ($activities as $activity): 
                    $activityDate = date('Y-m-d', strtotime($activity['created_at']));
                    
                    // Date header
                    if ($currentDate !== $activityDate):
                        $currentDate = $activityDate;
                ?>
                    <div class="time-label">
                        <span class="bg-primary">
                            <?php
                            $today = date('Y-m-d');
                            $yesterday = date('Y-m-d', strtotime('-1 day'));
                            
                            if ($activityDate === $today) {
                                echo 'Hari Ini';
                            } elseif ($activityDate === $yesterday) {
                                echo 'Kemarin';
                            } else {
                                echo date('d M Y', strtotime($activityDate));
                            }
                            ?>
                        </span>
                    </div>
                <?php endif; ?>

                <?php
                $iconClass = match($activity['action']) {
                    'create' => 'fas fa-plus bg-success',
                    'update' => 'fas fa-edit bg-primary',
                    'delete' => 'fas fa-trash bg-danger',
                    'status_change' => 'fas fa-exchange-alt bg-info',
                    'complete' => 'fas fa-check bg-success',
                    default => 'fas fa-circle bg-secondary',
                };
                ?>

                <div>
                    <i class="<?= $iconClass ?>"></i>
                    <div class="timeline-item">
                        <span class="time">
                            <i class="fas fa-clock mr-1"></i>
                            <?= date('H:i', strtotime($activity['created_at'])) ?>
                        </span>
                        <h3 class="timeline-header">
                            <?php
                            $actionLabels = [
                                'create' => 'Membuat tugas baru',
                                'update' => 'Mengupdate tugas',
                                'delete' => 'Menghapus tugas',
                                'status_change' => 'Mengubah status tugas',
                                'complete' => 'Menyelesaikan tugas',
                            ];
                            echo $actionLabels[$activity['action']] ?? $activity['action'];
                            ?>
                        </h3>
                        <div class="timeline-body">
                            <?= esc($activity['description']) ?>
                            
                            <?php if ($activity['old_value'] && $activity['new_value']): ?>
                                <br>
                                <small class="text-muted">
                                    <?php
                                    $statusLabels = [
                                        'todo' => 'Belum Dikerjakan',
                                        'in_progress' => 'Dalam Proses',
                                        'done' => 'Selesai',
                                    ];
                                    ?>
                                    <del><?= $statusLabels[$activity['old_value']] ?? $activity['old_value'] ?></del>
                                    →
                                    <strong><?= $statusLabels[$activity['new_value']] ?? $activity['new_value'] ?></strong>
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <div>
                    <i class="fas fa-clock bg-gray"></i>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<style>
.timeline {
    position: relative;
    margin: 0;
    padding: 0;
}

.timeline::before {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    width: 4px;
    background: #ddd;
    left: 31px;
    margin: 0;
    border-radius: 2px;
}

.timeline > div {
    position: relative;
    margin-bottom: 15px;
}

.timeline > div > i {
    width: 30px;
    height: 30px;
    font-size: 12px;
    line-height: 30px;
    position: absolute;
    color: #fff;
    border-radius: 50%;
    text-align: center;
    left: 18px;
    top: 0;
}

.timeline > .time-label > span {
    font-weight: 600;
    padding: 5px 10px;
    display: inline-block;
    border-radius: 4px;
    color: #fff;
}

.timeline-item {
    background: #fff;
    border-radius: 3px;
    padding: 15px;
    margin-left: 60px;
    margin-right: 15px;
    margin-top: 0;
    box-shadow: 0 1px 3px rgba(0,0,0,0.12);
}

.timeline-item > .time {
    color: #999;
    float: right;
    font-size: 12px;
}

.timeline-item > .timeline-header {
    margin: 0;
    color: #555;
    font-size: 14px;
    font-weight: 600;
}

.timeline-item > .timeline-body {
    padding-top: 10px;
    font-size: 13px;
    color: #666;
}
</style>
<?= $this->endSection() ?>


