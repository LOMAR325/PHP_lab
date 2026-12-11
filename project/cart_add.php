<?php
session_start();
require "database/db.php";

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["result" => "error", "text_error" => "Войдите, чтобы добавлять растения в корзину"]);
    exit;
}

$id = (int) ($_POST["id"] ?? 0);

$stmt = $pdo->prepare("SELECT COUNT(*) FROM plant WHERE id = ?");
$stmt->execute([$id]);
if ($stmt->fetchColumn() == 0) {
    echo json_encode(["result" => "error", "text_error" => "Такого растения нет"]);
    exit;
}

if (!isset($_SESSION["cart"][$id])) {
    $_SESSION["cart"][$id] = 0;
}
$_SESSION["cart"][$id]++;

echo json_encode([
    "result" => "success",
    "count" => array_sum($_SESSION["cart"]),  
]);
