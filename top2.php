<?php
require "includes/config.php";

// 2.e (⋆) : les deux demandes au montant le plus élevé, syntaxe MySQL (LIMIT)
$sql = "SELECT id, login, chambre, duree, montant
        FROM demandes
        ORDER BY montant DESC
        LIMIT 2";

$stmt = $pdo->query($sql);
$demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Les deux montants les plus élevés</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Les deux montants les plus élevés (MySQL)</h1>

    <table>
        <tr>
            <th>Identifiant</th>
            <th>Login</th>
            <th>Chambre</th>
            <th>Durée (mois)</th>
            <th>Montant (DH)</th>
        </tr>
        <?php foreach ($demandes as $demande) { ?>
            <tr>
                <td><?php echo $demande["id"]; ?></td>
                <td><?php echo htmlspecialchars($demande["login"]); ?></td>
                <td><?php echo $demande["chambre"]; ?></td>
                <td><?php echo $demande["duree"]; ?></td>
                <td><?php echo $demande["montant"]; ?></td>
            </tr>
        <?php } ?>
    </table>

    <p><a href="liste.php">Retour à la liste</a></p>
</body>
</html>
