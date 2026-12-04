<?php
declare(strict_types=1);
require_once __DIR__.'/includes/session.php';
require_once __DIR__.'/includes/db.php';
require_once __DIR__.'/includes/icons.php';
$mode = ($_GET['mode'] ?? '') === 'register' ? 'register' : 'login';
$embedded = ($_GET['embed'] ?? '') === '1';
$accountUrl = $embedded ? 'account.php?embed=1' : 'account.php';
$_SESSION['csrf'] ??= bin2hex(random_bytes(24));
$error = '';
$email = '';
$name = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));
    $name = trim((string)($_POST['name'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        $error = 'Форма устарела. Попробуй отправить её ещё раз.';
    } else {
        try {
            if (isset($_POST['logout'])) {
                unset($_SESSION['member'], $_SESSION['member_id'], $_SESSION['member_email']);
                session_regenerate_id(true);
                header('Location: '.$accountUrl);
                exit;
            }
            $db = database();
            if (!$db) throw new RuntimeException();
            if ($mode === 'register') {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 || mb_strlen($name) > 100 || strlen($password) < 8 || $password !== ($_POST['repeat'] ?? '') || $name === '') {
                    $error = 'Проверь имя и email. Введи одинаковый пароль длиной от 8 символов.';
                } else {
                    $db->prepare('INSERT INTO members(name,email,password_hash) VALUES(?,?,?)')
                        ->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                }
            }
            if ($error === '') {
                $query = $db->prepare('SELECT id,name,email,password_hash FROM members WHERE email=?');
                $query->execute([$email]);
                $member = $query->fetch();
                if ($member && password_verify($password, $member['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['member'] = $member['name'];
                    $_SESSION['member_id'] = (int)$member['id'];
                    $_SESSION['member_email'] = $member['email'];
                    header('Location: '.$accountUrl);
                    exit;
                }
                $error = 'Проверь email и пароль.';
            }
        } catch (Throwable $e) {
            $error = $e->getCode() === '23000'
                ? 'Этот email уже зарегистрирован.'
                : 'Сервис аккаунтов временно недоступен. Попробуй ещё раз.';
        }
    }
}
$isRegister = $mode === 'register';
$memberName = $_SESSION['member'] ?? null;
if ($memberName !== null) {
    require __DIR__.'/includes/account-dashboard.php';
    exit;
}
$heading = $isRegister ? 'Регистрация' : 'Авторизация';
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?> — RAYN</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/storefront.css">
  <link rel="stylesheet" href="assets/css/store-details.css">
  <script defer src="assets/js/account.js"></script>
</head>
<body class="account-page<?= $embedded ? ' account-embedded' : '' ?>">
  <main class="account-frame<?= $isRegister ? ' register-frame' : '' ?>">
    <a class="account-logo" href="index.php" target="_top"><img src="assets/frames/logo.webp" alt="RAYN"></a>
    <div class="account-decoration" aria-hidden="true">
      <svg viewBox="0 0 64 68" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M32 3c-3 20-9 27-27 31 18 4 24 11 27 31 4-20 10-27 27-31C42 30 36 23 32 3Z"/></svg>
    </div>
    <form class="account-form" method="post">
      <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
      <header class="account-heading">
        <h1><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= $isRegister ? 'Создайте аккаунт и получите доступ к личному кабинету' : 'Войдите в аккаунт, чтобы продолжить' ?></p>
      </header>
        <?php if ($error): ?><p class="account-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif ?>
        <div class="account-fields">
          <?php if ($isRegister): ?>
          <label class="account-field"><?= raynIcon('user') ?><input name="name" placeholder="Имя" aria-label="Имя" autocomplete="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required></label>
          <?php endif ?>
          <label class="account-field"><?= raynIcon($isRegister ? 'mail' : 'user') ?><input name="email" placeholder="E-mail" aria-label="E-mail" type="email" autocomplete="username" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" maxlength="254" required></label>
          <div class="account-field">
            <?= raynIcon('lock') ?>
            <input id="account-password" name="password" placeholder="Пароль" aria-label="Пароль" type="password" autocomplete="<?= $isRegister ? 'new-password' : 'current-password' ?>" required>
            <button type="button" class="password-toggle" data-password-toggle="account-password" aria-label="Показать пароль" aria-pressed="false"><?= raynIcon('eye') ?></button>
          </div>
          <?php if ($isRegister): ?>
          <div class="account-field">
            <?= raynIcon('lock') ?>
            <input id="account-repeat" name="repeat" placeholder="Повторите пароль" aria-label="Повторите пароль" type="password" autocomplete="new-password" required>
            <button type="button" class="password-toggle" data-password-toggle="account-repeat" aria-label="Показать повторный пароль" aria-pressed="false"><?= raynIcon('eye') ?></button>
          </div>
          <?php endif ?>
        </div>
        <?php if (!$isRegister): ?>
        <button class="account-help" type="button" data-account-message="Восстановление пароля в локальной версии недоступно.">Забыли пароль?</button>
        <?php endif ?>
        <button class="account-button" type="submit"><?= $isRegister ? 'Создать аккаунт' : 'Войти' ?> <span aria-hidden="true">→</span></button>
        <?php if (!$isRegister): ?>
        <div class="account-divider">или</div>
        <div class="account-social">
          <button class="account-option" type="button" data-account-message="Вход через VK в локальной версии недоступен."><b class="social-vk" aria-hidden="true">ᴠκ</b>Войти через VK</button>
          <button class="account-option" type="button" data-account-message="Вход через Google в локальной версии недоступен."><b aria-hidden="true">G</b>Войти через Google</button>
        </div>
        <p class="account-message" role="status" hidden></p>
        <?php endif ?>
        <p class="account-switch"><?= $isRegister ? 'Уже есть аккаунт?' : 'Нет аккаунта?' ?> <a href="?mode=<?= $isRegister ? 'login' : 'register' ?><?= $embedded ? '&amp;embed=1' : '' ?>"><?= $isRegister ? 'Войти' : 'Зарегистрироваться' ?></a></p>
    </form>
  </main>
</body>
</html>
