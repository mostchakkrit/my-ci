<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php foreach ($articles as $article): ?>
  <h2><?= esc($article['title']) ?></h2>
  <p><?= esc($article['body']) ?></p>
<?php endforeach; ?>
<?= $this->endSection() ?>

