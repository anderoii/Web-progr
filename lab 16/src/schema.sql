-- Виконати один раз у власній порожній навчальній базі lab16.
-- Варіант 3. Дошка оголошень.

-- Таблиця оголошень
CREATE TABLE ads (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO ads (title, description, price) VALUES
    ('Ноутбук Lenovo IdeaPad', 'Б/в, 8 ГБ ОЗП, зарядка в комплекті', '12000.00'),
    ('Смартфон Samsung A52', 'Стан хороший, без подряпин', '6500.00'),
    ('Шафа-купе', 'Висота 2 м, самовивіз', '3000.00'),
    ('Велосипед дитячий', 'Колеса 16 дюймів', '1500.00');

-- Таблиця категорій
CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (name) VALUES
    ('Електроніка'),
    ('Меблі'),
    ('Одяг');
