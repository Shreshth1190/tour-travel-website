<?php

declare(strict_types=1);

require __DIR__ . '/includes/helpers.php';
require __DIR__ . '/includes/database.php';

$pageTitle = 'Contact & support';
$active = 'contact';

$dbError = null;
$demoMode = false;

try {
    getPDO();
} catch (Throwable $e) {
    $dbError = 'Database offline — messages cannot be saved until MySQL is configured.';
    $demoMode = true;
}

$success = isset($_GET['success']) && $_GET['success'] === '1';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$demoMode) {
    if (!csrfValid()) {
        $errors[] = 'Invalid session. Please refresh and try again.';
    } else {
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($name === '' || strlen($name) < 2) {
            $errors[] = 'Please enter your full name.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if ($subject === '' || strlen($subject) < 3) {
            $errors[] = 'Please add a short subject.';
        }
        if ($message === '' || strlen($message) < 10) {
            $errors[] = 'Please write a message (at least 10 characters).';
        }

        if (!$errors) {
            try {
                $pdo = getPDO();
                $stmt = $pdo->prepare(
                    'INSERT INTO contact_messages (full_name, email, subject, message) VALUES (:n,:e,:s,:m)'
                );
                $stmt->execute([
                    ':n' => $name,
                    ':e' => $email,
                    ':s' => $subject,
                    ':m' => $message,
                ]);
                redirect('contact.php?success=1');
            } catch (Throwable $e) {
                $errors[] = 'Could not save message. Check database connection and try again.';
            }
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="container section tight-top">
  <div class="section-head">
    <h1>Contact &amp; live support board</h1>
    <p class="muted">
      Reach a travel agent — submissions appear on the live board (polled every few seconds from <code>api/messages.php</code>).
    </p>
  </div>

  <div class="split">
    <div>
      <?php if ($dbError && $demoMode): ?>
        <div class="notice notice-warn" role="alert"><strong>Demo mode.</strong> <?= h($dbError) ?> The board shows sample messages.</div>
      <?php elseif ($success): ?>
        <div class="notice notice-success" role="status">
          <strong>Thanks!</strong> Your message was saved and will appear on the live board shortly.
        </div>
        <p style="margin-top: 1rem;"><a class="btn btn-ghost" href="contact.php">Send another message</a></p>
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

        <form class="form-grid" method="post" action="contact.php" novalidate>
          <?= csrfField() ?>
          <label class="field field-span">
            <span>Full name</span>
            <input type="text" name="full_name" required maxlength="120" autocomplete="name" value="<?= h($_POST['full_name'] ?? '') ?>" />
          </label>
          <label class="field field-span">
            <span>Email</span>
            <input type="email" name="email" required maxlength="190" autocomplete="email" value="<?= h($_POST['email'] ?? '') ?>" />
          </label>
          <label class="field field-span">
            <span>Subject</span>
            <input type="text" name="subject" required maxlength="160" value="<?= h($_POST['subject'] ?? '') ?>" />
          </label>
          <label class="field field-span">
            <span>Message</span>
            <textarea name="message" rows="5" required maxlength="4000" placeholder="How can we help?"><?= h($_POST['message'] ?? '') ?></textarea>
          </label>
          <button class="btn btn-primary" type="submit" <?= $demoMode ? 'disabled' : '' ?>>Send to agents</button>
        </form>
      <?php endif; ?>
    </div>

    <aside class="live-panel" aria-live="polite" aria-relevant="additions text">
      <div class="live-panel-head">
        <h2>Live message board</h2>
        <span class="pulse" id="supportPulse">Updating...</span>
      </div>
      <p class="muted small">Recent submissions (names shown; emails hidden).</p>
      <ul class="live-feed" id="supportFeed">
        <li class="muted small">Loading...</li>
      </ul>
    </aside>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
