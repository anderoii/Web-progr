<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> — Дошка оголошень</title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
<main class="container">
    <header class="page-header">
        <p class="eyebrow">Дошка оголошень · PHP MVC</p>
        <nav aria-label="Основна навігація">
            <a href="<?= e(url('categories')) ?>">Категорії</a> ·
            <a href="<?= e(url('ads')) ?>">Оголошення</a> ·
            <a href="<?= e(url('users')) ?>">Користувачі</a>
        </nav>
        <h1><?= e($title) ?></h1>
    </header>
