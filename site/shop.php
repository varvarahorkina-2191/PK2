<?php
require '../common.php';
$title = 'Магазин';
$products = $db->query('SELECT * FROM products ORDER BY id');
require '../header.php';
?>
<h1>Магазин</h1>
<table>
    <tr><th>Фото</th><th>Средство</th><th>Цена</th></tr>
    <?php foreach ($products as $item): ?>
        <tr>
            <td><a href="product.php?id=<?= $item['id'] ?>">
                <img src="images/<?= $item['image'] ?>" alt="<?= text($item['name']) ?>">
            </a></td>
            <td>
                <a href="product.php?id=<?= $item['id'] ?>"><b><?= text($item['name']) ?></b></a>
                <?= text($item['summary']) ?>
            </td>
            <td><?= price($item['price']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php require '../footer.php'; ?>
