<section class="campaign">
  <div class="orbit" aria-hidden="true"></div>
  <div class="campaign-copy">
    <h1>Отключись<br>от шума.<br>Будь собой.</h1>
    <a class="outlined" href="?page=catalog">Перейти в каталог →</a>
  </div>
  <nav class="tiles" aria-label="Разделы RAYN">
    <?php foreach ([
      ['catalog', 'Новая коллекция', 'Drop 001'],
      ['about', 'RAYN WORLD', 'Философия бренда'],
      ['lookbook', 'Lookbook', 'Эстетика в деталях'],
    ] as [$route, $title, $subtitle]): ?>
    <a href="?page=<?= $route ?>">
      <span><?= $title ?><br><?= $subtitle ?></span>
      <span class="tile-arrow" aria-hidden="true">→</span>
    </a>
    <?php endforeach ?>
  </nav>
</section>
<section class="spread home-editorial home-collections">
  <div>
    <h2>Коллекции</h2>
    <p>Актуальные дропы, базовые линии и лимитированные выпуски.</p>
    <a class="outlined" href="?page=catalog">Перейти в каталог →</a>
  </div>
  <div class="photo-stage collection-stage" role="group" aria-label="Товары из коллекции">
    <a class="stage-card collection-hoodie" href="?page=product&amp;id=1" aria-label="Худи Basic"></a>
    <a class="stage-card collection-shirt" href="?page=product&amp;id=4" aria-label="Футболка Esen"></a>
    <a class="stage-card collection-pants" href="?page=product&amp;id=5" aria-label="Брюки Loose"></a>
  </div>
</section>
<section class="spread dark">
  <img src="assets/frames/label.webp" alt="Нашивка RAYN" loading="lazy">
  <div>
    <h2>О бренде</h2>
    <p>RAYN — бренд одежды для тех, кто ценит свободу, комфорт и эстетику в деталях.</p>
    <p>Стиль в деталях<br>Качество и комфорт<br>Вне времени</p>
    <a class="outlined" href="?page=about">Узнать больше →</a>
  </div>
</section>
<section class="spread home-editorial home-looks">
  <div>
    <h2>Lookbook</h2>
    <p>Вдохновляющие образы, съёмки и атмосферные коллекции.</p>
    <a class="outlined" href="?page=lookbook">Перейти в Lookbook →</a>
  </div>
  <div class="photo-stage looks-stage" role="group" aria-label="Карточки Lookbook">
    <a class="stage-card look-portrait" href="?page=lookbook#lookbook-portrait" aria-label="Портрет"></a>
    <a class="stage-card look-detail" href="?page=lookbook#lookbook-detail" aria-label="Детали"></a>
    <a class="stage-card look-silhouette" href="?page=lookbook#lookbook-silhouette" aria-label="Силуэты"></a>
  </div>
</section>
<aside class="join-rayn">
  <div><h2>Присоединяйся к RAYN</h2><p>Будь в курсе новых коллекций, дропов и эксклюзивных новостей бренда.</p></div>
  <a class="outlined" href="?page=lookbook">Перейти в Lookbook →</a>
</aside>
