<?php
session_start();
require "database/db.php";
require "functions.php";

$id = (int) ($_GET["id"] ?? 0);

$stmt = $pdo->prepare("
    SELECT plant.*, plant_category.category
    FROM plant
    JOIN plant_category ON plant_category.id = plant.id_category
    WHERE plant.id = ?
");
$stmt->execute([$id]);
$plant = $stmt->fetch();

$stmt = $pdo->prepare("
    SELECT comment.*, user.login
    FROM comment
    JOIN user ON user.id = comment.id_user
    WHERE comment.id_plant = ?
    ORDER BY comment.created_at
");
$stmt->execute([$id]);
$comments = $stmt->fetchAll();

$pageTitle = $plant ? $plant["name"] : "Растение не найдено";
require "partials/header.php";
?>

<?php if (!$plant): ?>
    <h1>Растение не найдено</h1>
    <p><a href="catalog.php">Перейти в каталог</a></p>
<?php else: ?>

    <?php if (isset($_GET["saved"])): ?>
        <p class="message ok">Изменения сохранены.</p>
    <?php endif; ?>
    <?php if (isset($_GET["added"])): ?>
        <p class="message ok">Растение добавлено.</p>
    <?php endif; ?>

    <div class="plant">
        <img src="<?= plant_image($plant["image"]) ?>" alt="<?= htmlspecialchars($plant["name"]) ?>" class="plant-image">

        <div class="plant-info">
            <a href="catalog.php?id=<?= $plant["id_category"] ?>" class="small"><?= htmlspecialchars($plant["category"]) ?></a>
            <h1><?= htmlspecialchars($plant["name"]) ?></h1>
            <p class="latin"><?= htmlspecialchars($plant["latin_name"]) ?></p>
            <p><?= nl2br(htmlspecialchars($plant["description"])) ?></p>
            <p class="price big"><?= format_price($plant["price"]) ?></p>

            <?php if (isset($_SESSION["user_id"])): ?>
                <button class="button add-to-cart" data-id="<?= $plant["id"] ?>">В корзину</button>

                <div class="actions">
                    <a href="plant_edit.php?id=<?= $plant["id"] ?>" class="button button-light">Изменить</a>
                    <form method="post" action="plant_delete.php" onsubmit="return confirm('Удалить растение?')">
                        <input type="hidden" name="id" value="<?= $plant["id"] ?>">
                        <button type="submit" class="button button-danger">Удалить</button>
                    </form>
                </div>
            <?php else: ?>
                <p class="muted"><a href="login.php">Войдите</a> или <a href="register.php">зарегистрируйтесь</a>, чтобы купить это растение.</p>
            <?php endif; ?>
        </div>
    </div>

    <section class="comments">
        <h2>Комментарии</h2>

        <div id="comments">
            <?php if (count($comments) === 0): ?>
                <p class="muted" id="no-comments">Комментариев пока нет.</p>
            <?php endif; ?>

            <?php foreach ($comments as $comment): ?>
                <div class="comment">
                    <b><?= htmlspecialchars($comment["login"]) ?></b>
                    <span class="muted small"><?= date("d.m.Y H:i", strtotime($comment["created_at"])) ?></span>
                    <p><?= nl2br(htmlspecialchars($comment["text"])) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (isset($_SESSION["user_id"])): ?>
            <form id="comment-form" class="form comment-form" data-id="<?= $plant["id"] ?>">
                <label for="comment-text">Ваш комментарий</label>
                <textarea id="comment-text" rows="3" required></textarea>
                <span class="error" id="comment-error"></span>
                <button type="submit" class="button">Отправить</button>
            </form>
        <?php else: ?>
            <p class="muted"><a href="login.php">Войдите</a>, чтобы оставить комментарий.</p>
        <?php endif; ?>
    </section>

<?php endif; ?>

<?php require "partials/footer.php"; ?>
