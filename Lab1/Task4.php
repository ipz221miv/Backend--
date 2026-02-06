<?php
$var = 'і';

switch ($var) {
    case 'а':
    case 'о':
    case 'у':
    case 'і':
    case 'и':
    case 'е':
    case 'ю':
    case 'я':
    case 'ї':
    case 'є':
        echo "Символ $var - голосна літера";
        break;

    case 'б':
    case 'в':
    case 'г':
    case 'ґ':
    case 'д':
    case 'ж':
    case 'з':
    case 'й':
    case 'к':
    case 'л':
    case 'м':
    case 'н':
    case 'п':
    case 'р':
    case 'с':
    case 'т':
    case 'ф':
    case 'х':
    case 'ц':
    case 'ч':
    case 'ш':
    case 'щ':
        echo "Символ '$var' - приголосна літера.";
        break;

    default:
        echo "Введений символ не є буквою українського алфавіту.";
}
?>

