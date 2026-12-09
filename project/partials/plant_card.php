<?php
// Карточка одного растения. Подключается внутри foreach, где уже есть $plant.
?>
<div class="card">
    <a href="plant.php?id=<?= $plant["id"] ?>" class="card-image">
        <img src="<?= plant_image($plant["image"]) ?>" alt="<?= htmlspecialchars($plant["name"]) ?>">
    </a>
    <div class="card-body">
        <a href="plant.php?id=<?= $plant["id"] ?>" class="card-title"><?= htmlspecialchars($plant["name"]) ?></a>
        <div class="latin"><?= htmlspecialchars($plant["latin_name"]) ?></div>
        <div class="card-bottom">
            <span class="price"><?= format_price($plant["price"]) ?></span>
            <?php if (isset($_SESSION["user_id"])): ?>
                <button class="button add-to-cart" data-id="<?= $plant["id"] ?>">В корзину</button>
            <?php else: ?>
                <a href="login.php" class="muted small">Войдите, чтобы купить</a>
            <?php endif; ?>
        </div>
    </div>
</div>
