<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!file_exists('uploads')) {
        mkdir('uploads');
    }
    $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $newName = uniqid() . '.' . $ext;
    move_uploaded_file($_FILES['file']['tmp_name'], "uploads/$newName");
}
?>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <button type="submit">Завантажити</button>
</form>
