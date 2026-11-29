<?php /** app/views/pages/404.php */ ?>
<div class="container py-5" style="max-width:780px;">

  <div class="text-center mb-4">
    <h1 class="display-3 fw-bold text-secondary mb-2">404</h1>
    <p class="text-muted"><?= e($message ?? 'Page not found.') ?></p>
  </div>

  <?php if (APP_DEBUG): ?>
    <?php
      $uri    = $GLOBALS['current_uri'] ?? '(not set)';
      $method = $_SERVER['REQUEST_METHOD'] ?? '?';
      $routes = require ROOT_PATH . '/config/routes.php';
      $lookupA = "$method $uri";
      $lookupB = $uri;
      $matched = $routes[$lookupA] ?? $routes[$lookupB] ?? null;
    ?>

    <div class="alert alert-warning">
      <h6 class="fw-bold mb-2">🔎 Debug Info</h6>
      <table class="table table-sm mb-0">
        <tr><td width="200"><strong>Request method</strong></td><td><code><?= e($method) ?></code></td></tr>
        <tr><td><strong>Requested URI</strong></td><td><code><?= e($uri) ?></code></td></tr>
        <tr><td><strong>Looked up key A</strong></td><td><code><?= e($lookupA) ?></code> <?= isset($routes[$lookupA]) ? '✅' : '❌' ?></td></tr>
        <tr><td><strong>Looked up key B</strong></td><td><code><?= e($lookupB) ?></code> <?= isset($routes[$lookupB]) ? '✅' : '❌' ?></td></tr>
        <tr><td><strong>Match</strong></td>
            <td><?= $matched ? '✅ FOUND: <code>' . e($matched['file']) . '</code>' : '❌ NO ROUTE MATCHED' ?></td></tr>
      </table>
    </div>

    <?php if ($matched): ?>
      <?php $handler = ROOT_PATH . '/app/' . $matched['file']; ?>
      <div class="alert <?= file_exists($handler) ? 'alert-success' : 'alert-danger' ?>">
        <strong>Handler file:</strong> <code>app/<?= e($matched['file']) ?></code><br>
        <strong>Exists:</strong> <?= file_exists($handler) ? '✅ YES' : '❌ NO — this is the problem!' ?>
        <br><small class="text-muted"><?= e($handler) ?></small>
      </div>
    <?php endif; ?>

    <div class="alert alert-info">
      <h6 class="fw-bold mb-2">Routes registered (<?= count($routes) ?> total)</h6>
      <ul class="mb-0 small">
        <?php foreach (array_keys($routes) as $k): ?>
          <li><code><?= e($k) ?></code>
            <?php if (str_contains($k, 'login') || str_contains($k, 'register')): ?>
              <span class="badge bg-primary ms-1">relevant</span>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="text-center mt-4">
    <a href="<?= url('/') ?>" class="btn btn-success">Back home</a>
  </div>
</div>