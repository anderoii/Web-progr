<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оголошення — ЛР 17</title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
<main class="container">
    <header class="page-header">
        <p class="eyebrow">Лабораторна робота 17 · Модель і представлення</p>
        <nav><a href="index.php?model=ads">Оголошення</a> · <a href="index.php?model=categories">Категорії</a> · <a href="index.php?model=relations">Зв’язки</a></nav>
        <h1>Оголошення</h1>
        <p class="muted">Список екземплярів моделі Ad.</p>
    </header>
    <?php if ($items === []): ?>
        <section class="card"><h2>Список порожній</h2><p>На дошці ще немає оголошень.</p></section>
    <?php else: ?>
        <section class="card table-scroll">
            <table>
                <caption>Кількість оголошень: <?= count($items) ?></caption>
                <thead><tr><th scope="col">ID</th><th scope="col">Назва</th>
                    <th scope="col">Ціна, грн</th><th scope="col">Перегляд</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= $item->id ?></td>
                        <td><?= e($item->title) ?></td>
                        <td><?= e($item->price) ?></td>
                        <td><a href="index.php?model=ads&amp;id=<?= $item->id ?>" aria-label="<?= e('Переглянути: ' . $item->title) ?>">Відкрити</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
