<?php
declare(strict_types=1);
require_once __DIR__.'/includes/session.php';
require_once __DIR__.'/includes/icons.php';
require_once __DIR__.'/includes/navigation.php';
require_once __DIR__.'/includes/site-management.php';

$allowed = memberCanManage();
$sections = editableSections();
$feedback = '';
$activity = [];
if (!$allowed) {
    http_response_code(403);
} else {
    $db = database();
    $_SESSION['csrf'] ??= bin2hex(random_bytes(24));
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $slug = $_POST['section'] ?? '';
        $body = is_string($_POST['body'] ?? null) ? trim($_POST['body']) : '';
        $token = $_POST['csrf'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
            http_response_code(403);
            $feedback = 'Форма устарела. Обновите страницу и повторите сохранение.';
        } elseif (!is_string($slug) || !isset($sections[$slug]) || $body === '' || mb_strlen($body) > 800) {
            http_response_code(422);
            $feedback = 'Выберите раздел и введите от 1 до 800 символов.';
        } else {
            try {
                $upsert = $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite'
                    ? 'ON CONFLICT(slug) DO UPDATE SET body = excluded.body'
                    : 'ON DUPLICATE KEY UPDATE body = VALUES(body)';
                $db->prepare('INSERT INTO site_content (slug, body) VALUES (?, ?) '.$upsert)->execute([$slug, $body]);
                header('Location: admin.php?saved=1', true, 303);
                exit;
            } catch (PDOException $error) {
                http_response_code(503);
                $feedback = 'Сохранение временно недоступно.';
            }
        }
    }
    try {
        $activity = $db->query('SELECT day, visits, views FROM site_activity ORDER BY day DESC LIMIT 14')->fetchAll();
    } catch (PDOException $error) {
        $feedback = 'Статистика временно недоступна.';
    }
}

$page = 'admin';
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
$escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Управление RAYN</title>
  <link rel="stylesheet" href="assets/vendor/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/figma-assets.css">
  <link rel="stylesheet" href="assets/css/storefront.css">
  <link rel="stylesheet" href="assets/css/store-details.css">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<?php require __DIR__.'/includes/site-header.php'; ?>
<main class="admin-page">
  <?php if (!$allowed): ?>
  <h1>Доступ ограничен</h1>
  <p>Панель доступна только редактору сайта.</p>
  <a class="outlined" href="index.php">На главную</a>
  <?php else: ?>
  <h1>Управление RAYN</h1>
  <?php if ($feedback): ?><p role="alert"><?= $escape($feedback) ?></p>
  <?php elseif (($_GET['saved'] ?? '') === '1'): ?><p role="status">Изменения опубликованы.</p><?php endif ?>
  <section aria-labelledby="admin-content">
    <h2 id="admin-content">Содержание сайта</h2>
    <div class="admin-grid">
      <?php foreach ($sections as $slug => [$title]): ?>
      <form class="admin-panel" method="post">
        <input type="hidden" name="csrf" value="<?= $escape($_SESSION['csrf']) ?>">
        <input type="hidden" name="section" value="<?= $escape($slug) ?>">
        <label for="content-<?= $escape($slug) ?>"><?= $escape($title) ?></label>
        <textarea name="body" id="content-<?= $escape($slug) ?>" maxlength="800" rows="4" required><?= $escape(sectionText($slug)) ?></textarea>
        <button class="btn btn-dark" type="submit">Сохранить</button>
      </form>
      <?php endforeach ?>
    </div>
  </section>
  <section class="admin-panel" aria-labelledby="admin-activity">
    <h2 id="admin-activity">Посещаемость</h2>
    <p>Визит — первый просмотр за день в одном сеансе. Просмотры — открытия страниц магазина. Даты в UTC.</p>
    <?php if (!$activity): ?><p>Просмотров пока нет.</p><?php else: ?>
    <table class="table">
      <thead><tr><th scope="col">Дата</th><th scope="col">Визиты</th><th scope="col">Просмотры</th></tr></thead>
      <tbody>
        <?php foreach ($activity as $row): ?>
        <tr><td><?= $escape($row['day']) ?></td><td><?= (int)$row['visits'] ?></td><td><?= (int)$row['views'] ?></td></tr>
        <?php endforeach ?>
      </tbody>
    </table>
    <?php endif ?>
  </section>
  <?php endif ?>
</main>
<?php require __DIR__.'/includes/site-overlays.php'; ?>
</body>
</html>
