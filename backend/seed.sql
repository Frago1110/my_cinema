-- ===============================
-- SEEDING MY CINEMA (robuste)
-- ===============================

START TRANSACTION;

SET FOREIGN_KEY_CHECKS = 0;

TRUNCATE TABLE screenings;
TRUNCATE TABLE rooms;
TRUNCATE TABLE movies;

SET FOREIGN_KEY_CHECKS = 1;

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
INSERT INTO rooms (name, capacity, type, active) VALUES
('Salle 1', 120, 'Standard', 1),
('Salle 2', 80, '3D', 1),
('Salle 3', 200, 'IMAX', 1);

-- ===============================
-- INSERTION DES SÉANCES (sans IDs en dur)
-- ===============================
INSERT INTO screenings (movie_id, room_id, start_time)
SELECT m.id, r.id, '2026-02-01 14:00:00'
FROM movies m
JOIN rooms r
WHERE m.title = 'Inception' AND r.name = 'Salle 1';

INSERT INTO screenings (movie_id, room_id, start_time)
SELECT m.id, r.id, '2026-02-01 18:00:00'
FROM movies m
JOIN rooms r
WHERE m.title = 'Inception' AND r.name = 'Salle 2';

INSERT INTO screenings (movie_id, room_id, start_time)
SELECT m.id, r.id, '2026-02-02 16:30:00'
FROM movies m
JOIN rooms r
WHERE m.title = 'Interstellar' AND r.name = 'Salle 3';

INSERT INTO screenings (movie_id, room_id, start_time)
SELECT m.id, r.id, '2026-02-03 20:00:00'
FROM movies m
JOIN rooms r
WHERE m.title = 'Parasite' AND r.name = 'Salle 1';

COMMIT;
