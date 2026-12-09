<?php
session_start();
require "database/db.php";
require "functions.php";

// 8 последних добавленных растений
$newPlants = $pdo->query("SELECT * FROM plant ORDER BY id DESC LIMIT 8")->fetchAll();

$pageTitle = "Главная";
require "partials/header.php";
?>

<?php if (isset($_GET["deleted"])): ?>
    <p class="message ok">Растение удалено.</p>
<?php endif; ?>

<section class="hero">
    <div class="hero-text">
        <h1>Растения для вашего сада</h1>
        <p>
            Хвойные и лиственные деревья, цветущие кустарники, многолетники, розы и лианы —
            выращиваем сами и отправляем по всей стране.
        </p>
        <a href="catalog.php" class="button">Весь каталог</a>
    </div>
    <img src="img/plants/hydrangea-vanille-fraise.jpg" alt="Гортензия метельчатая">
</section>

<h2>Новые поступления</h2>

<div class="cards">
    <?php foreach ($newPlants as $plant): ?>
        <?php include "partials/plant_card.php"; ?>
    <?php endforeach; ?>
</div>

<?php require "partials/footer.php"; ?>
