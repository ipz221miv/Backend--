<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pdo = new PDO(
    "mysql:host=localhost;dbname=lab5;charset=utf8mb4",
    "root",
    ""
);

if (isset($_POST['submit'])) {
    $stmt = $pdo->prepare(
        "INSERT INTO tov (name, cost, quantity, Note) VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([
        $_POST['name'],
        $_POST['cost'],
        $_POST['quantity'],
        $_POST['note']
    ]);

    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html>
<body>

<h2>Додати товар</h2>

<form method="post">
    Назва: <input name="name" required><br>
    Ціна: <input type="number" step="0.01" name="cost" required><br>
    Кількість: <input type="number" name="quantity" required><br>
    Примітка: <input name="note"><br><br>

    <button type="submit" name="submit">Додати</button>
</form>

<br>
<a href="index.php">Назад</a>

</body>
</html>

