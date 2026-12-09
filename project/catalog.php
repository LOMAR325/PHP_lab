<?php
session_start();
require "database/db.php";
require "functions.php";

$categories = get_category($pdo);

if (isset($_GET["id"])) {
    // Каталог одной категории
    $id = (int) $_GET["id"];

    $stmt = $pdo->prepare("SELECT * FROM plant_category WHERE id = ?");
    $stmt->execute([$id]);
    $category = $stmt->fetch();

    if (!$category) {
        $pageTitle = "Категория не найдена";
        $plants = [];
    } else {
        $pageTitle = $category["category"];

        // Растения этой категории и всех её подкатегорий
        $plants = [];
        foreach (get_category_ids($categories, $id) as $categoryId) {
            $stmt = $pdo->prepare("SELECT * FROM plant WHERE id_category = ? ORDER BY name");
            $stmt->execute([$categoryId]);
            $plants = array_merge($plants, $stmt->fetchAll());
        }

        // Родительская категория — для ссылки «назад»
        $parent = false;
        if ($category["id_parent_category"] != 0) {
            $stmt = $pdo->prepare("SELECT * FROM plant_category WHERE id = ?");
            $stmt->execute([$category["id_parent_category"]]);
            $parent = $stmt->fetch();
        }
    }
} else {
    // Весь каталог
    $category = null;
    $pageTitle = "Весь каталог";
    $plants = $pdo->query("SELECT * FROM plant ORDER BY name")->fetchAll();
}

require "partials/header.php";
?>

<?php if ($category === false): ?>
    <h1>Категория не найдена</h1>
    <p><a href="catalog.php">Перейти в каталог</a></p>
<?php else: ?>

    <?php if ($category !== null && $parent): ?>
        <p class="small"><a href="catalog.php?id=<?= $parent["id"] ?>">← <?= htmlspecialchars($parent["category"]) ?></a></p>
    <?php endif; ?>

    <h1><?= htmlspecialchars($pageTitle) ?></h1>

    <?php if ($category !== null && !empty($categories[$category["id"]])): ?>
        <!-- Подкатегории — из того же массива, что и меню -->
        <div class="subcategories">
            <?php foreach ($categories[$category["id"]] as $sub): ?>
                <a href="catalog.php?id=<?= $sub["id"] ?>"><?= htmlspecialchars($sub["category"]) ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <p class="muted">Растений: <?= count($plants) ?></p>

    <?php if (count($plants) === 0): ?>
        <p>В этой категории пока нет растений.</p>
    <?php else: ?>
        <div class="cards">
            <?php foreach ($plants as $plant): ?>
                <?php include "partials/plant_card.php"; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?php require "partials/footer.php"; ?>
