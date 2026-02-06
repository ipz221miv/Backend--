<?php
namespace classes\Models;

class TextModel {
    public static string $dir = "text";

    public static function readFile($filename) {
        $path = self::$dir . '/' . $filename;
        return file_exists($path) ? file_get_contents($path) : "Файл не існує";
    }

    public static function writeFile($filename, $content): void {
        if (!file_exists(self::$dir)) {
            mkdir(self::$dir);
        }
        file_put_contents(self::$dir . '/' . $filename, $content, FILE_APPEND);
    }

    public static function clearFile($filename): void {
        file_put_contents(self::$dir . '/' . $filename, '');
    }
}

