<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=lab5;charset=utf8mb4",
    "root",
    ""
);

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM tov WHERE id=?");
    $stmt->execute([$_GET['id']]);
}

header("Location: index.php");

