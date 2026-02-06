<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pdo = new PDO(
    "mysql:host=localhost;dbname=lab5;charset=utf8mb4",
    "root",
    ""
);

if (isset($_POST['submit'])) {
    $stmt = $pdo->prepare(
        "INSERT INTO users (email, login, password, name, surname, gender, dateOfBirth, country, region)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $_POST['email'],
        $_POST['login'],
        $_POST['password'],
        $_POST['name'],
        $_POST['surname'],
        $_POST['gender'],
        $_POST['dateOfBirth'],
        $_POST['country'],
        $_POST['region']
    ]);

    echo "Реєстрація успішна!";
    echo "<br><a href='login.php'>Перейти до логіну</a>";
    exit;
}
?>
<!doctype html>
<html>
<body>

<form method="post">
    Email: <input name="email" required><br>
    Login: <input name="login" required><br>
    Password: <input type="password" name="password" required><br>
    Name: <input name="name"><br>
    Surname: <input name="surname"><br>
    Gender: <input name="gender"><br>
    Date of birth: <input type="date" name="dateOfBirth"><br>
    Country: <input name="country"><br>
    Region: <input name="region"><br>

    <button type="submit" name="submit">Register</button>
</form>

</body>
</html>
