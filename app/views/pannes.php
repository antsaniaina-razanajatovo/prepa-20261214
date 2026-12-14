<h2>Motos disponibles à une date</h2>
<form class="saisie" method="get" action="<?= url('/pannes') ?>">
    <label>Date <input type="date" name="date" value="<?= h($date) ?>" required></label>
    <button>Voir</button>
</form>
<ul>
    <?php foreach ($disponibles as $m): ?><li><?= h($m['immatriculation']) ?> — <?= h($m['modele']) ?></li><?php endforeach ?>
    <?php if (!$disponibles): ?><li>Aucune moto disponible.</li><?php endif ?>
</ul>

<h2>Signaler une panne</h2>
<form class="saisie" method="post" action="<?= url('/pannes') ?>">
    <label>Moto
        <select name="moto_id" required>
            <?php foreach ($motos as $m): ?><option value="<?= $m['id'] ?>"><?= h($m['immatriculation']) ?></option><?php endforeach ?>
        </select>
    </label>
    <label>Début <input type="date" name="date_debut" required></label>
    <label>Fin (vide = en cours) <input type="date" name="date_fin"></label>
    <label>Motif <input type="text" name="motif"></label>
    <button>Enregistrer</button>
</form>

<h2>Périodes de panne</h2>
<table>
    <tr><th>Moto</th><th>Début</th><th>Fin</th><th>Motif</th></tr>
    <?php foreach ($pannes as $p): ?>
    <tr>
        <td><?= h($p['immatriculation']) ?></td>
        <td><?= h($p['date_debut']) ?></td>
        <td>
            <?php if ($p['date_fin']): ?><?= h($p['date_fin']) ?><?php else: ?>
            <form method="post" action="<?= url('/pannes/' . $p['id'] . '/fin') ?>">
                <input type="date" name="date_fin" min="<?= h($p['date_debut']) ?>" required>
                <button>Terminer</button>
            </form>
            <?php endif ?>
        </td>
        <td><?= h($p['motif']) ?></td>
    </tr>
    <?php endforeach ?>
</table>

<h2>Taux de panne par mois (base : 25 jours de travail)</h2>
<table>
    <tr><th>Mois</th><th>Moto</th><th>Jours en panne</th><th>Taux</th></tr>
    <?php foreach ($taux as $t): ?>
    <tr><td><?= h($t['mois']) ?></td><td><?= h($t['immatriculation']) ?></td>
        <td class="n"><?= h($t['jours_panne']) ?></td><td class="n"><?= h($t['taux']) ?> %</td></tr>
    <?php endforeach ?>
</table>
