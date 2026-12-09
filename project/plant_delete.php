<?php
session_start();
require "database/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Удаляем только по POST: ссылкой (GET) удалить нельзя
if (isset($_POST["id"])) {
    $id = (int) $_POST["id"];

    $stmt = $pdo->prepare("DELETE FROM plant WHERE id = ?");
    $stmt->execute([$id]);

    // Если растение лежало в корзине — убираем и оттуда
    unset($_SESSION["cart"][$id]);
}

header("Location: index.php?deleted=1");
exit;
