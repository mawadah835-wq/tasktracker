<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Task Tracker') ?> - Task Tracker</title>

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        :root {
            --primary-color: #007bff;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #17a2b8;
        }
        
        /* Top Nav Active State */
        .navbar-nav .nav-link.active {
            color: #fff !important;
            background-color: rgba(255,255,255,0.1);
            border-radius: 4px;
        }
        
        /* Kanban Styles */
        .kanban-board {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            padding-bottom: 1rem;
            min-height: 500px;
        }
        
        .kanban-column {
            flex: 0 0 320px;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
            max-height: calc(100vh - 200px);
            display: flex;
            flex-direction: column;
        }
        
        .kanban-column-header {
            font-weight: 600;
            padding: 0.5rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .kanban-column-header .badge {
            font-size: 0.875rem;
        }
        
        .kanban-tasks {
            flex: 1;
            overflow-y: auto;
            min-height: 100px;
        }
        
        .kanban-task {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            cursor: grab;
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }
        
        .kanban-task:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }
        
        .kanban-task.dragging {
            opacity: 0.5;
            cursor: grabbing;
        }
        
        .kanban-task.priority-urgent {
            border-left-color: var(--danger-color);
        }
        
        .kanban-task.priority-high {
            border-left-color: #fd7e14;
        }
        
        .kanban-task.priority-medium {
            border-left-color: var(--warning-color);
        }
        
        .kanban-task.priority-low {
            border-left-color: var(--success-color);
        }
        
        .task-title {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #1f2937;
        }
        
        .task-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .task-category {
            display: inline-block;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            color: white;
        }
        
        .task-due {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .task-due.overdue {
            color: var(--danger-color);
            font-weight: 500;
        }
        
        /* Priority badges */
        .priority-badge {
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .priority-urgent {
            background: #FEE2E2;
            color: #DC2626;
        }
        
        .priority-high {
            background: #FFEDD5;
            color: #EA580C;
        }
        
        .priority-medium {
            background: #FEF3C7;
            color: #D97706;
        }
        
        .priority-low {
            background: #D1FAE5;
            color: #059669;
        }
        
        /* Status badges */
        .status-todo {
            background: #E5E7EB;
            color: #374151;
        }
        
        .status-in_progress {
            background: #DBEAFE;
            color: #2563EB;
        }
        
        .status-done {
            background: #D1FAE5;
            color: #059669;
        }
        
        /* Stats cards */
        .stats-card {
            border-radius: 8px;
            transition: transform 0.2s;
        }
        
        .stats-card:hover {
            transform: translateY(-3px);
        }
        
        /* View toggle */
        .view-toggle .btn {
            padding: 0.5rem 1rem;
        }
        
        .view-toggle .btn.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        /* Add task button in kanban */
        .add-task-btn {
            width: 100%;
            border: 2px dashed #d1d5db;
            background: transparent;
            color: #6b7280;
            padding: 0.75rem;
            border-radius: 8px;
            margin-top: 0.5rem;
            transition: all 0.2s;
        }
        
        .add-task-btn:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background: #EFF6FF;
        }
        
        /* Custom scrollbar */
        .kanban-tasks::-webkit-scrollbar {
            width: 6px;
        }
        
        .kanban-tasks::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        .kanban-tasks::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        .kanban-tasks::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #9ca3af;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        /* Full width content */
        .content-wrapper {
            margin-left: 0 !important;
        }
        
        /* Main container full width */
        .container-fluid {
            max-width: 100%;
        }
        
        /* Column drag handle */
        .column-drag-handle {
            cursor: grab;
            display: flex;
            align-items: center;
        }
        
        .column-drag-handle:active {
            cursor: grabbing;
        }
        
        /* Column dragging state */
        .kanban-column.column-dragging {
            opacity: 0.5;
            background: #e5e7eb;
        }
        
        .kanban-column.sortable-ghost {
            opacity: 0.4;
        }
        
        /* Prevent add status column from being selected during drag */
        .add-status-column {
            pointer-events: auto;
        }
    </style>
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand-md navbar-dark navbar-primary">
        <div class="container-fluid">
            <!-- Brand -->
            <a href="<?= base_url('dashboard') ?>" class="navbar-brand">
                <i class="fas fa-tasks mr-2"></i>
                <span class="brand-text font-weight-bold">Task Tracker</span>
            </a>

            <!-- Toggler for mobile -->
            <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Left navbar links -->
            <div class="collapse navbar-collapse order-3" id="navbarCollapse">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="<?= base_url('dashboard') ?>" class="nav-link <?= uri_string() == 'dashboard' ? 'active' : '' ?>">
                            <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= strpos(uri_string(), 'tasks') !== false || uri_string() == 'statuses' ? 'active' : '' ?>" href="#" data-toggle="dropdown">
                            <i class="fas fa-tasks mr-1"></i> Tugas
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="<?= base_url('tasks/kanban') ?>">
                                <i class="fas fa-columns mr-2"></i> Kanban
                            </a>
                            <a class="dropdown-item" href="<?= base_url('tasks/list') ?>">
                                <i class="fas fa-list mr-2"></i> List
                            </a>
                            <a class="dropdown-item" href="<?= base_url('tasks/table') ?>">
                                <i class="fas fa-table mr-2"></i> Tabel
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="<?= base_url('statuses') ?>">
                                <i class="fas fa-sliders-h mr-2"></i> Kelola Status
                            </a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('categories') ?>" class="nav-link <?= uri_string() == 'categories' ? 'active' : '' ?>">
                            <i class="fas fa-tags mr-1"></i> Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('reports') ?>" class="nav-link <?= uri_string() == 'reports' ? 'active' : '' ?>">
                            <i class="fas fa-chart-bar mr-1"></i> Laporan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('activities') ?>" class="nav-link <?= uri_string() == 'activities' ? 'active' : '' ?>">
                            <i class="fas fa-history mr-1"></i> Aktivitas
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Right navbar links -->
            <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                        <i class="fas fa-user-circle mr-1"></i>
                        <?= esc(session()->get('user_name')) ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <span class="dropdown-item-text text-muted">
                            <small><?= esc(session()->get('user_email')) ?></small>
                        </span>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="<?= base_url('logout') ?>">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
    <!-- /.navbar -->

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0"><?= esc($title ?? 'Dashboard') ?></h1>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle mr-2"></i>
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container-fluid">
            <div class="float-right d-none d-sm-inline">
                Powered by CodeIgniter 4 & AdminLTE 3
            </div>
            <strong>&copy; <?= date('Y') ?> Task Tracker.</strong> All rights reserved.
        </div>
    </footer>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SortableJS -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
const BASE_URL = '<?= base_url() ?>';

// CSRF token for AJAX
const CSRF_TOKEN = '<?= csrf_hash() ?>';

// Common functions
function showToast(type, message) {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    });
    Toast.fire({ icon: type, title: message });
}

function confirmDelete(callback) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            callback();
        }
    });
}
</script>

<?= $this->renderSection('scripts') ?>

</body>
</html>
