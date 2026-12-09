<?php
# Класс Book — задание 3. Его же использует задание 4 (класс Library).
class Book
{
    private static $lastId = 0;   // статический счётчик — один на весь класс, помнит последний выданный id

    private $id;          // номер этой книги — только для чтения
    private $title;
    private $author;
    private $year;
    private $pageCount;   // только для чтения, назначается случайно в конструкторе

    private $available = true;   // для задания 4: книга в библиотеке (true) или её взяли (false)

    public function __construct($title, $author, $year)
    {
        self::$lastId++;              // автоинкремент: счётчик +1
        $this->id = self::$lastId;    // и этот номер получает новая книга

        $this->setTitle($title);      // через сеттеры — чтобы сработали проверки
        $this->setAuthor($author);
        $this->setYear($year);

        $this->pageCount = rand(100, 1000);
    }

    # ----- геттеры -----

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

    # ----- сеттеры (для id и pageCount их нет — они только для чтения) -----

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

    # ----- для задания 4 -----

    public function isAvailable()
    {
        return $this->available;
    }

    public function setAvailable($available)
    {
        $this->available = $available;
    }

    # ----- магические методы -----

    # Читают недоступное (private) свойство: echo $book->title
    public function __get($name)
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        }
        throw new Exception("Свойства $name нет");
    }

    # Записывают в недоступное свойство: $book->title = "..."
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

    # Объект как строка: echo $book
    public function __toString()
    {
        return "№{$this->id}. {$this->author} — «{$this->title}», {$this->year} г., {$this->pageCount} стр.";
    }

    # Вызов несуществующего метода: $book->read(10, 20)
    public function __call($name, $arguments)
    {
        return "Метода $name() нет. Переданные аргументы: " . implode(", ", $arguments);
    }
}
