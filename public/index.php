<?php
require __DIR__ . '/../vendor/autoload.php';

use App\controllers\HomeController;

// Chemin des vues
Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Connexion à MySQL (créée au premier appel de Flight::db())
$config = require __DIR__ . '/../app/config/database.php';
Flight::register('db', PDO::class, [
    "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}",
    $config['user'],
    $config['password'],
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ],
]);

// Routes
Flight::route('GET /', [HomeController::class, 'index']);

Flight::start();