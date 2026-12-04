<?php
declare(strict_types=1);
require_once __DIR__.'/includes/session.php';
require_once __DIR__.'/includes/icons.php';
require_once __DIR__.'/includes/catalog.php';
require_once __DIR__.'/includes/site-management.php';
$page = $_GET['page'] ?? 'home';
if (is_string($page)) trackStorefrontView($page);

require_once __DIR__ . '/includes/navigation.php';
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="RAYN — базовая одежда и аксессуары с чистой формой и точными деталями.">
  <title>RAYN — новая форма повседневного</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
  <link href="assets/vendor/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/figma-assets.css" rel="stylesheet">
  <link href="assets/css/storefront.css" rel="stylesheet">
  <link href="assets/css/store-details.css" rel="stylesheet">
  <link href="assets/css/editorial.css" rel="stylesheet">
</head>
<?php
$product = null;
if ($page === 'product') {
    foreach (catalog() as $entry) {
        if ((int)$entry['id'] === (int)($_GET['id'] ?? 0)) { $product = $entry; break; }
    }
}
?>
<body class="<?= $page === 'home' ? 'home' : 'inner' ?> <?= $page === 'product' && $product ? 'product-page' : ($page === 'catalog' ? 'catalog-page' : ($page === 'lookbook' ? 'lookbook-page' : '')) ?>">
<?php require __DIR__.'/includes/site-header.php'; ?>
<?php require __DIR__.'/includes/pages.php'; ?>
<?php if ($page !== 'product' || !$product) require __DIR__.'/includes/footer.php'; ?>
<?php require __DIR__.'/includes/site-overlays.php'; ?>
</body>
</html>
