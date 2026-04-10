CREATE DATABASE IF NOT EXISTS mipoint_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE mipoint_store;

DROP TABLE IF EXISTS order_items;

DROP TABLE IF EXISTS orders;

DROP TABLE IF EXISTS favorites;

DROP TABLE IF EXISTS reviews;

DROP TABLE IF EXISTS promocodes;

DROP TABLE IF EXISTS product_images;

DROP TABLE IF EXISTS products;

DROP TABLE IF EXISTS banners;

DROP TABLE IF EXISTS categories;

DROP TABLE IF EXISTS settings;

DROP TABLE IF EXISTS users;

DROP TABLE IF EXISTS roles;


CREATE TABLE roles(
    id INT PRIMARY KEY AUTO_INCREMENT,
    role VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE users(
    id INT PRIMARY KEY AUTO_INCREMENT,
    fullname VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    login VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(255) NOT NULL,
    role_id INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE settings(
    id INT PRIMARY KEY AUTO_INCREMENT,
    `key` VARCHAR(255) NOT NULL,
    `value` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE categories(
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(255) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE banners(
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    button_text VARCHAR(255) NOT NULL,
    button_link VARCHAR(255) NOT NULL,
    image VARCHAR(255) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE products(
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    article VARCHAR(255) NOT NULL,
    short_description TEXT NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    old_price DECIMAL(10,2) NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    warranty VARCHAR(255) NOT NULL,
    main_image VARCHAR(255) NOT NULL,
    is_hit TINYINT NOT NULL DEFAULT 0,
    is_new TINYINT NOT NULL DEFAULT 0,
    is_active TINYINT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE product_images(
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE promocodes(
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(255) NOT NULL,
    discount_percent INT NOT NULL DEFAULT 0,
    is_active TINYINT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE reviews(
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rating INT NOT NULL DEFAULT 5,
    author_name VARCHAR(255) NOT NULL,
    text TEXT NOT NULL,
    status VARCHAR(255) NOT NULL DEFAULT 'На модерации',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE favorites(
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE orders(
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(255) NOT NULL,
    city VARCHAR(255) NOT NULL,
    address VARCHAR(255) NOT NULL,
    delivery_type VARCHAR(255) NOT NULL,
    payment_type VARCHAR(255) NOT NULL,
    comment TEXT NOT NULL,
    promocode VARCHAR(255) NOT NULL,
    discount_percent INT NOT NULL DEFAULT 0,
    subtotal DECIMAL(10,2) NOT NULL DEFAULT 0,
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    status VARCHAR(255) NOT NULL DEFAULT 'Новый',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE order_items(
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    quantity INT NOT NULL DEFAULT 1,
    line_total DECIMAL(10,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO roles(role) VALUES ('Пользователь'), ('Администратор');

INSERT INTO users(fullname, email, login, password, phone, role_id) VALUES
('Алексей Петров', 'user@mipoint.store', 'alexey', '$2y$12$84tjOVHjI4mdFxO8oQAZVux7In8rHJWDyXsy3nmKiTnyWtWjfgVTS', '+7 (999) 123-45-67', 1),
('Администратор MiPoint', 'admin@mipoint.store', 'admin', '$2y$12$kitil54WE9cE0i2tuMB4j.yX38m5CwqQCEI.bBzmsbr0/7EVdn0V6', '+7 (900) 555-55-55', 2);

INSERT INTO settings(`key`,`value`) VALUES
('site_title','MiPoint'),
('site_subtitle','Техника Xiaomi'),
('contact_phone','+7 (900) 123-45-67'),
('contact_email','info@mipoint.store'),
('contact_city','Москва'),
('about_text','MiPoint — магазин техники Xiaomi, Redmi и POCO с акцентом на аккуратный каталог, подробные карточки товаров и удобный пользовательский путь от выбора до получения заказа.'),
('footer_text','Техника Xiaomi, Redmi и POCO с удобным каталогом, личным кабинетом и полноценным оформлением заказов.');

INSERT INTO categories(name, slug, description, icon, sort_order, is_active) VALUES
('Смартфоны','smartphones','Современные смартфоны Xiaomi, Redmi и POCO.','images/category-icons/smartphones.svg',1,1),
('Планшеты','tablets','Планшеты для работы, фильмов и развлечений.','images/category-icons/tablets.svg',2,1),
('Ноутбуки','laptops','Ноутбуки Xiaomi для дома и офиса.','images/category-icons/laptops.svg',3,1),
('Носимые устройства','wearables','Умные часы, браслеты и фитнес-гаджеты.','images/category-icons/wearables.svg',4,1),
('Аудио','audio','Наушники, колонки и аудиоаксессуары.','images/category-icons/audio.svg',5,1),
('Умный дом','smart-home','Камеры, роботы и устройства автоматизации.','images/category-icons/home.svg',6,1),
('ТВ и медиасистемы','tv-media','Телевизоры и медиаприставки Xiaomi.','images/category-icons/tv.svg',7,1),
('Красота и здоровье','beauty-health','Фены, щетки и техника для ухода.','images/category-icons/beauty.svg',8,1),
('Гейминг','gaming','Мониторы и игровые аксессуары.','images/category-icons/gaming.svg',9,1),
('Аксессуары','accessories','Зарядки, кабели, чехлы и полезные мелочи.','images/category-icons/accessories.svg',10,1);

INSERT INTO banners(title, subtitle, description, button_text, button_link, image, sort_order, is_active) VALUES
('Комфорт и технологии','xiaomi store','Новая линейка Xiaomi, Redmi и POCO','Смотреть товары','catalog/index.php','images/banners/banner_01.svg',1,1),
('Умные часы и аксессуары','wearables','Новые модели для спорта, работы и города','Открыть раздел','catalog/index.php','images/banners/banner_02.svg',2,1),
('Умный дом Xiaomi','smart home','Роботы-пылесосы, камеры и техника для дома','Выбрать устройство','catalog/index.php','images/banners/banner_03.svg',3,1);

INSERT INTO products(category_id, name, article, short_description, description, price, old_price, stock, warranty, main_image, is_hit, is_new, is_active) VALUES
(1,'Xiaomi 14T Pro','XM14TP','Флагманский смартфон с быстрым AMOLED-экраном и мощной камерой.','Яркий AMOLED-дисплей, быстрая зарядка и высокая производительность для работы, фото и повседневных задач.',69990.00,74990.00,18,'12 мес.','images/products/product_01.svg',1,1,1),
(1,'Redmi Note 13 Pro+','RN13PP','Сбалансированный смартфон с камерой 200 Мп.','Отличный выбор для тех, кто хочет современный дизайн, качественный экран и ёмкий аккумулятор.',38990.00,42990.00,25,'12 мес.','images/products/product_02.svg',1,0,1),
(1,'POCO X6 Pro','POCOX6P','Производительный смартфон с акцентом на скорость.','Подходит для игр, мультизадачности и долгой работы без подзарядки.',31990.00,35990.00,21,'12 мес.','images/products/product_03.svg',0,1,1),
(1,'Redmi 13C','R13C','Доступный смартфон для повседневных задач.','Большой экран, ёмкая батарея и аккуратный корпус для удобного ежедневного использования.',14990.00,16990.00,34,'12 мес.','images/products/product_04.svg',0,0,1),
(2,'Xiaomi Pad 6','PAD6','Планшет с тонким корпусом и плавным экраном.','Комфортен для фильмов, заметок, чтения и работы с документами.',33990.00,37990.00,12,'12 мес.','images/products/product_05.svg',1,0,1),
(2,'Redmi Pad SE','RPDSE','Лёгкий планшет с хорошей автономностью.','Подходит для дома, поездок и повседневного мультимедиа.',22990.00,24990.00,14,'12 мес.','images/products/product_06.svg',0,1,1),
(2,'Xiaomi Pad 6S Pro','PAD6SP','Большой производительный планшет для творчества.','Отличный экран, высокая скорость и удобство при работе с графикой и мультимедиа.',52990.00,56990.00,9,'12 мес.','images/products/product_07.svg',1,1,1),
(3,'RedmiBook 15','RDB15','Ноутбук для офиса, обучения и онлайн-задач.','Практичный ноутбук с комфортной клавиатурой и запасом мощности на каждый день.',55990.00,59990.00,8,'12 мес.','images/products/product_08.svg',0,0,1),
(3,'Xiaomi Book Pro 14','XBPRO14','Премиальный ноутбук с качественным экраном.','Лаконичный дизайн, производительная начинка и удобство для работы в дороге.',89990.00,95990.00,6,'12 мес.','images/products/product_09.svg',1,0,1),
(3,'Redmi G Pro','RGMON','Игровой ноутбук для динамичных задач.','Подходит для игр, монтажа и ресурсоёмких приложений.',119990.00,129990.00,4,'12 мес.','images/products/product_10.svg',0,1,1),
(4,'Xiaomi Watch S4','XWS4','Умные часы с минималистичным корпусом.','Отслеживание активности, уведомлений и базовых показателей здоровья.',18990.00,20990.00,16,'12 мес.','images/products/product_11.svg',1,1,1),
(4,'Smart Band 9 Pro','SB9P','Фитнес-браслет с ярким экраном и GPS.','Лёгкий и удобный аксессуар для тренировок и повседневного контроля активности.',6990.00,7990.00,27,'12 мес.','images/products/product_12.svg',1,0,1),
(4,'Redmi Watch 4','RW4','Умные часы с большим дисплеем.','Помогают оставаться на связи и следить за тренировками.',9990.00,11990.00,20,'12 мес.','images/products/product_13.svg',0,0,1),
(5,'Xiaomi Buds 5 Pro','XB5P','Наушники с активным шумоподавлением.','Чистый звук, хороший микрофон и удобная посадка.',15990.00,17990.00,19,'12 мес.','images/products/product_14.svg',1,1,1),
(5,'Redmi Buds 5','RB5','Беспроводные наушники на каждый день.','Лёгкие, компактные и удобные для музыки и звонков.',4990.00,5990.00,29,'12 мес.','images/products/product_15.svg',0,0,1),
(5,'Mi Portable Speaker','MPSPK','Портативная колонка с насыщенным звуком.','Подходит для дома, прогулок и поездок.',6490.00,7490.00,13,'12 мес.','images/products/product_16.svg',0,1,1),
(6,'Xiaomi Smart Camera C500','XC500','Камера видеонаблюдения для квартиры и офиса.','Поддерживает удалённый просмотр и помогает держать дом под контролем.',7990.00,8990.00,17,'12 мес.','images/products/product_17.svg',1,0,1),
(6,'Xiaomi Robot Vacuum S20','XRVS20','Робот-пылесос для сухой и влажной уборки.','Экономит время и автоматически строит маршрут уборки.',32990.00,35990.00,7,'12 мес.','images/products/product_18.svg',1,1,1),
(6,'Mi Air Purifier 4','MAP4','Очиститель воздуха для дома.','Подходит для спальни, детской и рабочих помещений.',23990.00,26990.00,10,'12 мес.','images/products/product_19.svg',0,0,1),
(6,'Xiaomi Smart Kettle 2 Pro','XSK2P','Умный чайник с точным контролем температуры.','Удобен для чая, кофе и повседневного использования на кухне.',5990.00,6990.00,18,'12 мес.','images/products/product_20.svg',0,1,1),
(7,'Xiaomi TV A Pro 55','XTVA55','55-дюймовый телевизор с Google TV.','Чёткая картинка, современный интерфейс и лаконичный дизайн.',48990.00,52990.00,5,'12 мес.','images/products/product_21.svg',1,0,1),
(7,'Mi TV Stick 4K','MTV4K','Компактная медиаприставка для Smart TV.','Позволяет быстро добавить стриминговые сервисы на телевизор.',6990.00,7990.00,22,'12 мес.','images/products/product_22.svg',0,0,1),
(7,'Xiaomi Soundbar 2.0','XSB20','Саундбар для более объёмного звука.','Подходит для фильмов, музыки и телевизора в гостиной.',8990.00,9990.00,11,'12 мес.','images/products/product_23.svg',0,1,1),
(8,'Xiaomi Hair Dryer H500','XHDH500','Фен с бережной сушкой и стильным корпусом.','Компактный, лёгкий и удобный для домашнего ухода.',7990.00,8990.00,15,'12 мес.','images/products/product_24.svg',0,0,1),
(8,'Mi Electric Toothbrush T700','MET700','Умная зубная щётка с несколькими режимами.','Поддерживает комфортную ежедневную чистку и индикацию износа.',10990.00,11990.00,14,'12 мес.','images/products/product_25.svg',0,1,1),
(9,'Xiaomi Gaming Monitor G27i','XGM27I','Игровой монитор с высокой частотой обновления.','Плавная картинка и комфорт в динамичных играх.',21990.00,24990.00,9,'12 мес.','images/products/product_26.svg',1,0,1),
(9,'Mi Gaming Mouse Lite','MGML','Лёгкая игровая мышь с точным сенсором.','Удобна для шутеров, работы и повседневного использования.',2990.00,3490.00,23,'12 мес.','images/products/product_27.svg',0,0,1),
(9,'Xiaomi Mechanical Keyboard MK71','XMK71','Компактная клавиатура с приятным ходом.','Подходит для игр и набора текста.',6990.00,7990.00,12,'12 мес.','images/products/product_28.svg',0,1,1),
(10,'Xiaomi 67W Charger','X67W','Быстрая зарядка для смартфонов и планшетов.','Компактный блок питания с высоким запасом мощности.',2990.00,3490.00,40,'12 мес.','images/products/product_29.svg',0,0,1),
(10,'Redmi Power Bank 20000','RPB20','Ёмкий внешний аккумулятор для поездок.','Удобен в дороге и для резервной подзарядки устройств.',3990.00,4690.00,26,'12 мес.','images/products/product_30.svg',1,0,1),
(10,'Xiaomi USB-C Cable','XUSBC','Надёжный кабель для быстрой зарядки и передачи данных.','Подходит для смартфонов, планшетов и аксессуаров.',990.00,1290.00,52,'12 мес.','images/products/product_31.svg',0,0,1),
(10,'Xiaomi Premium Case 14T','XCASE14T','Фирменный защитный чехол с мягким покрытием.','Плотно сидит на корпусе и сохраняет аккуратный вид смартфона.',1490.00,1790.00,31,'12 мес.','images/products/product_32.svg',0,1,1);

INSERT INTO product_images(product_id, image) VALUES
(1, 'images/products/product_02.svg'),
(1, 'images/products/product_09.svg'),
(2, 'images/products/product_03.svg'),
(2, 'images/products/product_10.svg'),
(3, 'images/products/product_04.svg'),
(3, 'images/products/product_11.svg'),
(4, 'images/products/product_05.svg'),
(4, 'images/products/product_12.svg'),
(5, 'images/products/product_06.svg'),
(5, 'images/products/product_13.svg'),
(6, 'images/products/product_07.svg'),
(6, 'images/products/product_14.svg'),
(7, 'images/products/product_08.svg'),
(7, 'images/products/product_15.svg'),
(8, 'images/products/product_09.svg'),
(8, 'images/products/product_16.svg');

INSERT INTO promocodes(code, discount_percent, is_active) VALUES
('MIPOINT10', 10, 1),
('XIAOMI5', 5, 1),
('HOME7', 7, 1);


INSERT INTO favorites(user_id, product_id) VALUES
(1, 1),
(1, 12),
(1, 18);

INSERT INTO orders(user_id, customer_name, email, phone, city, address, delivery_type, payment_type, comment, promocode, discount_percent, subtotal, total, status, created_at) VALUES
(1, 'Алексей Петров', 'user@mipoint.store', '+7 (999) 123-45-67', 'Омск', 'ул. Гагарина, 12, кв. 8', 'courier', 'card', 'Позвонить за час до доставки', 'MIPOINT10', 10, 40980.00, 36882.00, 'Подтвержден', '2026-03-29 14:20:00'),
(1, 'Алексей Петров', 'user@mipoint.store', '+7 (999) 123-45-67', 'Москва', 'Ленинградский проспект, 18', 'pickup', 'installment', '', '', 0, 69990.00, 69990.00, 'Новый', '2026-03-31 11:05:00');

INSERT INTO order_items(order_id, product_id, product_name, price, quantity, line_total) VALUES
(1, 12, 'Smart Band 9 Pro', 6990.00, 1, 6990.00),
(1, 14, 'Xiaomi Buds 5 Pro', 15990.00, 1, 15990.00),
(1, 17, 'Xiaomi Smart Camera C500', 7990.00, 1, 7990.00),
(1, 29, 'Xiaomi 67W Charger', 2990.00, 1, 2990.00),
(1, 30, 'Redmi Power Bank 20000', 3990.00, 1, 3990.00),
(1, 31, 'Xiaomi USB-C Cable', 990.00, 1, 990.00),
(2, 1, 'Xiaomi 14T Pro', 69990.00, 1, 69990.00);