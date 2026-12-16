<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coopérative Agricole</title>
</head>
<body>
    <h2>Liste par jour des tracteurs et chauffeurs</h2>

    <table border="1" cellpadding="8" cellspacing="0">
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
            <?php foreach ($listeParJour as $ligne): ?>
            <tr>
                <td><?php echo htmlspecialchars($ligne['date_jour']); ?></td>
                <td><?php echo htmlspecialchars($ligne['immatriculation'] . ' - ' . $ligne['modele']); ?></td>
                <td><?php echo htmlspecialchars($ligne['chauffeur']); ?></td>
                <td><?php echo $ligne['hectares_travailles']; ?> ha</td>
                <td><?php echo $ligne['montant_recette']; ?> Ar</td>
                <td><?php echo $ligne['montant_gasoil']; ?> Ar</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
