<?php
var_dump($_GET);

//Déclaration des variables, constantes et fonctions
$message = "";
$questReps = [
    [
        "Q" => "Quelle est la couleur du cheval blanc de Napoléon?",
        "R" => "blanc"
    ],
    [
        "Q" => "Quel est le nom de l'école?",
        "R" => "epfc"
    ],
    [
        "Q" => "Quel est le code de ce cours?",
        "R" => "wssv"
    ],
];
//var_dump($questReps[0]["Q"]);

$nroQuestion = 0;
if(isset($_GET["nroQuestion"])) {
    $nroQuestion = $_GET["nroQuestion"];
}

$status = "";

//Traitement des commandes
if(isset($_GET["btSend"])) {
    if(!empty($_GET["reponse"])) {
        $reponse = $_GET["reponse"];

        if($reponse==$questReps[$nroQuestion]["R"]) {
            $message = 'Bravo! <a href="?nroQuestion='.($nroQuestion+1).'">Question suivante</a>';
            $status = "bonne réponse";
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

<?php if(empty($status)) { ?>

    <p><?= $questReps[$nroQuestion]["Q"] ?></p>

    <form action="<?= $_SERVER["PHP_SELF"] ?>" method="get">
        <input type="hidden" name="nroQuestion" value="<?= $nroQuestion ?>">
        <div>
            <label for="reponse">Réponse:</label>
            <input type="text" name="reponse" id="reponse">
        </div>
        <button name="btSend">Envoyer</button>
    </form>
<?php } ?>

    <div id="message"><?= $message ?></div>
</body>
</html>