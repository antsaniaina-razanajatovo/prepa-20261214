<?php
// Vérifications sur une base en mémoire : php tests/test.php
require __DIR__ . '/../app/models.php';

$db = connexion(':memory:');
creerBase($db);
$echecs = 0;

function verifier(string $nom, bool $ok): void
{
    global $echecs;
    echo ($ok ? '[OK]    ' : '[ECHEC] ') . $nom . "\n";
    $echecs += $ok ? 0 : 1;
}

function refuse(callable $action): bool
{
    try {
        $action();
        return false;
    } catch (PDOException $e) {
        return true;
    }
}

function salaireDe(PDO $db, string $jour, int $livreur): int
{
    return (int) lire($db, 'SELECT salaire FROM v_salaire WHERE jour = ? AND livreur_id = ?', [$jour, $livreur])[0]['salaire'];
}

$tournee = ['moto_id' => 1, 'livreur_id' => 1, 'trajet_id' => 1, 'debut' => '2026-12-11 08:00',
            'fin' => '2026-12-11 09:00', 'recette' => 10000, 'carburant' => 2000];

// Salaires (calculés à la main d'après data.sql)
verifier('minimum atteint : 45 000 x 25 % = 11 250', salaireDe($db, '2026-11-25', 1) === 11250);
verifier('minimum non atteint : 27 000 x 8 % = 2 160', salaireDe($db, '2026-11-25', 2) === 2160);
verifier('nouveaux taux : 45 000 < 50 000 -> 10 % = 4 500', salaireDe($db, '2026-12-01', 1) === 4500);
verifier('versement égal ou supérieur : 52 000 x 30 % = 15 600', salaireDe($db, '2026-12-10', 4) === 15600);

$avant = salaires($db);
enregistrerTaux($db, ['date_effet' => '2027-01-01', 'taux_atteint' => 40, 'taux_non_atteint' => 15]);
enregistrerMinimum($db, ['moto_id' => 1, 'date_effet' => '2027-01-01', 'montant' => 90000]);
verifier('anciens salaires inchangés après modification', salaires($db) === $avant);

enregistrerTaux($db, ['date_effet' => '2027-01-01', 'taux_atteint' => 35, 'taux_non_atteint' => 12]);
verifier('un taux pas encore utilisé peut être corrigé', (float) historiqueTaux($db)[0]['taux_atteint'] === 35.0);
verifier('taux rétroactif refusé', refuse(fn() => enregistrerTaux($db,
    ['date_effet' => '2026-11-01', 'taux_atteint' => 50, 'taux_non_atteint' => 20])));
verifier('taux déjà utilisé non modifiable', refuse(fn() => enregistrerTaux($db,
    ['date_effet' => '2026-12-01', 'taux_atteint' => 50, 'taux_non_atteint' => 20])));
verifier('minimum rétroactif refusé', refuse(fn() => enregistrerMinimum($db,
    ['moto_id' => 1, 'date_effet' => '2026-11-01', 'montant' => 1])));

// Règles des tournées et des pannes
ajouterTournee($db, $tournee);
verifier('chevauchement de moto refusé', refuse(fn() => ajouterTournee($db, ['livreur_id' => 2] + $tournee)));
verifier('changement de moto dans la journée refusé', refuse(fn() => ajouterTournee($db,
    ['moto_id' => 2, 'debut' => '2026-12-11 10:00', 'fin' => '2026-12-11 11:00'] + $tournee)));
verifier('moto en panne refusée', refuse(fn() => ajouterTournee($db,
    ['moto_id' => 4, 'livreur_id' => 2] + $tournee)));
verifier('fin avant début refusée', refuse(fn() => ajouterTournee($db,
    ['moto_id' => 2, 'livreur_id' => 2, 'fin' => '2026-12-11 07:00'] + $tournee)));
verifier('montant négatif refusé', refuse(fn() => ajouterTournee($db,
    ['moto_id' => 2, 'livreur_id' => 2, 'recette' => -1] + $tournee)));
verifier('panne sur un jour travaillé refusée', refuse(fn() => ajouterPanne($db,
    ['moto_id' => 1, 'date_debut' => '2026-12-11', 'date_fin' => '', 'motif' => ''])));

// Disponibilité et taux de panne
$dispo = array_column(motosDisponibles($db, '2026-11-12'), 'id');
verifier('moto 3 indisponible le 12/11', !in_array(3, array_map('intval', $dispo), true));
$taux = lire($db, "SELECT moto_id, jours_panne, taux FROM v_taux_panne WHERE mois = '2026-11' ORDER BY moto_id");
verifier('novembre : moto 3 = 5 jours = 20 %', (float) $taux[2]['taux'] === 20.0);
verifier('panne à cheval : moto 2 = 3 jours en novembre = 12 %', (float) $taux[1]['taux'] === 12.0);

echo $echecs ? "\n$echecs échec(s)\n" : "\nTout est correct\n";
exit($echecs ? 1 : 0);
