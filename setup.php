<?php

declare(strict_types=1);

require __DIR__ . '/includes/helpers.php';
require __DIR__ . '/includes/database.php';

$pageTitle = 'Setup status';
$active = '';

$checks = [];

try {
    $pdo = getPDO();
    $checks[] = ['ok' => true, 'label' => 'MySQL connection', 'detail' => 'Connected successfully.'];
    $destCount = (int) $pdo->query('SELECT COUNT(*) FROM destinations')->fetchColumn();
    $checks[] = [
        'ok' => $destCount > 0,
        'label' => 'Destinations seeded',
        'detail' => $destCount > 0 ? "$destCount rows in destinations." : 'Import database/schema.sql to seed data.',
    ];
    $msgCount = (int) $pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();
    $checks[] = [
        'ok' => true,
        'label' => 'Contact messages table',
        'detail' => "$msgCount message(s) on the support board.",
    ];
} catch (Throwable $e) {
    $checks[] = [
        'ok' => false,
        'label' => 'MySQL connection',
        'detail' => 'Failed — create database tour_travel and import database/schema.sql. Edit includes/config.php if needed.',
    ];
}

$allOk = array_reduce($checks, static fn(bool $c, array $row): bool => $c && $row['ok'], true);

require __DIR__ . '/includes/header.php';
?>

<section class="container section tight-top">
  <div class="section-head">
    <h1>Setup status</h1>
    <p class="muted">Use this page once after installing MySQL to confirm the site is ready.</p>
  </div>

  <ul class="checklist" style="list-style: none; padding: 0;">
    <?php foreach ($checks as $check): ?>
      <li style="margin-bottom: 0.75rem; padding: 0.85rem 1rem; border-radius: 12px; border: 1px solid var(--line); background: var(--surface);">
        <strong><?= $check['ok'] ? 'OK' : 'Action needed' ?>:</strong> <?= h($check['label']) ?>
        <span class="muted" style="display: block; margin-top: 0.25rem;"><?= h($check['detail']) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>

  <?php if ($allOk): ?>
    <div class="notice notice-success" role="status" style="margin-top: 1.25rem;">
      <strong>All set.</strong> Visit the <a href="index.php">home page</a> or <a href="destinations.php">destinations</a>.
    </div>
  <?php else: ?>
    <div class="notice notice-warn" role="alert" style="margin-top: 1.25rem;">
      <strong>Setup incomplete.</strong> See <code>SETUP.txt</code> in the project folder.
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
