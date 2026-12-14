-- Coopérative de livraison à moto - SQLite
-- Dates : 'AAAA-MM-JJ' ; date-heures : 'AAAA-MM-JJ HH:MM' ; montants en Ariary.

PRAGMA foreign_keys = ON;

CREATE TABLE moto (
    id INTEGER PRIMARY KEY,
    immatriculation TEXT NOT NULL UNIQUE,
    modele TEXT NOT NULL
);

CREATE TABLE livreur (
    id INTEGER PRIMARY KEY,
    nom TEXT NOT NULL
);

CREATE TABLE depot (
    id INTEGER PRIMARY KEY,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE zone (
    id INTEGER PRIMARY KEY,
    nom TEXT NOT NULL UNIQUE
);

-- Distance connue à l'avance, aller + retour, selon le dépôt et la zone
CREATE TABLE trajet (
    id INTEGER PRIMARY KEY,
    depot_id INTEGER NOT NULL REFERENCES depot(id),
    zone_id INTEGER NOT NULL REFERENCES zone(id),
    distance_km REAL NOT NULL CHECK (distance_km > 0),
    UNIQUE (depot_id, zone_id)
);

CREATE TABLE tournee (
    id INTEGER PRIMARY KEY,
    moto_id INTEGER NOT NULL REFERENCES moto(id),
    livreur_id INTEGER NOT NULL REFERENCES livreur(id),
    trajet_id INTEGER NOT NULL REFERENCES trajet(id),
    debut TEXT NOT NULL CHECK (debut IS strftime('%Y-%m-%d %H:%M', debut)),
    fin TEXT NOT NULL CHECK (fin IS strftime('%Y-%m-%d %H:%M', fin)),
    recette INTEGER NOT NULL CHECK (typeof(recette) = 'integer' AND recette >= 0),
    carburant INTEGER NOT NULL CHECK (typeof(carburant) = 'integer' AND carburant >= 0),
    CHECK (fin > debut)
);

CREATE TABLE panne (
    id INTEGER PRIMARY KEY,
    moto_id INTEGER NOT NULL REFERENCES moto(id),
    date_debut TEXT NOT NULL CHECK (date_debut IS date(date_debut)),
    date_fin TEXT CHECK (date_fin IS NULL OR (date_fin IS date(date_fin) AND date_fin >= date_debut)),
    motif TEXT NOT NULL DEFAULT ''
);

-- Historique des pourcentages de salaire : une ligne s'applique à partir de date_effet
CREATE TABLE parametre_salaire (
    date_effet TEXT PRIMARY KEY CHECK (date_effet IS date(date_effet)),
    taux_atteint REAL NOT NULL CHECK (taux_atteint BETWEEN 0 AND 100),
    taux_non_atteint REAL NOT NULL CHECK (taux_non_atteint BETWEEN 0 AND 100)
);

-- Historique du versement minimum de chaque moto
CREATE TABLE versement_minimum (
    moto_id INTEGER NOT NULL REFERENCES moto(id),
    date_effet TEXT NOT NULL CHECK (date_effet IS date(date_effet)),
    montant INTEGER NOT NULL CHECK (typeof(montant) = 'integer' AND montant >= 0),
    PRIMARY KEY (moto_id, date_effet)
);

-- ===================== Règles de gestion =====================

CREATE TRIGGER tournee_controle BEFORE INSERT ON tournee
BEGIN
    SELECT RAISE(ABORT, 'Cette moto a déjà une tournée sur ce créneau')
    WHERE EXISTS (SELECT 1 FROM tournee t WHERE t.moto_id = NEW.moto_id
                  AND t.debut < NEW.fin AND t.fin > NEW.debut);

    SELECT RAISE(ABORT, 'Ce livreur a déjà une tournée sur ce créneau')
    WHERE EXISTS (SELECT 1 FROM tournee t WHERE t.livreur_id = NEW.livreur_id
                  AND t.debut < NEW.fin AND t.fin > NEW.debut);

    SELECT RAISE(ABORT, 'Un livreur garde la même moto (et inversement) toute la journée')
    WHERE EXISTS (SELECT 1 FROM tournee t WHERE date(t.debut) = date(NEW.debut)
                  AND ((t.moto_id = NEW.moto_id AND t.livreur_id <> NEW.livreur_id)
                    OR (t.livreur_id = NEW.livreur_id AND t.moto_id <> NEW.moto_id)));

    SELECT RAISE(ABORT, 'Cette moto est en panne à cette date')
    WHERE EXISTS (SELECT 1 FROM panne p WHERE p.moto_id = NEW.moto_id
                  AND p.date_debut <= date(NEW.fin)
                  AND (p.date_fin IS NULL OR p.date_fin >= date(NEW.debut)));

    SELECT RAISE(ABORT, 'Aucun versement minimum défini pour cette moto à cette date')
    WHERE NOT EXISTS (SELECT 1 FROM versement_minimum v WHERE v.moto_id = NEW.moto_id
                      AND v.date_effet <= date(NEW.debut));

    SELECT RAISE(ABORT, 'Aucun pourcentage de salaire défini à cette date')
    WHERE NOT EXISTS (SELECT 1 FROM parametre_salaire s WHERE s.date_effet <= date(NEW.debut));
END;

CREATE TRIGGER panne_controle_ajout BEFORE INSERT ON panne
BEGIN
    SELECT RAISE(ABORT, 'Cette période chevauche une autre panne de la moto')
    WHERE EXISTS (SELECT 1 FROM panne p WHERE p.moto_id = NEW.moto_id
                  AND p.date_debut <= COALESCE(NEW.date_fin, '9999-12-31')
                  AND COALESCE(p.date_fin, '9999-12-31') >= NEW.date_debut);

    SELECT RAISE(ABORT, 'La moto a des tournées pendant cette période')
    WHERE EXISTS (SELECT 1 FROM tournee t WHERE t.moto_id = NEW.moto_id
                  AND date(t.fin) >= NEW.date_debut
                  AND date(t.debut) <= COALESCE(NEW.date_fin, '9999-12-31'));
END;

CREATE TRIGGER panne_controle_modif BEFORE UPDATE ON panne
BEGIN
    SELECT RAISE(ABORT, 'Cette période chevauche une autre panne de la moto')
    WHERE EXISTS (SELECT 1 FROM panne p WHERE p.moto_id = NEW.moto_id AND p.id <> OLD.id
                  AND p.date_debut <= COALESCE(NEW.date_fin, '9999-12-31')
                  AND COALESCE(p.date_fin, '9999-12-31') >= NEW.date_debut);

    SELECT RAISE(ABORT, 'La moto a des tournées pendant cette période')
    WHERE EXISTS (SELECT 1 FROM tournee t WHERE t.moto_id = NEW.moto_id
                  AND date(t.fin) >= NEW.date_debut
                  AND date(t.debut) <= COALESCE(NEW.date_fin, '9999-12-31'));
END;

-- Les anciens salaires ne doivent jamais changer :
-- on ne peut pas toucher à un paramètre qui couvre des journées déjà travaillées.
CREATE TRIGGER taux_ajout BEFORE INSERT ON parametre_salaire
BEGIN
    SELECT RAISE(ABORT, 'La date d''effet doit être après la dernière tournée enregistrée')
    WHERE EXISTS (SELECT 1 FROM tournee WHERE date(debut) >= NEW.date_effet);
END;

CREATE TRIGGER taux_modif BEFORE UPDATE ON parametre_salaire
BEGIN
    SELECT RAISE(ABORT, 'Ce pourcentage a déjà servi à calculer des salaires')
    WHERE EXISTS (SELECT 1 FROM tournee WHERE date(debut) >= min(OLD.date_effet, NEW.date_effet));
END;

CREATE TRIGGER taux_suppr BEFORE DELETE ON parametre_salaire
BEGIN
    SELECT RAISE(ABORT, 'Ce pourcentage a déjà servi à calculer des salaires')
    WHERE EXISTS (SELECT 1 FROM tournee WHERE date(debut) >= OLD.date_effet);
END;

CREATE TRIGGER minimum_ajout BEFORE INSERT ON versement_minimum
BEGIN
    SELECT RAISE(ABORT, 'La date d''effet doit être après la dernière tournée de la moto')
    WHERE EXISTS (SELECT 1 FROM tournee WHERE moto_id = NEW.moto_id AND date(debut) >= NEW.date_effet);
END;

CREATE TRIGGER minimum_modif BEFORE UPDATE ON versement_minimum
BEGIN
    SELECT RAISE(ABORT, 'Ce versement minimum a déjà servi à calculer des salaires')
    WHERE EXISTS (SELECT 1 FROM tournee WHERE moto_id IN (OLD.moto_id, NEW.moto_id)
                  AND date(debut) >= min(OLD.date_effet, NEW.date_effet));
END;

CREATE TRIGGER minimum_suppr BEFORE DELETE ON versement_minimum
BEGIN
    SELECT RAISE(ABORT, 'Ce versement minimum a déjà servi à calculer des salaires')
    WHERE EXISTS (SELECT 1 FROM tournee WHERE moto_id = OLD.moto_id AND date(debut) >= OLD.date_effet);
END;

-- ===================== Vues =====================

CREATE VIEW v_tournee AS
SELECT t.id, date(t.debut) AS jour, t.debut, t.fin,
       t.moto_id, m.immatriculation, t.livreur_id, l.nom AS livreur,
       d.nom AS depot, z.nom AS zone, tr.distance_km,
       t.recette, t.carburant, t.recette - t.carburant AS benefice
FROM tournee t
JOIN moto m ON m.id = t.moto_id
JOIN livreur l ON l.id = t.livreur_id
JOIN trajet tr ON tr.id = t.trajet_id
JOIN depot d ON d.id = tr.depot_id
JOIN zone z ON z.id = tr.zone_id;

-- 1. Liste par jour des motos et du livreur
CREATE VIEW v_journee AS
SELECT jour, moto_id, immatriculation, livreur_id, livreur,
       COUNT(*) AS nb_tournees,
       SUM(distance_km) AS km,
       SUM(recette) AS recette,
       SUM(carburant) AS carburant
FROM v_tournee
GROUP BY jour, moto_id, livreur_id;

-- 2. Bénéfice par moto
CREATE VIEW v_benefice_moto AS
SELECT m.id AS moto_id, m.immatriculation,
       COALESCE(SUM(t.recette), 0) AS recette,
       COALESCE(SUM(t.carburant), 0) AS carburant,
       COALESCE(SUM(t.recette - t.carburant), 0) AS benefice
FROM moto m
LEFT JOIN tournee t ON t.moto_id = m.id
GROUP BY m.id;

-- 3. Bénéfice par jour
CREATE VIEW v_benefice_jour AS
SELECT jour, SUM(recette) AS recette, SUM(carburant) AS carburant, SUM(benefice) AS benefice
FROM v_tournee
GROUP BY jour;

-- 4. Tournées les plus rentables de chaque jour (ex aequo compris)
CREATE VIEW v_meilleure_tournee AS
SELECT * FROM (
    SELECT v.*, RANK() OVER (PARTITION BY jour ORDER BY benefice DESC) AS rang
    FROM v_tournee v
) WHERE rang = 1;

-- Un jour de panne par ligne (panne en cours : comptée jusqu'à aujourd'hui)
CREATE VIEW v_jour_panne AS
WITH RECURSIVE j(moto_id, jour, dernier) AS (
    SELECT moto_id, date_debut,
           COALESCE(date_fin, max(date_debut, date('now', 'localtime')))
    FROM panne
    UNION ALL
    SELECT moto_id, date(jour, '+1 day'), dernier FROM j WHERE jour < dernier
)
SELECT moto_id, jour FROM j;

-- Taux de panne par mois et par moto (25 jours de travail par mois, plafonné à 100 %)
CREATE VIEW v_taux_panne AS
WITH mois(mois) AS (
    SELECT strftime('%Y-%m', debut) FROM tournee
    UNION
    SELECT strftime('%Y-%m', jour) FROM v_jour_panne
)
SELECT mois.mois, m.id AS moto_id, m.immatriculation,
       COUNT(p.jour) AS jours_panne,
       ROUND(min(COUNT(p.jour), 25) * 100.0 / 25, 2) AS taux
FROM mois
CROSS JOIN moto m
LEFT JOIN v_jour_panne p ON p.moto_id = m.id AND strftime('%Y-%m', p.jour) = mois.mois
GROUP BY mois.mois, m.id;

-- Salaire journalier : on applique les valeurs en vigueur le jour travaillé
CREATE VIEW v_salaire AS
SELECT jour, livreur_id, livreur, moto_id, immatriculation, versement, minimum, taux,
       CAST(ROUND(versement * taux / 100.0) AS INTEGER) AS salaire
FROM (
    SELECT x.*,
           CASE WHEN x.versement >= x.minimum THEN s.taux_atteint ELSE s.taux_non_atteint END AS taux
    FROM (
        SELECT j.jour, j.livreur_id, j.livreur, j.moto_id, j.immatriculation,
               j.recette AS versement,
               (SELECT v.montant FROM versement_minimum v
                 WHERE v.moto_id = j.moto_id AND v.date_effet <= j.jour
                 ORDER BY v.date_effet DESC LIMIT 1) AS minimum
        FROM v_journee j
    ) x
    JOIN parametre_salaire s ON s.date_effet =
         (SELECT MAX(date_effet) FROM parametre_salaire WHERE date_effet <= x.jour)
);
