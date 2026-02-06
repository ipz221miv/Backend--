<?php
function removeDir($dir) {
    foreach (glob("$dir/*") as $file) {
        is_dir($file) ? removeDir($file) : unlink($file);
    }
    rmdir($dir);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (file_exists($_POST['login'])) {
        removeDir($_POST['login']);
    }
}
?>
<form method="post">
    Логін: <input name="login">
    <button type="submit">Видалити</button>
</form>
