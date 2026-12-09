<article class="card">
    <p>ID: <?= $item->id ?></p>
    <dl>
        <dt>Опис</dt><dd><?= e($item->description) ?></dd>
        <dt>Ціна, грн</dt><dd><?= e($item->price) ?></dd>
    </dl>
    <?php if ($category === null): ?>
        <p>Категорію не призначено.</p>
    <?php else: ?>
        <p>Категорія: <a href="<?= e(url('categories', 'show', $category->id)) ?>"><?= e($category->name) ?></a></p>
    <?php endif; ?>
</article>
<p><a href="<?= e(url('ads')) ?>">← До оголошень</a></p>
