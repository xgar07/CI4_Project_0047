<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- Baris Info Box Statistik -->
<div class="row">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm">
                <i class="bi bi-journal-bookmark-fill"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Total SKS Aktif</span>
                <span class="info-box-number"><?= esc($statistik['total_sks']) ?> SKS</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-success shadow-sm">
                <i class="bi bi-award-fill"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">IPK Sementara</span>
                <span class="info-box-number"><?= esc($statistik['ipk_sementara']) ?></span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm">
                <i class="bi bi-book-half"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Mata Kuliah</span>
                <span class="info-box-number"><?= esc($statistik['mata_kuliah']) ?> Matkul</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-danger shadow-sm">
                <i class="bi bi-check2-circle"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Progres Praktikum</span>
                <span class="info-box-number"><?= esc($statistik['tugas_selesai']) ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Card Selamat Datang & Jadwal -->
<div class="row mt-2">
    <div class="col-lg-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-megaphone me-2"></i>Informasi Akademik & Praktikum</h5>
            </div>
            <div class="card-body">
                <p>Selamat datang di Sistem Informasi Akademik berbasis <strong>CodeIgniter 4</strong> dan <strong>AdminLTE v4</strong>.</p>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Agenda</th>
                                <th>Batas Waktu</th>
                                <th>Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pengumuman as $i => $item) : ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= esc($item['judul']) ?></td>
                                    <td><?= esc($item['tanggal']) ?></td>
                                    <td><span class="badge text-bg-primary"><?= esc($item['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>