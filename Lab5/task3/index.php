<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pdo = new PDO(
    "mysql:host=localhost;dbname=company_db;charset=utf8mb4",
    "root",
    ""
);

$employees = $pdo->query("SELECT * FROM employees")->fetchAll();

// середня зарплата
$avg = $pdo->query("SELECT AVG(salary) AS avg_salary FROM employees")
    ->fetch()['avg_salary'];
?>
<!doctype html>
<html>
<body>

<h2>Працівники</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Імʼя</th>
        <th>Посада</th>
        <th>Зарплата</th>
        <th>Дії</th>
    </tr>

    <?php foreach ($employees as $e): ?>
        <tr>
            <td><?= $e['id'] ?></td>
            <td><?= htmlspecialchars($e['name']) ?></td>
            <td><?= htmlspecialchars($e['position']) ?></td>
            <td><?= $e['salary'] ?></td>
            <td>
                <a href="edit.php?id=<?= $e['id'] ?>">Редагувати</a> |
                <a href="delete.php?id=<?= $e['id'] ?>" onclick="return confirm('Видалити?')">Видалити</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<p><b>Середня зарплата:</b> <?= $avg ? round($avg, 2) : 0 ?></p>

<a href="insert.php">Додати працівника</a>

</body>
</html>
