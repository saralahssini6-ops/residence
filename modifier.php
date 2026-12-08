<?php
require "includes/config.php";

$message = "";

// 1.g : à l'ouverture depuis liste.php, l'identifiant arrive dans l'adresse ($_GET) ;
//       à la soumission, il arrive par le champ caché "id" du formulaire ($_POST)
if (isset($_POST["id"])) {
    $id = (int) $_POST["id"];
} elseif (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
} else {
    $id = 0;
}

// 1.g : récupérer la demande avec une requête préparée
$sql = "SELECT * FROM demandes WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(["id" => $id]);
$demande = $stmt->fetch(PDO::FETCH_ASSOC);

// 1.g : fetch() renvoie false lorsqu'aucune ligne ne correspond
if ($demande === false) {
    die("Demande introuvable.");
}

// 1.g : le formulaire a été soumis
if (isset($_POST["login"]) && isset($_POST["chambre"]) && isset($_POST["duree"]) && isset($_POST["montant"])) {

    $login = trim($_POST["login"]);
    $chambre = trim($_POST["chambre"]);
    $duree = trim($_POST["duree"]);
    $montant = trim($_POST["montant"]);

    // 1.g : mêmes vérifications que dans ajouter.php
    if ($login === "" || $chambre === "" || $duree === "" || $montant === "") {
        $message = "Tous les champs sont obligatoires.";
    } elseif ((int) $duree < 1 || (int) $duree > 10) {
        $message = "La durée doit être comprise entre 1 et 10 mois.";
    }

    if ($message === "") {
        // 1.g : requête UPDATE préparée
        $sql = "UPDATE demandes
                SET login = :login, chambre = :chambre, duree = :duree, montant = :montant
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            "login" => $login,
            "chambre" => (int) $chambre,
            "duree" => (int) $duree,
            "montant" => (int) $montant,
            "id" => $id
        ]);

        header("Location: liste.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une demande</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Modifier la demande n° <?php echo $demande["id"]; ?></h1>

    <?php if ($message !== "") { ?>
        <p class="erreur"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="post" action="modifier.php">
        <input type="hidden" name="id" value="<?php echo $demande["id"]; ?>">
        <p>
            <label>Login :</label><br>
            <input type="text" name="login" maxlength="30"
                   value="<?php echo htmlspecialchars($demande["login"]); ?>">
        </p>
        <p>
            <label>Chambre :</label><br>
            <input type="number" name="chambre"
                   value="<?php echo $demande["chambre"]; ?>">
        </p>
        <p>
            <label>Durée (1 à 10 mois) :</label><br>
            <input type="number" name="duree" min="1" max="10"
                   value="<?php echo $demande["duree"]; ?>">
        </p>
        <p>
            <label>Montant (DH) :</label><br>
            <input type="number" name="montant" min="0"
                   value="<?php echo $demande["montant"]; ?>">
        </p>
        <p>
            <input type="submit" value="Enregistrer">
        </p>
    </form>

    <p><a href="liste.php">Retour à la liste</a></p>
</body>
</html>
