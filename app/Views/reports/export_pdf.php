<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tugas - <?= $exportDate ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #3B82F6;
        }
        
        .header h1 {
            color: #3B82F6;
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
        }
        
        .summary {
            display: flex;
            justify-content: space-around;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .summary-item {
            text-align: center;
            padding: 15px 25px;
            background: #f8f9fa;
            border-radius: 8px;
            margin: 5px;
        }
        
        .summary-item h3 {
            font-size: 28px;
            color: #3B82F6;
        }
        
        .summary-item p {
            color: #666;
            font-size: 11px;
        }
        
        .section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 16px;
            color: #1f2937;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #374151;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 500;
        }
        
        .badge-todo { background: #E5E7EB; color: #374151; }
        .badge-in_progress { background: #DBEAFE; color: #2563EB; }
        .badge-done { background: #D1FAE5; color: #059669; }
        
        .badge-low { background: #D1FAE5; color: #059669; }
        .badge-medium { background: #FEF3C7; color: #D97706; }
        .badge-high { background: #FFEDD5; color: #EA580C; }
        .badge-urgent { background: #FEE2E2; color: #DC2626; }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
        
        .overdue {
            color: #DC2626;
            font-weight: 600;
        }
        
        @media print {
            body {
                padding: 0;
            }
            
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: right; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #3B82F6; color: white; border: none; border-radius: 5px; cursor: pointer;">
            🖨️ Cetak / Simpan PDF
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #6B7280; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
            ✕ Tutup
        </button>
    </div>

    <div class="header">
        <h1>📋 Laporan Tugas</h1>
        <p>Pengguna: <?= esc($userName) ?> | Tanggal: <?= $exportDate ?></p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <h3><?= $stats['total'] ?></h3>
            <p>Total Tugas</p>
        </div>
        <div class="summary-item">
            <h3><?= $stats['todo'] ?></h3>
            <p>Belum Dikerjakan</p>
        </div>
        <div class="summary-item">
            <h3><?= $stats['in_progress'] ?></h3>
            <p>Dalam Proses</p>
        </div>
        <div class="summary-item">
            <h3><?= $stats['done'] ?></h3>
            <p>Selesai</p>
        </div>
        <div class="summary-item">
            <h3><?= $stats['completion'] ?>%</h3>
            <p>Penyelesaian</p>
        </div>
    </div>

    <?php if (!empty($overdueTasks)): ?>
    <div class="section">
        <h2 class="section-title">⚠️ Tugas Terlambat (<?= count($overdueTasks) ?>)</h2>
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Deadline</th>
                    <th>Terlambat</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($overdueTasks as $task): 
                    $daysLate = floor((time() - strtotime($task['due_date'])) / 86400);
                ?>
                <tr>
                    <td><?= esc($task['title']) ?></td>
                    <td><?= esc($task['category_name'] ?? '-') ?></td>
                    <td class="overdue"><?= date('d M Y', strtotime($task['due_date'])) ?></td>
                    <td class="overdue"><?= $daysLate ?> hari</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <div class="section">
        <h2 class="section-title">📝 Daftar Semua Tugas</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Prioritas</th>
                    <th>Deadline</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $statusLabels = ['todo' => 'Belum Dikerjakan', 'in_progress' => 'Dalam Proses', 'done' => 'Selesai'];
                $priorityLabels = ['low' => 'Rendah', 'medium' => 'Sedang', 'high' => 'Tinggi', 'urgent' => 'Mendesak'];
                
                foreach ($allTasks as $task): 
                    $isOverdue = $task['due_date'] && $task['status'] !== 'done' && strtotime($task['due_date']) < strtotime('today');
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($task['title']) ?></td>
                    <td><?= esc($task['category_name'] ?? '-') ?></td>
                    <td><span class="badge badge-<?= $task['status'] ?>"><?= $statusLabels[$task['status']] ?></span></td>
                    <td><span class="badge badge-<?= $task['priority'] ?>"><?= $priorityLabels[$task['priority']] ?></span></td>
                    <td class="<?= $isOverdue ? 'overdue' : '' ?>">
                        <?= $task['due_date'] ? date('d M Y', strtotime($task['due_date'])) : '-' ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Laporan ini digenerate oleh Task Tracker pada <?= $exportDate ?></p>
    </div>
</body>
</html>


