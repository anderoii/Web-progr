-- Виконати один раз у порожній навчальній базі lab19.
-- Варіант 3. Дошка оголошень.
-- Одна категорія має багато оголошень; оголошення належить одній категорії або ще не має її.

-- Таблиця категорій
CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблиця оголошень із зовнішнім ключем category_id
CREATE TABLE ads (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category_id INT UNSIGNED NULL,
    FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (name) VALUES
    ('Електроніка'),
    ('Меблі'),
    ('Одяг');

-- Категорія «Одяг» залишається порожньою, велосипед — без категорії.
INSERT INTO ads (title, description, price, category_id) VALUES
    ('Ноутбук Lenovo IdeaPad', 'Б/в, 8 ГБ ОЗП, зарядка в комплекті', '12000.00', 1),
    ('Смартфон Samsung A52', 'Стан хороший, без подряпин', '6500.00', 1),
    ('Шафа-купе', 'Висота 2 м, самовивіз', '3000.00', 2),
    ('Велосипед дитячий', 'Колеса 16 дюймів', '1500.00', NULL);


-- Довідник користувачів; автентифікація не входить до прикладу.
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO users (username, email) VALUES
    ('user1', 'user1@example.test'), ('user2', 'user2@example.test');
