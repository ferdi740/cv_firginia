<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - CV Firginia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- PAKAI CSS YANG SAMA -->
    <style><?= file_get_contents(APPPATH . 'Views/admin/css/admin.css') ?></style>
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

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4><i class="fas fa-graduation-cap me-2"></i> Kelola Pendidikan</h4>
                        <button type="button" class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
                            <i class="fas fa-plus me-2"></i> Tambah Pendidikan
                        </button>
                    </div>

                    <!-- Data Table -->
                    <div class="form-card">
                        <?php if (!empty($pendidikan)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Jenjang</th>
                                        <th>Instansi</th>
                                        <th>Tahun</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pendidikan as $edu): ?>
                                    <tr>
                                        <td><?= $edu['jenjang'] ?></td>
                                        <td><?= $edu['instansi'] ?></td>
                                        <td><?= $edu['tahun_mulai'] ?> - <?= $edu['tahun_selesai'] ?></td>
                                        <td><?= $edu['keterangan'] ?></td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary me-1" 
                                                    data-bs-toggle="modal" data-bs-target="#editModal<?= $edu['id'] ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="<?= base_url('admin/pendidikan/delete/' . $edu['id']) ?>" 
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Yakin ingin menghapus?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editModal<?= $edu['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Pendidikan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" action="<?= base_url('admin/pendidikan/update/' . $edu['id']) ?>">
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Jenjang</label>
                                                            <input type="text" name="jenjang" class="form-control" 
                                                                   value="<?= $edu['jenjang'] ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Instansi</label>
                                                            <input type="text" name="instansi" class="form-control" 
                                                                   value="<?= $edu['instansi'] ?>" required>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Tahun Mulai</label>
                                                                    <input type="number" name="tahun_mulai" class="form-control" 
                                                                           value="<?= $edu['tahun_mulai'] ?>" min="2000" max="2030" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Tahun Selesai</label>
                                                                    <input type="number" name="tahun_selesai" class="form-control" 
                                                                           value="<?= $edu['tahun_selesai'] ?>" min="2000" max="2030" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Keterangan</label>
                                                            <textarea name="keterangan" class="form-control" rows="3"><?= $edu['keterangan'] ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-custom">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data pendidikan.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pendidikan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="<?= base_url('admin/pendidikan/add') ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Jenjang</label>
                            <input type="text" name="jenjang" class="form-control" 
                                   placeholder="Contoh: S1 Teknik Informatika" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Instansi</label>
                            <input type="text" name="instansi" class="form-control" 
                                   placeholder="Nama sekolah/universitas" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tahun Mulai</label>
                                    <input type="number" name="tahun_mulai" class="form-control" 
                                           min="2000" max="2030" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tahun Selesai</label>
                                    <input type="number" name="tahun_selesai" class="form-control" 
                                           min="2000" max="2030" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3" 
                                      placeholder="Deskripsi tambahan"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-custom">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>