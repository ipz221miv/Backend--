<?php
function generateRandomPassword($length = 12) {
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+';
    $password = '';

    for ($i = 0; $i < $length; $i++) {
        $randomIndex = mt_rand(0, strlen($characters) - 1);
        $password .= $characters[$randomIndex];
    }

    return $password;
}

function isStrongPassword($password) {
    if (!preg_match('/[A-Z]/', $password)) {
        return false;
    }
    if (!preg_match('/[a-z]/', $password)) {
        return false;
    }
    if (!preg_match('/[0-9]/', $password)) {
        return false;
    }
    if (!preg_match('/[!@#$%^&*()_+]/', $password)) {
        return false;
    }
    if (strlen($password) < 8) {
        return false;
    }
    return true;
}

$randomPassword = generateRandomPassword(12);

echo "Ваш випадковий пароль: $randomPassword<br>";

if (isStrongPassword($randomPassword)) {
    echo "Пароль міцний!";
} else {
    echo "Пароль не відповідає вимогам міцності.";
}
