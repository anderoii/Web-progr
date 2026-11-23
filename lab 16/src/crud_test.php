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
