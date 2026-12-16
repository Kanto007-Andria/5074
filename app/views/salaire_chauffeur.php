<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Salaire journalier des chauffeurs</title>
</head>
<body>

    <p>
        <a href="/">Accueil</a> |
        <a href="/ajouter">Ajouter intervention</a> |
        <a href="/liste_jour">Liste par jour</a> |
        <a href="/salaire_chauffeur">Salaire chauffeurs</a>
    </p>
    <hr>

    <h2>Modifier les pourcentages de salaire</h2>
    <form action="/modifier-pourcentages" method="POST">
        <p>Date d'application : <input type="date" name="date_application" value="<?= date('Y-m-d') ?>" required></p>
        <p>Pourcentage bas : <input type="number" step="0.1" name="pourcentage_bas" placeholder="6" required> %</p>
        <p>Pourcentage haut : <input type="number" step="0.1" name="pourcentage_haut" placeholder="20" required> %</p>
        <input type="submit" value="Modifier les pourcentages">
    </form>

    <hr>

    <h2>Salaire journalier des chauffeurs</h2>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Date</th>
                <th>Chauffeur</th>
                <th>Tracteur</th>
                <th>Recette journalière</th>
                <th>Recette minimum</th>
                <th>Pourcentage appliqué</th>
                <th>Salaire</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($salaires as $s): ?>
                <tr>
                    <td><?= $s['date_jour'] ?></td>
                    <td><?= $s['chauffeur'] ?></td>
                    <td><?= $s['immatriculation'] ?></td>
                    <td><?= $s['recette_journaliere'] ?> Ar</td>
                    <td><?= $s['recette_minimum'] ?> Ar</td>
                    <td><?= $s['pourcentage_applique'] ?> %</td>
                    <td><strong><?= $s['salaire'] ?> Ar</strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
