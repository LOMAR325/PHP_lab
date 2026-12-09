<?php
session_start();
require "database/db.php";
require "functions.php";

// Только для авторизованных: гостя отправляем на вход
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$categories = get_category($pdo);

$errors = [];
// Значения полей — пустые при первом открытии, введённые — после ошибки
$name = "";
$latinName = "";
$categoryId = 0;
$price = "";
$description = "";

if (isset($_POST["save"])) {
    $name = trim($_POST["name"]);
    $latinName = trim($_POST["latin_name"]);
    $categoryId = (int) $_POST["id_category"];
    $price = trim($_POST["price"]);
    $description = trim($_POST["description"]);

    if ($name === "") {
        $errors["name"] = "Введите название";
    }
    if ($categoryId === 0) {
        $errors["id_category"] = "Выберите категорию";
    }
    if (!is_numeric($price) || $price <= 0) {
        $errors["price"] = "Цена должна быть числом больше 0";
    }

    // Картинку сохраняем, только если остальные поля верны
    $image = "";
    if (count($errors) === 0) {
        $image = save_image($_FILES["image"]);
        if ($image === false) {
            $errors["image"] = "Можно загрузить только картинку: jpg, jpeg, png, webp";
        }
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare("
            INSERT INTO plant (id_category, name, latin_name, description, price, image)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$categoryId, $name, $latinName, $description, $price, $image]);

        header("Location: plant.php?id=" . $pdo->lastInsertId() . "&added=1");
        exit;
    }
}

$pageTitle = "Добавить растение";
require "partials/header.php";
?>

<div class="form-box wide">
    <h1>Добавить растение</h1>

    <!-- enctype нужен, чтобы форма могла отправить файл -->
    <form method="post" enctype="multipart/form-data" class="form">
        <label>Название</label>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>
        <span class="error"><?= $errors["name"] ?? "" ?></span>

        <label>Латинское название</label>
        <input type="text" name="latin_name" value="<?= htmlspecialchars($latinName) ?>">

        <label>Категория</label>
        <select name="id_category">
            <option value="0">— выберите —</option>
            <?php category_options($categories, $categoryId); ?>
        </select>
        <span class="error"><?= $errors["id_category"] ?? "" ?></span>

        <label>Цена, руб.</label>
        <input type="text" name="price" value="<?= htmlspecialchars($price) ?>" required>
        <span class="error"><?= $errors["price"] ?? "" ?></span>

        <label>Описание</label>
        <textarea name="description" rows="5"><?= htmlspecialchars($description) ?></textarea>

        <label>Фото</label>
        <input type="file" name="image" accept="image/*">
        <span class="error"><?= $errors["image"] ?? "" ?></span>

        <button type="submit" name="save" class="button">Добавить</button>
    </form>
</div>

<?php require "partials/footer.php"; ?>
