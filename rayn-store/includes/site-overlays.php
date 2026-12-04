  <dialog class="rayn-dialog account-dialog" id="account-dialog" aria-label="Личный кабинет">
    <form method="dialog"><button class="dialog-close" type="submit" aria-label="Закрыть личный кабинет"><?= raynIcon('close') ?></button></form>
    <iframe title="Форма входа и регистрации"></iframe>
  </dialog>
  <div class="search-panel" aria-hidden="true"><button class="search-close" aria-label="Закрыть поиск">×</button><label for="site-search">ПОИСК ПО КАТАЛОГУ</label><input id="site-search" type="search" placeholder="Например, худи"><div class="search-results"></div></div>
  <div class="toast-message" role="status" aria-live="polite"></div>

  <script src="assets/vendor/jquery-3.7.1.min.js"></script>
  <script src="assets/vendor/bootstrap.bundle.min.js"></script>
  <script src="assets/js/app.js"></script>
