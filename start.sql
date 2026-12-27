BEGIN;
CREATE TABLE products (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL,
    image TEXT NOT NULL,
    price INTEGER NOT NULL,
    summary TEXT NOT NULL,
    description TEXT NOT NULL,
    volume INTEGER NOT NULL,
    texture TEXT NOT NULL,
    ingredient TEXT NOT NULL,
    stock INTEGER NOT NULL
);

INSERT INTO products VALUES
(1, 'Гель для умывания', 'gel.png', 890,
 'Мягкое очищение с экстрактом розы.',
 'Прозрачный гель превращается в лёгкую пену при контакте с водой. Одного нажатия на дозатор достаточно для умывания. Распределите гель по влажной коже и смойте водой.',
 150, 'Пенящийся гель', 'Экстракт розы', 12),
(2, 'Увлажняющая сыворотка', 'serum.png', 1450,
 'Лёгкая сыворотка с гиалуроновой кислотой.',
 'Благодаря жидкой текстуре сыворотку удобно наносить под дневной крем. Наберите пипеткой две или три капли и распределите по слегка влажной коже лица.',
 30, 'Жидкая', 'Гиалуроновая кислота', 7),
(3, 'Дневной крем', 'cream.png', 1250,
 'Крем с маслом ши для ежедневного ухода.',
 'Нежный крем с маслом ши завершает утренний уход. Нанесите небольшое количество на лицо и шею после сыворотки. Крем можно использовать перед макияжем.',
 50, 'Кремовая', 'Масло ши', 9),
(4, 'Бальзам для губ', 'balm.png', 490,
 'Прозрачный бальзам с лёгким блеском.',
 'Бальзам с маслом жожоба оставляет на губах тонкий блестящий слой. Его можно наносить самостоятельно или поверх помады. Компактный тюбик удобно носить с собой.',
 12, 'Густая', 'Масло жожоба', 16);

CREATE TABLE users (
    id INTEGER PRIMARY KEY,
    login TEXT UNIQUE NOT NULL,
    password_hash TEXT NOT NULL
);
CREATE TABLE shopping (
    user_id INTEGER REFERENCES users(id),
    product_id INTEGER REFERENCES products(id),
    PRIMARY KEY (user_id, product_id)
);
CREATE TABLE feedback (
    id INTEGER PRIMARY KEY,
    user_id INTEGER REFERENCES users(id),
    email TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);
PRAGMA user_version = 1;
COMMIT;
