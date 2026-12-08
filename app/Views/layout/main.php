<?= $this->include('layout/header') ?>
<?= $this->include('layout/topbar') ?>
<?= $this->include('layout/sidebar') ?>


<main class="app-main">
 
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0"><?= esc($title ?? 'Halaman') ?></h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= esc($title ?? 'Halaman') ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

 
    
    <div class="app-content">
        <div class="container-fluid">
            <?= $this->renderSection('content') ?>
        </div>
    </div>
</main>

<?= $this->include('layout/footer') ?>