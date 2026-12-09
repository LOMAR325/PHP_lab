<?php
# Задание 1, скрипт № 4 — исправленный.
# namespace должен стоять первой командой файла, поэтому скрипт вынесен в отдельный файл.
namespace Strings;

function strlen($str)
{
    return \strlen($str);   // \ в начале — встроенная strlen из глобального пространства, а не эта же функция
}

echo strlen("Hi");
