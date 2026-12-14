-- Réponses aux demandes du TP (les vues sont définies dans schema.sql)
-- Exécution : sqlite3 database/livraison.db < database/requetes.sql
.headers on
.mode column

.print '--- 1. Liste par jour des motos et livreurs (km, recette, carburant)'
SELECT jour, immatriculation, livreur, km, recette, carburant
FROM v_journee ORDER BY jour, immatriculation;

.print '--- 2. Bénéfice total par moto'
SELECT immatriculation, benefice FROM v_benefice_moto ORDER BY benefice DESC;

.print '--- 3. Bénéfice total par jour'
SELECT jour, benefice FROM v_benefice_jour ORDER BY jour;

.print '--- 4. Tournées les plus rentables par jour'
SELECT jour, immatriculation, livreur, depot, zone, benefice
FROM v_meilleure_tournee ORDER BY jour;

.print '--- Motos disponibles le 2026-12-01'
SELECT m.immatriculation, m.modele FROM moto m
WHERE NOT EXISTS (
    SELECT 1 FROM panne p
    WHERE p.moto_id = m.id
      AND p.date_debut <= '2026-12-01'
      AND (p.date_fin IS NULL OR p.date_fin >= '2026-12-01')
);

.print '--- Taux de panne par mois et par moto (%)'
SELECT mois, immatriculation, jours_panne, taux FROM v_taux_panne ORDER BY mois, immatriculation;

.print '--- Salaire journalier de chaque livreur'
SELECT jour, livreur, immatriculation, versement, minimum, taux, salaire
FROM v_salaire ORDER BY jour, livreur;
