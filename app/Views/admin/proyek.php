<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - CV Firginia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style><?= file_get_contents(APPPATH . 'Views/admin/css/admin.css') ?></style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?= view('admin/partials/sidebar') ?>

            <div class="col-md-9 col-lg-10 main-content p-0">
                <?= view('admin/partials/navbar', ['title' => $title]) ?>

                <div class="container-fluid p-4">
                    <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4><i class="fas fa-project-diagram me-2"></i> Kelola Proyek</h4>
                        <button type="button" class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
                            <i class="fas fa-plus me-2"></i> Tambah Proyek
                        </button>
                    </div>

                    <div class="form-card">
                        <?php if (!empty($proyek)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama Proyek</th>
                                        <th>Tahun</th>
                                        <th>Teknologi</th>
                                        <th>Link</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($proyek as $item): ?>
                                    <tr>
                                        <td><?= $item['nama'] ?></td>
                                        <td><?= $item['tahun'] ?></td>
                                        <td><?= $item['teknologi'] ?></td>
                                        <td><a href="<?= $item['link'] ?>" target="_blank"><?= $item['link'] ?></a></td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary me-1" 
                                                    data-bs-toggle="modal" data-bs-target="#editModal<?= $item['id'] ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="<?= base_url('admin/proyek/delete/' . $item['id']) ?>" 
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Yakin ingin menghapus?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="editModal<?= $item['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Proyek</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" action="<?= base_url('admin/proyek/update/' . $item['id']) ?>">
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama Proyek</label>
                                                            <input type="text" name="nama" class="form-control" 
                                                                   value="<?= $item['nama'] ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Tahun</label>
                                                            <input type="text" name="tahun" class="form-control" 
                                                                   value="<?= $item['tahun'] ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Teknologi</label>
                                                            <input type="text" name="teknologi" class="form-control" 
                                                                   value="<?= $item['teknologi'] ?>">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Link (Opsional)</label>
                                                            <input type="text" name="link" class="form-control" 
                                                                   value="<?= $item['link'] ?>">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Deskripsi</label>
                                                            <textarea name="deskripsi" class="form-control" rows="3"><?= $item['deskripsi'] ?></textarea>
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
                            <i class="fas fa-project-diagram fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data proyek.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Proyek</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="<?= base_url('admin/proyek/add') ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Proyek</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tahun</label>
                            <input type="text" name="tahun" class="form-control" placeholder="Contoh: 2024" required>
                        </div>
                         <div class="mb-3">
                            <label class="form-label">Teknologi</label>
                            <input type="text" name="teknologi" class="form-control" placeholder="Contoh: CodeIgniter, Bootstrap">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Link (Opsional)</label>
                            <input type="text" name="link" class="form-control" placeholder="https://">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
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