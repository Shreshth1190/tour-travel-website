<?php

declare(strict_types=1);

/**
 * Sample destinations when MySQL is unavailable (read-only demo mode).
 *
 * @return list<array<string, mixed>>
 */
function demoDestinations(): array
{
    return [
        [
            'id' => 1,
            'name' => 'Amalfi Sun & Sea',
            'slug' => 'amalfi',
            'region' => 'Italy',
            'category' => 'beach',
            'tagline' => 'Cliffside towns, limoncello, and turquoise coves.',
            'description' => 'A relaxed coastal itinerary with small-group boat days and a guided walk through Positano. Perfect for first-time Italy travelers who want sunshine without rushing.',
            'price_from' => 1899.00,
            'duration_days' => 7,
            'image_url' => 'https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=1200&q=70',
        ],
        [
            'id' => 2,
            'name' => 'Patagonia Peaks',
            'slug' => 'patagonia',
            'region' => 'Chile & Argentina',
            'category' => 'mountain',
            'tagline' => 'Glacier hikes, crisp air, and unforgettable horizons.',
            'description' => 'Trekking-focused adventure with expert guides, refugio-style lodging options, and flexible pacing for mixed fitness levels.',
            'price_from' => 2649.00,
            'duration_days' => 10,
            'image_url' => 'https://images.unsplash.com/photo-1518182170307-1e4aae380d12?auto=format&fit=crop&w=1200&q=70',
        ],
        [
            'id' => 3,
            'name' => 'Kyoto Heritage Nights',
            'slug' => 'kyoto',
            'region' => 'Japan',
            'category' => 'city',
            'tagline' => 'Temples, tea houses, and lantern-lit alleys.',
            'description' => 'Culture-forward city break with a private tea ceremony, bamboo grove visit, and evenings free for izakaya hopping.',
            'price_from' => 1499.00,
            'duration_days' => 6,
            'image_url' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1200&q=70',
        ],
        [
            'id' => 4,
            'name' => 'Costa Rica Canopy & Coast',
            'slug' => 'costa-rica',
            'region' => 'Costa Rica',
            'category' => 'adventure',
            'tagline' => 'Zip-lines, wildlife, and Pacific sunsets.',
            'description' => 'Blend rainforest canopy tours with two nights on the coast. Family-friendly options available on request.',
            'price_from' => 1399.00,
            'duration_days' => 8,
            'image_url' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=1200&q=70',
        ],
        [
            'id' => 5,
            'name' => 'Santorini Blue & White',
            'slug' => 'santorini',
            'region' => 'Greece',
            'category' => 'beach',
            'tagline' => 'Iconic caldera views and wine-country afternoons.',
            'description' => 'Sunset sailing, a winery tasting route, and plenty of free time to explore Oia and Fira at your own pace.',
            'price_from' => 1799.00,
            'duration_days' => 5,
            'image_url' => 'https://images.unsplash.com/photo-1613395877344-13d4c79e4284?auto=format&fit=crop&w=1200&q=70',
        ],
        [
            'id' => 6,
            'name' => 'Banff Winter Lights',
            'slug' => 'banff',
            'region' => 'Canada',
            'category' => 'mountain',
            'tagline' => 'Alpine villages, frozen lakes, and cozy lodges.',
            'description' => 'Winter itinerary with optional skiing, ice walks, and a guided stargazing evening. Gear rental partners included.',
            'price_from' => 1299.00,
            'duration_days' => 5,
            'image_url' => 'https://images.unsplash.com/photo-1540979388789-6ba2da484cd0?auto=format&fit=crop&w=1200&q=70',
        ],
    ];
}

/**
 * @return list<array<string, mixed>>
 */
function demoContactMessages(): array
{
    return [
        [
            'id' => 1,
            'full_name' => 'Alex M.',
            'subject' => 'Honeymoon ideas in Greece',
            'excerpt' => 'Looking at Santorini in May — do you offer private sailing add-ons?',
            'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
        ],
        [
            'id' => 2,
            'full_name' => 'Priya K.',
            'subject' => 'Family trip to Costa Rica',
            'excerpt' => 'Two adults and two kids (ages 8 and 11). Prefer moderate activity level.',
            'created_at' => date('Y-m-d H:i:s', strtotime('-5 hours')),
        ],
        [
            'id' => 3,
            'full_name' => 'Jordan L.',
            'subject' => 'Group booking — Patagonia',
            'excerpt' => 'We are 6 friends interested in the October departure window.',
            'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
        ],
    ];
}
