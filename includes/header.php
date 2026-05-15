<?php
$pageTitle = $pageTitle ?? 'Wanderlust Voyages';
$active = $active ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= h($pageTitle) ?> — Wanderlust Voyages</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <header class="site-header">
    <div class="container header-inner">
      <a class="logo" href="index.php">Wanderlust<span>Voyages</span></a>
      <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="site-nav" id="navToggle">Menu</button>
      <nav class="site-nav" id="site-nav" aria-label="Primary">
        <ul>
          <li><a href="index.php" class="<?= $active === 'home' ? 'is-active' : '' ?>">Home</a></li>
          <li><a href="destinations.php" class="<?= $active === 'destinations' ? 'is-active' : '' ?>">Destinations</a></li>
          <li><a href="book.php" class="<?= $active === 'book' ? 'is-active' : '' ?>">Book</a></li>
          <li><a href="contact.php" class="<?= $active === 'contact' ? 'is-active' : '' ?>">Contact &amp; support</a></li>
        </ul>
      </nav>
    </div>
  </header>
  <main id="main">
