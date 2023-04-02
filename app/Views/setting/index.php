<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container">
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <h1>Setting</h1>
            <a href="<?= site_url('auth/logout') ?>">
                <div class="card">
                    <div class="card-body">
                        <div class="card-text my-3">
                            <h4>LOG OUT</h4>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2"></div>
    </div>
</div>

<?= $this->endSection() ?>