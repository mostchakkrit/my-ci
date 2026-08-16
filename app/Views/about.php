<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>This is the About page</h1>
<p>สวัสดี <?= $name ?? 'guest' ?></p>
<p>เขียนด้วย CodeIgniter 4</p>
<?= $this->endSection() ?>