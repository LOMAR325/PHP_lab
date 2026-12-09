<?php
# Класс Library — задание 4. Работает с объектами Book (задание 3)
# и с наследниками Book (задание 5). Сам файл Book не подключает —
# нужный вариант Book подключает страница.
class Library
{
    private $name;
    private $books = [];   // ключ — id книги, значение — объект Book

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function getName()
    {
        return $this->name;
    }

    public function addBook(Book $book)
    {
        $this->books[$book->getId()] = $book;
    }

    # Взять книгу по id
    public function borrow($id)
    {
        if (!isset($this->books[$id])) {
            throw new Exception("Книги с номером $id нет в библиотеке");
        }

        $book = $this->books[$id];

        if (!$book->isAvailable()) {
            throw new Exception("Книгу «{$book->getTitle()}» уже взяли");
        }

        $book->setAvailable(false);
    }

    # Вернуть книгу по id
    public function return($id)
    {
        if (!isset($this->books[$id])) {
            throw new Exception("Книги с номером $id нет в библиотеке");
        }

        $book = $this->books[$id];

        if ($book->isAvailable()) {
            throw new Exception("Книгу «{$book->getTitle()}» никто не брал");
        }

        $book->setAvailable(true);
    }

    # 0 — все книги, 1 — в наличии, 2 — выданные
    public function show($mode = 0)
    {
        if ($mode !== 0 && $mode !== 1 && $mode !== 2) {
            throw new Exception("Неизвестный режим $mode, есть только 0, 1, 2");
        }

        $result = [];

        foreach ($this->books as $id => $book) {
            if ($mode === 0) {
                $result[$id] = $book;
            }
            if ($mode === 1 && $book->isAvailable()) {
                $result[$id] = $book;
            }
            if ($mode === 2 && !$book->isAvailable()) {
                $result[$id] = $book;
            }
        }

        return $result;
    }

    # Поиск по части названия без учёта регистра
    public function findBook($searchTitle)
    {
        $result = [];

        foreach ($this->books as $id => $book) {
            if (mb_stripos($book->getTitle(), $searchTitle) !== false) {
                $result[$id] = $book;
            }
        }

        return $result;
    }
}
