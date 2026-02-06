<?php
session_start();

if (isset($_POST['login'], $_POST['password'])) {
    if ($_POST['login'] === 'Admin' && $_POST['password'] === 'password') {
        $_SESSION['user'] = 'Admin';
    } else {
        $error = 'Невірний логін або пароль';
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: task2.php");
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Lab 3 – Task 2</title>
</head>
<body>

<?php if (isset($_SESSION['user'])): ?>
    <p>Добрий день, <?php echo $_SESSION['user']; ?>!</p>
    <a href="?logout">Вийти</a>
<?php else: ?>
    <form method="post">
        Логін: <input type="text" name="login">
        Пароль: <input type="password" name="password">
        <button type="submit">Увійти</button>
    </form>
    <?php if (isset($error)) echo "<p>$error</p>"; ?>
<?php endif; ?>

</body>
</html>
