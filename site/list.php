<?php
require '../common.php';
if (!$userId) {
    go('account.php');
}

// Изменяем только список текущего пользователя.
if (isset($_POST['add'])) {
    $query = $db->prepare('INSERT OR IGNORE INTO shopping (user_id, product_id)
                           SELECT ?, id FROM products WHERE id = ?');
    $query->execute([$userId, $_POST['add']]);
    go('list.php');
}
if (isset($_POST['remove'])) {
    $query = $db->prepare('DELETE FROM shopping WHERE user_id = ? AND product_id = ?');
    $query->execute([$userId, $_POST['remove']]);
    go('list.php');
}

$query = $db->prepare('SELECT products.* FROM products
                       JOIN shopping ON products.id = shopping.product_id
                       WHERE shopping.user_id = ?');
$query->execute([$userId]);
$items = $query->fetchAll();
$title = 'Список покупок';
require '../header.php';
?>
<h1>Список покупок</h1>
<?php if (!$items): ?>
    <p>Список пока пуст. Откройте товар в магазине, чтобы добавить его сюда.</p>
<?php else: ?>
    <?php foreach ($items as $item): ?>
        <div class="purchase">
            <a href="product.php?id=<?= $item['id'] ?>"><?= text($item['name']) ?></a>
            <span><?= price($item['price']) ?></span>
            <form method="post">
                <?php tokenField(); ?>
                <button name="remove" value="<?= $item['id'] ?>">Убрать</button>
            </form>
        </div>
    <?php endforeach; ?>
    <p>Итого: <?= price(array_sum(array_column($items, 'price'))) ?></p>
<?php endif; ?>
<a href="shop.php">Вернуться в магазин</a>
<?php require '../footer.php'; ?>
