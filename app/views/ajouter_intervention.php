<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter intervention</title>
</head>
<body>

    <h2>Formulaire de saisie d'une intervention</h2>

    <form action="/inserer_intervention" method="GET">
        <p>Tracteur :
            <select name="id_tracteur">
                <?php foreach ($tracteurs as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= $t['immatriculation'] ?> - <?= $t['modele'] ?></option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>Chauffeur :
            <select name="id_chauffeur">
                <?php foreach ($chauffeurs as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= $c['nom'] ?></option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>Parcelle :
            <select name="id_parcelle">
                <?php foreach ($parcelles as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= $p['nom'] ?> (<?= $p['surface_ha'] ?> ha)</option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>Date et heure début : <input type="datetime-local" name="debut"></p>
        <p>Date et heure fin : <input type="datetime-local" name="fin"></p>
        <p>Montant recette : <input type="number" name="recette"></p>
        <p>Montant gasoil : <input type="number" name="gasoil"></p>

        <input type="submit" value="Ajouter">
    </form>

</body>
</html>
