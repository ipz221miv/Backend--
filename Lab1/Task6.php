<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Lab 1</title>
</head>
<body>

<?php
function NewTable($n) {
    echo "<table>";
    for ($i = 0; $i < $n; $i++) {
        echo "<tr>";
        for ($j = 0; $j < $n; $j++) {
            echo "<td></td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}

function randomSquares($n) {
    echo '<div style="position: relative; background:#212121; width:40vw; height:30vw; margin:20px;">';
    for ($i = 0; $i < $n; $i++) {
        $size = mt_rand(2, 8);
        $left = mt_rand(0, 30);
        $top = mt_rand(0, 20);
        echo "<div style='position:absolute; width:{$size}vw; height:{$size}vw;
              background:red; left:{$left}vw; top:{$top}vw'></div>";
    }
    echo '</div>';
}

NewTable(5);
randomSquares(4);
?>

<style>
    table {
        border-collapse: collapse;
    }
    td {
        border: 1px solid black;
        width: 50px;
        height: 50px;
    }
    tr:nth-child(odd) {
        background: #1883ba;
    }
    tr:nth-child(even) {
        background: #EAA90B;
    }
</style>

</body>
</html>
