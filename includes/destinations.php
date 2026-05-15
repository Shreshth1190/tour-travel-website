<?php

declare(strict_types=1);

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/demo_data.php';

const DESTINATION_CATEGORIES = ['all', 'beach', 'mountain', 'city', 'adventure'];

/**
 * @return array{rows: list<array<string, mixed>>, demo: bool, error: ?string}
 */
function fetchDestinations(string $category = 'all'): array
{
    if (!in_array($category, DESTINATION_CATEGORIES, true)) {
        $category = 'all';
    }

    try {
        $pdo = getPDO();
        if ($category === 'all') {
            $stmt = $pdo->query(
                'SELECT id, name, slug, region, category, tagline, description, price_from, duration_days, image_url
                 FROM destinations ORDER BY name ASC'
            );
        } else {
            $stmt = $pdo->prepare(
                'SELECT id, name, slug, region, category, tagline, description, price_from, duration_days, image_url
                 FROM destinations WHERE category = :c ORDER BY name ASC'
            );
            $stmt->execute([':c' => $category]);
        }

        return ['rows' => $stmt->fetchAll(), 'demo' => false, 'error' => null];
    } catch (Throwable $e) {
        $rows = demoDestinations();
        if ($category !== 'all') {
            $rows = array_values(array_filter(
                $rows,
                static fn(array $r): bool => ($r['category'] ?? '') === $category
            ));
        }

        return [
            'rows' => $rows,
            'demo' => true,
            'error' => 'Database offline — showing read-only sample data. Import database/schema.sql to enable bookings.',
        ];
    }
}

/**
 * @return array{rows: list<array<string, mixed>>, demo: bool, error: ?string}
 */
function fetchDestinationsForBooking(): array
{
    try {
        $pdo = getPDO();
        $rows = $pdo->query(
            'SELECT id, name, region, price_from, duration_days FROM destinations ORDER BY name ASC'
        )->fetchAll();

        return ['rows' => $rows, 'demo' => false, 'error' => null];
    } catch (Throwable $e) {
        $rows = array_map(
            static fn(array $d): array => [
                'id' => $d['id'],
                'name' => $d['name'],
                'region' => $d['region'],
                'price_from' => $d['price_from'],
                'duration_days' => $d['duration_days'],
            ],
            demoDestinations()
        );

        return [
            'rows' => $rows,
            'demo' => true,
            'error' => 'Database offline — bookings cannot be saved until MySQL is configured.',
        ];
    }
}
