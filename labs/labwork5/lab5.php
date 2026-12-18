<html>

<head>
    <meta charset="utf-8">
    <title>Лабораторная работа 5</title>
</head>

<body>
    <h1>Лабораторная работа 5</h1>
    <hr>

    <h2>Задание 1</h2>

    <?php
    echo "<pre>";

    $str = "abcabcabc";
    echo "# 1: ", substr_count($str, "abc") . " " . substr_count($str, "abcabc"), "\n";

    $str = "summer is the curse";
    echo "# 2: ", strpos($str, "s"), strpos($str, "t", 4), strpos($str, "e", -6), "\n";
    echo "     по отдельности: ";
    var_dump(strpos($str, "s"), strpos($str, "t", 4), strpos($str, "e", -6));

    $str = "a light that never comes";
    echo "# 3: ", strpbrk($str, "fire"), strpbrk($str, "rose"), strpbrk($str, "sun"), "\n";
    echo "     по отдельности: ";
    var_dump(strpbrk($str, "fire"), strpbrk($str, "rose"), strpbrk($str, "sun"));

    echo "</pre>";
    ?>

    <h2>Задание 2</h2>

    <?php
    echo "<pre>";

    $str = "Она сказала: я люблю твоё золото, твои глаза и размах твоих крыльев";

    echo "твои:   ", var_export(str_contains($str, "твои"), true), "\n";
    echo "солнце: ", var_export(str_contains($str, "солнце"), true), "\n";
    echo "ТВОИ:   ", var_export(str_contains($str, "ТВОИ"), true), "\n";
    echo "раз:    ", var_export(str_contains($str, "раз"), true), "\n\n";

    echo "как подстроки: "
        . mb_substr_count($str, "твои") . "-"
        . mb_substr_count($str, "солнце") . "-"
        . mb_substr_count($str, "ТВОИ") . "-"
        . mb_substr_count($str, "раз") . "\n";

    echo "как слова:     "
        . preg_match_all('/\bтвои\b/u', $str) . "-"
        . preg_match_all('/\bсолнце\b/u', $str) . "-"
        . preg_match_all('/\bТВОИ\b/u', $str) . "-"
        . preg_match_all('/\bраз\b/u', $str) . "\n";

    echo "</pre>";
    ?>

    <h2>Задание 3</h2>

    <?php
    echo "<pre>";

    $str = "летний дождь стучит по крыше";
    echo "исходная строка: $str\n\n";

    echo "верхний регистр:      ", mb_strtoupper($str), "\n";

    echo "с заглавных букв:     ", mb_convert_case($str, MB_CASE_TITLE), "\n";

    echo "замена первого слова: ", "осенний" . substr($str, strpos($str, " ")), "\n";

    echo "удаление слова:       ", str_replace("стучит ", "", $str), "\n";

    $spaced = "     " . $str;
    echo "до ltrim:             ";
    var_dump($spaced);
    echo "после ltrim:          ";
    var_dump(ltrim($spaced));

    $chars = mb_str_split($str);
    shuffle($chars);
    echo "перемешано (верно):   ", implode($chars), "\n";
    echo "str_shuffle (ломает кириллицу): ", str_shuffle($str), "\n";

    echo "\nкоды символов:\n";
    echo "1-й  '", mb_substr($str, 0, 1), "' = ", mb_ord(mb_substr($str, 0, 1)), "\n";
    echo "4-й  '", mb_substr($str, 3, 1), "' = ", mb_ord(mb_substr($str, 3, 1)), "\n";
    echo "8-й  '", mb_substr($str, 7, 1), "' = ", mb_ord(mb_substr($str, 7, 1)), "\n";
    echo "11-й '", mb_substr($str, 10, 1), "' = ", mb_ord(mb_substr($str, 10, 1)), "\n";

    echo "</pre>";
    ?>

    <h2>Задание 4</h2>

    <?php
    echo "<pre>";

    function isPalindrome(string $word): bool
    {
        $word = mb_strtolower($word);
        $reversed = implode(array_reverse(mb_str_split($word)));
        return $word === $reversed;
    }

    echo "дед:    ", var_export(isPalindrome("дед"), true), "\n";
    echo "шалаш:  ", var_export(isPalindrome("шалаш"), true), "\n";
    echo "топот:  ", var_export(isPalindrome("топот"), true), "\n";
    echo "абоба:  ", var_export(isPalindrome("абоба"), true), "\n";
    echo "Шалаш:  ", var_export(isPalindrome("Шалаш"), true), "\n";
    echo "привет: ", var_export(isPalindrome("привет"), true), "\n\n";

    echo "для сравнения strrev(\"дед\") = ", strrev("дед"), " — байты перевёрнуты, буквы сломаны\n";

    echo "</pre>";
    ?>

    <h2>Задание 5</h2>

    <?php
    echo "<pre>";

    $a = "124406";
    $b = implode(":", str_split($a, 2));
    echo "# 1: $b\n";

    $a = "www.domain.com/php/index.php";
    $b = substr(strrchr($a, "/"), 1);
    echo "# 2: $b\n";

    $a = "my_name@domain.com";
    $b = strstr($a, "@", true);
    echo "# 3: $b\n";

    $a = "12 / 1 * 2 + 4 : 65 < 96 | 11";
    $b = preg_replace('/\D+/', ' ', $a);
    $c = str_replace([' ', '/', '*', '+', ':', '<', '|'], '', $a);
    echo "# 4: b = $b\n";
    echo "     c = $c\n";

    $a = "2-1-1979";
    $b = vsprintf("%02d-%02d-%04d", explode("-", $a));
    echo "# 5: $b\n";

    $a = "1234 5678";
    $b = implode(" ", array_reverse(explode(" ", strrev($a))));
    echo "# 6: $b\n";

    echo "</pre>";
    ?>

    <h2>Задание 6</h2>

    <?php
    echo "<pre>";

    for ($code = ord("a"); $code <= ord("z"); $code++) {
        echo chr($code);
    }
    echo "\n";

    echo "</pre>";
    ?>

    <h2>Задание 7</h2>

    <?php
    echo "<pre>";

    $letters = substr(str_shuffle(implode(range("a", "z"))), 0, 10);
    echo $letters, "\n";

    echo "</pre>";
    ?>

    <h2>Задание 8</h2>

    <?php
    echo "<pre>";

    $str = "<p><b>happy <i>end</i> tragedy</b></p>";

    $text = strip_tags($str);
    $pos = strrpos($text, " ");
    $result = substr($text, 0, $pos + 1) . "<b>" . substr($text, $pos + 1) . "</b>";

    echo "без тегов:  ", $text, "\n";
    echo "результат:  ", $result, "\n";
    echo "HTML-код:   ", htmlspecialchars($result), "\n";

    echo "</pre>";
    ?>

</body>

</html>