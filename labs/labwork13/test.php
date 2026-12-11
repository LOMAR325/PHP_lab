<?php
require_once "test_shop.php";
use Shop\Product;

?>
<html>

<head>
    <title>Тестовое задание</title>
</head>

<body>
    <?php

    $a = new Product("мороженое",35);
    echo $a->getPrice();

    ?>

</body>

</html>