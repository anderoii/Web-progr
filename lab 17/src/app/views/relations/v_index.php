<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/app.css">
<title>ЛР 17 — Зв’язки моделей</title>
</head>
<body>
<main class="container">
<h1>Категорії та оголошення</h1>
<?php foreach ($categories as $category): ?>
    <h2><?= e($category->name) ?></h2>
    <?php $categoryAds = $adsByCategory[$category->id]; ?>
    <?php if ($categoryAds === []): ?>
        <p>У категорії ще немає оголошень.</p>
    <?php else: ?>
        <ul>
        <?php foreach ($categoryAds as $ad): ?>
            <li><?= e($ad->title) ?></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php endforeach; ?>
<h2>Зворотний зв’язок: оголошення → категорія</h2>
<ul>
<?php foreach ($ads as $ad): ?>
    <?php $adCategory = $categoryByAd[$ad->id]; ?>
    <li><?= e($ad->title) ?> — <?= e($adCategory === null ? 'Без категорії' : $adCategory->name) ?></li>
<?php endforeach; ?>
</ul>
</main>
</body>
</html>
