<?php
class Gallery
{
    private $title;
    private $owner;
    private $painting;

    public function __construct($title, $owner,$painting)
    {
        $this->title = $title;
        $this->owner = $owner;
        $this->painting = $painting;
    }
    public function getTitle()
    {
        return $this->title;
    }
    public function __toString()
    {
        $s = "Название галерии: <b>{$this->title}</b>, Владелец: <b>{$this->owner}</b>, Картины в наличии: ";
        foreach($this->painting as $item){
            $s .= ('<b style="color: red;">' . $item . "</b>, ");
        }
        return $s;
    }
}
interface Test {
    public function __toString();
}
class Painting implements Test
{
    private $title;
    public function __construct($title)
    {
        $this->title = $title;
    }
    public function __toString() {
        return "{$this->title}";
    }
}
?>
<html>

<head>
    <title>Тестовое задание</title>
</head>

<body>
    <?php
    $a1 = new Painting("картина 1");
    $a2 = new Painting("картина 2");
    $a3 = new Painting("картина 3");
    
    $b = [new Gallery("галерея 1", "иванов",[$a1,$a2]), new Gallery("галерея 2", "петров", [$a1,$a3]), new Gallery("галерея 3", "сидоров", [$a1,$a2,$a3])];

    foreach($b as $item){
        echo $item;
        echo "<br>";
    }
    ?>
</body>

</html>