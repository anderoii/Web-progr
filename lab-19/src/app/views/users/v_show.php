<article class="card">
    <dl>
        <dt>ID</dt><dd><?= $item->id ?></dd>
        <dt>Ім’я</dt><dd><?= e($item->username) ?></dd>
        <dt>Електронна пошта</dt><dd><?= e($item->email) ?></dd>
    </dl>
</article>
<p><a href="<?= e(url('users')) ?>">← До користувачів</a></p>
