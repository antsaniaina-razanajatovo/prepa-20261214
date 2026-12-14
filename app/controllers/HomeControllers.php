<?php
namespace App\controllers;

use Flight;

class HomeController
{
    public static function index()
    {
        $dbOk = true;
        $message = 'Connexion à la base réussie';

        try {
            Flight::db()->query('SELECT 1');
        } catch (\Throwable $e) {
            $dbOk = false;
            $message = 'Erreur de connexion : ' . $e->getMessage();
        }

        Flight::render('home', [
            'dbOk'    => $dbOk,
            'message' => $message,
        ]);
    }
}