-- Users (password hashes generated with make_seed_hash.php)
INSERT INTO user (name, email, password_hash, role, is_active, email_verified_at) VALUES
('Admin', 'admin@demo.mg', '$2y$10$DWlugfKMLD.RaV5XabHOS.BXAAK/lcQmaIVyfGxJI87/lzp2Cb.Me', 'admin', 1, datetime('now')),
('Gestionnaire', 'gestion@demo.mg', '$2y$10$fh2zZkbLOV3kd2pXWIRrauZUkhKsufJX.XbENsjmcG0yrjMxGXcEa', 'manager', 1, datetime('now')),
('Agent', 'agent@demo.mg', '$2y$10$nnYCQUFJ/ztDjkcIa1E5tuBueESIrHkyKiEd6PKsoL9IuU/gJetBG', 'user', 1, datetime('now')),
('Agent 2', 'agent2@demo.mg', '$2y$10$/Pb3aT5NGKnj20rdbT2BQOAsK/tk8MDeI7qY/uVMmn5Rei4B/qDRe', 'user', 1, datetime('now'));

-- Categories
INSERT INTO category (label, description) VALUES
('Citadine', 'Petites voitures idéales pour la ville'),
('Berline', 'Voitures confortables pour les longs trajets'),
('4x4', 'Véhicules tout-terrain pour les routes difficiles'),
('Minibus', 'Véhicules spacieux pour les groupes');

-- Agencies
INSERT INTO agency (name, city, address, phone) VALUES
('Agence Antananarivo', 'Antananarivo', 'Avenue de l''Indépendance', '+261 34 00 000 01'),
('Agence Nosy Be', 'Nosy Be', 'Hell-Ville', '+261 34 00 000 02'),
('Agence Toamasina', 'Toamasina', 'Boulevard Joffre', '+261 34 00 000 03');

-- Vehicles
INSERT INTO vehicle (plate, brand, model, year, daily_price, status, category_id, agency_id) VALUES
('ABC 123', 'Renault', 'Clio', 2020, 50000, 'available', 1, 1),
('DEF 456', 'Peugeot', '208', 2021, 55000, 'available', 1, 1),
('GHI 789', 'Toyota', 'Corolla', 2019, 70000, 'available', 2, 1),
('JKL 012', 'Volkswagen', 'Passat', 2020, 75000, 'rented', 2, 2),
('MNO 345', 'Toyota', 'Land Cruiser', 2018, 150000, 'available', 3, 2),
('PQR 678', 'Nissan', 'Patrol', 2019, 160000, 'available', 3, 3),
('STU 901', 'Mercedes', 'Vito', 2020, 200000, 'available', 4, 3),
('VWX 234', 'Renault', 'Trafic', 2021, 180000, 'maintenance', 4, 1),
('YZA 567', 'Citroën', 'C3', 2022, 52000, 'available', 1, 2),
('BCD 890', 'Ford', 'Fiesta', 2021, 48000, 'available', 1, 3),
('EFG 123', 'Hyundai', 'Elantra', 2020, 65000, 'available', 2, 2),
('HIJ 456', 'Mitsubishi', 'Pajero', 2017, 140000, 'rented', 3, 3),
('KLM 789', 'Toyota', 'Hiace', 2019, 170000, 'available', 4, 2),
('NOP 012', 'Dacia', 'Sandero', 2022, 45000, 'available', 1, 1),
('QRS 345', 'Kia', 'Rio', 2021, 49000, 'available', 1, 3);

-- Customers
INSERT INTO customer (last_name, first_name, phone, email, license_number) VALUES
('Rakoto', 'Jean', '+261 34 01 234 56', 'jean.rakoto@email.mg', 'PERM-001-ABC'),
('Rasoa', 'Marie', '+261 34 02 345 67', 'marie.rasoa@email.mg', 'PERM-002-DEF'),
('Andriamanitra', 'Paul', '+261 34 03 456 78', 'paul.andriamanitra@email.mg', 'PERM-003-GHI'),
('Randria', 'Sophie', '+261 34 04 567 89', 'sophie.randria@email.mg', 'PERM-004-JKL'),
('Rabe', 'Marc', '+261 34 05 678 90', 'marc.rabe@email.mg', 'PERM-005-MNO'),
('Rasolofomanana', 'Lucie', '+261 34 06 789 01', 'lucie.rasolofomanana@email.mg', 'PERM-006-PQR'),
('Randrianarisoa', 'Pierre', '+261 34 07 890 12', 'pierre.randrianarisoa@email.mg', 'PERM-007-STU'),
('Rasendrasoa', 'Claire', '+261 34 08 901 23', 'claire.rasendrasoa@email.mg', 'PERM-008-VWX'),
('Rakotomaharo', 'Thomas', '+261 34 09 012 34', 'thomas.rakotomaharo@email.mg', 'PERM-009-YZA'),
('Rasamimanana', 'Emma', '+261 34 10 123 45', 'emma.rasamimanana@email.mg', 'PERM-010-BCD');

-- Rentals (some ongoing, some finished, one cancelled, with past and future dates)
INSERT INTO rental (customer_id, user_id, start_date, end_date, status, total) VALUES
(1, 1, '2026-11-01', '2026-11-05', 'finished', 250000),
(2, 2, '2026-11-10', '2026-11-15', 'finished', 300000),
(3, 1, '2026-12-01', '2026-12-07', 'ongoing', 450000),
(4, 2, '2026-12-05', '2026-12-10', 'ongoing', 375000),
(5, 1, '2026-10-15', '2026-10-20', 'cancelled', 0),
(6, 2, '2027-01-05', '2027-01-12', 'ongoing', 560000),
(7, 3, '2026-11-20', '2026-11-25', 'finished', 750000),
(8, 1, '2026-12-15', '2026-12-20', 'ongoing', 360000);

-- Rental Lines
INSERT INTO rental_line (rental_id, vehicle_id, days, applied_daily_price) VALUES
-- Rental 1 (finished)
(1, 1, 5, 50000),
-- Rental 2 (finished)
(2, 2, 5, 55000),
(3, 3, 5, 60000),
-- Rental 3 (ongoing)
(3, 5, 7, 150000),
(3, 6, 7, 160000),
-- Rental 4 (ongoing)
(4, 4, 5, 75000),
-- Rental 5 (cancelled - no lines)
-- Rental 6 (ongoing, future)
(6, 7, 7, 200000),
(6, 13, 7, 170000),
-- Rental 7 (finished)
(7, 8, 5, 180000),
(7, 14, 5, 150000),
-- Rental 8 (ongoing)
(8, 9, 5, 52000),
(8, 10, 5, 48000),
(8, 11, 5, 65000);
