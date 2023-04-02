<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container">
  <div class="row">
    <div class="col-md-2"></div>
    <div class="col-md-8">
      <h1>User</h1>
      <h6><?= 'Total User yang telah registrasi, ', $total_user; ?></h6>
      <table class="table">
        <thead>
          <th>Id</th>
          <th>Username</th>
          <th>Nama Lengkap</th>
          <th>Email</th>
          <th>Created By</th>
          <th>Created Date</th>
        </thead>
        <tbody>
          <?php foreach ($data['users'] as $index => $user) : ?>
            <tr>
              <td><?= $user->id ?></td>
              <td><?= $user->username ?></td>
              <td><?= $user->nama_lengkap ?></td>
              <td><?= $user->email ?></td>
              <td><?= $user->created_by ?></td>
              <td><?= $user->created_date ?></td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
      <div style="float:right">
        <?= $data['pager']->links('default', 'default_full') ?>
      </div>
      <br>
    </div>
    <div class="col-md-2"></div>
  </div>
</div>

<?= $this->endSection() ?>