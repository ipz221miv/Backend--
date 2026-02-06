<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pdo = new PDO(
    "mysql:host=localhost;dbname=company_db;charset=utf8mb4",
    "root",
    ""
);

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['submit'])) {
    $stmt = $pdo->prepare(
        "UPDATE employees SET name=?, position=?, salary=? WHERE id=?"
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['position'],
        $_POST['salary'],
        $id
    ]);
    header("Location: index.php");
    exit;
}

$employee = $pdo->prepare("SELECT * FROM employees WHERE id=?");
$employee->execute([$id]);
$employee = $employee->fetch();
?>
<!doctype html>
<html>
<body>

<h2>Редагувати працівника</h2>

<form method="post">
    Імʼя: <input name="name" value="<?= htmlspecialchars($employee['name']) ?>" required><br>
    Посада: <input name="position" value="<?= htmlspecialchars($employee['position']) ?>" required><br>
    Зарплата: <input type="number" name="salary" value="<?= $employee['salary'] ?>" required><br><br>
    <button type="submit" name="submit">Зберегти</button>
</form>

<a href="index.php">Назад</a>

</body>
</html>
