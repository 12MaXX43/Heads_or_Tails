<?php
if (isset($_POST['timesPlayed'])) {
    $timesPlayed = (int)$_POST['timesPlayed'];
} else {
    $timesPlayed = 0;
}
$timesPlayed += 1;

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

if (isset($_POST['available_difficulty'])) {
    $available_difficulty = $_POST['available_difficulty'];
} else {
    $available_difficulty = 'easy';
}

$difficulty = $_POST['difficulty'];
?>

<?php
if (isset($_POST['hot'])) {
    $hot = $_POST['hot'];
    if ($difficulty == 'easy') {
        $coin = rand(0, 1);

        if ($coin == $hot) {
            echo 'ви подєбіл';
            $wins += 1;
        } else {
            $coin = rand(0, 1);

            if ($coin == $hot) {
                echo 'ви подєбіл';
                $wins += 1;
            } else {
                echo '\,fnm лох';
                $loses += 1;
            }
        }
    } elseif ($difficulty == 'normal') {
        $coin = rand(0, 1);

        if ($coin == $hot) {
            echo 'паздравляю ви подєбіл';
            $wins += 1;
        } else {
            echo 'лох';
            $loses += 1;
        }
    } else {
        $coin = rand(0, 1);

        if ($coin == $hot) {
            $coin = rand(0, 1);

            if ($coin == $hot) {
                echo 'потрогай траву';
                $wins += 1;
            } else {
                echo '(вставтє посланіє шо ви лох)';
                $loses += 1;
            }
        } else {
            echo '(вставтє посланіє шо ви лох)';
            $loses += 1;
        }
    }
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
    <p>складність: <?= $difficulty ?></p>
    <form method="post" action="
    <?php
    if ($timesPlayed == 11) {
        echo "results.php";
    }
    ?>">

        <select name="hot" id="hot">
            <option <?php
                    if (isset($_POST['hot']) && $_POST['hot'] == 1) {
                        echo 'selected';
                    } ?>
                value="1">heads</option>
            <option <?php
                    if (isset($_POST['hot']) && $_POST['hot'] == 0) {
                        echo 'selected';
                    } ?>
                value="0">tails</option>
        </select>

        <input type="hidden" name="timesPlayed" value="<?= $timesPlayed ?>">
        <input type="hidden" name="wins" value="<?= $wins ?>">
        <input type="hidden" name="loses" value="<?= $loses ?>">
        <input type="hidden" name="difficulty" value="<?= $difficulty ?>">
        <input type="hidden" name="available_difficulty" value="<?= $available_difficulty ?>">

        <button type="submit">submit</button>
    </form>
    <form method="post" action="index.php">
        <input type="hidden" name="available_difficulty" value="<?= $available_difficulty ?>">
        <button type="submit">new game</button>
    </form>
</body>

</html>