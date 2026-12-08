<!-- Menu Navigasi Samping (Sidebar) -->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <!-- Brand Logo -->
            <div class="sidebar-brand">
                <a href="<?= base_url('dashboard') ?>" class="brand-link">
                    <img src="<?= base_url('assets/img/AdminLTELogo.png') ?>" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" />
                    <span class="brand-text fw-light">CI4 AdminLTE</span>
                </a>
            </div>

            <!-- Menu Sidebar -->
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                        <li class="nav-header">MENU UTAMA</li>
                        <li class="nav-item">
                            <a href="<?= base_url('dashboard') ?>" class="nav-link <?= ($active_menu ?? '') === 'dashboard' ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('profil') ?>" class="nav-link <?= ($active_menu ?? '') === 'profil' ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-person-badge"></i>
                                <p>Profil Mahasiswa</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>