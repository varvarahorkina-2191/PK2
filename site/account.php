<?php
require '../common.php';
$action = $_POST['action'] ?? '';
if ($action === 'logout') {
    session_destroy();
    go('index.php');
}

$register = isset($_GET['register']);
$title = $register ? 'Регистрация' : 'Вход';
$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $query = $db->prepare('SELECT * FROM users WHERE login = ?');
    $query->execute([$login]);
    $user = $query->fetch();

    if ($register) {
        if ($login === '' || mb_strlen($password) < 6 || strlen($password) > 72) {
            $message = 'Укажите логин и пароль от 6 символов (до 72 байт).';
        } elseif ($user) {
            $message = 'Этот логин уже занят.';
        } else {
            $query = $db->prepare('INSERT INTO users (login, password_hash) VALUES (?, ?)');
            $query->execute([$login, password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION['message'] = 'Аккаунт создан. Теперь войдите в него.';
            go('account.php');
        }
    } elseif ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $user['id'];
        $_SESSION['login'] = $user['login'];
        go('shop.php');
    } else {
        $message = 'Неверный логин или пароль.';
    }
}
require '../header.php';
?>
<form class="panel" method="post">
    <h1><?= $title ?></h1>
    <?php tokenField(); ?>
    <label>Логин<input name="login" value="<?= text($login) ?>" maxlength="30" required></label>
    <label>Пароль<input type="password" name="password" minlength="6" required></label>
    <?php if ($register): ?>
        <p>Пароль — от 6 символов.</p>
        <button>Создать аккаунт</button>
        <a href="account.php">Уже есть аккаунт</a>
    <?php else: ?>
        <button>Войти</button>
        <a href="account.php?register=1">Регистрация</a>
    <?php endif; ?>
</form>
<?php require '../footer.php'; ?>
