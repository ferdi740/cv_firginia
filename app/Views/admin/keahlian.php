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
                        <h4><i class="fas fa-tools me-2"></i> Kelola Keahlian</h4>
                        <button type="button" class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
                            <i class="fas fa-plus me-2"></i> Tambah Keahlian
                        </button>
                    </div>

                    <div class="form-card">
                        <?php if (!empty($keahlian)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama Keahlian</th>
                                        <th>Tingkat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($keahlian as $item): ?>
                                    <tr>
                                        <td><?= $item['nama_keahlian'] ?></td>
                                        <td><span class="badge bg-primary"><?= $item['tingkat'] ?></span></td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary me-1" 
                                                    data-bs-toggle="modal" data-bs-target="#editModal<?= $item['id'] ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="<?= base_url('admin/keahlian/delete/' . $item['id']) ?>" 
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
                                                    <h5 class="modal-title">Edit Keahlian</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" action="<?= base_url('admin/keahlian/update/' . $item['id']) ?>">
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama Keahlian</label>
                                                            <input type="text" name="nama_keahlian" class="form-control" 
                                                                   value="<?= $item['nama_keahlian'] ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Tingkat</label>
                                                            <select name="tingkat" class="form-select" required>
                                                                <option value="Pemula" <?= $item['tingkat'] == 'Pemula' ? 'selected' : '' ?>>Pemula</option>
                                                                <option value="Menengah" <?= $item['tingkat'] == 'Menengah' ? 'selected' : '' ?>>Menengah</option>
                                                                <option value="Mahir" <?= $item['tingkat'] == 'Mahir' ? 'selected' : '' ?>>Mahir</option>
                                                                <option value="Expert" <?= $item['tingkat'] == 'Expert' ? 'selected' : '' ?>>Expert</option>
                                                            </select>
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
                            <i class="fas fa-tools fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data keahlian.</p>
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
                    <h5 class="modal-title">Tambah Keahlian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="<?= base_url('admin/keahlian/add') ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Keahlian</label>
                            <input type="text" name="nama_keahlian" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tingkat</label>
                            <select name="tingkat" class="form-select" required>
                                <option value="Pemula">Pemula</option>
                                <option value="Menengah" selected>Menengah</option>
                                <option value="Mahir">Mahir</option>
                                <option value="Expert">Expert</option>
                            </select>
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