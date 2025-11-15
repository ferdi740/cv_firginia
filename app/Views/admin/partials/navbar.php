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