<?php
session_start();
require "database/db.php";

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["result" => "error", "text_error" => "Войдите, чтобы оставить комментарий"]);
    exit;
}

$plantId = (int) ($_POST["id_plant"] ?? 0);
$text = trim($_POST["text"] ?? "");

if ($text === "") {
    echo json_encode(["result" => "error", "text_error" => "Напишите текст комментария"]);
    exit;
}

if (mb_strlen($text) > 1000) {
    echo json_encode(["result" => "error", "text_error" => "Комментарий не длиннее 1000 символов"]);
    exit;
}

$stmt = $pdo->prepare("SELECT COUNT(*) FROM plant WHERE id = ?");
$stmt->execute([$plantId]);
if ($stmt->fetchColumn() == 0) {
    echo json_encode(["result" => "error", "text_error" => "Такого растения нет"]);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO comment (id_plant, id_user, text) VALUES (?, ?, ?)");
$stmt->execute([$plantId, $_SESSION["user_id"], $text]);

$stmt = $pdo->prepare("SELECT created_at FROM comment WHERE id = ?");
$stmt->execute([$pdo->lastInsertId()]);
$createdAt = $stmt->fetchColumn();

echo json_encode([
    "result" => "success",
    "login" => htmlspecialchars($_SESSION["login"]),
    "date" => date("d.m.Y H:i", strtotime($createdAt)),
    "text" => nl2br(htmlspecialchars($text)),
]);
