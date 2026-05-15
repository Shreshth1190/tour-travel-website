<?php

declare(strict_types=1);

require __DIR__ . '/includes/helpers.php';
require __DIR__ . '/includes/destinations.php';

$pageTitle = 'Destinations';
$active = 'destinations';

$category = $_GET['category'] ?? 'all';
if (!in_array($category, DESTINATION_CATEGORIES, true)) {
    $category = 'all';
}

$result = fetchDestinations('all');
$rows = $result['rows'];
$dbError = $result['error'];
$demoMode = $result['demo'];

require __DIR__ . '/includes/header.php';
?>

<section class="container section tight-top">
  <div class="section-head">
    <h1>Destinations</h1>
    <p class="muted">Filter by vibe — URLs stay shareable (for example <code>?category=beach</code>). With JavaScript enabled, filters also update instantly.</p>
  </div>

  <?php if ($dbError): ?>
    <div class="notice notice-warn" role="alert"><strong>Demo mode.</strong> <?= h($dbError) ?></div>
  <?php endif; ?>

  <div class="filters" role="tablist" aria-label="Filter by category" data-filter-bar>
    <?php
    $filters = [
        'all' => 'All',
        'beach' => 'Beach',
        'mountain' => 'Mountain',
        'city' => 'City',
        'adventure' => 'Adventure',
    ];
    foreach ($filters as $key => $label):
        $isActive = $category === $key;
        $href = $key === 'all' ? 'destinations.php' : 'destinations.php?category=' . urlencode($key);
        ?>
      <a class="filter-chip <?= $isActive ? 'is-active' : '' ?>" role="tab" aria-selected="<?= $isActive ? 'true' : 'false' ?>" href="<?= h($href) ?>" data-filter="<?= h($key) ?>"><?= h($label) ?></a>
    <?php endforeach; ?>
  </div>

  <div class="card-grid" id="destinationGrid">
    <?php if (!$rows): ?>
      <p class="muted" id="emptyState">No destinations available.</p>
    <?php else: ?>
      <p class="muted" id="emptyState" hidden>No destinations match this filter.</p>
    <?php endif; ?>
    <?php foreach ($rows as $row):
        $hidden = $category !== 'all' && ($row['category'] ?? '') !== $category;
        ?>
      <article class="card destination-card" id="<?= h($row['slug']) ?>" data-category="<?= h($row['category']) ?>"<?= $hidden ? ' hidden' : '' ?>>
        <div class="card-image" style="--img: url('<?= h($row['image_url']) ?>')"></div>
        <div class="card-body">
          <p class="pill"><?= h(ucfirst((string) $row['category'])) ?> · <?= h($row['region']) ?></p>
          <h2><?= h($row['name']) ?></h2>
          <p class="muted"><?= h($row['tagline']) ?></p>
          <p><?= h($row['description']) ?></p>
          <p class="price">From $<?= h(number_format((float) $row['price_from'], 2)) ?> · <?= (int) $row['duration_days'] ?> days</p>
          <?php if ($demoMode): ?>
            <span class="btn btn-ghost btn-small" aria-disabled="true">Booking requires database</span>
          <?php else: ?>
            <a class="btn btn-primary btn-small" href="book.php?destination=<?= (int) $row['id'] ?>">Book this trip</a>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
