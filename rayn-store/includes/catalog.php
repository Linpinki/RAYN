<?php
declare(strict_types=1);
require_once __DIR__.'/db.php';

function sampleProducts(): array {
    return json_decode(file_get_contents(__DIR__ . '/../data/products.json'), true, 512, JSON_THROW_ON_ERROR);
}

function catalog(): array {
    $pdo = database();
    if ($pdo) {
        try {
            $rows = $pdo->query('SELECT id,name,category,price,image,tag,description,sizes FROM products WHERE is_active=1 ORDER BY sort_order,id')->fetchAll();
            foreach ($rows as &$row) $row['sizes'] = json_decode((string)$row['sizes'], true) ?: [];
            unset($row);
            if ($rows) return $rows;
        } catch (Throwable $e) { /* starter catalog is available until the database is initialized */ }
    }
    return sampleProducts();
}

