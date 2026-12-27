<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= text($title) ?> — ROSA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <a class="logo" href="index.php">ROSA</a>
        <a href="index.php">Главная</a>
        <a href="shop.php">Магазин</a>
        <a href="delivery.php">Доставка</a>
        <a href="index.php#products">Коллекция</a>
        <a href="#contacts">Контакты</a>
        <?php if ($userId): ?>
            <a href="list.php">Список покупок</a>
            <a href="feedback.php">Обратная связь</a>
            <form action="account.php" method="post">
                <?php tokenField(); ?>
                <button name="action" value="logout">Выйти (<?= text($_SESSION['login']) ?>)</button>
            </form>
        <?php else: ?>
            <details>
                <summary class="button">Войти</summary>
                <form action="account.php" method="post" class="login">
                    <?php tokenField(); ?>
                    <label>Логин<input name="login" autocomplete="username" required></label>
                    <label>Пароль<input type="password" name="password" autocomplete="current-password" required></label>
                    <button>Войти</button>
                    <a href="account.php?register=1">Регистрация</a>
                </form>
            </details>
        <?php endif; ?>
    </nav>
</header>
<main>
    <?php if ($message): ?>
        <p class="notice" role="status"><?= text($message) ?></p>
    <?php endif; ?>
