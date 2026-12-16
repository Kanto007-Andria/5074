<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Salaires des chauffeurs</title>
</head>
<body>

    <h1>Calcul des salaires des chauffeurs</h1>

    <?php if (!empty($salaires)): ?>

        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>Date</th>
                <th>Chauffeur</th>
                <th>Tracteur</th>
                <th>Recette journalière</th>
                <th>Recette minimum</th>
                <th>Pourcentage appliqué</th>
                <th>Salaire</th>
            </tr>

            <?php foreach ($salaires as $salaire): ?>
                <tr>
                    <td><?= htmlspecialchars($salaire['date_jour']) ?></td>

                    <td><?= htmlspecialchars($salaire['chauffeur']) ?></td>

                    <td><?= htmlspecialchars($salaire['immatriculation']) ?></td>

                    <td>
                        <?= number_format($salaire['recette_journaliere'], 0, ',', ' ') ?> Ar
                    </td>

                    <td>
                        <?= number_format($salaire['recette_minimum'], 0, ',', ' ') ?> Ar
                    </td>

                    <td>
                        <?= htmlspecialchars($salaire['pourcentage_applique']) ?> %
                    </td>

                    <td>
                        <?= number_format($salaire['salaire'], 0, ',', ' ') ?> Ar
                    </td>
                </tr>
            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Aucun salaire disponible.</p>

    <?php endif; ?>

    <hr>

    <h2>Modifier les pourcentages du salaire</h2>

    <form method="POST" action="/modifier-pourcentages">

        <label>Date d'application :</label>

        <input type="date" name="date_application" required>

        <br><br>

        <label>Pourcentage bas (si recette inférieure au minimum) :</label>

        <input type="number" name="pourcentage_bas"
               min="0" max="100" step="0.01" value="6" required>

        <br><br>

        <label>Pourcentage haut (si recette atteint le minimum) :</label>

        <input type="number" name="pourcentage_haut"
               min="0" max="100" step="0.01" value="20" required>

        <br><br>

        <button type="submit">Modifier les pourcentages</button>

    </form>

    <hr>

    <h2>Modifier la recette minimum d'un tracteur</h2>

    <form method="POST" action="/modifier-recette-minimum">

        <label>Choisir un tracteur :</label>

        <select name="id_tracteur" required>
            <option value="">-- Choisir --</option>

            <?php foreach ($tracteurs as $tracteur): ?>
                <option value="<?= $tracteur['id'] ?>">
                    <?= htmlspecialchars($tracteur['immatriculation']) ?>
                    - <?= htmlspecialchars($tracteur['modele']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <br><br>

        <label>Nouvelle recette minimum :</label>

        <input type="number" name="recette_minimum"
               min="0" step="1000" required>

        <button type="submit">Modifier</button>

    </form>

    <br>

    <a href="/">Retour </a>

</body>
</html>