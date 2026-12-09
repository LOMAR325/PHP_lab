<?php
session_start();

$p = $_POST["pass"] ?? "";
$mes = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!preg_match('/^[0-9A-ZА-ЯЁa-zа-яё]{4,20}$/u', $p)) {
        $mes = "Ваш пороль не соответствует требованиям";
    } else {
        $mes = "Ты красавчик";
    }
}

?>
<html>

<head>
    <title>Тестовое задание</title>
</head>

<body>
    <pre>
        <form method="POST">
            <input type="text" name="pass" value="<?= htmlspecialchars($_POST["pass"] ?? "") ?>">

            <label for=""><?= htmlspecialchars($mes) ?></label>


            <button type="submit">Проверить</button>
        </form>
    </pre>
</body>

</html>