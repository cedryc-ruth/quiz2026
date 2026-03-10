<?php
var_dump($_GET);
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
        <button>Envoyer</button>
    </form>
</body>
</html>