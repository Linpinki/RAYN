<main class="rayn-main">
<?php if ($page === 'home'): ?>
<?php require __DIR__.'/home.php'; ?>
<?php elseif ($page === 'catalog'): ?>
<section class="catalog-banner"><small class="catalog-breadcrumb"><a href="index.php">Главная</a>　/　Каталог</small><h1>Каталог</h1><p>Базовые вещи и акцентные модели,<br>созданные в философии RAYN</p></section>
<div class="catalog-layout" id="catalog">
    <?php require __DIR__.'/catalog-filters.php'; ?>
    <section aria-label="Товары">
        <div class="catalog-toolbar">
            <span id="catalog-count" aria-live="polite"></span>
            <label class="sorting">Сортировка: <select id="sort-products"><option value="featured">По популярности</option><option value="price-asc">Сначала дешевле</option><option value="price-desc">Сначала дороже</option></select></label>
        </div>
        <div class="product-grid" id="catalog-grid"></div>
    </section>
</div>
<?php elseif ($page === 'lookbook'): ?>
<?php require __DIR__.'/lookbook.php'; ?>
<?php elseif ($page === 'about'): ?>
<section class="spread"><div><h1>О бренде</h1><p>RAYN — российский бренд в стиле современного минимализма. Мы создаём базовые и акцентные вещи, которые остаются актуальными вне времени и трендов.</p></div><img src="assets/frames/brand.webp" alt="Модели в одежде RAYN"></section><section class="principles"><div><h2>Философия</h2>Простые формы, чистые силуэты и внимание к деталям.</div><div><h2>Качество</h2>Плотные материалы, продуманный крой и долговечность.</div><div><h2>Для своих</h2>Для тех, кто ценит комфорт и свободу самовыражения.</div></section>
<?php elseif ($page === 'product' && $product): ?>
<?php require __DIR__.'/product-card.php'; ?>
<?php elseif ($page === 'cart'): ?>
<section class="gallery">
  <h1>Корзина</h1>
  <div id="cart-items"></div>
  <button type="button" class="btn btn-dark" id="place-order" hidden>Оформить заказ</button>
  <p role="status" id="order-status"></p>
  <p>Итого <strong id="cart-total">0 ₽</strong></p>
  <a class="outlined" id="cart-continue" href="?page=catalog">В каталог</a>
</section>
<dialog class="rayn-dialog order-dialog" id="order-dialog" aria-labelledby="order-dialog-title">
  <form method="dialog"><button class="dialog-close" type="submit" aria-label="Закрыть"><?= raynIcon('close') ?></button></form>
  <div class="order-check"><?= raynIcon('check') ?></div>
  <h2 id="order-dialog-title">Заказ оформлен</h2>
  <dl class="order-receipt">
    <div><dt>Номер заказа</dt><dd id="order-reference"></dd></div>
    <div><dt>Сумма заказа</dt><dd id="order-amount"></dd></div>
  </dl>
  <a class="dialog-primary" href="?page=catalog">Продолжить покупки</a>
</dialog>
<?php else: ?><section class="gallery"><h1>Страница не найдена</h1><a href="?page=catalog">В каталог</a></section><?php endif ?>
</main>
