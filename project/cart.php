<?php
session_start();
require "database/db.php";
require "functions.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Убрать одно растение из корзины
if (isset($_POST["remove"])) {
    $id = (int) $_POST["id"];
    unset($_SESSION["cart"][$id]);

    header("Location: cart.php");
    exit;
}

// Очистить корзину
if (isset($_POST["clear"])) {
    $_SESSION["cart"] = [];

    header("Location: cart.php");
    exit;
}

// Собираем строки корзины: данные растения из базы + количество из сессии
$items = [];
$total = 0;

foreach ($_SESSION["cart"] ?? [] as $id => $quantity) {
    $stmt = $pdo->prepare("SELECT * FROM plant WHERE id = ?");
    $stmt->execute([$id]);
    $plant = $stmt->fetch();

    if ($plant) {
        $plant["quantity"] = $quantity;
        $plant["sum"] = $plant["price"] * $quantity;
        $items[] = $plant;
        $total += $plant["sum"];
    }
}

$pageTitle = "Корзина";
require "partials/header.php";
?>

<h1>Корзина</h1>

<?php if (count($items) === 0): ?>
    <p>Корзина пуста. <a href="catalog.php">Перейти в каталог</a></p>
<?php else: ?>
    <table class="table">
        <tr>
            <th></th>
            <th>Растение</th>
            <th>Цена</th>
            <th>Количество</th>
            <th>Сумма</th>
            <th></th>
        </tr>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><img src="<?= plant_image($item["image"]) ?>" alt="" class="thumb-small"></td>
                <td><a href="plant.php?id=<?= $item["id"] ?>"><?= htmlspecialchars($item["name"]) ?></a></td>
                <td><?= format_price($item["price"]) ?></td>
                <td><?= $item["quantity"] ?> шт.</td>
                <td><?= format_price($item["sum"]) ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="id" value="<?= $item["id"] ?>">
                        <button type="submit" name="remove" class="link-button">Убрать</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p class="price big">Итого: <?= format_price($total) ?></p>

    <form method="post">
        <button type="submit" name="clear" class="button button-light">Очистить корзину</button>
    </form>
<?php endif; ?>

<?php require "partials/footer.php"; ?>
