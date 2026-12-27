<?php
require '../common.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$query = $db->prepare('SELECT * FROM products WHERE id = ?');
$query->execute([$id]);
$item = $query->fetch();
if (!$item) {
    go('shop.php');
}

$query = $db->prepare('SELECT 1 FROM shopping WHERE user_id = ? AND product_id = ?');
$query->execute([$userId, $id]);
$inList = $query->fetchColumn();
$title = $item['name'];
require '../header.php';
?>
<a href="shop.php">← Все товары</a>
<article class="detail">
    <img src="images/<?= $item['image'] ?>" alt="<?= text($title) ?>">
    <div>
        <h1><?= text($title) ?></h1>
        <p><?= text($item['description']) ?></p>
        <p>Объём: <?= $item['volume'] ?> мл<br>
           Текстура: <?= text($item['texture']) ?><br>
           Основной компонент: <?= text($item['ingredient']) ?><br>
           В наличии: <?= $item['stock'] ?> шт.</p>
        <h2><?= price($item['price']) ?></h2>
        <?php if (!$userId): ?>
            <a href="account.php">Войдите, чтобы добавить товар в список</a>
        <?php elseif ($inList): ?>
            <a href="list.php">Уже в списке покупок →</a>
        <?php else: ?>
            <form action="list.php" method="post">
                <?php tokenField(); ?>
                <button name="add" value="<?= $id ?>">Добавить в список покупок</button>
            </form>
        <?php endif; ?>
    </div>
</article>
<?php require '../footer.php'; ?>
