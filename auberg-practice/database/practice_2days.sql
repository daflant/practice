-- Учебная практика УП.09.01. Импортируйте в новую пустую БД.
-- Реальные услуги и программы Auberg. Учётные записи и заявки демонстрационные.

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(90) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','manager','master') COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `users` (`id`, `name`, `role`) VALUES (1,'Администратор сайта','admin');
INSERT INTO `users` (`id`, `name`, `role`) VALUES (2,'Менеджер по записи','manager');
INSERT INTO `users` (`id`, `name`, `role`) VALUES (3,'Мастер по уходу за кузовом','master');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(90) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('care','protect') COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price_from` int unsigned NOT NULL,
  `created_by` int unsigned NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_service_editor` (`created_by`),
  CONSTRAINT `fk_service_editor` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `positive_price` CHECK ((`price_from` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `services` (`id`, `slug`, `name`, `category`, `description`, `price_from`, `created_by`, `active`) VALUES (1,'wash','Автомойка','care','Моем кузов, колёса и арки. Подбираем составы под тип загрязнений.',900,1,1);
INSERT INTO `services` (`id`, `slug`, `name`, `category`, `description`, `price_from`, `created_by`, `active`) VALUES (2,'polish','Полировка кузова','care','Убираем мелкие царапины и возвращаем блеск лакокрасочному покрытию.',14000,1,1);
INSERT INTO `services` (`id`, `slug`, `name`, `category`, `description`, `price_from`, `created_by`, `active`) VALUES (3,'salon','Химчистка салона','care','Чистим сиденья, ковровое покрытие, дверные карты и пластик.',15000,2,1);
INSERT INTO `services` (`id`, `slug`, `name`, `category`, `description`, `price_from`, `created_by`, `active`) VALUES (4,'film','Антигравийная плёнка','protect','Оклеиваем уязвимые участки кузова, чтобы защитить их от сколов.',15000,1,1);
INSERT INTO `services` (`id`, `slug`, `name`, `category`, `description`, `price_from`, `created_by`, `active`) VALUES (5,'ceramic','Керамическое покрытие','protect','Покрываем кузов защитным составом, который отталкивает воду и грязь.',30000,2,1);
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(90) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` int unsigned NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `fk_promo_editor` (`created_by`),
  CONSTRAINT `fk_promo_editor` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `promotions` (`id`, `title`, `description`, `created_by`, `active`) VALUES (1,'Оплата частями','С Яндекс Сплитом стоимость можно разделить на четыре платежа.',1,1);
INSERT INTO `promotions` (`id`, `title`, `description`, `created_by`, `active`) VALUES (2,'Накопительная скидка','Скидка для постоянных клиентов зависит от суммы предыдущих заказов.',2,1);
INSERT INTO `promotions` (`id`, `title`, `description`, `created_by`, `active`) VALUES (3,'Бонусная программа','Накопленными баллами можно оплатить полную стоимость услуги.',2,1);
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `requests` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` char(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_id` int unsigned NOT NULL,
  `comment` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `status` enum('new','confirmed','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `assigned_to` int unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `by_status_date` (`status`,`created_at`),
  KEY `fk_request_service` (`service_id`),
  KEY `fk_request_staff` (`assigned_to`),
  CONSTRAINT `fk_request_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`),
  CONSTRAINT `fk_request_staff` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `requests` (`id`, `customer_name`, `phone`, `service_id`, `comment`, `status`, `assigned_to`, `created_at`) VALUES (1,'Антон','+70000000001',1,'Нужна мойка кроссовера в первой половине дня.','completed',3,'2026-12-15 06:20:00');
INSERT INTO `requests` (`id`, `customer_name`, `phone`, `service_id`, `comment`, `status`, `assigned_to`, `created_at`) VALUES (2,'Мария','+70000000002',3,'Хочу убрать пятно на заднем сиденье.','confirmed',2,'2026-12-17 08:40:00');
INSERT INTO `requests` (`id`, `customer_name`, `phone`, `service_id`, `comment`, `status`, `assigned_to`, `created_at`) VALUES (3,'Олег','+70000000003',2,'Можно ли отполировать только капот?','new',NULL,'2026-12-18 12:10:00');
INSERT INTO `requests` (`id`, `customer_name`, `phone`, `service_id`, `comment`, `status`, `assigned_to`, `created_at`) VALUES (4,'Светлана','+70000000004',4,'Интересует оклейка зеркал и переднего бампера.','new',NULL,'2026-12-19 07:30:00');
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

