<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1>User massage</h1>

<h6 class="mt-2 mb-5"><?= 'Total contact yang masuk, ', $total_data; ?></h6>

<?php foreach ($saranData['model'] as $index => $saran) : ?>
    <div class="card mt-4">
        <div class="card-header">
            <input name="checkbox" class="form-check-input me-1" type="checkbox" value="" aria-label="...">
            <label class="text-muted" for="checkbox">has been responded</label>
        </div>
        <div class="card-body m-4">
            <div class="card-title mb-3">
                <h6 class="user-email"><?= $saran->email ?></h6>
            </div>
            <p class="card-text"><?= $saran->pesan ?></p>
        </div>
    </div>
<?php endforeach ?>

<div class="mt-3" style="float: right;">
    <?= $saranData['pager']->links('default', 'default_full') ?>
</div>
<br>
<?= $this->endSection() ?>


<?= $this->section('style') ?>

.card {
border: 1px solid black;
}

.user-email {
text-decoration: underline;
text-decoration-style: 1px solid black;
}

<?= $this->endSection() ?>