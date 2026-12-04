<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$port = filter_var($argv[1] ?? '8086', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1024, 'max_range' => 65535]]);
if ($port === false || $argc > 2) {
    fwrite(STDERR, "Запуск: php start.php [порт от 1024 до 65535]\n");
    exit(1);
}
if (!extension_loaded('pdo_sqlite') || !extension_loaded('mbstring')) {
    fwrite(STDERR, "Включи расширения PHP pdo_sqlite и mbstring.\n");
    exit(1);
}

$runtime = __DIR__.'/local-data';
$sessions = $runtime.'/sessions';
if (!is_dir($sessions) && !mkdir($sessions, 0700, true) && !is_dir($sessions)) {
    fwrite(STDERR, "Не удалось создать папку local-data. Проверь права на запись.\n");
    exit(1);
}

putenv('RAYN_SQLITE_PATH='.$runtime.'/rayn.sqlite');
putenv('RAYN_SESSION_DIR='.$sessions);
require __DIR__.'/scripts/init.php';

$address = '127.0.0.1:'.$port;
fwrite(STDOUT, "RAYN — http://$address/\n");
$server = proc_open([PHP_BINARY, '-S', $address, '-t', __DIR__.'/rayn-store'], [STDIN, STDOUT, STDERR], $pipes);
exit(is_resource($server) ? proc_close($server) : 1);
