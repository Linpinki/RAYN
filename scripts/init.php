<?php
declare(strict_types=1);

require __DIR__.'/../rayn-store/includes/db.php';

$db = database();
$db->beginTransaction();
$db->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL,
    category TEXT NOT NULL CHECK (category IN ('clothing', 'accessories')),
    price INTEGER NOT NULL,
    image TEXT NOT NULL,
    tag TEXT NOT NULL DEFAULT '',
    description TEXT NOT NULL,
    sizes TEXT NOT NULL,
    is_active INTEGER NOT NULL DEFAULT 1,
    sort_order INTEGER NOT NULL DEFAULT 0
);
CREATE TABLE IF NOT EXISTS cart_items (
    id INTEGER PRIMARY KEY,
    session_id TEXT NOT NULL,
    product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,
    size TEXT NOT NULL,
    quantity INTEGER NOT NULL DEFAULT 1,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_cart_session ON cart_items (session_id);
CREATE TABLE IF NOT EXISTS members (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL,
    email TEXT COLLATE NOCASE NOT NULL UNIQUE,
    password_hash TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS shop_orders (
    id INTEGER PRIMARY KEY,
    reference TEXT NOT NULL UNIQUE,
    items TEXT NOT NULL,
    total INTEGER NOT NULL,
    member_id INTEGER REFERENCES members(id) ON DELETE SET NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS site_content (
    slug TEXT PRIMARY KEY,
    body TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS site_admins (
    member_id INTEGER PRIMARY KEY REFERENCES members(id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS site_activity (
    day TEXT PRIMARY KEY,
    visits INTEGER NOT NULL,
    views INTEGER NOT NULL
);
SQL);

$columns = $db->query('PRAGMA table_info(shop_orders)')->fetchAll();
if (!in_array('member_id', array_column($columns, 'name'), true)) {
    $db->exec('ALTER TABLE shop_orders ADD COLUMN member_id INTEGER REFERENCES members(id) ON DELETE SET NULL');
}
$db->exec('CREATE INDEX IF NOT EXISTS idx_orders_member ON shop_orders (member_id, id)');

$products = json_decode(file_get_contents(__DIR__.'/../rayn-store/data/products.json'), true, 512, JSON_THROW_ON_ERROR);
$insert = $db->prepare(
    'INSERT INTO products (id, name, category, price, image, tag, description, sizes, sort_order)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?) ON CONFLICT(id) DO NOTHING'
);
foreach ($products as $product) {
    $insert->execute([
        $product['id'], $product['name'], $product['category'], $product['price'],
        $product['image'], $product['tag'], $product['description'],
        json_encode($product['sizes'], JSON_THROW_ON_ERROR), $product['id'],
    ]);
}
$db->commit();
