<?php
session_start();
require "database/db.php";
require "functions.php";

$error = "";
$login = "";

if (isset($_POST["enter"])) {
    $login = trim($_POST["login"]);
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM user WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();   // строка пользователя или false, если логина нет

    if ($user && password_verify($password, $user["password_hash"])) {
        session_regenerate_id(true);   // новый id сессии после входа — защита от подмены сессии
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["login"] = $user["login"];

        header("Location: index.php");
        exit;
    }

    $error = "Неверный логин или пароль";
}

$pageTitle = "Вход";
require "partials/header.php";
?>

<div class="form-box">
    <h1>Вход</h1>

    <?php if (isset($_GET["registered"])): ?>
        <p class="message ok">Регистрация прошла успешно. Теперь войдите.</p>
    <?php endif; ?>

    <form method="post" class="form">
        <label>Логин</label>
        <input type="text" name="login" value="<?= htmlspecialchars($login) ?>" required>

        <label>Пароль</label>
        <input type="password" name="password" required>

        <span class="error"><?= $error ?></span>

        <button type="submit" name="enter" class="button">Войти</button>
    </form>

    <p class="small">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
</div>

<?php require "partials/footer.php"; ?>
