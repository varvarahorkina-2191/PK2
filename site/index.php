<?php
require '../common.php';
$title = 'Главная';
$products = $db->query('SELECT * FROM products ORDER BY id')->fetchAll();
require '../header.php';
?>
<section class="intro">
    <div>
        <h1>Уход за кожей<br>на каждый день</h1>
        <p>ROSA — магазин косметики для лица и губ. Мы собрали четыре средства для простого ежедневного ухода: от умывания до увлажнения.</p>
        <a class="button" href="shop.php">Перейти в магазин</a>
    </div>
    <div class="slider">
        <?php foreach ($products as $i => $item): ?>
            <a class="slide" href="product.php?id=<?= $item['id'] ?>" <?= $i ? 'hidden' : '' ?>>
                <img src="images/<?= $item['image'] ?>" alt="<?= text($item['name']) ?>">
            </a>
        <?php endforeach; ?>
        <button id="prev" aria-label="Предыдущий товар">‹</button>
        <button id="next" aria-label="Следующий товар">›</button>
    </div>
</section>
<section id="products">
    <h2>Коллекция ROSA</h2>
    <div class="collection">
        <?php foreach ($products as $item): ?>
            <a href="product.php?id=<?= $item['id'] ?>">
                <img src="images/<?= $item['image'] ?>" alt="">
                <b><?= text($item['name']) ?></b>
                <?= price($item['price']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<script src="script.js"></script>
<?php require '../footer.php'; ?>
