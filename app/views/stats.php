<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques</title>
</head>
<body>

    <h2>Interventions les plus rentables par jour</h2>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Date</th>
                <th>Parcelle</th>
                <th>Tracteur</th>
                <th>Chauffeur</th>
                <th>Bénéfice</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rentables as $r): ?>
                <tr>
                    <td><?= $r['date_jour'] ?></td>
                    <td><?= $r['parcelle'] ?></td>
                    <td><?= $r['immatriculation'] ?></td>
                    <td><?= $r['chauffeur'] ?></td>
                    <td><?= $r['benefice'] ?> Ar</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <hr>

    <h2>Taux de pannes par mois par tracteur (base 22 jours)</h2>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Mois</th>
                <th>Tracteur</th>
                <th>Modèle</th>
                <th>Jours de panne</th>
                <th>Taux de panne (%)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pannes as $p): ?>
                <tr>
                    <td><?= $p['mois'] ?? 'Aucune panne' ?></td>
                    <td><?= $p['immatriculation'] ?></td>
                    <td><?= $p['modele'] ?></td>
                    <td><?= $p['jours_panne'] ?? 0 ?> j</td>
                    <td><?= $p['taux_panne'] ?? 0 ?> %</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
