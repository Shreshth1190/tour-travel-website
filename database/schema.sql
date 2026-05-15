-- Wanderlust Voyages — fictional tour & travel agency (portfolio demo)
-- Create DB: CREATE DATABASE tour_travel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE tour_travel; then run this file.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS destinations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE,
  region VARCHAR(80) NOT NULL,
  category ENUM('beach','mountain','city','adventure') NOT NULL DEFAULT 'city',
  tagline VARCHAR(200) NOT NULL,
  description TEXT NOT NULL,
  price_from DECIMAL(10,2) NOT NULL DEFAULT 0,
  duration_days TINYINT UNSIGNED NOT NULL DEFAULT 5,
  image_url VARCHAR(255) NOT NULL DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bookings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  destination_id INT UNSIGNED NOT NULL,
  travel_date DATE NOT NULL,
  party_size TINYINT UNSIGNED NOT NULL DEFAULT 1,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_bookings_destination FOREIGN KEY (destination_id) REFERENCES destinations(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  subject VARCHAR(160) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO destinations (name, slug, region, category, tagline, description, price_from, duration_days, image_url) VALUES
('Amalfi Sun & Sea', 'amalfi', 'Italy', 'beach', 'Cliffside towns, limoncello, and turquoise coves.', 'A relaxed coastal itinerary with small-group boat days and a guided walk through Positano. Perfect for first-time Italy travelers who want sunshine without rushing.', 1899.00, 7, 'https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=1200&q=70'),
('Patagonia Peaks', 'patagonia', 'Chile & Argentina', 'mountain', 'Glacier hikes, crisp air, and unforgettable horizons.', 'Trekking-focused adventure with expert guides, refugio-style lodging options, and flexible pacing for mixed fitness levels.', 2649.00, 10, 'https://images.unsplash.com/photo-1518182170307-1e4aae380d12?auto=format&fit=crop&w=1200&q=70'),
('Kyoto Heritage Nights', 'kyoto', 'Japan', 'city', 'Temples, tea houses, and lantern-lit alleys.', 'Culture-forward city break with a private tea ceremony, bamboo grove visit, and evenings free for izakaya hopping.', 1499.00, 6, 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1200&q=70'),
('Costa Rica Canopy & Coast', 'costa-rica', 'Costa Rica', 'adventure', 'Zip-lines, wildlife, and Pacific sunsets.', 'Blend rainforest canopy tours with two nights on the coast. Family-friendly options available on request.', 1399.00, 8, 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=1200&q=70'),
('Santorini Blue & White', 'santorini', 'Greece', 'beach', 'Iconic caldera views and wine-country afternoons.', 'Sunset sailing, a winery tasting route, and plenty of free time to explore Oia and Fira at your own pace.', 1799.00, 5, 'https://images.unsplash.com/photo-1613395877344-13d4c79e4284?auto=format&fit=crop&w=1200&q=70'),
('Banff Winter Lights', 'banff', 'Canada', 'mountain', 'Alpine villages, frozen lakes, and cozy lodges.', 'Winter itinerary with optional skiing, ice walks, and a guided stargazing evening. Gear rental partners included.', 1299.00, 5, 'https://images.unsplash.com/photo-1540979388789-6ba2da484cd0?auto=format&fit=crop&w=1200&q=70');

INSERT INTO contact_messages (full_name, email, subject, message) VALUES
('Alex M.', 'alex@example.com', 'Honeymoon ideas in Greece', 'Looking at Santorini in May — do you offer private sailing add-ons?'),
('Priya K.', 'priya@example.com', 'Family trip to Costa Rica', 'Two adults and two kids (ages 8 and 11). Prefer moderate activity level.'),
('Jordan L.', 'jordan@example.com', 'Group booking — Patagonia', 'We are 6 friends interested in the October departure window.');
