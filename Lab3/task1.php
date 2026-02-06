<?php
session_start();

if (isset($_GET['size'])) {
    $_SESSION['size'] = $_GET['size'];
}

$size = $_SESSION['size'] ?? 'medium';
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Lab 3 – Task 1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $size; ?>">

<a href="?size=big">Великий шрифт</a> |
<a href="?size=medium">Середній шрифт</a> |
<a href="?size=small">Малий шрифт</a>

<p>
    Lorem ipsum dolor sit amet, consectetur adipisicing elit.
</p>

</body>
</html>
