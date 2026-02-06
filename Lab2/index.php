<?php
session_start();

if (!isset($_SESSION['login'])) {
    $_SESSION['login'] = '';
    $_SESSION['city'] = '';
}

if (isset($_GET['lang'])) {
    setcookie('lang', $_GET['lang'], time() + 60 * 60 * 24 * 30);
    $_COOKIE['lang'] = $_GET['lang'];
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Lab 2 Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form action="form.php" method="post">
    Логін:
    <input type="text" name="login" value="<?php echo $_SESSION['login']; ?>">

    Місто:
    <select name="city">
        <option value="Житомир" <?php if($_SESSION['city']==='Житомир') echo 'selected'; ?>>Житомир</option>
        <option value="Київ" <?php if($_SESSION['city']==='Київ') echo 'selected'; ?>>Київ</option>
        <option value="Львів" <?php if($_SESSION['city']==='Львів') echo 'selected'; ?>>Львів</option>
    </select>

    <button type="submit">Надіслати</button>
</form>

<div class="lang">
    <a href="?lang=uk">UA</a>
    <a href="?lang=en">EN</a>
    <a href="?lang=de">DE</a>
</div>

<p>
    <?php
    $lang = $_COOKIE['lang'] ?? '';
    switch ($lang) {
        case 'uk': echo 'Обрана мова: українська'; break;
        case 'en': echo 'Selected language: English'; break;
        case 'de': echo 'Gewählte Sprache: Deutsch'; break;
        default: echo 'Мову не обрано';
    }
    ?>
</p>

</body>
</html>
