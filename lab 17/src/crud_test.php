<?php
// Перевірка CRUD через класи-нащадки. Запуск з консолі: php crud_test.php
require_once __DIR__ . '/app/core/Model.php';
require_once __DIR__ . '/app/models/Ad.php';
require_once __DIR__ . '/app/models/Category.php';
$pdo = require __DIR__ . '/app/config/database.php';

// Клас результатів
$ads = Ad::all($pdo);
echo 'Ad::all(): ' . count($ads) . ' об’єктів класу ' . get_class($ads[0]) . "\n";
echo 'Category::find(1): клас ' . get_class(Category::find($pdo, 1)) . "\n";
echo 'Ad::find(100000): ' . var_export(Ad::find($pdo, 100000), true) . "\n";

// create() і update()
$ad = Ad::create($pdo, [
    'title' => 'Навчальне оголошення',
    'description' => 'Тимчасовий запис',
    'price' => '15.50',
]);
echo "Ad::create(): id = {$ad->id}, клас " . get_class($ad) . "\n";

$ad->update(['price' => '18.00']);
echo 'update(): price = ' . Ad::find($pdo, $ad->id)->price . "\n";

// save() наявного об’єкта: UPDATE
$ad->title = 'Змінена назва';
$ad->save();
echo 'save() наявного: title = ' . Ad::find($pdo, $ad->id)->title . "\n";

$id = $ad->id;
echo 'delete(): ' . var_export($ad->delete(), true) . "\n";
echo 'Ad::find() після видалення: ' . var_export(Ad::find($pdo, $id), true) . "\n";

// save() нового об’єкта: INSERT
$category = new Category($pdo);
$category->name = 'Тимчасова категорія';
$category->save();
echo "save() нового: id = {$category->id}, клас " . get_class($category) . "\n";
echo 'Кількість категорій: ' . count(Category::all($pdo)) . "\n";
$category->delete();
echo 'Після видалення: ' . count(Category::all($pdo)) . "\n";

// ЛР 17. Перевірка зв’язків
echo "\n--- Зв’язки ---\n";
$electronics = Category::find($pdo, 1);
echo "Категорія з оголошеннями ({$electronics->name}): " . count($electronics->ads()) . " шт.\n";
foreach ($electronics->ads() as $ad) {
    echo "  - {$ad->title} (клас " . get_class($ad) . ")\n";
}

$clothes = Category::find($pdo, 3);
echo "Порожня категорія ({$clothes->name}): " . var_export($clothes->ads(), true) . "\n";

$bike = Ad::find($pdo, 4);
echo "Оголошення без категорії ({$bike->title}): " . var_export($bike->category(), true) . "\n";

$laptop = Ad::find($pdo, 1);
$laptopCategory = $laptop->category();
echo "Зворотний напрямок ({$laptop->title}): {$laptopCategory->name}, клас " . get_class($laptopCategory) . "\n";

$unsaved = new Category($pdo);
echo 'Незбережена категорія, ads(): ' . var_export($unsaved->ads(), true) . "\n";
