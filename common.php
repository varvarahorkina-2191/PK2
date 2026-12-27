<?php
// Для входа используем свою папку сессий вне открытой части сайта.
if (!is_dir(__DIR__ . '/sessions')) {
    mkdir(__DIR__ . '/sessions', 0700);
}
session_save_path(__DIR__ . '/sessions');
session_name('rk2shop');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

// При первом запуске создаём базу и заполняем каталог.
$db = new PDO('sqlite:' . __DIR__ . '/shop.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->exec('PRAGMA foreign_keys = ON');
if (!$db->query('PRAGMA user_version')->fetchColumn()) {
    $db->exec(file_get_contents(__DIR__ . '/start.sql'));
}

function text($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function price($number) {
    return number_format($number, 0, '', ' ') . ' ₽';
}

function go($page) {
    header('Location: ' . $page);
    exit;
}

$userId = $_SESSION['id'] ?? 0;
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

// Проверяем, что форма отправлена из текущей сессии.
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(24));
}
$token = $_SESSION['token'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['token'] ?? '') !== $token) {
    http_response_code(403);
    exit('Обновите страницу и повторите действие.');
}

function tokenField() {
    echo '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">';
}
