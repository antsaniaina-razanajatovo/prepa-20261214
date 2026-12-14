<?php
// Contrôleur : une fonction par page ou action

function db(): PDO
{
    return Flight::db();
}

function afficher(string $vue, string $titre, array $donnees): void
{
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre, 'erreur' => Flight::request()->query['erreur']]);
}

// Exécute une saisie puis revient à la page, avec le message d'erreur s'il y en a une
function enregistrer(string $retour, callable $action): void
{
    try {
        $action(Flight::request()->data->getData());
        Flight::redirect($retour);
    } catch (PDOException $e) {
        // errorInfo[2] contient le message du trigger ou de la contrainte
        $message = $e->errorInfo[2] ?? $e->getMessage();
        if (str_contains($message, 'CHECK constraint')) {
            $message = 'Valeur invalide (vérifiez les dates, les heures et les montants)';
        }
        Flight::redirect($retour . '?erreur=' . urlencode($message));
    }
}

function pageJournees(): void
{
    $jour = (string) (Flight::request()->query['jour'] ?? '');
    afficher('journees', 'Motos et livreurs par jour', ['jour' => $jour, 'lignes' => journees(db(), $jour)]);
}

function pageBenefices(): void
{
    afficher('benefices', 'Bénéfices', [
        'parMoto' => beneficesParMoto(db()),
        'parJour' => beneficesParJour(db()),
        'meilleures' => meilleuresTournees(db()),
    ]);
}

function pageTournees(): void
{
    afficher('tournees', 'Tournées', [
        'motos' => motos(db()),
        'livreurs' => livreurs(db()),
        'trajets' => trajets(db()),
        'tournees' => tournees(db()),
    ]);
}

function pagePannes(): void
{
    $date = (string) (Flight::request()->query['date'] ?? '') ?: date('Y-m-d');
    afficher('pannes', 'Pannes et disponibilité', [
        'date' => $date,
        'motos' => motos(db()),
        'disponibles' => motosDisponibles(db(), $date),
        'pannes' => pannes(db()),
        'taux' => tauxPannes(db()),
    ]);
}

function pageSalaires(): void
{
    afficher('salaires', 'Salaires des livreurs', [
        'salaires' => salaires(db()),
        'taux' => historiqueTaux(db()),
        'minimums' => historiqueMinimums(db()),
        'motos' => motos(db()),
        'dateEffet' => prochaineDateEffet(db()),
    ]);
}
