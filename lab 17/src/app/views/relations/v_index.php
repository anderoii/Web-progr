<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Зв’язки моделей — ЛР 17</title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
<main class="container">
    <header class="page-header">
        <p class="eyebrow">Лабораторна робота 17 · Зв’язки hasMany і belongsTo</p>
        <nav><a href="index.php?model=ads">Оголошення</a> · <a href="index.php?model=categories">Категорії</a> · <a href="index.php?model=relations">Зв’язки</a></nav>
        <h1>Категорії та оголошення</h1>
    </header>

    <section class="card">
        <h2>Категорія → оголошення (hasMany)</h2>
        <?php foreach ($categories as $category): ?>
            <h3><?= e($category->name) ?></h3>
            <?php $categoryAds = $adsByCategory[$category->id]; ?>
            <?php if ($categoryAds === []): ?>
                <p class="muted">У категорії ще немає оголошень.</p>
            <?php else: ?>
                <ul>
                <?php foreach ($categoryAds as $ad): ?>
                    <li><?= e($ad->title) ?> — <?= e($ad->price) ?> грн</li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php endforeach; ?>
    </section>

    <section class="card">
        <h2>Оголошення → категорія (belongsTo)</h2>
        <ul>
        <?php foreach ($ads as $ad): ?>
            <?php $adCategory = $categoryByAd[$ad->id]; ?>
            <li><?= e($ad->title) ?> — <?= e($adCategory === null ? 'Без категорії' : $adCategory->name) ?></li>
        <?php endforeach; ?>
        </ul>
    </section>
</main>
</body>
</html>
