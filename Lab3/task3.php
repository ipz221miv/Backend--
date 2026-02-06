<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = fopen('data.txt', 'a+');
    fwrite($file, $_POST['name'] . '-' . $_POST['comment'] . PHP_EOL);
    fclose($file);
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Lab 3 – Task 3</title>
</head>
<body>

<form method="post">
    Ім'я: <input type="text" name="name" required>
    Коментар: <input type="text" name="comment" required>
    <button type="submit">Надіслати</button>
</form>

<table border="1">
    <tr><th>Імʼя</th><th>Коментар</th></tr>
    <?php
    if (file_exists('data.txt')) {
        $file = fopen('data.txt', 'r');
        while (!feof($file)) {
            $line = trim(fgets($file));
            if ($line) {
                [$name, $comment] = explode('-', $line);
                echo "<tr><td>$name</td><td>$comment</td></tr>";
            }
        }
        fclose($file);
    }
    ?>
</table>

</body>
</html>

