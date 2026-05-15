<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require __DIR__ . '/../includes/database.php';
require __DIR__ . '/../includes/demo_data.php';

try {
    $pdo = getPDO();
    $stmt = $pdo->query(
        'SELECT id, full_name, subject, LEFT(message, 160) AS excerpt, created_at
         FROM contact_messages ORDER BY id DESC LIMIT 12'
    );
    $rows = $stmt->fetchAll();
    echo json_encode(['ok' => true, 'demo' => false, 'messages' => $rows]);
} catch (Throwable $e) {
    echo json_encode([
        'ok' => true,
        'demo' => true,
        'messages' => demoContactMessages(),
    ]);
}
