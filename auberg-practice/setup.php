<?php
// Единовременная подготовка локальной учебной базы через командную строку.
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    exit;
}
try {
    if (PHP_VERSION_ID < 80100 || !extension_loaded('pdo_mysql') || !extension_loaded('mbstring')) {
        throw new RuntimeException('Нужны PHP 8.1+ и расширения pdo_mysql, mbstring.');
    }
    $c = require __DIR__ . '/app/config.php';
    if (!preg_match('/^[a-zA-Z0-9_]+$/D', $c['base'])) {
        throw new RuntimeException('Используйте буквы латиницы, цифры и подчёркивания в имени базы.');
    }
    $name = $c['base'];
    $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
    $db = new PDO("mysql:host={$c['host']};port={$c['port']};charset=utf8mb4", $c['user'], $c['pass'], $options);
    $test = $db->prepare('SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?');
    $test->execute([$name]);
    if (!$test->fetchColumn()) {
        $db->exec("CREATE DATABASE `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }
    $db->exec("USE `$name`");
    $tables = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    if (!$tables) {
        $dump = file_get_contents(__DIR__ . '/database/practice_2days.sql');
        if (!$dump) {
            throw new RuntimeException('Не удалось прочитать дамп.');
        }
        $db->exec($dump);
        echo "Дамп загружен.\n";
    } elseif (array_diff(['users','services','promotions','requests'], $tables)) {
        throw new RuntimeException('База не пуста, её структура отличается. Укажите новую пустую БД в app/config.php.');
    } else {
        echo "Таблицы уже существуют. Повторный импорт пропущен.\n";
    }
    foreach (['users','services','promotions','requests'] as $table) {
        echo $table . ' — ' . $db->query("SELECT COUNT(*) FROM `$table`")->fetchColumn() . PHP_EOL;
    }
} catch (Throwable $e) {
    fwrite(STDERR, 'Не удалось подготовить базу. Проверьте app/config.php и запуск MySQL. ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
