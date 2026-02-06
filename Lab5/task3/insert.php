<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pdo = new PDO(
    "mysql:host=localhost;dbname=company_db;charset=utf8mb4",
    "root",
    ""
);

if (isset($_POST['submit'])) {
    $stmt = $pdo->prepare(
        "INSERT INTO employees (name, position, salary) VALUES (?, ?, ?)"
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['position'],
        $_POST['salary']
    ]);

    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html>
<body>

<h2>Додати працівника</h2>

<form method="post">
    Імʼя: <input name="name" required><br>
    Посада: <input name="position" required><br>
    Зарплата: <input type="number" name="salary" required><br><br>
    <button type="submit" name="submit">Додати</button>
</form>

<a href="index.php">Назад</a>

</body>
</html>
