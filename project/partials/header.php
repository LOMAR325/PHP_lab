<?php
$menu = get_category($pdo);
$cartCount = array_sum($_SESSION["cart"] ?? []);
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — Питомник «Алькрона»</title>
    <link rel="icon" href="img/favicon.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Literata:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="header">
        <div class="container header-top">
            <a href="index.php" class="logo">
                <img src="img/logo.png" alt="Алькрона" class="logo-mark">
                <span>
                    <b>Алькрона</b>
                    <small>питомник декоративных растений</small>
                </span>
            </a>

            <form action="search.php" method="get" class="header-search">
                <input type="text" name="q" placeholder="Поиск растений">
                <button type="submit" class="button button-small">Найти</button>
            </form>

            <div class="user-links">
                <?php if (isset($_SESSION["user_id"])): ?>
                    <span class="hello">Здравствуйте, <b><?= htmlspecialchars($_SESSION["login"]) ?></b></span>
                    <a href="plant_add.php">+ Растение</a>
                    <a href="categories.php">Категории</a>
                    <a href="cart.php" class="cart-link">Корзина <span id="cart-count"><?= $cartCount ?></span></a>
                    <a href="logout.php">Выйти</a>
                <?php else: ?>
                    <a href="login.php">Вход</a>
                    <a href="register.php" class="button button-small">Регистрация</a>
                <?php endif; ?>
            </div>
        </div>

        <nav class="menu">
            <div class="container">
                <?php view_category($menu); ?>
            </div>
        </nav>
    </header>

    <main class="container main">
