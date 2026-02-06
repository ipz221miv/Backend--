<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pdo = new PDO(
    "mysql:host=localhost;dbname=lab5;charset=utf8mb4",
    "root",
    ""
);

if (isset($_POST['submit'])) {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE login=? AND password=?");
    $stmt->execute([$login, $password]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user'] = $user;
        header("Location: index.php");
        exit;
    } else {
        $error = "Невірний логін або пароль";
    }
}
?>
<!doctype html>
<html>
<body>

<h2>Login</h2>

<form method="post">
    Login: <input name="login" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit" name="submit">Login</button>
</form>

<?php if (isset($error)) echo "<p>$error</p>"; ?>

<br>
<a href="register.php">Реєстрація</a>

</body>
</html>
