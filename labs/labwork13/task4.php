<?php
require_once "book.php";
require_once "library.php";

# Вывод списка книг — show() и findBook() только возвращают массив, а выводит его страница
function printBooks($books)
{
    if (count($books) === 0) {
        echo "  (нет книг)\n";
        return;
    }

    foreach ($books as $book) {
        $status = $book->isAvailable() ? "в наличии" : "выдана";
        echo "  ", $book, " — ", $status, "\n";
    }
}
?>
<html>

<head>
    <meta charset="utf-8">
    <title>ЛР13 — Задание 4</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <p><a href="lab13.php">К лабораторной</a></p>
    <h1>Задание 4. Класс Library</h1>

    <?php
    $library = new Library("Городская библиотека");

    $library->addBook(new Book("Мастер и Маргарита", "Михаил Булгаков", 1967));
    $library->addBook(new Book("Собачье сердце", "Михаил Булгаков", 1925));
    $library->addBook(new Book("Преступление и наказание", "Фёдор Достоевский", 1866));
    $library->addBook(new Book("Идиот", "Фёдор Достоевский", 1869));
    ?>

    <h2>addBook() и show(0) — все книги</h2>
    <pre><?php
    echo "Библиотека: ", $library->getName(), "\n";
    printBooks($library->show(0));
    ?></pre>

    <h2>borrow() — взять книги № 1 и № 3</h2>
    <pre><?php
    $library->borrow(1);
    $library->borrow(3);

    echo "show(1) — в наличии:\n";
    printBooks($library->show(1));

    echo "show(2) — выданы:\n";
    printBooks($library->show(2));
    ?></pre>

    <h2>return() — вернуть книгу № 1</h2>
    <pre><?php
    $library->return(1);

    echo "show(2) — выданы:\n";
    printBooks($library->show(2));
    ?></pre>

    <h2>findBook() — поиск по части названия</h2>
    <pre><?php
    echo "findBook(\"сердце\"):\n";
    printBooks($library->findBook("сердце"));

    echo "findBook(\"И\") — без учёта регистра:\n";
    printBooks($library->findBook("И"));

    echo "findBook(\"Гарри\"):\n";
    printBooks($library->findBook("Гарри"));
    ?></pre>

    <h2>Обработка ошибок</h2>
    <pre><?php
    echo "Взять книгу № 3, которую уже взяли: ";
    try {
        $library->borrow(3);
    } catch (Exception $e) {
        echo $e->getMessage(), "\n";
    }

    echo "Вернуть книгу № 2, которую не брали: ";
    try {
        $library->return(2);
    } catch (Exception $e) {
        echo $e->getMessage(), "\n";
    }

    echo "Взять книгу № 99: ";
    try {
        $library->borrow(99);
    } catch (Exception $e) {
        echo $e->getMessage(), "\n";
    }

    echo "show(5): ";
    try {
        $library->show(5);
    } catch (Exception $e) {
        echo $e->getMessage(), "\n";
    }

    echo "addBook(\"просто строка\"): ";
    try {
        $library->addBook("просто строка");
    } catch (TypeError $e) {
        echo "TypeError — передать можно только объект Book";
    }
    ?></pre>
</body>

</html>
