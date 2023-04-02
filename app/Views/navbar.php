<?php
$session = session();
?>

<!-- TopOfNavbar -->
<nav class="m-2" style="font-size: 13px;">
    <div class="container">
        <a href="<?= site_url('coba/index') ?>">
            HalSem
        </a>
        <?php if ($session->get('isLoggedIn')) : ?>
            <a class="mx-2 align-self-center" style="color: inherit; text-decoration: none;" href="<?= site_url('about/index') ?>">About us</a>
            <a class="mx-2 align-self-center" style="color: inherit; text-decoration: none;" href="<?= site_url('home/index') ?>">Mulai belanja</a>
            <a class="mx-2 align-self-center" style="color: inherit; text-decoration: none;" href="<?= site_url('home/index') ?>">Transaksi</a>
            <a class="mx-2 align-self-center" style="color: inherit; text-decoration: none;" href="<?= site_url('setting/index') ?>"><span><img width="32px" src="<?= base_url('visualAsset/icon/settings.png'); ?>" alt=""></span></a>
            <a class="mx-2 align-self-center" style="color: inherit; text-decoration: none;" href="<?= site_url('cart/index') ?>"><span><img width="32px" src="<?= base_url('visualAsset/icon/shopping-cart.png'); ?>" alt=""></span></a>
        <?php endif ?>
        <?php if (!$session->get('isLoggedIn')) : ?>
            <a class="btn" href="<?= site_url('about/index') ?>" style="color: black;">
                About
            </a>
            <a class="btn" href="<?= site_url('auth/register') ?>" style="color: black;">
                Register
            </a>
            <a class="btn" href="<?= site_url('auth/login') ?>" style="color: black;">
                Login
            </a>
        <?php endif ?>
    </div>
</nav>

<!-- navbar -->
<nav class="navbar sticky-top navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid p-3">
        <a class="navbar-brand" href="<?= site_url('home/index') ?>">
            <img src="<?= base_url("visualAsset/logoNavbar.png") ?>" alt="" width="100px" height="24">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="<?= site_url('home/index') ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Shop</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Category
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                        <li><a class="dropdown-item" href="#">B&W</a></li>
                        <li><a class="dropdown-item" href="#">Jacket</a></li>
                        <li><a class="dropdown-item" href="#">Shirt</a></li>
                        <li><a class="dropdown-item" href="#">Crewneck</a></li>
                        <li><a class="dropdown-item" href="#">Hoodie</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('saran/index') ?>">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">How to buy</a>
                </li>
            </ul>
        </div>
        <form class="d-flex mt-2 mx-auto">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-dark" type="submit">Search</button>
        </form>
    </div>
</nav>