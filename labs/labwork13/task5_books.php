<?php
# Задание 5: класс Book из задания 3, переделанный в абстрактный базовый класс.
# Изменения отмечены комментариями «ЗАДАНИЕ 5».

# ЗАДАНИЕ 5: интерфейс — список методов, которые обязан иметь класс
interface Digital
{
    public function getFormat();   // формат файла
    public function getSize();     // размер файла
}

# ЗАДАНИЕ 5: abstract — объект Book создать нельзя, только наследников
#            implements Digital — Book обещает реализовать методы интерфейса
abstract class Book implements Digital
{
    private static $lastId = 0;

    private $id;
    private $title;
    private $author;
    private $year;
    private $pageCount;
    private $format;   // ЗАДАНИЕ 5: формат файла

    private $available = true;

    public function __construct($title, $author, $year, $format = "pdf")
    {
        self::$lastId++;
        $this->id = self::$lastId;

        $this->setTitle($title);
        $this->setAuthor($author);
        $this->setYear($year);

        $this->pageCount = rand(100, 1000);
        $this->format = $format;
    }

    # ЗАДАНИЕ 5: абстрактный метод — без тела, его пишут наследники
    abstract public function getGenre();

    # ЗАДАНИЕ 5: методы интерфейса Digital
    public function getFormat()
    {
        return $this->format;
    }

    public function getSize()
    {
        return $this->pageCount * 2;   // размер в КБ: примерно 2 КБ на страницу
    }

    # ----- дальше всё как в задании 3 -----

    public function getId()
    {
        return $this->id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getAuthor()
    {
        return $this->author;
    }

    public function getYear()
    {
        return $this->year;
    }

    public function getPageCount()
    {
        return $this->pageCount;
    }

    public function setTitle($title)
    {
        if (trim($title) === "") {
            throw new Exception("Название не может быть пустым");
        }
        $this->title = trim($title);
    }

    public function setAuthor($author)
    {
        if (trim($author) === "") {
            throw new Exception("Автор не может быть пустым");
        }
        $this->author = trim($author);
    }

    public function setYear($year)
    {
        if ($year < 1 || $year > date("Y")) {
            throw new Exception("Год должен быть от 1 до " . date("Y"));
        }
        $this->year = $year;
    }

    public function isAvailable()
    {
        return $this->available;
    }

    public function setAvailable($available)
    {
        $this->available = $available;
    }

    public function __get($name)
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        }
        throw new Exception("Свойства $name нет");
    }

    public function __set($name, $value)
    {
        if ($name === "title") {
            $this->setTitle($value);
        } elseif ($name === "author") {
            $this->setAuthor($value);
        } elseif ($name === "year") {
            $this->setYear($value);
        } else {
            throw new Exception("Свойство $name изменить нельзя");
        }
    }

    public function __toString()
    {
        return "№{$this->id}. {$this->author} — «{$this->title}», {$this->year} г., {$this->pageCount} стр.";
    }

    public function __call($name, $arguments)
    {
        return "Метода $name() нет. Переданные аргументы: " . implode(", ", $arguments);
    }
}

# ЗАДАНИЕ 5: наследники — получают от Book всё и пишут только getGenre()
class FictionBook extends Book
{
    public function getGenre()
    {
        return "Художественная литература";
    }
}

class NonFictionBook extends Book
{
    public function getGenre()
    {
        return "Нехудожественная литература";
    }
}
