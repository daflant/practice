-- Выполнить после импорта, выбрав нужную базу.
SELECT 'users' AS table_name, COUNT(*) AS rows_count FROM users
UNION ALL SELECT 'services', COUNT(*) FROM services
UNION ALL SELECT 'promotions', COUNT(*) FROM promotions
UNION ALL SELECT 'requests', COUNT(*) FROM requests;

SELECT r.id, r.created_at, r.customer_name, r.phone, s.name AS service,
       r.comment, r.status, u.name AS responsible
FROM requests AS r
JOIN services AS s ON r.service_id = s.id
LEFT JOIN users AS u ON u.id = r.assigned_to
ORDER BY r.id DESC
LIMIT 10;
