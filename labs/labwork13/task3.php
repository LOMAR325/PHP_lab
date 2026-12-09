<?php
require_once "book.php";
?>
<html>

<head>
    <meta charset="utf-8">
    <title>ЛР13 — Задание 3</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <p><a href="lab13.php">К лабораторной</a></p>
    <h1>Задание 3. Класс Book</h1>

    <?php
    $book1 = new Book("Мастер и Маргарита", "Михаил Булгаков", 1967);
    $book2 = new Book("Преступление и наказание", "Фёдор Достоевский", 1866);
    $book3 = new Book("Дюна", "Фрэнк Герберт", 1965);
    ?>

    <h2>Автоинкремент id и случайное число страниц</h2>
    <p>Каждая новая книга получает следующий номер от статического счётчика. Число страниц выбирается случайно — обнови страницу, и оно изменится.</p>
    <pre><?php
            echo "id: ", $book1->getId(), ", страниц: ", $book1->getPageCount(), "\n";
            echo "id: ", $book2->getId(), ", страниц: ", $book2->getPageCount(), "\n";
            echo "id: ", $book3->getId(), ", страниц: ", $book3->getPageCount();
            ?></pre>

    <h2>Геттеры и сеттеры</h2>
    <pre><?php
            echo "getTitle(): ", $book3->getTitle(), "\n";

            $book3->setTitle("Дюна. Мессия");
            echo "после setTitle(): ", $book3->getTitle(), "\n";

            echo "setYear(3000): ";
            try {
                $book3->setYear(3000);
            } catch (Exception $e) {
                echo $e->getMessage(), "\n";
            }

            echo "setTitle(\"\"): ";
            try {
                $book3->setTitle("");
            } catch (Exception $e) {
                echo $e->getMessage();
            }
            ?></pre>

    <h2>Только для чтения: id и pageCount</h2>
    <p>Сеттеров <code>setId()</code> и <code>setPageCount()</code> нет, а <code>__set</code> запрещает их запись.</p>
    <pre><?php
            echo "\$book1->pageCount = 5: ";
            try {
                $book1->pageCount = 5;
            } catch (Exception $e) {
                echo $e->getMessage(), "\n";
            }

            echo "\$book1->id = 100: ";
            try {
                $book1->id = 100;
            } catch (Exception $e) {
                echo $e->getMessage(), "\n";
            }

            echo "значения не изменились: id ", $book1->getId(), ", страниц ", $book1->getPageCount();
            ?></pre>

    <h2>__get и __set</h2>
    <p>Свойства приватные, но обращение к ним снаружи перехватывают магические методы.</p>
    <pre><?php
            echo "\$book2->title: ", $book2->title, "\n";
            echo "\$book2->author: ", $book2->author, "\n";

            $book2->year = 1867;
            echo "после \$book2->year = 1867: ", $book2->year, "\n";

            echo "\$book2->price: ";
            try {
                echo $book2->price;
            } catch (Exception $e) {
                echo $e->getMessage();
            }
            ?></pre>

    <h2>__toString</h2>
    <p>Объект можно вывести через <code>echo</code> как строку.</p>
    <pre><?php
            echo $book1, "\n";
            echo $book2, "\n";
            echo $book3;
            ?></pre>

    <h2>__call</h2>
    <p>Вызов метода, которого нет в классе.</p>
    <pre><?php
            echo $book1->read(10, 20);
            ?></pre>
</body>

</html>