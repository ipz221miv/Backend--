<?php
function getLines($file) {
    return file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES) : [];
}

$file1 = getLines('file1.txt');
$file2 = getLines('file2.txt');

file_put_contents('only_in_file1.txt', implode("\n", array_diff($file1, $file2)));
file_put_contents('in_both_files.txt', implode("\n", array_intersect($file1, $file2)));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (file_exists($_POST['filename'])) {
        unlink($_POST['filename']);
        echo "Файл видалено";
    }
}
?>
<form method="post">
    Імʼя файлу: <input name="filename">
    <button type="submit">Видалити</button>
</form>
