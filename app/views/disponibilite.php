<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tracteurs disponibles</title>
</head>
<body>

    <h1>Liste des tracteurs disponibles</h1>

    <form method="GET" action="/disponibilite">
        <label>Choisir une date :</label>
        <input type="date" name="date"
               value="<?= htmlspecialchars($date) ?>" required>
        <button type="submit">Rechercher</button>
    </form>

    <br>

    <h2>Résultat pour le <?= htmlspecialchars($date) ?></h2>

    <?php if (!empty($tracteurs)): ?>

        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>Immatriculation</th>
                <th>Modèle</th>
            </tr>

            <?php foreach ($tracteurs as $tracteur): ?>
                <tr>
                    <td><?= htmlspecialchars($tracteur['immatriculation']) ?></td>
                    <td><?= htmlspecialchars($tracteur['modele']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

    <?php else: ?>

        <p>Aucun tracteur disponible pour cette date.</p>

    <?php endif; ?>

    <br>
    <a href="/">Retour</a>

</body>
</html>