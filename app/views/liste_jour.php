<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste par jour</title>
</head>
<body>

    <h2>Liste par jour des tracteurs et chauffeurs</h2>

    <form action="/liste_jour" method="GET">
        <p>Filtrer par date : <input type="date" name="date" value="<?= $date ?>">
        <input type="submit" value="Filtrer">
        <a href="/liste_jour">Tout afficher</a></p>
    </form>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Date</th>
                <th>Tracteur</th>
                <th>Chauffeur</th>
                <th>Hectares travaillés</th>
                <th>Montant recette</th>
                <th>Montant gasoil</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($liste as $l): ?>
                <tr>
                    <td><?= $l['date_jour'] ?></td>
                    <td><?= $l['immatriculation'] ?> - <?= $l['modele'] ?></td>
                    <td><?= $l['chauffeur'] ?></td>
                    <td><?= $l['hectares_travailles'] ?? 0 ?> ha</td>
                    <td><?= $l['montant_recette'] ?? 0 ?> Ar</td>
                    <td><?= $l['montant_gasoil'] ?? 0 ?> Ar</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
