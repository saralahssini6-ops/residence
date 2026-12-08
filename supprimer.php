<?php
require "includes/config.php";

// 1.h : identifiant reçu dans l'adresse (lien de liste.php)
//       ou dans le champ caché du formulaire de confirmation
if (isset($_POST["id"])) {
    $id = (int) $_POST["id"];
} elseif (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
} else {
    $id = 0;
}

// 1.h : récupérer la demande pour l'afficher
$sql = "SELECT * FROM demandes WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(["id" => $id]);
$demande = $stmt->fetch(PDO::FETCH_ASSOC);

if ($demande === false) {
    die("Demande introuvable.");
}

// 1.h : la suppression n'a lieu qu'après l'envoi du formulaire en POST.
//       Ouvrir un lien (GET) ne doit jamais modifier la base : un lien peut être
//       suivi sans le vouloir (clic par erreur, préchargement du navigateur,
//       robot d'indexation, lien envoyé par un tiers).
if (isset($_POST["id"])) {

    // 1.i : la valeur est transmise séparément de la requête ; "1 OR 1=1" ne peut
    //       pas devenir du SQL (ici elle est de plus convertie en entier par (int))
    $sql = "DELETE FROM demandes WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["id" => $id]);

    header("Location: liste.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une demande</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Supprimer une demande</h1>

    <table>
        <tr>
            <th>Identifiant</th>
            <th>Login</th>
            <th>Chambre</th>
            <th>Durée (mois)</th>
            <th>Montant (DH)</th>
        </tr>
        <tr>
            <td><?php echo $demande["id"]; ?></td>
            <td><?php echo htmlspecialchars($demande["login"]); ?></td>
            <td><?php echo $demande["chambre"]; ?></td>
            <td><?php echo $demande["duree"]; ?></td>
            <td><?php echo $demande["montant"]; ?></td>
        </tr>
    </table>

    <form method="post" action="supprimer.php">
        <input type="hidden" name="id" value="<?php echo $demande["id"]; ?>">
        <p>
            <input type="submit" value="Confirmer la suppression">
        </p>
    </form>

    <p><a href="liste.php">Annuler, retour à la liste</a></p>
</body>
</html>
