<article class="card">
    <p>ID: <?= $item->id ?></p>
    <p><a href="<?= e(url('categories', 'edit', $item->id)) ?>">Редагувати</a></p>
    <h2>Оголошення категорії</h2>
    <?php if ($ads === []): ?>
        <p>У категорії ще немає оголошень.</p>
    <?php else: ?>
        <ul>
        <?php foreach ($ads as $ad): ?>
            <li><a href="<?= e(url('ads', 'show', $ad->id)) ?>"><?= e($ad->title) ?></a></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form method="post" action="<?= e(url('categories', 'delete', $item->id)) ?>">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <p>Після видалення оголошення залишаться без цієї категорії.</p>
        <button type="submit">Видалити категорію</button>
    </form>
</article>
<p><a href="<?= e(url('categories')) ?>">← До категорій</a></p>
