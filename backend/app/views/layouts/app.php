<?php /** app/views/layouts/app.php */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? APP_NAME) ?> · <?= e(APP_NAME) ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= url('/assets/css/home.css') ?>" rel="stylesheet">
<link href="<?= url('/assets/css/dhsaca-theme.css') ?>" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<?php require ROOT_PATH . '/app/views/partials/navbar.php'; ?>

<main class="flex-grow-1">
  <?php if ($m = flash('success')): ?>
    <div class="container pt-3">
      <div class="alert alert-success alert-dismissible fade show">
        <?= e($m) ?>
        <button class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    </div>
  <?php endif; ?>

  <?php if ($m = flash('error')): ?>
    <div class="container pt-3">
      <div class="alert alert-danger alert-dismissible fade show">
        <?= e($m) ?>
        <button class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    </div>
  <?php endif; ?>

  <?= $content ?>
</main>
<?php require ROOT_PATH . '/app/views/partials/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= url('/assets/js/home.js') ?>"></script>
<script src="<?= url('/assets/js/dhsaca-motion.js') ?>" defer></script>
</body>
</html>