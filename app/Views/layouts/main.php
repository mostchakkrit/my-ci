<!DOCTYPE html>
<html lang="th">

<head>
  <meta charset="UTF-8">
  <title><?= $title ?? 'My Website' ?></title>
</head>

<body>
  <header>
    <h2>Navbar</h2>
  </header>

  <?= $this->renderSection('content') ?>

  <footer>
    <p>© 2026 My Website</p>
  </footer>
</body>

</html>