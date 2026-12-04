<?php $signedIn = isset($_SESSION['member']); ?>
<header class="site-header figma-header">
  <a class="brand-logo" href="index.php"><img src="assets/frames/logo.webp" alt="RAYN"></a>
  <nav class="main-nav" id="site-navigation" aria-label="Навигация">
    <?php foreach (['home' => 'Главная', 'catalog' => 'Каталог', 'lookbook' => 'Lookbook', 'about' => 'О бренде'] as $route => $label): ?>
      <a href="index.php?page=<?= $route ?>" <?= $page === $route ? 'aria-current="page"' : '' ?>><?= $label ?></a>
    <?php endforeach ?>
  </nav>
  <div class="header-actions">
    <button class="icon-button search-toggle" type="button" aria-label="Поиск"><?= raynIcon('search') ?></button>
    <a href="index.php?page=catalog&amp;favorites=1" aria-label="Избранное"><?= raynIcon('heart') ?></a>
    <a href="account.php" aria-label="Личный кабинет" <?= $signedIn ? ($page === 'account' ? 'aria-current="page"' : '') : 'data-account-open aria-haspopup="dialog"' ?>><?= raynIcon('user') ?></a>
    <a class="header-bag" href="index.php?page=cart" aria-label="Корзина"><?= raynIcon('bag') ?><span id="cart-count" class="bag-count" data-empty="<?= $cartCount === 0 ? 'true' : 'false' ?>"><?= $cartCount ?></span></a>
    <button class="menu-toggle" type="button" aria-label="Меню" aria-expanded="false" aria-controls="site-navigation"><span></span><span></span></button>
  </div>
</header>
