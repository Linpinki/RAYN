<?php
$footerTopics = [
    'delivery' => ['Доставка и оплата', 'Заказ сохраняется в магазине с номером и суммой. Онлайн-оплата и доставка в локальной версии недоступны.'],
    'returns' => ['Возврат', 'В локальной версии товары не оплачиваются и не отправляются. Возврат через сайт недоступен.'],
    'faq' => ['Как оформить заказ?', 'Открой карточку товара, выбери размер и добавь товар в корзину. После оформления появится окно с номером и суммой заказа.'],
    'privacy' => ['Данные аккаунта', 'Имя, email и хеш пароля сохраняются в базе RAYN. Для учебной проверки используйте вымышленные данные. Для работы корзины и входа сайт использует cookie сеанса. Статистика хранит только суточные итоги посещений и просмотров.'],
];
?>
<footer class="site-footer rayn-footer">
  <div class="footer-columns">
    <nav class="footer-column" aria-label="Меню в подвале">
      <h2>Меню</h2>
      <?= str_replace('href="?', 'href="index.php?', $navigation) ?>
    </nav>
    <section class="footer-column" aria-labelledby="footer-support">
      <h2 id="footer-support">Поддержка</h2>
      <button type="button" data-footer-topic="delivery">Доставка и оплата</button>
      <button type="button" data-footer-topic="returns">Возврат</button>
      <button type="button" data-footer-topic="faq">Как оформить заказ?</button>
    </section>
    <section class="footer-column" aria-labelledby="footer-social">
      <h2 id="footer-social">Мы в соцсетях</h2>
      <ul class="footer-socials" aria-label="Ссылки на соцсети пока не добавлены">
        <?php foreach (['telegram' => 'Telegram', 'vk' => 'VK', 'instagram' => 'Instagram', 'tiktok' => 'TikTok'] as $icon => $label): ?>
        <li title="<?= $label ?>"><span class="footer-social-icon" aria-label="<?= $label ?>" role="img"><?= raynIcon($icon) ?></span></li>
        <?php endforeach ?>
      </ul>
    </section>
  </div>
  <div class="footer-bottom">
    <small>© RAYN, 2026. Все права защищены.</small>
    <button type="button" data-footer-topic="privacy">Данные аккаунта</button>
  </div>
</footer>
<dialog class="rayn-dialog info-dialog" id="footer-dialog" aria-labelledby="footer-dialog-title">
  <form method="dialog"><button class="dialog-close" type="submit" aria-label="Закрыть"><?= raynIcon('close') ?></button></form>
  <?php foreach ($footerTopics as $topic => [$title, $description]): ?>
  <section data-footer-content="<?= $topic ?>" hidden>
    <h2><?= $title ?></h2>
    <p><?= $description ?></p>
  </section>
  <?php endforeach ?>
  <form method="dialog"><button class="dialog-primary" type="submit">Понятно</button></form>
</dialog>
