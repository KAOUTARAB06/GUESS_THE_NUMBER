<?php
include 'function.php';
generatenumber();
$msg = "";
if (_SERVER["REQUEST_METHOD"] === "POST");
{
    $guess = (int)_POST['guess'];
    countattempts();
    $msg = checkguess(guess);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>guess number</title>
</head>
<body>
    <h2>guess number between 1 and 100</h2>
    <form method="post">
        <input type="number" name="guess" required>
        <button type="submit">Guess</button>
    </form>
    <?php if($msg):?>
    <p><strong><?=$msg ?></strong></p>
    <p> attempts :<?=$_SESSION['attempts'] ?></p>
    <?php endif ;?>

</body>
</html>