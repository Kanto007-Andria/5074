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



    <h2>2. Total du montant bénéfice par tracteur</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Tracteur</th>
            <th>Bénéfice</th>
        </tr>
        <?php foreach ($beneficeParTracteur as $tr): ?>
        <tr>
            <td><?php echo htmlspecialchars($tr['immatriculation'] . ' - ' . $tr['modele']); ?></td>
            <td><?php echo $tr['benefice']; ?> Ar</td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>3. Total du montant bénéfice par jour</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Date</th>
            <th>Bénéfice</th>
        </tr>
        <?php foreach ($beneficeParJour as $jr): ?>
        <tr>
            <td><?php echo htmlspecialchars($jr['date_jour']); ?></td>
            <td><?php echo $jr['benefice']; ?> Ar</td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
