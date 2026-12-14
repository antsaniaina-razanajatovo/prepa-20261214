<form class="saisie" method="get" action="<?= url('/') ?>">
    <label>Jour <input type="date" name="jour" value="<?= h($jour) ?>"></label>
    <button>Filtrer</button>
    <a href="<?= url('/') ?>">Tous les jours</a>
</form>
<table>
    <tr><th>Jour</th><th>Moto</th><th>Livreur</th><th>Tournées</th><th>Km effectués</th><th>Recette</th><th>Carburant</th></tr>
    <?php foreach ($lignes as $l): ?>
    <tr>
        <td><?= h($l['jour']) ?></td>
        <td><?= h($l['immatriculation']) ?></td>
        <td><?= h($l['livreur']) ?></td>
        <td class="n"><?= h($l['nb_tournees']) ?></td>
        <td class="n"><?= h($l['km']) ?> km</td>
        <td class="n"><?= ar($l['recette']) ?></td>
        <td class="n"><?= ar($l['carburant']) ?></td>
    </tr>
    <?php endforeach ?>
    <?php if (!$lignes): ?><tr><td colspan="7">Aucune tournée.</td></tr><?php endif ?>
</table>
