<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrfToken()) . '" />';
}

function csrfValid(): bool
{
    $sent = $_POST['csrf_token'] ?? '';
    $stored = $_SESSION['csrf_token'] ?? '';

    return is_string($sent) && is_string($stored) && $sent !== '' && hash_equals($stored, $sent);
}

function validateTravelDate(string $date): ?string
{
    if ($date === '') {
        return 'Please choose a travel date.';
    }

    $dt = DateTimeImmutable::createFromFormat('Y-m-d', $date);
    if (!$dt || $dt->format('Y-m-d') !== $date) {
        return 'Please enter a valid travel date.';
    }

    $today = new DateTimeImmutable('today');
    if ($dt < $today) {
        return 'Travel date must be today or in the future.';
    }

    return null;
}
