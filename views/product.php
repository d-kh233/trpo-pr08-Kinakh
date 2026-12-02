<?php
/**
 * @var \App\Model\Product $product
 * @var string $categoryName
 */
?>
<article class="product-detail">
    <p><a href="/catalog">← Назад в каталог</a></p>
    <h1><?= htmlspecialchars($product->title, ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="badge"><?= htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8') ?></p>
    <p class="price"><?= htmlspecialchars($product->formattedPrice(), ENT_QUOTES, 'UTF-8') ?></p>
    <?php if ($product->description !== ''): ?>
        <p><?= htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <p>Наличие: <?= $product->inStock ? 'В наличии' : 'Нет в наличии' ?></p>
</article>