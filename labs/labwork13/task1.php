<html>

<head>
    <meta charset="utf-8">
    <title>ЛР13 — Задание 1</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <p><a href="lab13.php">К лабораторной</a></p>
    <h1>Задание 1. Найти и исправить ошибки</h1>

    <h2>Часть 1. Скрипты, которые не выполнятся</h2>

    <h3>Скрипт № 1</h3>
    <p class="error">Fatal error: Abstract function NameClass::getName() cannot contain body</p>
    <p>
        Абстрактный метод — это только объявление, у него не может быть тела <code>{ ... }</code>.
        К тому же абстрактный метод может быть только в абстрактном классе.
        Метод должен выводить имя прямо в этом классе, поэтому слово <code>abstract</code> убрано.
    </p>
    <?php
    # 1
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
    <p class="error">Warning: Undefined property: JustClass::$name</p>
    <p>
        Статическое свойство принадлежит классу, а не объекту. Через <code>-></code> PHP ищет его у объекта и не находит.
        К статическому свойству обращаются через <code>::</code> со знаком <code>$</code>: <code>JustClass::$name</code>.
    </p>
    <?php
    # 2
    class JustClass
    {
        public static $name = "Просто какой-то класс бебе";
    }

    echo "<pre>";
    echo JustClass::$name;
    echo "</pre>";
    ?>

    <h3>Скрипт № 3</h3>
    <p class="error">Parse error: syntax error, unexpected token ",", expecting "{"</p>
    <p>
        В PHP нет множественного наследования: после <code>extends</code> может стоять только один класс.
        Исправлено цепочкой: <code>BetterClass</code> наследует <code>RegularClass</code>,
        а <code>BestClass</code> наследует <code>BetterClass</code> — и получает всё от обоих.
    </p>
    <?php
    # 3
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
    <p class="error">Fatal error: Allowed memory size of 268435456 bytes exhausted</p>
    <p>
        Внутри пространства имён <code>Strings</code> короткое имя <code>strlen</code> PHP сначала ищет в этом же пространстве.
        Там лежит наша функция, поэтому она вызывает саму себя бесконечно, пока не кончится память.
        Исправлено: внутри вызывается встроенная функция с обратной косой чертой — <code>\strlen($str)</code>.
        Скрипт в файле <code>task1_strings.php</code>: <code>namespace</code> должен быть первой командой файла.
    </p>
    <?php
    # 4
    echo "<pre>";
    require "task1_strings.php";
    echo "</pre>";
    ?>

    <h2>Часть 2. Скрипты, которые выводят не то</h2>

    <h3>Скрипт № 1</h3>
    <p>
        Конструктор называется <code>__construct</code> — с <b>двумя</b> подчёркиваниями.
        Метод <code>_construct</code> с одним подчёркиванием — обычный метод, при <code>new</code> он не вызывается,
        поэтому <code>$name</code> оставался <code>NULL</code>.
        (В ожидаемом выводе в методичке написано <code>BestClass</code> — это опечатка, класс называется <code>SomeClass</code>.)
    </p>
    <?php
    # 1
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
    <p>
        Внутри метода <code>$name</code> — это параметр, в который передали «Пузослав».
        Свойство объекта — другая переменная, к нему обращаются через <code>$this->name</code>.
        Параметр больше не нужен, поэтому он убран.
    </p>
    <?php
    # 2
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
