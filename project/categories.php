<?php
session_start();
require "database/db.php";
require "functions.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$error = "";
$newName = "";
$parentId = 0;

// ----- Добавить категорию -----
if (isset($_POST["add"])) {
    $newName = trim($_POST["category"]);
    $parentId = (int) $_POST["id_parent_category"];

    if ($newName === "") {
        $error = "Введите название категории";
    } else {
        $stmt = $pdo->prepare("INSERT INTO plant_category (category, id_parent_category) VALUES (?, ?)");
        $stmt->execute([$newName, $parentId]);

        header("Location: categories.php?added=1");
        exit;
    }
}

// ----- Удалить категорию -----
if (isset($_POST["delete"])) {
    $id = (int) $_POST["id"];

    // Нельзя удалить категорию, в которой есть подкатегории или растения
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM plant_category WHERE id_parent_category = ?");
    $stmt->execute([$id]);
    $childCount = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM plant WHERE id_category = ?");
    $stmt->execute([$id]);
    $plantCount = $stmt->fetchColumn();

    if ($childCount > 0 || $plantCount > 0) {
        header("Location: categories.php?not_empty=1");
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM plant_category WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: categories.php?deleted=1");
    exit;
}

// Все категории: название, родитель и сколько в каждой растений.
// plant_category подключена дважды: c — сама категория, p — её родитель.
$rows = $pdo->query("
    SELECT c.id, c.category, p.category AS parent,
           (SELECT COUNT(*) FROM plant WHERE plant.id_category = c.id) AS plants
    FROM plant_category c
    LEFT JOIN plant_category p ON p.id = c.id_parent_category
    ORDER BY c.id
")->fetchAll();

$categories = get_category($pdo);

$pageTitle = "Категории";
require "partials/header.php";
?>

<h1>Категории (пункты меню)</h1>
<p class="muted">Меню сайта строится из этой таблицы. Добавьте категорию — и она сразу появится в меню.</p>

<?php if (isset($_GET["added"])): ?>
    <p class="message ok">Категория добавлена.</p>
<?php endif; ?>
<?php if (isset($_GET["deleted"])): ?>
    <p class="message ok">Категория удалена.</p>
<?php endif; ?>
<?php if (isset($_GET["not_empty"])): ?>
    <p class="message error">Категорию нельзя удалить: в ней есть подкатегории или растения.</p>
<?php endif; ?>

<div class="form-box wide left">
    <h2>Новая категория</h2>
    <form method="post" class="form">
        <label>Название</label>
        <input type="text" name="category" value="<?= htmlspecialchars($newName) ?>" required>

        <label>Родительская категория</label>
        <select name="id_parent_category">
            <option value="0">— верхний уровень меню —</option>
            <?php category_options($categories, $parentId); ?>
        </select>

        <span class="error"><?= $error ?></span>
        <button type="submit" name="add" class="button">Добавить</button>
    </form>
</div>

<table class="table">
    <tr>
        <th>id</th>
        <th>Категория</th>
        <th>Родитель</th>
        <th>Растений</th>
        <th></th>
    </tr>
    <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= $row["id"] ?></td>
            <td><a href="catalog.php?id=<?= $row["id"] ?>"><?= htmlspecialchars($row["category"]) ?></a></td>
            <td><?= htmlspecialchars($row["parent"] ?? "— верхний уровень —") ?></td>
            <td><?= $row["plants"] ?></td>
            <td>
                <form method="post" onsubmit="return confirm('Удалить категорию?')">
                    <input type="hidden" name="id" value="<?= $row["id"] ?>">
                    <button type="submit" name="delete" class="link-button">Удалить</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require "partials/footer.php"; ?>
