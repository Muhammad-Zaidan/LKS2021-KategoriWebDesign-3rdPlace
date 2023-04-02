<?php
$email = [
	'type'  => 'email',
	'name'  => 'email',
	'id'    => 'email',
	'value' => null,
	'class' => 'form-control'
];
$pesan = [
	'type'  => 'text',
	'name'  => 'pesan',
	'id'    => 'pesan',
	'value' => null,
	'class' => 'form-control',
	'style' => 'height: 120px'
];
$user = [
	'name'  => 'id_user',
	'id'    => 'id_user',
	'value' => session()->get('id'),
	'type'  => 'hidden'
];
$submit = [
	'name'  => 'submit',
	'id'    => 'button_loc',
	'type'  => 'submit',
	'value' => 'Kirim',
	'class' => 'btn mt-1',
	'style' => 'float: right;'
];
?>
<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid" style="height: 100%;">
	<div class="row">
		<div class="col-md-8">

			<!-- form massage -->
			<?= form_open('saran/create') ?>
			<?= form_input($user) ?>
			<div class="form-group mt-2">
				<?= form_label("E-mail", "email") ?>
				<?= form_input($email) ?>
			</div>
			<div class="form-group mt-2">
				<?= form_label("Massage", "pesan") ?>
				<?= form_textarea($pesan) ?>
			</div>
			<div class="d-grid gap-2 mt-2">
				<?= form_submit($submit) ?>
			</div>
			<br>
			<?= form_close() ?>
			<br>

			<!-- card -->
			<div class="card text-center mt-2">
				<div class="card-header">
					Other
				</div>
				<div class="card-body" style="background-color: #f5f5f5;">
					<!-- first link -->
					<a href="" class="btn mx-3 my-2" id="button_loc">
						<i class="fas fa-phone ml-3 mr-2"></i>
						<p class="text-center mx-4" style="margin: auto; font-size: 10px;"> Phone </p>
					</a>

					<!-- second link -->
					<a href="" class="btn mx-3 my-2" id="button_loc">
						<i class="fab fa-whatsapp ml-3 mr-2"></i>
						<p class="text-center mx-4" style="margin: auto; font-size: 10px;">Whatsapp</p>
					</a>

					<!-- third link -->
					<a href="" class="btn mx-3 my-2" id="button_loc">
						<i class="far fa-envelope ml-3 mr-2"></i>
						<p class="text-center mx-4" style="margin: auto; font-size: 10px;"> E-mail </p>
					</a>

					<!-- fourth link -->
					<a href="" class="btn mx-3 my-2" id="button_loc">
						<strong class="ml-3 mr-2">></strong>
						<p class="text-center mx-4" style="margin: auto; font-size: 10px;">More</p>
					</a>
				</div>
			</div>

			<!-- end of first column -->
		</div>

		<!-- map -->
		<div class="col-lg-4 mt-3">
			<a href="#" style="color: inherit; text-decoration: none;">
				<div class="card" style="border-radius: 25px;">
					<div class="p-2">
						<img src="<?= base_url('assets/map.jpg'); ?>" class="card-img-top p-2" alt="Map" style="border: 3px solid #ffdede; border-radius: 25px;">
					</div>
					<div class="card-body">
						<h5 class="card-title">Our location <small style="color: #a39e9e; font-size: 10px;">click for the detail.</small></h5>
						<p class="card-text">Purwakarta, Nagri Kaler, Kec. Purwakarta, Kabupaten Purwakarta, Jawa Barat 41118.
							<br>
							<small class="text-muted" style="font-size: 10px;"> Indonesia</small>
						</p>
					</div>
				</div>
			</a>
		</div>
	</div>
	<!-- end of first row code -->

</div>
<!-- end of container code -->
<br>

<?= $this->endSection() ?>