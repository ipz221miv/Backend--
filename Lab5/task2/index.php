<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pdo = new PDO(
    "mysql:host=localhost;dbname=lab5;charset=utf8mb4",
    "root",
    ""
);

$tov = $pdo->query("SELECT * FROM tov")->fetchAll();
?>
<!doctype html>
<html>
<body>

<h2>Товари</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Назва</th>
        <th>Ціна</th>
        <th>Кількість</th>
        <th>Примітка</th>
        <th>Дія</th>
    </tr>

    <?php foreach ($tov as $item): ?>
        <tr>
            <td><?= $item['id'] ?></td>
            <td><?= $item['name'] ?></td>
            <td><?= $item['cost'] ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= $item['Note'] ?></td>
            <td>
                <a href="delete.php?id=<?= $item['id'] ?>">Видалити</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<br>
<a href="insert.php">Додати товар</a>

</body>
</html>

