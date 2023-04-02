<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <h1 class="text-center">
                HELLO ADMIN (DEVELOPMENT NEEDS)
            </h1>
            <a href="<?= site_url('barang/create') ?>" class="my-5 text-center">
                Tambah barang
            </a>
            <br>
            <a href="<?= site_url('barang/index') ?>" class="my-5 text-center">
                Daftar barang
            </a>
            <br>
            <a href="<?= site_url('barang/update') ?>" class="my-5 text-center">
                Edit barang
            </a>
            <br>
            <a href="<?= site_url('user/index') ?>" class="my-5 text-center">
                List User
            </a>
            <br>
            <a href="<?= site_url('saran/box') ?>" class="my-5 text-center">
                Contact Box
            </a>
            <br>
            <a href="<?= site_url('admin/index') ?>" class="my-5 text-center">
                Admin
            </a>
            <br>
            <a href="<?= site_url('admin/index') ?>" class="my-5 text-center">
                Transaction List
            </a>
        </div>
        <div class="col-md-3"></div>
    </div>
</div>

<?= $this->endSection() ?>