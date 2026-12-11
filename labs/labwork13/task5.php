<?php
require_once "task5_books.php";
require_once "library.php";
?>
<html>

<head>
    <meta charset="utf-8">
    <title>ЛР13 — Задание 5</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <p><a href="lab13.php">К лабораторной</a></p>
    <h1>Задание 5</h1>

    <?php
    $novel = new FictionBook("Мастер и Маргарита", "Михаил Булгаков", 1967, "epub");
    $science = new NonFictionBook("Краткая история времени", "Стивен Хокинг", 1988);
    ?>

    <h2>FictionBook и NonFictionBook</h2>
    <pre><?php
    echo $novel, "\n";
    echo "  жанр: ", $novel->getGenre(), "\n";
    echo "  формат: ", $novel->getFormat(), ", размер: ", $novel->getSize(), " КБ\n\n";

    echo $science, "\n";
    echo "  жанр: ", $science->getGenre(), "\n";
    echo "  формат: ", $science->getFormat(), ", размер: ", $science->getSize(), " КБ";
    ?></pre>

    <h2>instanceof</h2>
    <pre><?php
    echo "\$novel — это FictionBook? ";
    var_dump($novel instanceof FictionBook);
    echo "\$novel — это Book? ";
    var_dump($novel instanceof Book);
    echo "\$novel — это Digital? ";
    var_dump($novel instanceof Digital);
    echo "\$science — это FictionBook? ";
    var_dump($science instanceof FictionBook);
    ?></pre>

    <h2>new Book()</h2>
    <pre><?php
    try {
        $book = new Book("Книга", "Автор", 2000);
    } catch (Error $e) {
        echo "Error: ", $e->getMessage();
    }
    ?></pre>

    <h2>Library</h2>
    <pre><?php
    $library = new Library("Электронная библиотека");
    $library->addBook($novel);
    $library->addBook($science);
    $library->borrow($science->getId());

    foreach ($library->show(0) as $book) {
        $status = $book->isAvailable() ? "в наличии" : "выдана";
        echo $book->getTitle(), " — ", $book->getGenre(), " — ", $status, "\n";
    }
    ?></pre>
</body>

</html>
