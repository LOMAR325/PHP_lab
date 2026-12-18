<?php
require_once "test_shop.php";


?>
<html>

<head>
    <title>Тестовое задание</title>
</head>

<body>
    <?php
    try {
        $a = new Animal("Тузик", 5);
        $b = new Animal("Тузик", 9);
        echo $b->info();
    } catch (Exception $e) {
        echo "Ошибка: " . $e->getMessage();
    }
    ?>

</body>

</html>