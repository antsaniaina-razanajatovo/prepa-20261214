<p>Bénéfice = recette − carburant.</p>

<h2>Bénéfice total par moto</h2>
<table>
    <tr><th>Moto</th><th>Recette</th><th>Carburant</th><th>Bénéfice</th></tr>
    <?php foreach ($parMoto as $l): ?>
    <tr><td><?= h($l['immatriculation']) ?></td><td class="n"><?= ar($l['recette']) ?></td>
        <td class="n"><?= ar($l['carburant']) ?></td><td class="n"><?= ar($l['benefice']) ?></td></tr>
    <?php endforeach ?>
</table>

<h2>Bénéfice total par jour</h2>
<table>
    <tr><th>Jour</th><th>Recette</th><th>Carburant</th><th>Bénéfice</th></tr>
    <?php foreach ($parJour as $l): ?>
    <tr><td><?= h($l['jour']) ?></td><td class="n"><?= ar($l['recette']) ?></td>
        <td class="n"><?= ar($l['carburant']) ?></td><td class="n"><?= ar($l['benefice']) ?></td></tr>
    <?php endforeach ?>
</table>

<h2>Tournées les plus rentables par jour</h2>
<table>
    <tr><th>Jour</th><th>Début</th><th>Moto</th><th>Livreur</th><th>Trajet</th><th>Bénéfice</th></tr>
    <?php foreach ($meilleures as $l): ?>
    <tr><td><?= h($l['jour']) ?></td><td><?= h(substr($l['debut'], 11)) ?></td>
        <td><?= h($l['immatriculation']) ?></td><td><?= h($l['livreur']) ?></td>
        <td><?= h($l['depot']) ?> → <?= h($l['zone']) ?></td><td class="n"><?= ar($l['benefice']) ?></td></tr>
    <?php endforeach ?>
</table>
