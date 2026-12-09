<?php
// Обработчик AJAX-запроса «добавить в корзину».
// Его вызывает js/cart.js через $.ajax — страница при этом не перезагружается.
// Отвечает не HTML, а JSON — его читает JavaScript.
session_start();
require "database/db.php";

// Гость не может покупать
if (!isset($_SESSION["user_id"])) {
    echo json_encode(["result" => "error", "text_error" => "Войдите, чтобы добавлять растения в корзину"]);
    exit;
}

$id = (int) ($_POST["id"] ?? 0);

// Есть ли такое растение
$stmt = $pdo->prepare("SELECT COUNT(*) FROM plant WHERE id = ?");
$stmt->execute([$id]);
if ($stmt->fetchColumn() == 0) {
    echo json_encode(["result" => "error", "text_error" => "Такого растения нет"]);
    exit;
}

// Корзина хранится в сессии: ключ — id растения, значение — количество
if (!isset($_SESSION["cart"][$id])) {
    $_SESSION["cart"][$id] = 0;
}
$_SESSION["cart"][$id]++;

echo json_encode([
    "result" => "success",
    "count" => array_sum($_SESSION["cart"]),   // сколько всего штук в корзине
]);
