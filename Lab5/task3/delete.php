<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=company_db;charset=utf8mb4",
    "root",
    ""
);

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM employees WHERE id=?");
    $stmt->execute([$_GET['id']]);
}

header("Location: index.php");
