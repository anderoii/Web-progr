<?php if ($items === []): ?>
    <p class="notice">Оголошень ще немає.</p>
<?php else: ?>
    <ul class="card">
    <?php foreach ($items as $item): ?>
        <li><a href="<?= e(url('ads', 'show', $item->id)) ?>"><?= e($item->title) ?></a> — <?= e($item->price) ?> грн</li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
