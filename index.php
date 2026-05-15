<?php

declare(strict_types=1);

require __DIR__ . '/includes/helpers.php';
require __DIR__ . '/includes/destinations.php';

$pageTitle = 'Home';
$active = 'home';

$result = fetchDestinations('all');
$featured = array_slice($result['rows'], 0, 3);
$dbError = $result['error'];
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <p class="eyebrow">Personal project · Jan 2023 – May 2023</p>
      <h1>Go further, stress less — curated trips for real explorers.</h1>
      <p class="lead">
        Wanderlust Voyages is a fictional tour and travel agency. Browse destinations, submit booking requests,
        and chat with agents on a live support board — built with HTML, CSS, JavaScript, PHP, and MySQL.
      </p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="destinations.php">Browse destinations</a>
        <a class="btn btn-ghost" href="book.php">Book a package</a>
      </div>
    </div>
    <div class="hero-card" role="presentation">
      <div class="hero-stat">
        <span class="stat-label">Destinations</span>
        <span class="stat-value">6</span>
        <span class="stat-note">Beach, mountain, city &amp; adventure</span>
      </div>
      <div class="hero-stat">
        <span class="stat-label">Support feed</span>
        <span class="stat-value">Live</span>
        <span class="stat-note">Auto-refreshing message board</span>
      </div>
    </div>
  </div>
</section>

<?php if ($dbError): ?>
  <section class="container section">
    <div class="notice notice-warn" role="alert">
      <strong>Demo mode.</strong> <?= h($dbError) ?>
    </div>
  </section>
<?php endif; ?>

<section class="container section">
  <div class="section-head">
    <h2>Featured getaways</h2>
    <p class="muted">Hand-picked packages from our catalog — filter by category on the destinations page.</p>
  </div>
  <div class="card-grid">
    <?php if (!$featured): ?>
      <p class="muted">No destinations available.</p>
    <?php else: ?>
      <?php foreach ($featured as $row): ?>
        <article class="card destination-card">
          <div class="card-image" style="--img: url('<?= h($row['image_url']) ?>')"></div>
          <div class="card-body">
            <p class="pill"><?= h(ucfirst((string) $row['category'])) ?> · <?= h($row['region']) ?></p>
            <h3><?= h($row['name']) ?></h3>
            <p class="muted"><?= h($row['tagline']) ?></p>
            <p class="price">From $<?= h(number_format((float) $row['price_from'], 2)) ?> · <?= (int) $row['duration_days'] ?> days</p>
            <a class="text-link" href="destinations.php#<?= h($row['slug']) ?>">View details</a>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<section class="band">
  <div class="container band-grid">
    <div>
      <h2>What this project demonstrates</h2>
      <p class="muted">Designed and developed a responsive, user-friendly site for a fictional agency — browse destinations, book packages, and contact agents with real-time-style support.</p>
    </div>
    <ul class="checklist">
      <li>Destination filtering by category (server + client-side)</li>
      <li>Validated booking and contact forms with MySQL persistence</li>
      <li>Live support board via JSON API and polling</li>
    </ul>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
