<?php
session_start();
require "database/db.php";
require "functions.php";

$errors = [];   // ошибки по полям: $errors["login"] = "..."
$login = "";
$email = "";

if (isset($_POST["register"])) {
    $login = trim($_POST["login"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $password2 = $_POST["password2"];

    // Логин: латинские буквы, цифры и _, от 3 до 20 символов (регулярные выражения — ЛР10)
    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $login)) {
        $errors["login"] = "От 3 до 20 символов: латинские буквы, цифры, _";
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM user WHERE login = ?");
        $stmt->execute([$login]);
        if ($stmt->fetchColumn() > 0) {
            $errors["login"] = "Этот логин уже занят";
        }
    }

    // E-mail
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Некорректный e-mail";
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM user WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $errors["email"] = "Этот e-mail уже зарегистрирован";
        }
    }

    // Пароль
    if (mb_strlen($password) < 6) {
        $errors["password"] = "Не короче 6 символов";
    }
    if ($password2 !== $password) {
        $errors["password2"] = "Пароли не совпадают";
    }

    // Ошибок нет — записываем пользователя
    if (count($errors) === 0) {
        $hash = password_hash($password, PASSWORD_DEFAULT);   // в базе только хеш, не пароль

        $stmt = $pdo->prepare("INSERT INTO user (login, email, password_hash) VALUES (?, ?, ?)");
        $stmt->execute([$login, $email, $hash]);

        header("Location: login.php?registered=1");
        exit;
    }
}

$pageTitle = "Регистрация";
require "partials/header.php";
?>

<div class="form-box">
    <h1>Регистрация</h1>

    <form method="post" class="form">
        <label>Логин</label>
        <input type="text" name="login" value="<?= htmlspecialchars($login) ?>" required>
        <span class="error"><?= $errors["login"] ?? "" ?></span>

        <label>E-mail</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        <span class="error"><?= $errors["email"] ?? "" ?></span>

        <label>Пароль</label>
        <input type="password" name="password" required>
        <span class="error"><?= $errors["password"] ?? "" ?></span>

        <label>Повторите пароль</label>
        <input type="password" name="password2" required>
        <span class="error"><?= $errors["password2"] ?? "" ?></span>

        <button type="submit" name="register" class="button">Зарегистрироваться</button>
    </form>

    <p class="small">Уже есть аккаунт? <a href="login.php">Войти</a></p>
</div>

<?php require "partials/footer.php"; ?>
