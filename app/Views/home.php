<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<!-- HelloUser -->
<div class="container">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <p class="text-fluid">
            <h5 class="text-center">Hello, <?= session()->get('username'); ?></h5>
            </p>
        </div>
        <div class="col-md-3"></div>
    </div>
</div>

<!-- jumbotron/slider -->
<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2500" data-bs-pause="false">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="<?= base_url("visualAsset/banner/1.png"); ?>" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
            <img src="<?= base_url("visualAsset/banner/2.png"); ?>" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
            <img src="<?= base_url("visualAsset/banner/3.png"); ?>" class="d-block w-100" alt="...">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<!-- sale -->
<div class="container-fluid mt-5">
    <!-- Sale heading -->
    <div class="row">
        <div class="col-md-12">
            <p>
            <h2>Sale</h2>
            </p>
            <hr>
        </div>
    </div>
    <!-- sale Product card -->
    <div class="row row-cols-2">
        <div class="col-md-3 mt-4">
            <a href="#">
                <div class="card" style="border-color: gray;">
                    <div class="card-body">
                        <div class="card-img">
                            <img src="<?= base_url('visualAsset/Product/1.png'); ?>" class="w-100" alt="">
                        </div>
                        <div class="card-text">
                            <p>
                            <h3>
                                <strong>BLUE SHIRT</strong>
                                <small style="color: red;"> DISC-25%</small>
                            </h3>
                            <small>Shirt</small>
                            <h5>
                                <p style="text-decoration: line-through;">IDR 170.000</p>
                                <p style="color: red;">IDR 127.500</p>
                            </h5>
                            </p>
                        </div>
                    </div>
                </div>
            </a>
        </div>


        <div class="col-md-3 mt-4">
            <a href="#">
                <div class="card" style="border-color: gray;">
                    <div class="card-body">
                        <div class="card-img">
                            <img src="<?= base_url('visualAsset/Product/2.png'); ?>" class="w-100" alt="">
                        </div>
                        <div class="card-text">
                            <p>
                            <h3>
                                <strong>GREEN JACKET</strong>
                                <small style="color: red;"> DISC-10%</small>
                            </h3>
                            <small>Shirt</small>
                            <h5>
                                <p style="text-decoration: line-through;">IDR 250.000</p>
                                <p style="color: red;">IDR 225.000</p>
                            </h5>
                            </p>
                        </div>
                    </div>
                </div>
            </a>
        </div>


        <div class="col-md-3 mt-4">
            <a href="#">
                <div class="card" style="border-color: gray;">
                    <div class="card-body">
                        <div class="card-img">
                            <img src="<?= base_url('visualAsset/Product/1.png'); ?>" class="w-100" alt="">
                        </div>
                        <div class="card-text">
                            <p>
                            <h3>
                                <strong>BLUE SHIRT</strong>
                                <small style="color: red;"> DISC-25%</small>
                            </h3>
                            <small>Shirt</small>
                            <h5>
                                <p style="text-decoration: line-through;">IDR 170.000</p>
                                <p style="color: red;">IDR 127.500</p>
                            </h5>
                            </p>
                        </div>
                    </div>
                </div>
            </a>
        </div>


        <div class="col-md-3 mt-4">
            <a href="#">
                <div class="card" style="border-color: gray;">
                    <div class="card-body">
                        <div class="card-img">
                            <img src="<?= base_url('visualAsset/Product/3.png'); ?>" class="w-100" alt="">
                        </div>
                        <div class="card-text">
                            <p>
                            <h3>
                                <strong>GREEN HOODIE</strong>
                                <small style="color: red;"> DISC-15%</small>
                            </h3>
                            <small>Shirt</small>
                            <h5>
                                <p style="text-decoration: line-through;">IDR 200.000</p>
                                <p style="color: red;">IDR 170.000</p>
                            </h5>
                            </p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="row" style="margin-top: 65px;">
        <div class="col-md-5"></div>
        <div class="col-md-2">
            <a href="#" style="color: inherit; text-decoration: none;">
                <p style="border: 1px solid gray; border-radius: 5px; padding: 10px; text-align: center;">
                    Show more
                </p>
            </a>
        </div>
        <div class="col-md-5"></div>
    </div>
</div>

<!-- PromotionBanner -->
<div class="container-fluid mt-5">
    <!-- Banner heading -->
    <div class="row">
        <div class="col-md-12">
            <p>
            <h2>Running Event</h2>
            </p>
            <hr>
        </div>
    </div>
    <!-- poster -->
    <div class="row">
        <div class="col-md-6 mt-4">
            <a href="#">
                <img src="<?= base_url('visualAsset/banner2/1.png') ?>" class="w-100" alt="...">
            </a>
        </div>
        <div class="col-md-6 mt-4">
            <a href="#">
                <img src="<?= base_url('visualAsset/banner2/2.png') ?>" class="w-100" alt="...">
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mt-4">
            <a href="#">
                <img src="<?= base_url('visualAsset/banner2/3.png') ?>" class="w-100" alt="...">
            </a>
        </div>
        <div class="col-md-6 mt-4">
            <a href="#">
                <img src="<?= base_url('visualAsset/banner2/4.png') ?>" class="w-100" alt="...">
            </a>
        </div>
    </div>
</div>

<!-- barang -->
<div class="container-fluid mt-5">
    <!-- Sale heading -->
    <div class="row">
        <div class="col-md-12">
            <p>
            <h2>Shop</h2>
            </p>
            <hr>
        </div>
    </div>
    <!-- shop Product card -->
    <div class="row row-cols-2">
        <?php foreach ($barangData['model'] as $m) : ?>
            <div class="col-md-3">
                <a href="<?= site_url('etalase/view/' . $m->id) ?>">
                    <div class="card" style="border-color: gray;">
                        <div class="card-body ">
                            <div class="card-img">
                                <img src="<?= base_url('uploads/' . $m->gambar) ?>" class="w-100" alt="">
                            </div>
                            <div class="card-text">
                                <p>
                                <h3>
                                    <strong><?= $m->nama ?></strong>
                                </h3>
                                <small>Shirt</small>
                                <h5>
                                    <p><?= "IDR " . number_format($m->harga) ?></p>
                                </h5>
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row" style="margin-top: 65px;">
        <div class="col-md-5"></div>
        <div class="col-md-2">
            <a href="#" style="color: inherit; text-decoration: none;">
                <p style="border: 1px solid gray; border-radius: 5px; padding: 10px; text-align: center;">
                    Show more
                </p>
            </a>
        </div>
        <div class="col-md-5"></div>
    </div>
</div>

<?= $this->endSection() ?>