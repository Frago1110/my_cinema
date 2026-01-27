-- ===============================
-- SEEDING MY CINEMA
-- ===============================

-- Désactivation temporaire des clés étrangères
SET FOREIGN_KEY_CHECKS = 0;

-- Nettoyage des tables
TRUNCATE TABLE screenings;
TRUNCATE TABLE movies;
TRUNCATE TABLE rooms;

-- ===============================
-- INSERTION DES FILMS
-- ===============================
INSERT INTO movies (title, description, duration, release_year, genre, director) VALUES
('Inception', 'Un voleur infiltre les rêves', 148, 2010, 'Science-fiction', 'Christopher Nolan'),
('Interstellar', 'Voyage spatial pour sauver l’humanité', 169, 2014, 'Science-fiction', 'Christopher Nolan'),
('Parasite', 'Lutte des classes en Corée du Sud', 132, 2019, 'Thriller', 'Bong Joon-ho'),
('Gladiator', 'Un général romain devenu gladiateur', 155, 2000, 'Historique', 'Ridley Scott');

-- ===============================
-- INSERTION DES SALLES
-- ===============================
INSERT INTO rooms (name, capacity, type, active, created_at, updated_at) VALUES
('Salle 1', 120, 'Standard', 1, NOW(), NOW()),
('Salle 2', 80, '3D', 1, NOW(), NOW()),
('Salle 3', 200, 'IMAX', 1, NOW(), NOW());

-- ===============================
-- INSERTION DES SÉANCES
-- ===============================
INSERT INTO screenings (movie_id, room_id, start_time, created_at) VALUES
(1, 1, '2026-02-01 14:00:00', NOW()),
(1, 2, '2026-02-01 18:00:00', NOW()),
(2, 3, '2026-02-02 16:30:00', NOW()),
(3, 1, '2026-02-03 20:00:00', NOW());

-- Réactivation des clés étrangères
SET FOREIGN_KEY_CHECKS = 1;
