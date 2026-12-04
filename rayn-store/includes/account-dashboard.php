<?php
require __DIR__.'/navigation.php';
require_once __DIR__.'/site-management.php';

$page = 'account';
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
$orders = [];
$ordersUnavailable = false;
if (isset($_SESSION['member_id'])) {
    try {
        $db = database();
        if (!$db) throw new RuntimeException();
        $query = $db->prepare('SELECT reference, items, total, created_at FROM shop_orders WHERE member_id = ? ORDER BY id DESC');
        $query->execute([$_SESSION['member_id']]);
        $orders = $query->fetchAll();
    } catch (Throwable $e) {
        $ordersUnavailable = true;
    }
}

$escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Личный кабинет — RAYN</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/vendor/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/figma-assets.css">
  <link rel="stylesheet" href="assets/css/storefront.css">
  <link rel="stylesheet" href="assets/css/store-details.css">
  <link rel="stylesheet" href="assets/css/account-dashboard.css">
  <script defer src="assets/js/account.js"></script>
</head>
<body class="dashboard-page" <?= $embedded ? 'data-open-dashboard' : '' ?>>
<?php require __DIR__.'/site-header.php'; ?>
<main class="dashboard">
  <aside class="dashboard-sidebar">
    <div class="dashboard-avatar" aria-hidden="true"><?= $escape(mb_strtoupper(mb_substr($memberName, 0, 1))) ?></div>
    <p class="dashboard-name"><?= $escape($memberName) ?></p>
    <div class="dashboard-menu">
      <nav aria-label="Разделы личного кабинета">
        <a href="#profile"><?= raynIcon('user') ?>Мой профиль</a>
        <a href="#my-orders"><?= raynIcon('bag') ?>Мои заказы</a>
        <a href="#my-favorites"><?= raynIcon('heart') ?>Избранное</a>
        <?php if (memberCanManage()): ?><a href="admin.php"><?= raynIcon('lock') ?>Управление сайтом</a><?php endif ?>
      </nav>
      <form method="post" action="<?= $accountUrl ?>">
        <input type="hidden" name="csrf" value="<?= $escape($_SESSION['csrf']) ?>">
        <button type="submit" name="logout"><?= raynIcon('exit') ?>Выйти</button>
      </form>
    </div>
  </aside>
  <div class="dashboard-content">
    <h1>Личный кабинет</h1>
    <section id="my-orders" aria-labelledby="my-orders-title">
      <h2 id="my-orders-title">Мои заказы</h2>
      <?php if ($ordersUnavailable): ?>
        <p class="dashboard-empty" role="status">Не удалось загрузить заказы. Попробуй обновить страницу.</p>
      <?php elseif (!isset($_SESSION['member_id'])): ?>
        <p class="dashboard-empty">Выйди из аккаунта и войди снова, чтобы открыть заказы.</p>
      <?php elseif (!$orders): ?>
        <p class="dashboard-empty">У тебя пока нет заказов. <a href="index.php?page=catalog">Перейти в каталог →</a></p>
      <?php else: ?>
        <div class="dashboard-orders">
          <?php foreach ($orders as $order): ?>
            <details class="dashboard-order">
              <summary>
                <strong>Заказ № <span><?= $escape($order['reference']) ?></span></strong>
                <time datetime="<?= $escape(substr($order['created_at'], 0, 10)) ?>"><?= $escape(date('d.m.Y', strtotime($order['created_at']))) ?></time>
                <strong><?= number_format((int)$order['total'], 0, '', ' ') ?> ₽</strong>
                <span class="dashboard-order-status">Оформлен</span>
                <?= raynIcon('chevron') ?>
              </summary>
              <ul>
                <?php foreach (json_decode($order['items'], true) ?: [] as $item): ?>
                  <li><?= $escape($item['name']) ?> · <?= $escape($item['size']) ?> · <?= (int)$item['quantity'] ?> шт.</li>
                <?php endforeach ?>
              </ul>
            </details>
          <?php endforeach ?>
        </div>
      <?php endif ?>
    </section>
    <section id="my-favorites" aria-labelledby="my-favorites-title">
      <h2 id="my-favorites-title">Избранное</h2>
      <div class="dashboard-favorites" id="account-favorites" aria-live="polite">
        <p class="dashboard-empty">Загружаем избранное…</p>
      </div>
    </section>
    <section id="profile" aria-labelledby="profile-title">
      <h2 id="profile-title">Мой профиль</h2>
      <dl class="dashboard-profile">
        <div><dt>Имя</dt><dd><?= $escape($memberName) ?></dd></div>
        <?php if (isset($_SESSION['member_email'])): ?>
        <div><dt>E-mail</dt><dd><?= $escape($_SESSION['member_email']) ?></dd></div>
        <?php endif ?>
      </dl>
    </section>
  </div>
</main>
<?php require __DIR__.'/footer.php'; ?>
<?php require __DIR__.'/site-overlays.php'; ?>
</body>
</html>
