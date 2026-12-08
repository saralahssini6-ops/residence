<?php
require "includes/config.php";

// 1.e : la requête ne contient aucune valeur venant du navigateur,
//       query() suffit : il n'y a rien à injecter, donc rien à préparer
$sql = "SELECT id, login, chambre, duree, montant
        FROM demandes
        ORDER BY id";

$stmt = $pdo->query($sql);

// 1.e : toutes les lignes dans un tableau de tableaux associatifs
$demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demandes de logement</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Demandes de logement</h1>

    <p><a href="ajouter.php">Nouvelle demande</a></p>

    <?php if (count($demandes) === 0) { ?>
        <p>Aucune demande.</p>
    <?php } else { ?>
        <table>
            <tr>
                <th>Identifiant</th>
                <th>Login</th>
                <th>Chambre</th>
                <th>Durée (mois)</th>
                <th>Montant (DH)</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($demandes as $demande) { ?>
                <tr>
                    <td><?php echo $demande["id"]; ?></td>
                    <td><?php echo htmlspecialchars($demande["login"]); ?></td>
                    <td><?php echo $demande["chambre"]; ?></td>
                    <td><?php echo $demande["duree"]; ?></td>
                    <td><?php echo $demande["montant"]; ?></td>
                    <td>
                        <a href="modifier.php?id=<?php echo $demande["id"]; ?>">Modifier</a>
                        |
                        <a href="supprimer.php?id=<?php echo $demande["id"]; ?>">Supprimer</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>
</body>
</html>
