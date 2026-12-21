<?php
// Команда php tests/baseline.php собирает отдельный вариант с исходными JPEG.
// Рабочие файлы сайта остаются неизменными.
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    exit;
}
$root = dirname(__DIR__);
$dest = __DIR__ . '/before';
if (file_exists($dest)) {
    exit("Каталог tests/before уже существует. Используйте собранный вариант.\n");
}
foreach (['app', 'public/assets/fonts', 'public/assets/img'] as $path) {
    mkdir($dest . '/' . $path, 0755, true);
}
foreach (['app/*.php', 'public/index.php', 'public/assets/*.css', 'public/assets/*.svg', 'public/assets/fonts/*'] as $mask) {
    foreach (glob($root . '/' . $mask) as $file) {
        copy($file, $dest . substr($file, strlen($root)));
    }
}
foreach (glob(__DIR__ . '/original/*.jpg') as $file) {
    copy($file, $dest . '/public/assets/img/' . basename($file));
}
$view = file_get_contents($root . '/app/page.php');
$view = preg_replace('~^.*<link rel="preload".*\R~m', '', $view);
$view = str_replace(['-small.webp', '.webp', ' loading="lazy"', ' decoding="async"', ' fetchpriority="high"'], ['.jpg', '.jpg', '', '', ''], $view);
file_put_contents($dest . '/app/page.php', $view);
$code = file_get_contents($root . '/public/assets/site.js');
file_put_contents($dest . '/public/assets/site.js', str_replace(['-small.webp', '.webp'], '.jpg', $code));
echo "Готово. Для запуска из корня проекта введите php -S 127.0.0.1:8000 -t tests/before/public\n";
