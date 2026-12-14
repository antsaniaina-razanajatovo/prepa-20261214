<?php
// (Re)crée database/livraison.db avec les données de test : php database/init.php
require __DIR__ . '/../app/models.php';

$fichier = __DIR__ . '/livraison.db';
if (file_exists($fichier)) {
    unlink($fichier);
}
creerBase(connexion($fichier));
echo "Base créée : $fichier\n";
