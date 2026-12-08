<!-- Navbar Atas (Topbar) -->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <!-- Tombol Toggle Sidebar (Penting untuk tampilan responsif HP) -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <a href="<?= base_url('dashboard') ?>" class="nav-link">Home</a>
                    </li>
                </ul>

                <!-- Profil User Kanan Atas -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown user-menu">
                        <a href="<?= base_url('profil') ?>" class="nav-link">
                            <img src="<?= base_url('assets/img/user2-160x160.jpg') ?>" class="user-image rounded-circle shadow" alt="User Image" />
                            <span class="d-none d-md-inline">Mahasiswa (0047)</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>