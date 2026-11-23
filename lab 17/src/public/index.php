<?php

require_once dirname(__DIR__) . '/app/core/Model.php';
require_once dirname(__DIR__) . '/app/models/Ad.php';
require_once dirname(__DIR__) . '/app/models/Category.php';

$pdo = require dirname(__DIR__) . '/app/config/database.php';

function e(mixed $value): string
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

header('Content-Type: text/html; charset=UTF-8');

// Вибір моделі
$model = $_GET['model'] ?? 'ads';

// ID запису (якщо передано)
$id = isset($_GET['id'])
    ? filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
    : null;

// Отримання даних і підключення шаблонів
switch ($model) {

    case 'ads':
        if ($id !== null) {
            $item = $id !== false && $id > 0
                ? Ad::find($pdo, $id)
                : null;

            require dirname(__DIR__) . '/app/views/ads/v_show.php';
        } else {
            $items = Ad::all($pdo);

            require dirname(__DIR__) . '/app/views/ads/v_index.php';
        }
        break;

    case 'categories':
        if ($id !== null) {
            $item = $id !== false && $id > 0
                ? Category::find($pdo, $id)
                : null;

            require dirname(__DIR__) . '/app/views/categories/v_show.php';
        } else {
            $items = Category::all($pdo);

            require dirname(__DIR__) . '/app/views/categories/v_index.php';
        }
        break;

    // Зв’язки: категорія → оголошення та оголошення → категорія
    case 'relations':
        $categories = Category::all($pdo);
        $ads = Ad::all($pdo);

        $adsByCategory = [];
        foreach ($categories as $category) {
            $adsByCategory[$category->id] = $category->ads();
        }

        $categoryByAd = [];
        foreach ($ads as $ad) {
            $categoryByAd[$ad->id] = $ad->category();
        }

        require dirname(__DIR__) . '/app/views/relations/v_index.php';
        break;

    default:
        http_response_code(404);
        exit('Невідома модель');
}
