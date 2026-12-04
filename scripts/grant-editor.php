<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli' || $argc !== 2 || !filter_var($argv[1], FILTER_VALIDATE_EMAIL)) {
    if (PHP_SAPI === 'cli') fwrite(STDERR, "Запуск: php scripts/grant-editor.php email\n");
    exit(1);
}
$path = __DIR__.'/../local-data/rayn.sqlite';
if (!is_file($path)) {
    fwrite(STDERR, "Сначала запусти сайт и зарегистрируй учётную запись редактора.\n");
    exit(1);
}
putenv('RAYN_SQLITE_PATH='.$path);
require __DIR__.'/init.php';
$query = $db->prepare('SELECT id FROM members WHERE email = ?');
$query->execute([$argv[1]]);
$id = $query->fetchColumn();
if ($id === false) {
    fwrite(STDERR, "Учётная запись не найдена.\n");
    exit(1);
}
$db->prepare('INSERT INTO site_admins (member_id) VALUES (?) ON CONFLICT(member_id) DO NOTHING')->execute([$id]);
fwrite(STDOUT, "Права редактора выданы.\n");
