<?php
if (isset($_POST['wins'])) {
    $wins = (int)$_POST['wins'];    //скіки прийде з поста
} else {
    $wins = 0; // 0
}


if (isset($_POST['loses'])) {
    $loses = (int)$_POST['loses'];
} else {
    $loses = 0;
}

if (isset($_POST['difficulty'])) {
    $difficulty = $_POST['difficulty'];
} else {
    $difficulty = 'easy';
}


if (isset($_POST['available_difficulty'])) {
    $available_difficulty = $_POST['available_difficulty'];
} else {
    $available_difficulty = 'easy';
}


if ($wins >= 6) {
    $available_difficulty = 'normal';
}

if ($difficulty == 'normal' && $wins >= 6) {
    $available_difficulty = 'hard';
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="post" action="index.php">
        <label for="">wins: <input readonly type="text" name="wins" value="<?= $wins ?>"></label>
        <label for="">loses: <input readonly type="text" name="loses" value="<?= $loses ?>"></label>
        <button type="submit">play again</button>
        <input type="hidden" name="available_difficulty" value="<?= $available_difficulty ?>">

    </form>
</body>

</html>

