<?php $action = $item === null ? url('categories', 'store') : url('categories', 'update', $item->id); ?>
<form class="card" method="post" action="<?= e($action) ?>">
    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
    <?php if ($error !== ''): ?><p role="alert"><?= e($error) ?></p><?php endif; ?>
    <label for="name">Назва категорії</label>
    <input id="name" name="name" value="<?= e($name) ?>" maxlength="80" required>
    <button type="submit">Зберегти</button>
</form>
<p><a href="<?= e(url('categories')) ?>">← До категорій</a></p>
