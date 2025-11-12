<?php
session_start();
$msg = "";
$attempts = 0;
if (isset($_POST['start'])) {
    $_SESSION['number'] = rand(1, 100);
    $_SESSION['attempts'] = 0;
    $msg = "Le jeu a commencé ! Devinez le nombre entre 1 et 100.";
}
if (isset($_POST['guess'])) {
    if (!isset($_SESSION['number'])) {
        $msg = "Le jeu n’a pas encore commencé !";
    } else {
        $guess = (int)$_POST['number'];
        $_SESSION['attempts']++;

        $target = $_SESSION['number'];

        if ($guess < $target) {
            $msg = "Trop bas ! Essayez un nombre plus grand.";
        } elseif ($guess > $target) {
            $msg = "Trop haut ! Essayez un nombre plus petit.";
        } else {
            $msg = " Bravo ! Vous avez trouvé le bon nombre en " . $_SESSION['attempts'] . " tentatives.";
            unset($_SESSION['number'], $_SESSION['attempts']);
        }
    }
}


if (isset($_POST['reset'])) {
    session_unset();
    $msg = "Le jeu a été réinitialisé.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jeu de devinette</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #fdfbfb, #ebedee);
            text-align: center;
            padding: 40px;
        }
        h1 {
            color: #E53935;
        }
        form {
            margin: 20px auto;
            display: inline-block;
            padding: 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        input[type="number"] {
            padding: 10px;
            width: 150px;
            font-size: 16px;
            border-radius: 10px;
            border: 1px solid #ccc;
            margin-bottom: 10px;
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            background-color: #E53935;
            color: white;
            cursor: pointer;
            margin: 5px;
        }
        button:hover {
            background-color: #c62828;
        }
        p {
            font-size: 18px;
        }
    </style>
</head>
<body>
    <h1>Jeu de devinette </h1>

    <form method="post">
        <div>
            <input type="number" name="number" placeholder="Entrez un nombre" min="1" max="100">
        </div>
        <div>
            <button type="submit" name="guess">Deviner</button>
            <button type="submit" name="start">Démarrer</button>
            <button type="submit" name="reset">Réinitialiser</button>
        </div>
    </form>

    <?php if ($msg): ?>
        <p><strong><?= htmlspecialchars($msg) ?></strong></p>
    <?php endif; ?>

    <?php if (isset($_SESSION['attempts'])): ?>
        <p>Nombre de tentatives : <?= $_SESSION['attempts'] ?></p>
    <?php endif; ?>
</body>
</html>