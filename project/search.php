<?php
session_start();
require "database/db.php";
require "functions.php";

$categories = get_category($pdo);

$q = trim($_GET["q"] ?? "");
$categoryId = (int) ($_GET["category"] ?? 0);
$priceFrom = trim($_GET["price_from"] ?? "");
$priceTo = trim($_GET["price_to"] ?? "");

$where = [];
$params = [];

if ($q !== "") {
    $where[] = "(name LIKE ? OR latin_name LIKE ?)";
    $params[] = "%" . $q . "%";
    $params[] = "%" . $q . "%";
}

if ($categoryId > 0) {
    $marks = [];
    foreach (get_category_ids($categories, $categoryId) as $id) {
        $marks[] = "?";
        $params[] = $id;
    }
    $where[] = "id_category IN (" . implode(", ", $marks) . ")";
}

if (is_numeric($priceFrom)) {
    $where[] = "price >= ?";
    $params[] = $priceFrom;
}

if (is_numeric($priceTo)) {
    $where[] = "price <= ?";
    $params[] = $priceTo;
}

$sql = "SELECT * FROM plant";
if (count($where) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY name";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$plants = $stmt->fetchAll();

$pageTitle = "Поиск";
require "partials/header.php";
?>

<h1>Поиск растений</h1>

<form method="get" class="search-form">
    <div>
        <label for="q">Название</label>
        <input type="text" id="q" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="русское или латинское">
    </div>

    <div>
        <label for="category">Категория</label>
        <select id="category" name="category">
            <option value="0">Все категории</option>
            <?php category_options($categories, $categoryId); ?>
        </select>
    </div>

    <div>
        <label for="price_from">Цена от</label>
        <input type="number" id="price_from" name="price_from" value="<?= htmlspecialchars($priceFrom) ?>" min="0" step="0.01">
    </div>

    <div>
        <label for="price_to">Цена до</label>
        <input type="number" id="price_to" name="price_to" value="<?= htmlspecialchars($priceTo) ?>" min="0" step="0.01">
    </div>

    <div class="search-buttons">
        <button type="submit" class="button">Найти</button>
        <a href="search.php" class="small">Сбросить</a>
    </div>
</form>

<p class="muted">Найдено: <?= count($plants) ?></p>

<?php if (count($plants) === 0): ?>
    <p>По вашему запросу ничего не найдено.</p>
<?php else: ?>
    <div class="cards">
        <?php foreach ($plants as $plant): ?>
            <?php include "partials/plant_card.php"; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require "partials/footer.php"; ?>
