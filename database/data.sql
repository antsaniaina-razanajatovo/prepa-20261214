-- Données de test. Les paramètres de salaire sont insérés AVANT les tournées.

INSERT INTO moto (id, immatriculation, modele) VALUES
 (1, '1234 TAA', 'Honda CG 125'),
 (2, '5678 TBB', 'Yamaha Crux 110'),
 (3, '9012 TCC', 'TVS HLX 125'),
 (4, '3456 TDD', 'Bajaj Boxer 150');

INSERT INTO livreur (id, nom) VALUES
 (1, 'Rakoto Jean'), (2, 'Rabe Paul'), (3, 'Randria Hery'), (4, 'Rasoa Miora');

INSERT INTO depot (id, nom) VALUES (1, 'Ankorondrano'), (2, 'Anosizato');

INSERT INTO zone (id, nom) VALUES
 (1, 'Analakely'), (2, 'Ivandry'), (3, 'Ambohibao'), (4, '67 Ha');

INSERT INTO trajet (id, depot_id, zone_id, distance_km) VALUES
 (1, 1, 1, 8),  (2, 1, 2, 6),  (3, 1, 3, 18), (4, 1, 4, 10),
 (5, 2, 1, 9),  (6, 2, 2, 17), (7, 2, 3, 22), (8, 2, 4, 5);

-- 25 % / 8 % au départ, puis 30 % / 10 % à partir de décembre
INSERT INTO parametre_salaire (date_effet, taux_atteint, taux_non_atteint) VALUES
 ('2026-01-01', 25, 8),
 ('2026-12-01', 30, 10);

INSERT INTO versement_minimum (moto_id, date_effet, montant) VALUES
 (1, '2026-01-01', 40000),
 (2, '2026-01-01', 35000),
 (3, '2026-01-01', 30000),
 (4, '2026-01-01', 45000),
 (1, '2026-12-01', 50000);

-- Pannes (la dernière est en cours)
INSERT INTO panne (moto_id, date_debut, date_fin, motif) VALUES
 (3, '2026-11-10', '2026-11-14', 'Chaîne cassée'),
 (2, '2026-11-28', '2026-12-02', 'Moteur'),
 (4, '2026-12-09', NULL, 'Embrayage');

INSERT INTO tournee (moto_id, livreur_id, trajet_id, debut, fin, recette, carburant) VALUES
 (1, 1, 1, '2026-11-25 08:00', '2026-11-25 09:00', 18000, 3000),
 (1, 1, 3, '2026-11-25 10:00', '2026-11-25 12:00', 27000, 6500),
 (2, 2, 2, '2026-11-25 08:30', '2026-11-25 09:15', 12000, 2500),
 (2, 2, 4, '2026-11-25 14:00', '2026-11-25 15:00', 15000, 3500),
 (3, 3, 8, '2026-11-25 09:00', '2026-11-25 09:40', 31000, 2000),

 (2, 1, 5, '2026-11-26 08:00', '2026-11-26 09:10', 20000, 3200),
 (2, 1, 6, '2026-11-26 10:00', '2026-11-26 11:30', 22000, 5800),
 (1, 2, 7, '2026-11-26 08:00', '2026-11-26 10:00', 33000, 7500),
 (4, 4, 1, '2026-11-26 09:00', '2026-11-26 10:00', 25000, 3000),
 (4, 4, 2, '2026-11-26 11:00', '2026-11-26 11:45', 21000, 2400),

 (1, 1, 1, '2026-12-01 08:00', '2026-12-01 09:00', 24000, 3100),
 (1, 1, 2, '2026-12-01 09:30', '2026-12-01 10:15', 21000, 2300),
 (3, 2, 3, '2026-12-01 08:00', '2026-12-01 10:00', 28000, 6400),
 (4, 3, 4, '2026-12-01 13:00', '2026-12-01 14:00', 47000, 3600),

 (1, 4, 7, '2026-12-10 08:00', '2026-12-10 10:00', 52000, 7600),
 (2, 3, 5, '2026-12-10 08:15', '2026-12-10 09:20', 19000, 3300),
 (3, 1, 6, '2026-12-10 09:00', '2026-12-10 10:30', 36000, 5900);
