<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Категорії — ЛР 17</title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
<main class="container">
    <header class="page-header">
        <p class="eyebrow">Лабораторна робота 17 · Модель і представлення</p>
        <nav><a href="index.php?model=ads">Оголошення</a> · <a href="index.php?model=categories">Категорії</a> · <a href="index.php?model=relations">Зв’язки</a></nav>
        <h1>Категорії</h1>
        <p class="muted">Список екземплярів моделі Category.</p>
    </header>
    <?php if ($items === []): ?>
        <section class="card"><h2>Список порожній</h2><p>Категорій ще немає.</p></section>
    <?php else: ?>
        <section class="card table-scroll">
            <table>
                <caption>Кількість категорій: <?= count($items) ?></caption>
                <thead><tr><th scope="col">ID</th><th scope="col">Назва категорії</th>
                    <th scope="col">Перегляд</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= $item->id ?></td>
                        <td><?= e($item->name) ?></td>
                        <td><a href="index.php?model=categories&amp;id=<?= $item->id ?>" aria-label="<?= e('Переглянути: ' . $item->name) ?>">Відкрити</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
