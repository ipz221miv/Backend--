<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Lab 2 - Task 4</title>
    <link rel="stylesheet" href="task1.css">
</head>
<body>

<div class="formBlock">
    <form method="post">
        Дата 1:
        <input type="date" name="date1">

        Дата 2:
        <input type="date" name="date2">

        <button type="submit">Визначити к-ість днів</button>
    </form>

    Результат:
    <textarea rows="3"><?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $date1 = new DateTime($_POST['date1']);
            $date2 = new DateTime($_POST['date2']);

            $diff = date_diff($date1, $date2);
            echo $diff->format('%R%a') . ' days';
        }
        ?></textarea>
</div>

</body>
</html>
