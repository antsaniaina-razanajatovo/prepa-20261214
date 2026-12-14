<?php
// Modèle : tous les accès à la base SQLite

function connexion(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    return $db;
}

function creerBase(PDO $db): void
{
    $db->exec(file_get_contents(__DIR__ . '/../database/schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/../database/data.sql'));
}

function lire(PDO $db, string $sql, array $params = []): array
{
    $requete = $db->prepare($sql);
    $requete->execute($params);
    return $requete->fetchAll();
}

function ecrire(PDO $db, string $sql, array $params): void
{
    $db->prepare($sql)->execute($params);
}

// ---------- Listes pour les formulaires ----------

function motos(PDO $db): array
{
    return lire($db, 'SELECT * FROM moto ORDER BY immatriculation');
}

function livreurs(PDO $db): array
{
    return lire($db, 'SELECT * FROM livreur ORDER BY nom');
}

function trajets(PDO $db): array
{
    return lire($db, 'SELECT t.id, d.nom AS depot, z.nom AS zone, t.distance_km FROM trajet t
                      JOIN depot d ON d.id = t.depot_id JOIN zone z ON z.id = t.zone_id
                      ORDER BY d.nom, z.nom');
}

// ---------- Tournées et bénéfices ----------

function journees(PDO $db, string $jour = ''): array
{
    return lire($db, "SELECT * FROM v_journee WHERE ? = '' OR jour = ?
                      ORDER BY jour DESC, immatriculation", [$jour, $jour]);
}

function tournees(PDO $db): array
{
    return lire($db, 'SELECT * FROM v_tournee ORDER BY debut DESC');
}

function beneficesParMoto(PDO $db): array
{
    return lire($db, 'SELECT * FROM v_benefice_moto ORDER BY benefice DESC');
}

function beneficesParJour(PDO $db): array
{
    return lire($db, 'SELECT * FROM v_benefice_jour ORDER BY jour DESC');
}

function meilleuresTournees(PDO $db): array
{
    return lire($db, 'SELECT * FROM v_meilleure_tournee ORDER BY jour DESC');
}

function ajouterTournee(PDO $db, array $d): void
{
    ecrire($db, 'INSERT INTO tournee (moto_id, livreur_id, trajet_id, debut, fin, recette, carburant)
                 VALUES (?, ?, ?, ?, ?, ?, ?)', [
        $d['moto_id'], $d['livreur_id'], $d['trajet_id'],
        // un champ datetime-local envoie "AAAA-MM-JJTHH:MM"
        str_replace('T', ' ', $d['debut']), str_replace('T', ' ', $d['fin']),
        $d['recette'], $d['carburant'],
    ]);
}

function supprimerTournee(PDO $db, int $id): void
{
    ecrire($db, 'DELETE FROM tournee WHERE id = ?', [$id]);
}

// ---------- Pannes ----------

function pannes(PDO $db): array
{
    return lire($db, 'SELECT p.*, m.immatriculation FROM panne p JOIN moto m ON m.id = p.moto_id
                      ORDER BY p.date_debut DESC');
}

function motosDisponibles(PDO $db, string $date): array
{
    return lire($db, 'SELECT m.* FROM moto m WHERE NOT EXISTS (
                          SELECT 1 FROM panne p WHERE p.moto_id = m.id AND p.date_debut <= ?
                          AND (p.date_fin IS NULL OR p.date_fin >= ?))
                      ORDER BY m.immatriculation', [$date, $date]);
}

function tauxPannes(PDO $db): array
{
    return lire($db, 'SELECT * FROM v_taux_panne ORDER BY mois DESC, immatriculation');
}

function ajouterPanne(PDO $db, array $d): void
{
    ecrire($db, 'INSERT INTO panne (moto_id, date_debut, date_fin, motif) VALUES (?, ?, ?, ?)', [
        $d['moto_id'], $d['date_debut'], $d['date_fin'] ?: null, trim($d['motif']),
    ]);
}

function terminerPanne(PDO $db, int $id, string $dateFin): void
{
    ecrire($db, 'UPDATE panne SET date_fin = ? WHERE id = ?', [$dateFin, $id]);
}

// ---------- Salaires ----------

function salaires(PDO $db): array
{
    return lire($db, 'SELECT * FROM v_salaire ORDER BY jour DESC, livreur');
}

function historiqueTaux(PDO $db): array
{
    return lire($db, 'SELECT * FROM parametre_salaire ORDER BY date_effet DESC');
}

function historiqueMinimums(PDO $db): array
{
    return lire($db, 'SELECT v.*, m.immatriculation FROM versement_minimum v
                      JOIN moto m ON m.id = v.moto_id ORDER BY m.immatriculation, v.date_effet DESC');
}

// Première date à partir de laquelle un changement ne touche aucun ancien salaire
function prochaineDateEffet(PDO $db): string
{
    $ligne = lire($db, "SELECT max(date('now', 'localtime'),
                        COALESCE(date(MAX(debut), '+1 day'), '0000-01-01')) AS d FROM tournee");
    return $ligne[0]['d'];
}

// UPDATE puis INSERT : un UPSERT déclencherait le trigger d'ajout même pour une correction
function enregistrerTaux(PDO $db, array $d): void
{
    $valeurs = [$d['taux_atteint'], $d['taux_non_atteint'], $d['date_effet']];
    $existe = lire($db, 'SELECT 1 FROM parametre_salaire WHERE date_effet = ?', [$d['date_effet']]);
    ecrire($db, $existe
        ? 'UPDATE parametre_salaire SET taux_atteint = ?, taux_non_atteint = ? WHERE date_effet = ?'
        : 'INSERT INTO parametre_salaire (taux_atteint, taux_non_atteint, date_effet) VALUES (?, ?, ?)', $valeurs);
}

function enregistrerMinimum(PDO $db, array $d): void
{
    $valeurs = [$d['montant'], $d['moto_id'], $d['date_effet']];
    $existe = lire($db, 'SELECT 1 FROM versement_minimum WHERE moto_id = ? AND date_effet = ?',
        [$d['moto_id'], $d['date_effet']]);
    ecrire($db, $existe
        ? 'UPDATE versement_minimum SET montant = ? WHERE moto_id = ? AND date_effet = ?'
        : 'INSERT INTO versement_minimum (montant, moto_id, date_effet) VALUES (?, ?, ?)', $valeurs);
}
