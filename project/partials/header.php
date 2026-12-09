<?php
// Верх каждой страницы: <head>, шапка и меню.
// Перед подключением на странице уже должны быть: session_start(), $pdo и $pageTitle.

$menu = get_category($pdo);
$cartCount = array_sum($_SESSION["cart"] ?? []);
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — Питомник «Зелёный сад»</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="header">
        <div class="container header-top">
            <a href="index.php" class="logo">
                <span class="logo-mark">🌿</span>
                <span>
                    <b>Зелёный сад</b>
                    <small>питомник растений</small>
                </span>
            </a>

            <div class="user-links">
                <?php if (isset($_SESSION["user_id"])): ?>
                    <!-- Авторизованный пользователь -->
                    <span class="hello">Здравствуйте, <b><?= htmlspecialchars($_SESSION["login"]) ?></b></span>
                    <a href="plant_add.php">+ Растение</a>
                    <a href="categories.php">Категории</a>
                    <a href="cart.php" class="cart-link">Корзина <span id="cart-count"><?= $cartCount ?></span></a>
                    <a href="logout.php">Выйти</a>
                <?php else: ?>
                    <!-- Гость -->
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
