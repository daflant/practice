<?php
declare(strict_types=1);

function field(array $input, string $key): string
{
    return is_string($input[$key] ?? null) ? trim($input[$key]) : '';
}

function checkRequest(array $data, array $services): array
{
    $errors = [];
    if (!preg_match("~^[\\p{L}][\\p{L} ’'\\-]{0,78}[\\p{L}]$~uD", $data['name'])) {
        $errors['name'] = 'Введите имя, от 2 до 80 букв. Допустимы пробел, апостроф и дефис.';
    }
    $digits = preg_replace('/[^0-9]/', '', $data['phone']);
    if (!preg_match('/^([+]7|8)[0-9 ()-]{10,23}$/D', $data['phone'])
        || strlen($digits) !== 11 || !in_array($digits[0], ['7', '8'], true)) {
        $errors['phone'] = 'Введите номер из 11 цифр с +7 или 8.';
    } else {
        $data['phone'] = '+7' . substr($digits, 1);
    }
    $available = array_map('strval', array_column($services, 'id'));
    if (!in_array($data['service'], $available, true)) {
        $errors['service'] = 'Выберите услугу из списка.';
    }
    if (!mb_check_encoding($data['comment'], 'UTF-8') || mb_strlen($data['comment'], 'UTF-8') > 500) {
        $errors['comment'] = 'Введите не более 500 символов.';
    }
    return [$data, $errors];
}
