<div class="col-md-3 col-lg-2 sidebar p-0">
    <div class="p-4">
        <h4 class="text-center mb-4">
            <i class="fas fa-user-cog"></i> Admin Panel
        </h4>
        
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= current_url() == base_url('admin/dashboard') ? 'active' : '' ?>" 
                   href="<?= base_url('admin/dashboard') ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= current_url() == base_url('admin/biodata') ? 'active' : '' ?>" 
                   href="<?= base_url('admin/biodata') ?>">
                    <i class="fas fa-user"></i> Biodata
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= current_url() == base_url('admin/pendidikan') ? 'active' : '' ?>" 
                   href="<?= base_url('admin/pendidikan') ?>">
                    <i class="fas fa-graduation-cap"></i> Pendidikan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= current_url() == base_url('admin/pengalaman') ? 'active' : '' ?>" 
                   href="<?= base_url('admin/pengalaman') ?>">
                    <i class="fas fa-briefcase"></i> Pengalaman
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= current_url() == base_url('admin/keahlian') ? 'active' : '' ?>" 
                   href="<?= base_url('admin/keahlian') ?>">
                    <i class="fas fa-tools"></i> Keahlian
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= current_url() == base_url('admin/proyek') ? 'active' : '' ?>" 
                   href="<?= base_url('admin/proyek') ?>">
                    <i class="fas fa-project-diagram"></i> Proyek
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= current_url() == base_url('admin/settings') ? 'active' : '' ?>" 
                   href="<?= base_url('admin/settings') ?>">
                    <i class="fas fa-cog"></i> Pengaturan
                </a>
            </li>
            <li class="nav-item mt-4">
                <!-- 
                  ==================================
                  ✅ FIX DI SINI: Ganti 'admin/logout' jadi 'logout'
                  ==================================
                -->
                <a class="nav-link" href="<?= base_url('admin/logout') ?>">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</div>