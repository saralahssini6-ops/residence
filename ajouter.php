<?php
require "includes/config.php";

$message = "";

// 1.f : le formulaire a été soumis
if (isset($_POST["login"]) && isset($_POST["chambre"]) && isset($_POST["duree"]) && isset($_POST["montant"])) {

    $login = trim($_POST["login"]);
    $chambre = trim($_POST["chambre"]);
    $duree = trim($_POST["duree"]);
    $montant = trim($_POST["montant"]);

    // 1.f : aucun champ vide, durée de 1 à 10 mois
    if ($login === "" || $chambre === "" || $duree === "" || $montant === "") {
        $message = "Tous les champs sont obligatoires.";
    } elseif ((int) $duree < 1 || (int) $duree > 10) {
        $message = "La durée doit être comprise entre 1 et 10 mois.";
    }

    if ($message === "") {
        // 1.f : requête INSERT préparée avec des marqueurs nommés
        $sql = "INSERT INTO demandes (login, chambre, duree, montant)
                VALUES (:login, :chambre, :duree, :montant)";

        $stmt = $pdo->prepare($sql);

        // 1.f : les valeurs sont transmises séparément de la requête
        $stmt->execute([
            "login" => $login,
            "chambre" => (int) $chambre,
            "duree" => (int) $duree,
            "montant" => (int) $montant
        ]);

        // 1.f : retour à la liste
        header("Location: liste.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle demande</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Nouvelle demande</h1>

    <?php if ($message !== "") { ?>
        <p class="erreur"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="post" action="ajouter.php">
        <p>
            <label>Login :</label><br>
            <input type="text" name="login" maxlength="30">
        </p>
        <p>
            <label>Chambre :</label><br>
            <input type="number" name="chambre">
        </p>
        <p>
            <label>Durée (1 à 10 mois) :</label><br>
            <input type="number" name="duree" min="1" max="10">
        </p>
        <p>
            <label>Montant (DH) :</label><br>
            <input type="number" name="montant" min="0">
        </p>
        <p>
            <input type="submit" value="Ajouter">
        </p>
    </form>

    <p><a href="liste.php">Retour à la liste</a></p>
</body>
</html>
