<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Kolom Kiri: Kartu Foto Profil -->
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile text-center">
                <img class="profile-user-img img-fluid rounded-circle mb-3 shadow"
                     src="<?= base_url('assets/img/user2-160x160.jpg') ?>"
                     alt="Foto Profil Mahasiswa"
                     style="width: 110px; height: 110px; object-fit: cover;">
                <h4 class="profile-username mb-1"><?= esc($mahasiswa['nama']) ?></h4>
                <p class="text-muted mb-2"><?= esc($mahasiswa['prodi']) ?> (<?= esc($mahasiswa['kelas']) ?>)</p>
                <span class="badge text-bg-success mb-3"><?= esc($mahasiswa['semester']) ?> - Aktif</span>

                <ul class="list-group list-group-unbordered text-start mb-3">
                    <li class="list-group-item d-flex justify-content-between">
                        <b>NIM</b> <span><?= esc($mahasiswa['nim']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <b>Institusi</b> <span><?= esc($mahasiswa['kampus']) ?></span>
                    </li>
                </ul>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-primary w-100">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Detail Biodata Dinamis -->
    <div class="col-md-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-person-lines-fill me-2"></i>Biodata Lengkap Mahasiswa</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 30%;">Nama Lengkap</th>
                        <td>: <?= esc($mahasiswa['nama']) ?></td>
                    </tr>
                    <tr>
                        <th>Nomor Induk Mahasiswa</th>
                        <td>: <?= esc($mahasiswa['nim']) ?></td>
                    </tr>
                    <tr>
                        <th>Program Studi / Kelas</th>
                        <td>: <?= esc($mahasiswa['prodi']) ?> — Kelas <?= esc($mahasiswa['kelas']) ?></td>
                    </tr>
                    <tr>
                        <th>Perguruan Tinggi</th>
                        <td>: <?= esc($mahasiswa['kampus']) ?></td>
                    </tr>
                    <tr>
                        <th>Email Akademik</th>
                        <td>: <?= esc($mahasiswa['email']) ?></td>
                    </tr>
                    <tr>
                        <th>Domisili</th>
                        <td>: <?= esc($mahasiswa['domisili']) ?></td>
                    </tr>
                    <tr>
                        <th>Keahlian Teknis</th>
                        <td>:
                            <?php foreach ($mahasiswa['keahlian'] as $skill) : ?>
                                <span class="badge text-bg-secondary me-1"><?= esc($skill) ?></span>
                            <?php endforeach; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>