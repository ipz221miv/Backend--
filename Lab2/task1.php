<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Lab 2 - Task 1</title>
    <link rel="stylesheet" href="task1.css">
</head>
<body>

<div class="formBlock">
    <form method="post">
        Текст:
        <textarea name="text" rows="5"></textarea>

        Знайти:
        <input type="text" name="toFind">

        Замінити:
        <input type="text" name="toReplace">

        <button type="submit">Замінити</button>
    </form>

    Результат:
    <textarea rows="5"><?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            echo str_replace(
                $_POST['toFind'],
                $_POST['toReplace'],
                $_POST['text']
            );
        }
        ?></textarea>
</div>

</body>
</html>
