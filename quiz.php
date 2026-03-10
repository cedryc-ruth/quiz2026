<?php
var_dump($_GET);

//Déclaration des variables, constantes et fonctions
$message = "";

//Traitement des commandes
if(isset($_GET["btSend"])) {
    if(!empty($_GET["reponse"])) {
        $reponse = $_GET["reponse"];

        if($reponse=="blanc") {
            $message = "Bravo!";
        } else {
            $message = "Dommage...";
        }
    } else {
        $message = "Veuillez remplir le champ, svp";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>
</head>
<body>
    <h1>Quiz</h1>

    <p>Quelle est la couleur du cheval blanc de Napoléon?</p>

    <form action="<?= $_SERVER["PHP_SELF"] ?>" method="get">
        <div>
            <label for="reponse">Réponse:</label>
            <input type="text" name="reponse" id="reponse">
        </div>
        <button name="btSend">Envoyer</button>
    </form>

    <div id="message"><?= $message ?></div>
</body>
</html>