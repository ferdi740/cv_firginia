<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - CV Firginia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- SAMAIN CSS DENGAN DASHBOARD -->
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

        .form-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: none;
        }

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

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #e0d9f4;
            padding: 10px 15px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--main-purple);
            box-shadow: 0 0 0 0.2rem rgba(108, 92, 231, 0.25);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?= view('admin/partials/sidebar') ?>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content p-0">
                <!-- Navbar -->
                <?= view('admin/partials/navbar', ['title' => $title]) ?>

                <!-- Content -->
                <div class="container-fluid p-4">
                    <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <div class="form-card">
                        <h4 class="mb-4"><i class="fas fa-user me-2"></i> Edit Biodata</h4>
                        
                        <form method="POST" action="<?= base_url('admin/biodata/update') ?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" name="nama" class="form-control" 
                                               value="<?= $biodata['nama'] ?? '' ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Profesi</label>
                                        <input type="text" name="profesi" class="form-control" 
                                               value="<?= $biodata['profesi'] ?? '' ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi/Tagline</label>
                                <textarea name="deskripsi" class="form-control" rows="3" 
                                          required><?= $biodata['deskripsi'] ?? '' ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" class="form-control" 
                                               value="<?= $biodata['tempat_lahir'] ?? '' ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir" class="form-control" 
                                               value="<?= $biodata['tanggal_lahir'] ?? '' ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="2"><?= $biodata['alamat'] ?? '' ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" 
                                               value="<?= $biodata['email'] ?? '' ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Telepon</label>
                                        <input type="text" name="telepon" class="form-control" 
                                               value="<?= $biodata['telepon'] ?? '' ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-custom">
                                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                                </button>
                                <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>