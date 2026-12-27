<?php
require '../common.php';
if (!$userId) {
    go('account.php');
}
$title = 'Обратная связь';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $body = trim($_POST['body'] ?? '');
    if (filter_var($email, FILTER_VALIDATE_EMAIL) && $body !== '') {
        $query = $db->prepare('INSERT INTO feedback (user_id, email, message) VALUES (?, ?, ?)');
        $query->execute([$userId, $email, $body]);
        $_SESSION['message'] = 'Спасибо! Ваше сообщение сохранено.';
        go('feedback.php');
    }
    $message = 'Проверьте почту и заполните сообщение.';
}
require '../header.php';
?>
<form class="panel" method="post">
    <h1>Обратная связь</h1>
    <?php tokenField(); ?>
    <label>Электронная почта<input type="email" name="email" required></label>
    <label>Сообщение<textarea name="body" rows="5" required></textarea></label>
    <button>Отправить</button>
</form>
<?php require '../footer.php'; ?>
