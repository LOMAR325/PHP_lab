<?php
session_start();
require "database/db.php";
require "functions.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = (int) ($_GET["id"] ?? 0);

// Текущие данные растения
$stmt = $pdo->prepare("SELECT * FROM plant WHERE id = ?");
$stmt->execute([$id]);
$plant = $stmt->fetch();

if (!$plant) {
    header("Location: catalog.php");
    exit;
}

$categories = get_category($pdo);

$errors = [];
// При первом открытии в полях — данные из базы
$name = $plant["name"];
$latinName = $plant["latin_name"];
$categoryId = $plant["id_category"];
$price = $plant["price"];
$description = $plant["description"];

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

    // Новое фото — по желанию. Не выбрали файл — остаётся старое.
    $image = $plant["image"];
    if (count($errors) === 0) {
        $newImage = save_image($_FILES["image"]);
        if ($newImage === false) {
            $errors["image"] = "Можно загрузить только картинку: jpg, jpeg, png, webp";
        } elseif ($newImage !== "") {
            $image = $newImage;
        }
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare("
            UPDATE plant
            SET id_category = ?, name = ?, latin_name = ?, description = ?, price = ?, image = ?
            WHERE id = ?
        ");
        $stmt->execute([$categoryId, $name, $latinName, $description, $price, $image, $id]);

        header("Location: plant.php?id=$id&saved=1");
        exit;
    }
}

$pageTitle = "Изменить растение";
require "partials/header.php";
?>

<div class="form-box wide">
    <h1>Изменить растение</h1>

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
        <img src="<?= plant_image($plant["image"]) ?>" alt="" class="thumb">
        <input type="file" name="image" accept="image/*">
        <span class="hint">Если файл не выбрать, останется текущее фото.</span>
        <span class="error"><?= $errors["image"] ?? "" ?></span>

        <button type="submit" name="save" class="button">Сохранить</button>
        <a href="plant.php?id=<?= $id ?>" class="small">Отмена</a>
    </form>
</div>

<?php require "partials/footer.php"; ?>
