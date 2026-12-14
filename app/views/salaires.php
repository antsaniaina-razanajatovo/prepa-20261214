<h2>Salaire journalier</h2>
<table>
    <tr><th>Jour</th><th>Livreur</th><th>Moto</th><th>Versement</th><th>Minimum</th><th>Taux</th><th>Salaire</th></tr>
    <?php foreach ($salaires as $s): ?>
    <tr><td><?= h($s['jour']) ?></td><td><?= h($s['livreur']) ?></td><td><?= h($s['immatriculation']) ?></td>
        <td class="n"><?= ar($s['versement']) ?></td><td class="n"><?= ar($s['minimum']) ?></td>
        <td class="n"><?= h($s['taux']) ?> %</td><td class="n"><?= ar($s['salaire']) ?></td></tr>
    <?php endforeach ?>
</table>

<p>Une nouvelle valeur ne s'applique qu'à partir de sa date d'effet : les anciens salaires ne changent pas.</p>

<h2>Modifier les pourcentages</h2>
<form class="saisie" method="post" action="<?= url('/salaires/taux') ?>">
    <label>À partir du <input type="date" name="date_effet" value="<?= h($dateEffet) ?>" required></label>
    <label>% si minimum atteint <input type="number" name="taux_atteint" min="0" max="100" step="0.01" required></label>
    <label>% sinon <input type="number" name="taux_non_atteint" min="0" max="100" step="0.01" required></label>
    <button>Enregistrer</button>
</form>
<table>
    <tr><th>Date d'effet</th><th>Minimum atteint</th><th>Minimum non atteint</th></tr>
    <?php foreach ($taux as $t): ?>
    <tr><td><?= h($t['date_effet']) ?></td><td class="n"><?= h($t['taux_atteint']) ?> %</td>
        <td class="n"><?= h($t['taux_non_atteint']) ?> %</td></tr>
    <?php endforeach ?>
</table>

<h2>Versement minimum par moto</h2>
<form class="saisie" method="post" action="<?= url('/salaires/minimum') ?>">
    <label>Moto
        <select name="moto_id" required>
            <?php foreach ($motos as $m): ?><option value="<?= $m['id'] ?>"><?= h($m['immatriculation']) ?></option><?php endforeach ?>
        </select>
    </label>
    <label>À partir du <input type="date" name="date_effet" value="<?= h($dateEffet) ?>" required></label>
    <label>Montant (Ar) <input type="number" name="montant" min="0" step="1" required></label>
    <button>Enregistrer</button>
</form>
<table>
    <tr><th>Moto</th><th>Date d'effet</th><th>Versement minimum</th></tr>
    <?php foreach ($minimums as $v): ?>
    <tr><td><?= h($v['immatriculation']) ?></td><td><?= h($v['date_effet']) ?></td><td class="n"><?= ar($v['montant']) ?></td></tr>
    <?php endforeach ?>
</table>
