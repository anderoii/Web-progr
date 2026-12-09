<?php if ($items === []): ?>
    <p class="notice">Користувачів ще немає.</p>
<?php else: ?>
    <ul class="card">
    <?php foreach ($items as $item): ?>
        <li><a href="<?= e(url('users', 'show', $item->id)) ?>"><?= e($item->username) ?></a></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
