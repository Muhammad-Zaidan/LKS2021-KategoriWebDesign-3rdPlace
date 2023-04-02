<?php

use Faker\Core\Number;
?>
<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<!-- main content -->
<div class="container-fluid">
    <!-- row Detail product -->
    <div class="row mt-4">
        <div class="col-md-4 mt-4">
            <div class="card text-center">
                <div class="card-body">
                    <img class="img-fluid" id="productPhoto" alt="image" src="<?= base_url('uploads/' . $barang->gambar) ?>" />
                </div>
            </div>
        </div>
        <div class="col-md-5 mt-4">
            <h4><?= $barang->nama ?></h4>
            <h1 style="font-weight: 800;">Rp<?= number_format($barang->harga) ?></h1>
            <small>Stok : <?= $barang->stok ?></small>
            <button class="accordion mt-5">Description</button>
            <div class="panel">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Officiis labore id fuga exercitationem eius nostrum aliquid debitis, eaque maxime sint animi consectetur. Inventore officiis neque aspernatur voluptatum incidunt fugit ullam, veniam dolor eius consequatur adipisci autem vero est necessitatibus dolorem quasi dolorum labore. Quam delectus possimus nemo, recusandae culpa similique!</p>
            </div>
            <button class="accordion mt-1">Additional info</button>
            <div class="panel">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Officiis labore id fuga exercitationem eius nostrum aliquid debitis, eaque maxime sint animi consectetur. Inventore officiis neque aspernatur voluptatum incidunt fugit ullam, veniam dolor eius consequatur adipisci autem vero est necessitatibus dolorem quasi dolorum labore. Quam delectus possimus nemo, recusandae culpa similique!</p>
            </div>
        </div>
        <div class="col-md-3 my-5">
            <div class="d-grid gap-3">
                <a class="btn" id="button_loc" href="<?= site_url('etalase/beli/' . $barang->id) ?>">Beli</a>
                <a class="btn" id="button_loc" href="<?= site_url('cart/add') ?>">Cart</a>
            </div>
        </div>
    </div>
    <!-- row Komentar -->
    <div class="row mb-3 mt-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Komentar</h4>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="<?= site_url('komentar/create/' . $barang->id) ?>" class="btn btn-link">Tinggalkan komentar</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <?php foreach ($komentar as $k) : ?>
                                <?php
                                $modelUser = new \App\Models\UserModel();
                                $namaUser = $modelUser->find($k->id_user)->username;
                                ?>
                                <strong><?= $namaUser ?></strong>
                                <br>
                                <?= $k->komentar ?>
                                <hr>
                            <?php endforeach ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('style') ?>

.femButton {
background-color: #F8F9FA;
border-radius: 50px;
box-shadow: 6px 6px 12px #e6e6e6,
-6px -6px 12px #ffffff;
}

#productPhoto {
width: 300px;
margin: auto;
}

/* Style the buttons that are used to open and close the accordion panel */
.accordion {
background-color: #F8F9FA;
color: #444;
cursor: pointer;
padding: 18px;
width: 100%;
text-align: left;
border: none;
outline: none;
transition: 0.4s;
}

/* Add a background color to the button if it is clicked on (add the .active class with JS), and when you move the mouse over it (hover) */
.active, .accordion:hover {
background-color: #f0f0f0;
}

/* Style the accordion panel. Note: hidden by default */
.panel {
padding: 18px 18px;
background-color: #F8F9FA;
display: none;
overflow: hidden;
}

panel {
padding: 0 18px;
background-color: #F8F9FA;
max-height: 0;
overflow: hidden;
transition: max-height 0.2s ease-out;
}

.accordion:after {
content: '\02795'; /* Unicode character for "plus" sign (+) */
font-size: 13px;
color: #fffff0;
float: right;
margin-left: 5px;
}

.active:after {
content: "\2796"; /* Unicode character for "minus" sign (-) */
}

<?= $this->endSection() ?>

<?= $this->section('script') ?>

var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) { acc[i].addEventListener("click", function() { /* Toggle between adding and removing the "active" class, to highlight the button that controls the panel */ this.classList.toggle("active"); /* Toggle between hiding and showing the active panel */ var panel=this.nextElementSibling; if (panel.style.display==="block" ) { panel.style.display="none" ; } else { panel.style.display="block" ; } }); } var acc=document.getElementsByClassName("accordion"); var i; for (i=0; i < acc.length; i++) { acc[i].addEventListener("click", function() { this.classList.toggle("active"); var panel=this.nextElementSibling; if (panel.style.maxHeight) { panel.style.maxHeight=null; } else { panel.style.maxHeight=panel.scrollHeight + "px" ; } }); }<?= $this->endSection() ?>