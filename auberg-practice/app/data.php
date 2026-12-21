<?php
declare(strict_types=1);

function connectDatabase(): PDO
{
    $c = require __DIR__ . '/config.php';
    $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['base']};charset=utf8mb4";
    return new PDO($dsn, $c['user'], $c['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function getServices(PDO $db): array
{
    return $db->query('SELECT id, slug, name, category, description, price_from
                       FROM services WHERE active = 1 ORDER BY id')->fetchAll();
}

function getPromotions(PDO $db): array
{
    return $db->query('SELECT title, description FROM promotions WHERE active = 1 ORDER BY id')->fetchAll();
}

// Одновременно с записью проверяем, что выбранная услуга доступна.
function saveRequest(PDO $db, array $fields): bool
{
    $statement = $db->prepare('INSERT INTO requests (customer_name, phone, service_id, comment)
        SELECT :name, :phone, id, :comment FROM services WHERE id = :service AND active = 1');
    $statement->execute([
        'name' => $fields['name'], 'phone' => $fields['phone'],
        'service' => $fields['service'], 'comment' => $fields['comment'],
    ]);
    return $statement->rowCount() === 1;
}
