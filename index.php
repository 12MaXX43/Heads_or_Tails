<?php 
if (isset($_POST['available_difficulty'])) {
    $available_difficulty = $_POST['available_difficulty'];
} else {
    $available_difficulty = 'easy';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>heads or tails</title>
</head>

<body>
    <form method="post" action="main.php">

        <select name="difficulty">
            <option <?php
                    if (isset($_POST['difficulty']) && $_POST['difficulty'] == 'easy') {
                        echo 'selected';
                    } ?>
                value="easy">easy</option>
            <option
                <?php
                if (isset($_POST['difficulty']) && $_POST['difficulty'] == 'normal') {
                    echo 'selected';
                }
                if (isset($_POST['available_difficulty']) /* && $_POST['available_difficulty'] == 'normal' ||  $_POST['available_difficulty'] == 'hard' */) {
                } else {
                    echo 'disabled';
                }
                ?>
                value="normal">normal</option>
            <option
                <?php
                if (isset($_POST['difficulty']) && $_POST['difficulty'] == 'hard') {
                    echo 'selected';
                }
                if (isset($_POST['available_difficulty']) && $_POST['available_difficulty'] == 'hard') {
                } else {
                    echo 'disabled';
                }
                ?>
                value="hard">hard</option>
        </select>
        <input type="hidden" name="available_difficulty" value="<?= $available_difficulty ?>">
        <button type="submit">submit</button>
        <button type="reset">reset</button>
    </form>
</body>
</html>

