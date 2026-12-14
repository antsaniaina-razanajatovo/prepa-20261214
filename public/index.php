<?php
require __DIR__ . '/../lib/flight/autoload.php';
require __DIR__ . '/../app/models.php';
require __DIR__ . '/../app/controllers.php';

date_default_timezone_set('Indian/Antananarivo');

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../database/livraison.db'], function (PDO $db) {
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
});

// Aides pour les vues
function h($texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES);
}

function ar($montant): string
{
    return number_format((float) $montant, 0, ',', ' ') . ' Ar';
}

function url(string $chemin): string
{
    return rtrim(Flight::request()->base, '/') . $chemin;
}

Flight::route('GET /', 'pageJournees');
Flight::route('GET /benefices', 'pageBenefices');
Flight::route('GET /tournees', 'pageTournees');
Flight::route('GET /pannes', 'pagePannes');
Flight::route('GET /salaires', 'pageSalaires');

Flight::route('POST /tournees', function () {
    enregistrer('/tournees', fn($d) => ajouterTournee(db(), $d));
});
Flight::route('POST /tournees/@id:[0-9]+/supprimer', function ($id) {
    enregistrer('/tournees', fn() => supprimerTournee(db(), (int) $id));
});
Flight::route('POST /pannes', function () {
    enregistrer('/pannes', fn($d) => ajouterPanne(db(), $d));
});
Flight::route('POST /pannes/@id:[0-9]+/fin', function ($id) {
    enregistrer('/pannes', fn($d) => terminerPanne(db(), (int) $id, $d['date_fin']));
});
Flight::route('POST /salaires/taux', function () {
    enregistrer('/salaires', fn($d) => enregistrerTaux(db(), $d));
});
Flight::route('POST /salaires/minimum', function () {
    enregistrer('/salaires', fn($d) => enregistrerMinimum(db(), $d));
});

Flight::start();
