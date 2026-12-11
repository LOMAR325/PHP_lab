<?php
class Library
{
    private $name;
    private $books = [];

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
