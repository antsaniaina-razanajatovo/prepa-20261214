<h2>Saisir une tournée</h2>
<form class="saisie" method="post" action="<?= url('/tournees') ?>">
    <label>Moto
        <select name="moto_id" required>
            <?php foreach ($motos as $m): ?><option value="<?= $m['id'] ?>"><?= h($m['immatriculation']) ?></option><?php endforeach ?>
        </select>
    </label>
    <label>Livreur
        <select name="livreur_id" required>
            <?php foreach ($livreurs as $l): ?><option value="<?= $l['id'] ?>"><?= h($l['nom']) ?></option><?php endforeach ?>
        </select>
    </label>
    <label>Dépôt → zone
        <select name="trajet_id" required>
            <?php foreach ($trajets as $t): ?>
            <option value="<?= $t['id'] ?>"><?= h($t['depot']) ?> → <?= h($t['zone']) ?> (<?= h($t['distance_km']) ?> km)</option>
            <?php endforeach ?>
        </select>
    </label>
    <label>Début <input type="datetime-local" name="debut" required></label>
    <label>Fin <input type="datetime-local" name="fin" required></label>
    <label>Recette (Ar) <input type="number" name="recette" min="0" step="1" required></label>
    <label>Carburant (Ar) <input type="number" name="carburant" min="0" step="1" required></label>
    <button>Enregistrer</button>
</form>

<h2>Tournées enregistrées</h2>
<table>
    <tr><th>Début</th><th>Fin</th><th>Moto</th><th>Livreur</th><th>Trajet</th><th>Km</th><th>Recette</th><th>Carburant</th><th></th></tr>
    <?php foreach ($tournees as $t): ?>
    <tr>
        <td><?= h($t['debut']) ?></td><td><?= h($t['fin']) ?></td>
        <td><?= h($t['immatriculation']) ?></td><td><?= h($t['livreur']) ?></td>
        <td><?= h($t['depot']) ?> → <?= h($t['zone']) ?></td>
        <td class="n"><?= h($t['distance_km']) ?></td>
        <td class="n"><?= ar($t['recette']) ?></td><td class="n"><?= ar($t['carburant']) ?></td>
        <td>
            <form method="post" action="<?= url('/tournees/' . $t['id'] . '/supprimer') ?>"
                  onsubmit="return confirm('Supprimer cette tournée ?')">
                <button>Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach ?>
</table>
