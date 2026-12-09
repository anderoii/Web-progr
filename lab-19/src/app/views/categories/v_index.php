<p><a href="<?= e(url('categories', 'create')) ?>">Додати категорію</a></p>
<?php if ($items === []): ?>
    <p class="notice">Категорій ще немає.</p>
<?php else: ?>
    <ul class="card">
    <?php foreach ($items as $item): ?>
        <li><a href="<?= e(url('categories', 'show', $item->id)) ?>"><?= e($item->name) ?></a></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
