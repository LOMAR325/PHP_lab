<?php
# Абстракция: Transport — общее понятие «транспорт».
# Он говорит, ЧТО умеет любой транспорт (move), но не говорит, КАК.
abstract class Transport
{
    # protected — видно в этом классе и в наследниках, но НЕ снаружи
    protected $name;
    protected $speed = 0;
    protected $maxSpeed;

    public function __construct($name, $maxSpeed)
    {
        $this->name = $name;
        $this->maxSpeed = $maxSpeed;
    }

    # Инкапсуляция: скорость меняется только через этот метод, а он проверяет значение
    public function setSpeed($speed)
    {
        if ($speed < 0 || $speed > $this->maxSpeed) {
            throw new Exception("Скорость {$this->name} должна быть от 0 до {$this->maxSpeed} км/ч");
        }
        $this->speed = $speed;
    }

    public function getSpeed()
    {
        return $this->speed;
    }

    # Общий метод — один на всех наследников (наследование)
    public function info()
    {
        return "{$this->name}: {$this->move()}, скорость {$this->speed} км/ч";
    }

    # Абстрактный метод — без тела, каждый наследник обязан написать свой
    abstract public function move();
}

# Наследование: наследники получают всё от Transport и дописывают только move()
class Car extends Transport
{
    public function move()
    {
        return "едет по дороге";
    }
}

class Bicycle extends Transport
{
    public function move()
    {
        return "крутит педали по велодорожке";
    }
}

class Boat extends Transport
{
    public function move()
    {
        return "плывёт по воде";
    }
}
?>
<html>

<head>
    <meta charset="utf-8">
    <title>ЛР13 — Задание 2</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <p><a href="lab13.php">К лабораторной</a></p>
    <h1>Задание 2. Четыре принципа ООП</h1>

    <?php
    $car = new Car("Машина", 180);
    $bicycle = new Bicycle("Велосипед", 40);
    $boat = new Boat("Лодка", 60);

    $car->setSpeed(90);
    $bicycle->setSpeed(20);
    $boat->setSpeed(35);
    ?>

    <h2>Абстракция</h2>
    <p>
        Класс <code>Transport</code> — абстрактный: в нём есть абстрактный метод <code>move()</code> без тела.
        Он описывает, <b>что</b> умеет любой транспорт, но не <b>как</b>. Создать «просто транспорт» нельзя:
    </p>
    <pre><?php
    try {
        $t = new Transport("Что-то", 100);
    } catch (Error $e) {
        echo "Error: ", $e->getMessage();
    }
    ?></pre>

    <h2>Наследование</h2>
    <p>
        <code>Car</code>, <code>Bicycle</code> и <code>Boat</code> наследуют <code>Transport</code> (<code>extends</code>).
        Свойства, конструктор, <code>setSpeed()</code> и <code>info()</code> написаны один раз — в родителе.
        Наследники дописали только свой <code>move()</code>.
    </p>
    <pre><?php
    echo "Car — это Transport? ";
    var_dump($car instanceof Transport);
    ?></pre>

    <h2>Полиморфизм</h2>
    <p>
        В цикле у каждого объекта вызывается один и тот же метод <code>info()</code> (а внутри него <code>move()</code>).
        Цикл не знает, машина перед ним или лодка, а результат у каждого свой:
    </p>
    <pre><?php
    $transports = [$car, $bicycle, $boat];

    foreach ($transports as $transport) {
        echo $transport->info(), "\n";
    }
    ?></pre>

    <h2>Инкапсуляция</h2>
    <p>
        Скорость хранится в закрытом (<code>protected</code>) свойстве. Снаружи изменить её напрямую нельзя —
        только через <code>setSpeed()</code>, который проверяет значение.
    </p>
    <pre><?php
    echo "Прямая запись \$car->speed = 500:\n";
    try {
        $car->speed = 500;
    } catch (Error $e) {
        echo "  Error: ", $e->getMessage(), "\n";
    }

    echo "Через метод \$bicycle->setSpeed(300):\n";
    try {
        $bicycle->setSpeed(300);
    } catch (Exception $e) {
        echo "  Exception: ", $e->getMessage(), "\n";
    }

    echo "Скорость велосипеда не изменилась: ", $bicycle->getSpeed(), " км/ч";
    ?></pre>
</body>

</html>
