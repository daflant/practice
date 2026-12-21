<?php
// Для Open Server Panel замените 127.0.0.1 на имя своего модуля MySQL при необходимости.
// Параметры окружения имеют приоритет. Эти настройки предназначены для локального запуска.
return [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3306',
    'base' => getenv('DB_NAME') ?: 'practice_2days',
    'user' => getenv('DB_USER') ?: 'root',
    'pass' => getenv('DB_PASS') ?: '',
];
