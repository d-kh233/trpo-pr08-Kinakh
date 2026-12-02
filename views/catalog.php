<?php
/**
 * @var string $title
 * @var \App\Model\Product[] $products
 * @var \App\Model\Category[] $categories
 * @var array<int, string> $categoryMap
 * @var int|null $selectedCategoryId
 * @var string $selectedSort
 */
?>
<section>
    <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>

    <form method="GET" action="/catalog" class="filters">
        <label>
            Категория:
            <select name="category">
                <option value="">Все категории</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category->id ?>" <?= $selectedCategoryId === $category->id ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Сортировка:
            <select name="sort">
                <option value="default" <?= $selectedSort === 'default' ? 'selected' : '' ?>>По умолчанию</option>
                <option value="price_asc" <?= $selectedSort === 'price_asc' ? 'selected' : '' ?>>Сначала дешевле</option>
                <option value="price_desc" <?= $selectedSort === 'price_desc' ? 'selected' : '' ?>>Сначала дороже</option>
                <option value="title_asc" <?= $selectedSort === 'title_asc' ? 'selected' : '' ?>>По названию (А-Я)</option>
            </select>
        </label>

        <button type="submit" class="btn">Применить</button>
        <a href="/catalog" class="btn-secondary">Сбросить</a>
    </form>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <p>Товары по выбранным параметрам не найдены.</p>
            <a href="/catalog" class="btn">Показать все товары</a>
        </div>
    <?php else: ?>
        <div class="catalog-grid">
            <?php foreach ($products as $product): ?>
                <article class="card">
                    <span class="badge">
                        <?= htmlspecialchars($categoryMap[$product->categoryId] ?? 'Без категории', ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <h2>
                        <a href="/product?id=<?= $product->id ?>">
                            <?= htmlspecialchars($product->title, ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </h2>
                    <?php if ($product->description !== ''): ?>
                        <p class="desc"><?= htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <p class="price"><?= htmlspecialchars($product->formattedPrice(), ENT_QUOTES, 'UTF-8') ?></p>
                    <a href="/product?id=<?= $product->id ?>" class="btn">Подробнее</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>