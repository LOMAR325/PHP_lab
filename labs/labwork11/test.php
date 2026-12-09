<?php
require "db.php";

$books = $pdo->query("select book.id,book.title as book_name,book.year,author.name as author_name,genre.title as genre_book from book join author on book.author_id=author.id join genre on genre.id=book.genre_id order by book.id")->fetchAll();


?>
<html>

<head>
    <title>Тестовое задание</title>
    <style>
        table,
        th,
        td {
            border: 1px black solid;
            border-collapse: collapse;
            padding: 5px 10px;
        }

        button {
            color: red;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <th>Название</th>
            <th>Год</th>
            <th>Автор</th>
            <th>Жанр</th>
            <th>Кнопка</th>
        </tr>
        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= $book['book_name'] ?></td>
                <td><?= $book['year'] ?></td>
                <td><?= $book['author_name'] ?></td>
                <td><?= $book['genre_book'] ?></td>
                <td>
                    <form method="get" action="test.php">
                        <input type="hidden" name="id" value="<?= $book['id'] ?>">
                        <button type="submit">Изменить</button>
                    </form>
                </td>

            </tr>
        <?php endforeach; ?>
    </table>
    <?php
    if ($_GET['id'] ?? "") {
        $s = $_GET['id'];
        $found_b = $pdo -> prepare("select book.id,book.title as book_name,book.year,author.name as author_name,genre.title as genre_book from book join author on book.author_id=author.id join genre on genre.id=book.genre_id where book.id = ? order by book.id");
        $found_b -> execute([$s]);
        $d = $found_b -> fetch();
        print_r($d);
    }
        
    ?>
</body>

</html>