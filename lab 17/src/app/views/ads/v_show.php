<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Картка оголошення — ЛР 17</title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
<main class="container narrow">
    <header class="page-header">
        <p class="eyebrow">Лабораторна робота 17 · Екземпляр моделі</p>
        <nav><a href="index.php?model=ads">Оголошення</a> · <a href="index.php?model=categories">Категорії</a> · <a href="index.php?model=relations">Зв’язки</a></nav>
        <h1>Картка оголошення</h1>
        <a href="index.php?model=ads">← До списку</a>
    </header>
    <?php if ($item !== null): ?>
        <article class="card profile">
            <span class="badge">ID <?= $item->id ?></span>
            <h2><?= e($item->title) ?></h2>
            <dl>
                <dt>Опис</dt><dd><?= e($item->description) ?></dd>
                <dt>Ціна, грн</dt><dd><?= e($item->price) ?></dd>
                <dt>Клас об’єкта</dt><dd><?= e(get_class($item)) ?></dd>
            </dl>
        </article>
    <?php else: ?>
        <p class="notice">Оголошення не знайдено.</p>
    <?php endif; ?>
</main>
</body>
</html>
