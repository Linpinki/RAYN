<?php
declare(strict_types=1);
require_once __DIR__.'/includes/session.php';
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__.'/includes/catalog.php';

function cartRows(array $cart, array $products): array {
    $byId = [];
    foreach ($products as $product) $byId[(string)$product['id']] = $product;
    $rows = [];
    foreach ($cart as $key => $item) {
        $id = (string)($item['id'] ?? '');
        if (!isset($byId[$id])) continue;
        $product = $byId[$id];
        $rows[] = ['key'=>$key,'id'=>(int)$id,'name'=>$product['name'],'price'=>(int)$product['price'],'image'=>$product['image'],'size'=>$item['size'],'quantity'=>(int)$item['quantity']];
    }
    return $rows;
}

$action = $_GET['action'] ?? '';
$products = catalog();
$cart = $_SESSION['cart'] ?? [];

if ($action === 'products') {
    $category = $_GET['category'] ?? 'all';
    $query = trim((string)($_GET['q'] ?? ''));
    $items = array_values(array_filter($products, static function ($p) use ($category,$query) {
        $name = function_exists('mb_stripos') ? mb_stripos($p['name'], $query) : stripos($p['name'], $query);
        return ($category === 'all' || $p['category'] === $category) && ($query === '' || $name !== false);
    }));
    echo json_encode(['products'=>$items], JSON_UNESCAPED_UNICODE); exit;
}

if ($action === 'cart' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode(['items'=>cartRows($cart,$products),'count'=>array_sum(array_column($cart,'quantity')),'total'=>array_sum(array_map(static fn($item)=>(int)$item['price']*(int)$item['quantity'], cartRows($cart,$products)))], JSON_UNESCAPED_UNICODE); exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Метод не поддерживается'], JSON_UNESCAPED_UNICODE); exit; }
$payload = json_decode((string)file_get_contents('php://input'), true) ?? [];
$command = $payload['command'] ?? '';
$id = (int)($payload['id'] ?? 0);
$size = trim((string)($payload['size'] ?? ''));

if ($command === 'checkout') {
    $rows = cartRows($cart, $products);
    if (!$rows) {
        http_response_code(422);
        echo json_encode(['error'=>'Корзина пуста.']);
        exit;
    }
    $pdo = database();
    try {
        if (!$pdo) throw new RuntimeException();
        $total = array_sum(array_map(static fn($row) => $row['price'] * $row['quantity'], $rows));
        $reference = strtoupper(bin2hex(random_bytes(8)));
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO shop_orders(reference,items,total,member_id) VALUES(?,?,?,?)')
            ->execute([$reference, json_encode($rows, JSON_UNESCAPED_UNICODE), $total, $_SESSION['member_id'] ?? null]);
        $pdo->prepare('DELETE FROM cart_items WHERE session_id=?')->execute([session_id()]);
        $pdo->commit();
        $_SESSION['cart'] = [];
        echo json_encode(['reference'=>$reference, 'total'=>$total]);
    } catch (Throwable $e) {
        if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
        http_response_code(503);
        echo json_encode(['error'=>'Заказ пока не сохранён. Корзина сохранена.']);
    }
    exit;
}

if ($command === 'add') {
    $found = null;
    foreach ($products as $product) if ((int)$product['id'] === $id) $found = $product;
    if (!$found || !in_array($size, $found['sizes'], true)) { http_response_code(422); echo json_encode(['error'=>'Выбери доступный размер.'], JSON_UNESCAPED_UNICODE); exit; }
    $key = $id . ':' . $size;
    if (isset($cart[$key])) $cart[$key]['quantity'] = min(10, $cart[$key]['quantity'] + 1);
    else $cart[$key] = ['id'=>$id,'size'=>$size,'quantity'=>1,'price'=>(int)$found['price']];
} elseif ($command === 'remove') {
    unset($cart[(string)($payload['key'] ?? '')]);
} elseif ($command === 'quantity') {
    $key = (string)($payload['key'] ?? ''); $quantity = max(1,min(10,(int)($payload['quantity'] ?? 1)));
    if (isset($cart[$key])) $cart[$key]['quantity'] = $quantity;
} else { http_response_code(400); echo json_encode(['error'=>'Неизвестная команда'], JSON_UNESCAPED_UNICODE); exit; }

$_SESSION['cart'] = $cart;
if ($pdo = database()) {
    try {
        $sessionId = session_id();
        $pdo->prepare('DELETE FROM cart_items WHERE session_id=?')->execute([$sessionId]);
        $insert = $pdo->prepare('INSERT INTO cart_items (session_id,product_id,size,quantity) VALUES (?,?,?,?)');
        foreach ($cart as $item) $insert->execute([$sessionId,(int)$item['id'],$item['size'],(int)$item['quantity']]);
    } catch (Throwable $e) { /* session cart still works when cart persistence is not configured */ }
}
$rows = cartRows($cart,$products);
echo json_encode(['items'=>$rows,'count'=>array_sum(array_column($cart,'quantity')),'total'=>array_sum(array_map(static fn($item)=>(int)$item['price']*(int)$item['quantity'], $rows))], JSON_UNESCAPED_UNICODE);
