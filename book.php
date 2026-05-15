<?php

declare(strict_types=1);

require __DIR__ . '/includes/helpers.php';
require __DIR__ . '/includes/destinations.php';

$pageTitle = 'Book a package';
$active = 'book';

$destResult = fetchDestinationsForBooking();
$destinations = $destResult['rows'];
$dbError = $destResult['error'];
$demoMode = $destResult['demo'];

$success = isset($_GET['success']) && $_GET['success'] === '1';
$errors = [];

$preselect = isset($_GET['destination']) ? (int) $_GET['destination'] : 0;
$selectedDestination = isset($_POST['destination_id']) ? (int) $_POST['destination_id'] : $preselect;

$today = (new DateTimeImmutable('today'))->format('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$demoMode) {
    if (!csrfValid()) {
        $errors[] = 'Invalid session. Please refresh and try again.';
    } else {
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $destinationId = (int) ($_POST['destination_id'] ?? 0);
        $travelDate = (string) ($_POST['travel_date'] ?? '');
        $party = max(1, min(20, (int) ($_POST['party_size'] ?? 1)));
        $notes = trim((string) ($_POST['notes'] ?? ''));

        if ($name === '' || strlen($name) < 2) {
            $errors[] = 'Please enter your full name.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if ($destinationId <= 0) {
            $errors[] = 'Please choose a destination.';
        }
        $dateErr = validateTravelDate($travelDate);
        if ($dateErr !== null) {
            $errors[] = $dateErr;
        }

        if (!$errors) {
            $validIds = array_column($destinations, 'id');
            if (!in_array($destinationId, $validIds, true)) {
                $errors[] = 'Invalid destination.';
            }
        }

        if (!$errors) {
            try {
                $pdo = getPDO();
                $stmt = $pdo->prepare(
                    'INSERT INTO bookings (full_name, email, destination_id, travel_date, party_size, notes)
                     VALUES (:n,:e,:d,:t,:p,:m)'
                );
                $stmt->execute([
                    ':n' => $name,
                    ':e' => $email,
                    ':d' => $destinationId,
                    ':t' => $travelDate,
                    ':p' => $party,
                    ':m' => $notes === '' ? null : $notes,
                ]);
                redirect('book.php?success=1');
            } catch (Throwable $e) {
                $errors[] = 'Could not save booking. Check database connection and try again.';
            }
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="container section tight-top">
  <div class="section-head">
    <h1>Book a package</h1>
    <p class="muted">Tell us where you want to go — your request is validated server-side and stored in MySQL.</p>
  </div>

  <?php if ($dbError && $demoMode): ?>
    <div class="notice notice-warn" role="alert"><strong>Demo mode.</strong> <?= h($dbError) ?></div>
  <?php elseif ($success): ?>
    <div class="notice notice-success" role="status">
      <strong>Request received.</strong> A fictional agent will follow up shortly. Your booking is saved in the <code>bookings</code> table.
    </div>
    <p class="hero-actions" style="margin-top: 1rem;">
      <a class="btn btn-primary" href="book.php">Submit another request</a>
      <a class="btn btn-ghost" href="destinations.php">Browse destinations</a>
    </p>
  <?php else: ?>
    <?php if ($errors): ?>
      <div class="notice notice-warn" role="alert">
        <ul>
          <?php foreach ($errors as $err): ?>
            <li><?= h($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form class="form-grid" method="post" action="book.php" novalidate>
      <?= csrfField() ?>
      <label class="field">
        <span>Full name</span>
        <input type="text" name="full_name" required maxlength="120" autocomplete="name" value="<?= h($_POST['full_name'] ?? '') ?>" />
      </label>
      <label class="field">
        <span>Email</span>
        <input type="email" name="email" required maxlength="190" autocomplete="email" value="<?= h($_POST['email'] ?? '') ?>" />
      </label>
      <label class="field field-span">
        <span>Destination</span>
        <select name="destination_id" required>
          <option value="">Choose a package…</option>
          <?php foreach ($destinations as $d): ?>
            <option value="<?= (int) $d['id'] ?>" <?= ((int) $d['id'] === $selectedDestination) ? 'selected' : '' ?>>
              <?= h($d['name']) ?> — <?= h($d['region']) ?> (from $<?= h(number_format((float) $d['price_from'], 0)) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field">
        <span>Travel date</span>
        <input type="date" name="travel_date" required min="<?= h($today) ?>" value="<?= h($_POST['travel_date'] ?? '') ?>" />
      </label>
      <label class="field">
        <span>Party size</span>
        <input type="number" name="party_size" min="1" max="20" value="<?= h((string) ($_POST['party_size'] ?? '2')) ?>" />
      </label>
      <label class="field field-span">
        <span>Notes (optional)</span>
        <textarea name="notes" rows="4" maxlength="2000" placeholder="Dietary needs, celebration trip, preferred pacing…"><?= h($_POST['notes'] ?? '') ?></textarea>
      </label>
      <div class="field-span">
        <button class="btn btn-primary" type="submit" <?= $demoMode ? 'disabled' : '' ?>>Submit booking request</button>
      </div>
    </form>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
