<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$email = [
    'name' => 'email',
    'id' => 'email',
    'value' => null,
    'class' => 'form-control',
    'placeholder' => 'name@example',
    'type' => 'email',
    'style' => '
	background-color: #f5f5f5;
	border: none;
	margin: 20px;
	margin-left: 0;
	padding: 10px 20px;
	border-radius: 50px;
	box-shadow:  7px 7px 14px #f5bcbc,
				-4px -4px 14px #ffdede;',
    'reruired'
];

$username = [
    'name' => 'username',
    'id' => 'username',
    'value' => null,
    'class' => 'form-control',
    'placeholder' => 'Type here...',
    'style' => '
	background-color: #f5f5f5;
	border: none;
	margin: 20px;
	margin-left: 0;
	padding: 10px 20px;
	border-radius: 50px;
	box-shadow:  7px 7px 14px #f5bcbc,
				-4px -4px 14px #ffdede;',
    'reruired'
];

$password = [
    'name' => 'password',
    'id' => 'password',
    'class' => 'form-control',
    'placeholder' => 'minimum 8 characters',
    'style' => '
	background-color: #f5f5f5;
	border: none;
	margin: 20px;
	margin-left: 0;
	padding: 10px 20px;
	border-radius: 50px;
	box-shadow:  7px 7px 14px #f5bcbc,
				-4px -4px 14px #ffdede;',
    'reruired'
];

$repeatPassword = [
    'name' => 'repeatPassword',
    'id' => 'repeatPassword',
    'class' => 'form-control',
    'placeholder' => 'Repeat your password',
    'style' => '
	background-color: #f5f5f5;
	border: none;
	margin: 20px;
	margin-left: 0;
	padding: 10px 20px;
	border-radius: 50px;
	box-shadow:  7px 7px 14px #f5bcbc,
				-4px -4px 14px #ffdede;',
    'required'
];

$session = session();
$errors = $session->getFlashdata('errors');
?>

<div class="container-fluid" style="margin-top: 50px;">
    <div class="row">
        <!-- emptyDiv -->
        <div class="col-md-4"></div>

        <div class="col-md-4">
            <h3 class="mb-5 text-center">Register Form</h3>
            <?php if ($errors != null) : ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2" viewBox="0 0 16 16" role="img" aria-label="Warning:">
                        <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                    </svg>
                    <div>
                        <p class="mb-0">
                            <?php
                            foreach ($errors as $err) {
                                echo $err . '<br>';
                            }
                            ?>
                        </p>
                    </div>
                </div>
            <?php endif ?>
            <?= form_open('Auth/register') ?>
            <div class="form-group">
                <?= form_label("Email", "email") ?>
                <?= form_input($email) ?>
            </div>
            <div class="form-group mt-4">
                <?= form_label("Username", "username") ?>
                <?= form_input($username) ?>
            </div>
            <div class="form-group mt-4">
                <?= form_label("Password", "password") ?>
                <?= form_password($password) ?>
            </div>
            <div class="form-group mt-4">
                <?= form_label("Repeat Password", "repeatPassword") ?>
                <?= form_password($repeatPassword) ?>
            </div>
            <div class="my-5" style="float: right;">
                <?= form_submit('submit', 'Submit', ['class' => 'btn', 'id' => 'button_loc']) ?>
            </div>
            <?= form_close() ?>
        </div>

        <!-- emptyDiv -->
        <div class="col-md-4"></div>
    </div>
</div>

<?= $this->endSection() ?>