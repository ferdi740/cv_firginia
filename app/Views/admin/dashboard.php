<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - CV Firginia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --main-purple: #6c5ce7;      
            --light-purple-bg: #e0d9f4;  
            --pink-accent: #fd79a8;      
            --text-dark: #333333;
            --card-bg: #ffffff;
        }
        
        body {
            background-color: var(--light-purple-bg);
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            background: linear-gradient(180deg, var(--main-purple), #5a4fd4);
            color: white;
            min-height: 100vh;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .sidebar .nav-link i {
            width: 20px;
            margin-right: 10px;
        }

        .main-content {
            background: var(--light-purple-bg);
            min-height: 100vh;
        }

        .navbar-custom {
            background: var(--card-bg);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .stats-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: none;
            transition: transform 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .bg-purple { background: rgba(108, 92, 231, 0.1); color: var(--main-purple); }
        .bg-pink { background: rgba(253, 121, 168, 0.1); color: var(--pink-accent); }
        .bg-success { background: rgba(40, 167, 69, 0.1); color: #28a745; }
        .bg-info { background: rgba(23, 162, 184, 0.1); color: #17a2b8; }

        .btn-custom {
            background: linear-gradient(135deg, var(--main-purple), var(--pink-accent));
            border: none;
            color: white;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 92, 231, 0.3);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-4">
                    <h4 class="text-center mb-4">
                        <i class="fas fa-user-cog"></i> Admin Panel
                    </h4>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="<?= base_url('admin/dashboard') ?>">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/biodata') ?>">
                                <i class="fas fa-user"></i> Biodata
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/pendidikan') ?>">
                                <i class="fas fa-graduation-cap"></i> Pendidikan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/pengalaman') ?>">
                                <i class="fas fa-briefcase"></i> Pengalaman
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/keahlian') ?>">
                                <i class="fas fa-tools"></i> Keahlian
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/proyek') ?>">
                                <i class="fas fa-project-diagram"></i> Proyek
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/settings') ?>">
                                <i class="fas fa-cog"></i> Pengaturan
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <a class="nav-link" href="<?= base_url('admin/logout') ?>">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content p-0">
                <!-- Navbar -->
                <nav class="navbar navbar-custom navbar-expand-lg">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1"><?= $title ?></span>
                        <div class="navbar-nav ms-auto">
                            <span class="navbar-text">
                                <i class="fas fa-user me-2"></i> 
                                <?= session()->get('admin_name') ?>
                            </span>
                        </div>
                    </div>
                </nav>

                <!-- Content -->
                <div class="container-fluid p-4">
                    <!-- Stats Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="stats-card">
                                <div class="stats-icon bg-purple">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <h3><?= $total_pendidikan ?></h3>
                                <p class="text-muted mb-0">Data Pendidikan</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card">
                                <div class="stats-icon bg-pink">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                                <h3><?= $total_pengalaman ?></h3>
                                <p class="text-muted mb-0">Pengalaman Kerja</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card">
                                <div class="stats-icon bg-success">
                                    <i class="fas fa-tools"></i>
                                </div>
                                <h3><?= $total_keahlian ?></h3>
                                <p class="text-muted mb-0">Keahlian</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card">
                                <div class="stats-icon bg-info">
                                    <i class="fas fa-project-diagram"></i>
                                </div>
                                <h3><?= $total_proyek ?></h3>
                                <p class="text-muted mb-0">Proyek</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row">
                        <div class="col-12">
                            <div class="stats-card">
                                <h5 class="mb-4"><i class="fas fa-bolt me-2"></i> Quick Actions</h5>
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <a href="<?= base_url('admin/biodata') ?>" class="btn btn-custom w-100">
                                            <i class="fas fa-edit me-2"></i> Edit Biodata
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="<?= base_url('admin/pendidikan') ?>" class="btn btn-custom w-100">
                                            <i class="fas fa-plus me-2"></i> Tambah Pendidikan
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="<?= base_url('admin/pengalaman') ?>" class="btn btn-custom w-100">
                                            <i class="fas fa-plus me-2"></i> Tambah Pengalaman
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="<?= base_url('/') ?>" target="_blank" class="btn btn-outline-primary w-100">
                                            <i class="fas fa-eye me-2"></i> Lihat CV
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="stats-card">
                                <h5 class="mb-4"><i class="fas fa-history me-2"></i> Info CV</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Nama:</strong> <?= $biodata['nama'] ?? 'Belum diatur' ?></p>
                                        <p><strong>Profesi:</strong> <?= $biodata['profesi'] ?? 'Belum diatur' ?></p>
                                        <p><strong>Email:</strong> <?= $biodata['email'] ?? 'Belum diatur' ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Telepon:</strong> <?= $biodata['telepon'] ?? 'Belum diatur' ?></p>
                                        <p><strong>Alamat:</strong> <?= $biodata['alamat'] ?? 'Belum diatur' ?></p>
                                        <p><strong>Update Terakhir:</strong> <?= date('d M Y H:i') ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>