<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Lab 2 - Task 2</title>
    <link rel="stylesheet" href="task1.css">
</head>
<body>

<div class="formBlock">
    <form method="post">
        Текст:
        <textarea name="text" rows="5"></textarea>

        <button type="submit">Сортувати</button>
    </form>

    Результат:
    <textarea rows="5"><?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $words = explode(' ', $_POST['text']);
            sort($words, SORT_STRING);
            echo implode(', ', $words);
        }
        ?></textarea>
</div>

</body>
</html>
