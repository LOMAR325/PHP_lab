<html>

<head>
    <meta charset="utf-8">
    <title>ЛР13 — Задание 1</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <p><a href="lab13.php">К лабораторной</a></p>
    <h1>Задание 1</h1>

    <h2>Часть 1</h2>

    <h3>Скрипт № 1</h3>
    <?php
    class NameClass
    {
        public $name;

        public function getName()
        {
            print $this->name;
        }
    }

    $obj = new NameClass();
    $obj->name = "Имя из NameClass";

    echo "<pre>";
    $obj->getName();
    echo "</pre>";
    ?>

    <h3>Скрипт № 2</h3>
    <?php
    class JustClass
    {
        public static $name = "Просто какой-то класс бебе";
    }

    echo "<pre>";
    echo JustClass::$name;
    echo "</pre>";
    ?>

    <h3>Скрипт № 3</h3>
    <?php
    class RegularClass
    {
        public $name = "Обычный";
    }

    class BetterClass extends RegularClass
    {
        public $name = "Лучше";
    }

    class BestClass extends BetterClass
    {
        public $name = "Лучший из лучших";
    }

    $best = new BestClass();

    echo "<pre>";
    echo $best->name, "\n";
    echo "BestClass — это RegularClass? ";
    var_dump($best instanceof RegularClass);
    echo "BestClass — это BetterClass? ";
    var_dump($best instanceof BetterClass);
    echo "</pre>";  
    ?>

    <h3>Скрипт № 4</h3>
    <?php
    echo "<pre>";
    require "task1_strings.php";
    echo "</pre>";
    ?>

    <h2>Часть 2</h2>

    <h3>Скрипт № 1</h3>
    <?php
    class SomeClass
    {
        private $name;

        function __construct($name)
        {
            $this->name = $name;
        }
    }

    $new_class = new SomeClass("Какое-то свойство");

    echo "<pre>";
    var_dump($new_class);
    echo "</pre>";
    ?>

    <h3>Скрипт № 2</h3>
    <?php
    $name = "Пузослав";

    class CatClass
    {
        public $name = "Васисуалий";

        public function say()
        {
            return "Привет, {$this->name}!";
        }
    }

    $obj = new CatClass();

    echo "<pre>";
    echo $obj->say();
    echo "</pre>";
    ?>
</body>

</html>
