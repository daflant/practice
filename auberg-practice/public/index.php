<?php
declare(strict_types=1);
require __DIR__ . '/../app/data.php';
require __DIR__ . '/../app/validation.php';

function escape(string|int $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$success = $_SESSION['saved'] ?? false;
unset($_SESSION['saved']);
$errorList = [];
$data = ['name'=>'', 'phone'=>'', 'service'=>'', 'comment'=>''];
try {
    $db = connectDatabase();
    $services = getServices($db);
    $promotions = getPromotions($db);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $success = false;
        foreach ($data as $key => $_) {
            $data[$key] = field($_POST, $key);
        }
        if (!hash_equals($_SESSION['csrf'], field($_POST, 'csrf'))) {
            http_response_code(403);
            $errorList['form'] = 'Срок действия формы истёк. Проверьте данные и отправьте ещё раз.';
        } else {
            [$data, $errorList] = checkRequest($data, $services);
            if (!$errorList && saveRequest($db, $data)) {
                $_SESSION['saved'] = true;
                $_SESSION['csrf'] = bin2hex(random_bytes(32));
                header('Location: ./#booking', true, 303);
                exit;
            }
            if (!$errorList) {
                $errorList['service'] = 'Услуга больше недоступна. Выберите другую.';
            }
            http_response_code(422);
        }
    }
} catch (PDOException $error) {
    error_log('Database error ' . $error->getCode());
    http_response_code(503);
    header('Content-Type: text/html; charset=UTF-8');
    exit('<!doctype html><html lang="ru"><meta charset="utf-8"><title>База недоступна</title>
          <h1>Не удалось подключиться к базе сайта</h1><p>Проверьте запуск MySQL, импорт дампа и параметры в app/config.php.</p>
          <a href="./">Повторить</a></html>');
}
session_write_close();
require __DIR__ . '/../app/page.php';
