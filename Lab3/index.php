<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    if (!file_exists($login)) {
        mkdir("$login/photo", 0777, true);
        mkdir("$login/video");
        mkdir("$login/music");
        file_put_contents("$login/password.txt", $_POST['password']);
    }
}
?>
<form method="post">
    Логін: <input name="login">
    Пароль: <input name="password">
    <button type="submit">Створити</button>
</form>
<a href="delete.php">Видалення</a>
