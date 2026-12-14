<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($titre) ?> - Livraison moto</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; color: #222; }
        nav { background: #1f3a5f; padding: 12px 24px; }
        nav a { color: #fff; margin-right: 20px; text-decoration: none; }
        main { max-width: 1000px; margin: 0 auto; padding: 0 24px 40px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 6px 10px; text-align: left; }
        th { background: #eef2f7; }
        td.n { text-align: right; white-space: nowrap; }
        form.saisie { display: flex; flex-wrap: wrap; gap: 10px; align-items: end; margin-bottom: 16px; }
        form.saisie label { display: flex; flex-direction: column; font-size: 13px; }
        .erreur { background: #fde8e8; border: 1px solid #c0392b; padding: 10px; margin-top: 16px; }
    </style>
</head>
<body>
<nav>
    <a href="<?= url('/') ?>">Par jour</a>
    <a href="<?= url('/tournees') ?>">Tournées</a>
    <a href="<?= url('/benefices') ?>">Bénéfices</a>
    <a href="<?= url('/pannes') ?>">Pannes</a>
    <a href="<?= url('/salaires') ?>">Salaires</a>
</nav>
<main>
    <h1><?= h($titre) ?></h1>
    <?php if ($erreur): ?><p class="erreur"><?= h($erreur) ?></p><?php endif ?>
    <?= $contenu ?>
</main>
</body>
</html>
