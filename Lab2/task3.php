<?php
$fullFilePath = 'D:\WebServers\home\testsite\www\myfile.txt';

$fileNameWithoutExtension = pathinfo($fullFilePath, PATHINFO_FILENAME);

echo "Ім'я файлу без розширення: $fileNameWithoutExtension";
