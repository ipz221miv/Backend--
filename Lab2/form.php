<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['login'] = $_POST['login'];
    $_SESSION['city'] = $_POST['city'];
} else {
    echo "Невірний доступ";
}
?>

<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Result</title>
</head>
<body>

<?php
echo "Логін: " . $_SESSION['login'] . "<br>";
echo "Місто: " . $_SESSION['city'];
?>

<br><br>
<a href="index.php">Назад</a>

</body>
</html>
