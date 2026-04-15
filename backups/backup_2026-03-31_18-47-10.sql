DROP TABLE IF EXISTS admin;
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO admin VALUES('1','admin','admin@gmail.com','$2y$10$cBoNSKE8YW2IYiiV7P2Dm.hPKl0E7GkxhU6AhwW6TsXHFLrMRdk3u');


DROP TABLE IF EXISTS messages;
CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO messages VALUES('1','justus Kimundi','jkimundi2001@gmail.com','hey','2026-03-27 13:20:39');
INSERT INTO messages VALUES('2','ngemu justus','justusngemu11@gmail.com','hallo my item isnt delivered in time','2026-03-27 14:25:47');
INSERT INTO messages VALUES('3','kimundi','justusngemu11@gmail.com','thanks for time','2026-03-27 14:39:02');
INSERT INTO messages VALUES('4','kimundi','justusngemu11@gmail.com','thanks for time','2026-03-27 14:39:59');
INSERT INTO messages VALUES('5','kimundi','justusngemu11@gmail.com','thanks for time','2026-03-27 14:40:04');
INSERT INTO messages VALUES('6','justus','justusngemu11@gmail.com','your shop is the best','2026-03-27 14:40:51');
INSERT INTO messages VALUES('7','justus','justusngemu11@gmail.com','your shop is the best','2026-03-27 14:40:58');
INSERT INTO messages VALUES('8','justus Kimundi','justusngemu11@gmail.com','hallo its deliverd','2026-03-27 14:48:11');
INSERT INTO messages VALUES('9','justus Kimundi','justusngemu11@gmail.com','ok','2026-03-27 14:55:34');
INSERT INTO messages VALUES('10','justus Kimundi','jkimundi2001@gmail.com','s','2026-03-27 23:43:47');
INSERT INTO messages VALUES('11','jkim','justusngemu11@gmail.com','good','2026-03-28 00:11:37');
INSERT INTO messages VALUES('12','justus Kimundi','jkimundi2001@gmail.com','hey','2026-03-29 10:31:47');
INSERT INTO messages VALUES('13','justus Kimundi','jkimundi2001@gmail.com','no update for my orders','2026-03-29 14:42:25');
INSERT INTO messages VALUES('14','justus Kimundi','jkimundi2001@gmail.com','i would like to sell on kekim sales','2026-03-31 16:10:15');


DROP TABLE IF EXISTS order_items;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=141 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO order_items VALUES('1','1','1','1','10000.00');
INSERT INTO order_items VALUES('2','2','1','1','10000.00');
INSERT INTO order_items VALUES('3','3','1','1','10000.00');
INSERT INTO order_items VALUES('4','4','1','1','10000.00');
INSERT INTO order_items VALUES('5','5','1','1','10000.00');
INSERT INTO order_items VALUES('6','6','1','1','10000.00');
INSERT INTO order_items VALUES('7','7','1','1','10000.00');
INSERT INTO order_items VALUES('8','8','1','1','10000.00');
INSERT INTO order_items VALUES('9','9','1','1','10000.00');
INSERT INTO order_items VALUES('10','10','1','1','10000.00');
INSERT INTO order_items VALUES('11','11','1','1','10000.00');
INSERT INTO order_items VALUES('12','11','2','1','100.00');
INSERT INTO order_items VALUES('13','11','4','1','');
INSERT INTO order_items VALUES('14','12','1','1','10000.00');
INSERT INTO order_items VALUES('15','12','2','1','100.00');
INSERT INTO order_items VALUES('16','12','4','1','');
INSERT INTO order_items VALUES('17','13','1','1','10000.00');
INSERT INTO order_items VALUES('18','13','4','2','');
INSERT INTO order_items VALUES('19','14','1','1','10000.00');
INSERT INTO order_items VALUES('20','14','4','2','');
INSERT INTO order_items VALUES('21','15','2','1','100.00');
INSERT INTO order_items VALUES('22','16','2','1','100.00');
INSERT INTO order_items VALUES('23','17','3','1','');
INSERT INTO order_items VALUES('24','18','3','1','');
INSERT INTO order_items VALUES('25','19','5','1','1200.00');
INSERT INTO order_items VALUES('26','20','5','1','1200.00');
INSERT INTO order_items VALUES('27','21','6','1','100.00');
INSERT INTO order_items VALUES('28','22','6','1','100.00');
INSERT INTO order_items VALUES('29','23','1','1','10000.00');
INSERT INTO order_items VALUES('30','24','1','1','10000.00');
INSERT INTO order_items VALUES('31','25','2','1','100.00');
INSERT INTO order_items VALUES('32','26','2','1','100.00');
INSERT INTO order_items VALUES('33','27','6','1','100.00');
INSERT INTO order_items VALUES('34','28','6','1','100.00');
INSERT INTO order_items VALUES('35','29','6','1','100.00');
INSERT INTO order_items VALUES('36','30','6','1','100.00');
INSERT INTO order_items VALUES('37','31','9','1','2.00');
INSERT INTO order_items VALUES('38','32','9','1','2.00');
INSERT INTO order_items VALUES('39','33','9','1','2.00');
INSERT INTO order_items VALUES('40','34','9','1','2.00');
INSERT INTO order_items VALUES('41','35','9','1','2.00');
INSERT INTO order_items VALUES('42','36','9','1','2.00');
INSERT INTO order_items VALUES('43','37','9','1','2.00');
INSERT INTO order_items VALUES('44','38','9','1','2.00');
INSERT INTO order_items VALUES('45','39','9','1','2.00');
INSERT INTO order_items VALUES('46','40','9','1','2.00');
INSERT INTO order_items VALUES('47','41','9','1','2.00');
INSERT INTO order_items VALUES('48','41','10','1','50.00');
INSERT INTO order_items VALUES('49','42','9','1','2.00');
INSERT INTO order_items VALUES('50','42','10','1','50.00');
INSERT INTO order_items VALUES('51','43','10','1','50.00');
INSERT INTO order_items VALUES('52','44','10','1','50.00');
INSERT INTO order_items VALUES('53','45','9','1','2.00');
INSERT INTO order_items VALUES('54','46','9','1','2.00');
INSERT INTO order_items VALUES('55','47','12','1','2.00');
INSERT INTO order_items VALUES('56','47','9','1','2.00');
INSERT INTO order_items VALUES('57','48','9','1','2.00');
INSERT INTO order_items VALUES('58','49','9','1','2.00');
INSERT INTO order_items VALUES('59','50','11','1','8.00');
INSERT INTO order_items VALUES('60','50','9','1','2.00');
INSERT INTO order_items VALUES('61','51','11','1','8.00');
INSERT INTO order_items VALUES('62','51','9','1','2.00');
INSERT INTO order_items VALUES('63','52','9','1','2.00');
INSERT INTO order_items VALUES('64','53','9','1','2.00');
INSERT INTO order_items VALUES('65','54','1','1','10000.00');
INSERT INTO order_items VALUES('66','55','1','1','10000.00');
INSERT INTO order_items VALUES('67','56','9','1','2.00');
INSERT INTO order_items VALUES('68','57','9','1','2.00');
INSERT INTO order_items VALUES('69','58','9','1','2.00');
INSERT INTO order_items VALUES('70','59','9','1','2.00');
INSERT INTO order_items VALUES('71','61','9','1','2.00');
INSERT INTO order_items VALUES('72','62','9','1','2.00');
INSERT INTO order_items VALUES('73','64','9','1','2.00');
INSERT INTO order_items VALUES('74','65','9','1','2.00');
INSERT INTO order_items VALUES('75','67','9','1','2.00');
INSERT INTO order_items VALUES('76','68','9','1','2.00');
INSERT INTO order_items VALUES('77','70','9','1','2.00');
INSERT INTO order_items VALUES('78','71','9','1','2.00');
INSERT INTO order_items VALUES('79','73','9','1','2.00');
INSERT INTO order_items VALUES('80','74','9','1','2.00');
INSERT INTO order_items VALUES('81','76','9','1','2.00');
INSERT INTO order_items VALUES('82','77','9','1','2.00');
INSERT INTO order_items VALUES('83','78','9','1','2.00');
INSERT INTO order_items VALUES('84','80','9','1','2.00');
INSERT INTO order_items VALUES('85','81','9','1','2.00');
INSERT INTO order_items VALUES('86','82','9','1','2.00');
INSERT INTO order_items VALUES('87','83','9','1','2.00');
INSERT INTO order_items VALUES('88','84','9','1','2.00');
INSERT INTO order_items VALUES('89','85','9','1','2.00');
INSERT INTO order_items VALUES('90','86','9','1','2.00');
INSERT INTO order_items VALUES('91','87','9','1','2.00');
INSERT INTO order_items VALUES('92','88','9','1','2.00');
INSERT INTO order_items VALUES('93','89','9','1','2.00');
INSERT INTO order_items VALUES('94','90','9','1','2.00');
INSERT INTO order_items VALUES('95','91','9','1','2.00');
INSERT INTO order_items VALUES('96','92','9','1','2.00');
INSERT INTO order_items VALUES('97','93','9','1','2.00');
INSERT INTO order_items VALUES('98','94','9','1','2.00');
INSERT INTO order_items VALUES('99','95','9','1','2.00');
INSERT INTO order_items VALUES('100','96','9','1','2.00');
INSERT INTO order_items VALUES('101','97','9','1','2.00');
INSERT INTO order_items VALUES('102','98','9','2','2.00');
INSERT INTO order_items VALUES('103','99','9','2','2.00');
INSERT INTO order_items VALUES('104','100','9','2','2.00');
INSERT INTO order_items VALUES('105','101','9','2','2.00');
INSERT INTO order_items VALUES('106','102','9','2','2.00');
INSERT INTO order_items VALUES('107','103','9','2','2.00');
INSERT INTO order_items VALUES('108','104','9','2','2.00');
INSERT INTO order_items VALUES('109','105','9','2','2.00');
INSERT INTO order_items VALUES('110','106','9','2','2.00');
INSERT INTO order_items VALUES('111','107','9','1','2.00');
INSERT INTO order_items VALUES('112','108','9','1','2.00');
INSERT INTO order_items VALUES('113','109','9','1','2.00');
INSERT INTO order_items VALUES('114','109','1','1','10000.00');
INSERT INTO order_items VALUES('115','110','9','1','2.00');
INSERT INTO order_items VALUES('116','116','9','1','2.00');
INSERT INTO order_items VALUES('117','117','9','1','2.00');
INSERT INTO order_items VALUES('118','118','9','1','2.00');
INSERT INTO order_items VALUES('119','119','9','1','2.00');
INSERT INTO order_items VALUES('120','120','9','1','2.00');
INSERT INTO order_items VALUES('121','121','9','1','2.00');
INSERT INTO order_items VALUES('122','122','9','1','2.00');
INSERT INTO order_items VALUES('123','123','9','1','2.00');
INSERT INTO order_items VALUES('124','124','9','1','2.00');
INSERT INTO order_items VALUES('125','125','9','1','2.00');
INSERT INTO order_items VALUES('126','126','11','1','8.00');
INSERT INTO order_items VALUES('127','126','12','1','2.00');
INSERT INTO order_items VALUES('128','127','9','1','2.00');
INSERT INTO order_items VALUES('129','128','9','1','2.00');
INSERT INTO order_items VALUES('130','129','9','1','2.00');
INSERT INTO order_items VALUES('131','130','9','1','2.00');
INSERT INTO order_items VALUES('132','131','13','1','1.00');
INSERT INTO order_items VALUES('133','132','1','1','10000.00');
INSERT INTO order_items VALUES('134','133','9','1','2.00');
INSERT INTO order_items VALUES('135','134','9','1','2.00');
INSERT INTO order_items VALUES('136','135','9','1','2.00');
INSERT INTO order_items VALUES('137','136','11','1','8.00');
INSERT INTO order_items VALUES('138','136','12','1','2.00');
INSERT INTO order_items VALUES('139','137','9','1','2.00');
INSERT INTO order_items VALUES('140','138','2','1','100.00');


DROP TABLE IF EXISTS orders;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `vendor_id` int(11) DEFAULT NULL,
  `seen` tinyint(4) DEFAULT 0,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=139 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO orders VALUES('19','SEDAN','254740226915','1200.00','Delivered','2026-03-25 15:00:54','2','1','');
INSERT INTO orders VALUES('21','SEDAN','254740226915','100.00','Delivered','2026-03-25 15:14:02','2','1','');
INSERT INTO orders VALUES('23','Jkim','254740226915','10000.00','pending','2026-03-26 18:53:21','1','0','');
INSERT INTO orders VALUES('25','SEDAN','254706683704','100.00','pending','2026-03-26 18:54:28','1','0','');
INSERT INTO orders VALUES('27','Jkim','254706683704','100.00','Delivered','2026-03-26 18:56:37','2','1','');
INSERT INTO orders VALUES('28','Jkim','254706683704','100.00','Delivered','2026-03-26 18:56:45','','0','');
INSERT INTO orders VALUES('29','Jkim','254740226915','100.00','Delivered','2026-03-27 10:32:08','2','1','');
INSERT INTO orders VALUES('30','Jkim','254740226915','100.00','Delivered','2026-03-27 10:32:15','','0','');
INSERT INTO orders VALUES('31','Jkim','254740226915','2.00','Delivered','2026-03-27 10:34:19','2','1','');
INSERT INTO orders VALUES('32','Jkim','254740226915','2.00','Delivered','2026-03-27 10:34:25','','0','');
INSERT INTO orders VALUES('33','Jkim','254740226915','2.00','Delivered','2026-03-27 10:57:27','2','1','');
INSERT INTO orders VALUES('34','Jkim','254740226915','2.00','pending','2026-03-27 10:57:34','','0','');
INSERT INTO orders VALUES('35','Jkim','254740226915','2.00','Delivered','2026-03-27 10:58:51','2','1','');
INSERT INTO orders VALUES('36','SEDAN','254740226915','2.00','Delivered','2026-03-27 10:58:57','','0','');
INSERT INTO orders VALUES('37','Jkim','254706683704','2.00','Delivered','2026-03-27 11:01:45','2','1','');
INSERT INTO orders VALUES('38','Jkim','254706683704','2.00','Delivered','2026-03-27 11:01:52','','0','');
INSERT INTO orders VALUES('39','Jkim','254706683704','2.00','Delivered','2026-03-27 11:04:40','2','1','');
INSERT INTO orders VALUES('40','Jkim','254706683704','2.00','Delivered','2026-03-27 11:04:48','','0','');
INSERT INTO orders VALUES('41','Jkim','254740226915','52.00','Delivered','2026-03-27 15:48:30','2','1','');
INSERT INTO orders VALUES('42','Jkim','254740226915','52.00','Delivered','2026-03-27 15:48:36','','0','');
INSERT INTO orders VALUES('43','Jkim','254740226915','50.00','Delivered','2026-03-27 15:51:42','2','1','');
INSERT INTO orders VALUES('44','Jkim','254740226915','50.00','Delivered','2026-03-27 15:51:48','','0','');
INSERT INTO orders VALUES('45','Jkim','254740226915','2.00','Delivered','2026-03-27 15:54:07','2','1','');
INSERT INTO orders VALUES('46','Jkim','254740226915','2.00','Shipped','2026-03-27 15:54:13','','0','');
INSERT INTO orders VALUES('47','Jkim','254740226915','4.00','Delivered','2026-03-27 22:52:50','3','1','');
INSERT INTO orders VALUES('48','Jkim','254740226915','2.00','Delivered','2026-03-28 09:17:34','2','1','');
INSERT INTO orders VALUES('49','Jkim','254740226915','2.00','Delivered','2026-03-28 09:17:41','','0','');
INSERT INTO orders VALUES('50','justus Kimundi','254740226915','10.00','Delivered','2026-03-28 09:29:02','3','1','');
INSERT INTO orders VALUES('51','justus Kimundi','254740226915','10.00','Delivered','2026-03-28 09:29:11','','0','');
INSERT INTO orders VALUES('52','Jkim','254740226915','2.00','Delivered','2026-03-28 09:44:33','2','1','');
INSERT INTO orders VALUES('53','Jkim','254740226915','2.00','Delivered','2026-03-28 09:44:46','','0','');
INSERT INTO orders VALUES('54','Jkim','254740226915','10000.00','pending','2026-03-28 23:54:51','1','0','');
INSERT INTO orders VALUES('55','Jkim','254740226915','10000.00','pending','2026-03-28 23:54:57','','0','');
INSERT INTO orders VALUES('56','Jkim','254740226915','2.00','pending','2026-03-29 08:13:06','2','1','');
INSERT INTO orders VALUES('57','Jkim','254740226915','2.00','pending','2026-03-29 08:13:13','','0','');
INSERT INTO orders VALUES('58','Jkim','254740226915','2.00','pending','2026-03-29 08:27:00','2','1','');
INSERT INTO orders VALUES('59','Jkim','254740226915','2.00','pending','2026-03-29 08:27:06','','0','');
INSERT INTO orders VALUES('60','justus Kimundi','254740315229','0.00','pending','2026-03-29 10:12:19','0','0','justusngemu11@gmail.com');
INSERT INTO orders VALUES('61','justus Kimundi','254740315229','2.00','pending','2026-03-29 10:12:19','2','1','');
INSERT INTO orders VALUES('62','justus Kimundi','254740315229','2.00','pending','2026-03-29 10:13:00','','0','');
INSERT INTO orders VALUES('63','justus Kimundi','254740315229','0.00','pending','2026-03-29 10:16:44','0','0','justusngemu11@gmail.com');
INSERT INTO orders VALUES('64','justus Kimundi','254740315229','2.00','Shipped','2026-03-29 10:16:44','2','1','');
INSERT INTO orders VALUES('65','justus Kimundi','254740315229','2.00','Shipped','2026-03-29 10:17:02','','0','');
INSERT INTO orders VALUES('66','justus Kimundi','254740315229','0.00','pending','2026-03-29 10:34:51','0','0','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('67','justus Kimundi','254740315229','2.00','pending','2026-03-29 10:34:51','2','1','');
INSERT INTO orders VALUES('68','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 10:35:01','','0','');
INSERT INTO orders VALUES('69','justus Kimundi','254740315229','0.00','pending','2026-03-29 10:38:17','0','0','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('70','justus Kimundi','254740315229','2.00','pending','2026-03-29 10:38:17','2','1','');
INSERT INTO orders VALUES('71','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 10:38:24','','0','');
INSERT INTO orders VALUES('72','justus Kimundi','254740315229','0.00','pending','2026-03-29 10:41:51','0','0','justusngemu11@gmail.com');
INSERT INTO orders VALUES('73','justus Kimundi','254740315229','2.00','pending','2026-03-29 10:41:51','2','1','');
INSERT INTO orders VALUES('74','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 10:42:04','','0','');
INSERT INTO orders VALUES('75','justus Kimundi','254740226915','0.00','pending','2026-03-29 10:54:27','0','0','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('76','justus Kimundi','254740226915','2.00','pending','2026-03-29 10:59:38','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('77','justus Kimundi','254740315229','2.00','pending','2026-03-29 11:00:04','2','1','justusngemu11@gmail.com');
INSERT INTO orders VALUES('78','justus Kimundi','254740315229','2.00','pending','2026-03-29 11:00:26','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('79','justus Kimundi','254740315229','0.00','pending','2026-03-29 11:02:35','0','0','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('80','justus Kimundi','254740315229','2.00','pending','2026-03-29 11:02:35','2','1','');
INSERT INTO orders VALUES('81','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 11:02:46','','0','');
INSERT INTO orders VALUES('82','justus Kimundi','254740315229','2.00','pending','2026-03-29 11:17:45','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('83','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 11:17:55','','0','');
INSERT INTO orders VALUES('84','justus Kimundi','254740315229','2.00','pending','2026-03-29 11:19:12','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('85','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 11:19:19','','0','');
INSERT INTO orders VALUES('86','justus Kimundi','254740315229','2.00','pending','2026-03-29 11:34:24','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('87','justus Kimundi','254740315229','2.00','pending','2026-03-29 11:34:47','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('88','justus Kimundi','254740315229','2.00','pending','2026-03-29 11:35:53','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('89','justus Kimundi','254740315229','2.00','pending','2026-03-29 11:37:00','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('90','justus Kimundi','254740315229','2.00','pending','2026-03-29 11:37:00','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('91','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 11:37:00','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('92','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 11:37:00','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('93','justus Kimundi','254740315229','2.00','Shipped','2026-03-29 11:37:00','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('94','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 11:37:07','','0','');
INSERT INTO orders VALUES('95','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 11:41:22','2','1','justusngemu11@gmail.com');
INSERT INTO orders VALUES('96','jkim','254740315229','2.00','Delivered','2026-03-29 11:41:38','','0','');
INSERT INTO orders VALUES('97','justus Kimundi','254740315229','2.00','pending','2026-03-29 12:02:01','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('98','justus Kimundi','254740315229','4.00','pending','2026-03-29 12:03:03','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('99','justus Kimundi','254740315229','4.00','pending','2026-03-29 12:13:43','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('100','justus Kimundi','254740315229','4.00','pending','2026-03-29 12:16:15','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('101','justus Kimundi','254740315229','4.00','pending','2026-03-29 12:16:21','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('102','justus Kimundi','254740315229','4.00','pending','2026-03-29 12:16:27','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('103','justus Kimundi','254740315229','4.00','Delivered','2026-03-29 12:17:51','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('104','justus Kimundi','254740315229','4.00','Delivered','2026-03-29 12:21:35','','0','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('105','justus Kimundi','254740315229','4.00','Delivered','2026-03-29 12:34:42','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('106','justus Kimundi','254740315229','4.00','Delivered','2026-03-29 12:49:18','2','1','justusngemu11@gmail.com');
INSERT INTO orders VALUES('107','justus Kimundi','254740315229','2.00','Shipped','2026-03-29 12:50:42','2','1','justusngemu11@gmail.com');
INSERT INTO orders VALUES('108','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 13:27:40','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('109','justus Kimundi','254740226915','10002.00','Delivered','2026-03-29 13:32:33','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('110','justus Kimundi','254740226915','2.00','Shipped','2026-03-29 13:35:30','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('111','justus Kimundi','254740315229','0.00','pending','2026-03-29 13:40:58','0','0','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('112','justus Kimundi','254740226915','2.00','pending','2026-03-29 13:43:11','0','0','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('113','justus Kimundi','254740315229','2.00','pending','2026-03-29 13:44:31','0','0','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('114','justus Kimundi','254740315229','2.00','pending','2026-03-29 13:47:40','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('115','justus Kimundi','254740315229','2.00','pending','2026-03-29 13:51:25','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('116','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 13:54:53','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('117','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 13:55:48','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('118','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 14:09:19','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('119','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 14:12:27','2','1','justusngemu11@gmail.com');
INSERT INTO orders VALUES('120','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 14:24:48','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('121','justus Kimundi','254740226915','2.00','Delivered','2026-03-29 14:27:49','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('122','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 17:17:46','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('123','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 20:43:11','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('124','justus Kimundi','254740315229','2.00','Delivered','2026-03-29 21:48:17','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('125','justus Kimundi','254740315229','2.00','Shipped','2026-03-29 21:49:32','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('126','justus Kimundi','254740315229','10.00','Delivered','2026-03-30 10:18:55','3','1','justusngemu11@gmail.com');
INSERT INTO orders VALUES('127','justus Kimundi','254740315229','2.00','Delivered','2026-03-30 10:59:24','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('128','justus Kimundi','254740315229','2.00','Delivered','2026-03-30 11:02:35','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('129','justus Kimundi','254740315229','2.00','Delivered','2026-03-30 11:10:55','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('130','justus Kimundi','254790947088','2.00','Delivered','2026-03-30 11:14:40','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('131','justus Kimundi','254740315229','1.00','Delivered','2026-03-30 11:20:55','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('132','justus Kimundi','254740545701','10000.00','pending','2026-03-30 12:39:50','1','0','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('133','justus Kimundi','254740315229','2.00','Delivered','2026-03-30 12:41:02','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('134','justus Kimundi','254740315229','2.00','Delivered','2026-03-30 13:08:59','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('135','justus Kimundi','254740315229','2.00','Delivered','2026-03-30 14:28:06','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('136','justus Kimundi','254740315229','10.00','Delivered','2026-03-31 10:34:34','3','1','justuskimundi54@gmail.com');
INSERT INTO orders VALUES('137','justus Kimundi','254740315229','2.00','Delivered','2026-03-31 16:03:19','2','1','jkimundi2001@gmail.com');
INSERT INTO orders VALUES('138','justus Kimundi','254740315229','100.00','pending','2026-03-31 18:17:23','1','0','jkimundi2001@gmail.com');


DROP TABLE IF EXISTS products;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO products VALUES('1','1','itel phone','','10000.00','9','1774347180_itel.jpg','2026-03-24 13:13:00');
INSERT INTO products VALUES('2','1','earphones ','','100.00','99','1774347217_earphone.jpg','2026-03-24 13:13:37');
INSERT INTO products VALUES('5','2','plastic table','','1200.00','10','1774807301_platic table.png','2026-03-25 14:07:21');
INSERT INTO products VALUES('6','2','jacket','','100.00','100','1774440755_jacket.jpg','2026-03-25 15:12:35');
INSERT INTO products VALUES('8','2','leather jacket','','1000.00','20','1774595464_1774440802_jacket.webp','2026-03-27 10:11:04');
INSERT INTO products VALUES('9','2','jacket','','2.00','92','1774596835_1774440755_jacket.jpg','2026-03-27 10:33:55');
INSERT INTO products VALUES('10','2','tropicals','','50.00','100','1774615680_tr.jpg','2026-03-27 15:48:00');
INSERT INTO products VALUES('11','3','jeans','','8.00','999','1774640973_jeans.jpg','2026-03-27 22:49:33');
INSERT INTO products VALUES('12','3','cargo jeans','','2.00','1','1774641113_cargo.webp','2026-03-27 22:51:53');
INSERT INTO products VALUES('13','2','jacket','','1.00','0','1774858834_1774372136_jacket.webp','2026-03-30 11:20:34');
INSERT INTO products VALUES('14','4','HP EliteBook 840 G7 i7 10th Gen 16GB 512GB SSD 14\'','','20000.00','3','1774900195_1774900109_hp laptop.webp','2026-03-30 22:48:29');


DROP TABLE IF EXISTS site_settings;
CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) DEFAULT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO site_settings VALUES('1','site_name','Kekim E-commerce','2026-03-31 19:46:46');
INSERT INTO site_settings VALUES('2','site_email','jkimundi2001@gmail.com','2026-03-31 19:46:46');
INSERT INTO site_settings VALUES('3','site_phone','+254740226915','2026-03-31 19:46:46');
INSERT INTO site_settings VALUES('4','site_address','Nairobi, Kenya','2026-03-31 19:46:46');
INSERT INTO site_settings VALUES('5','delivery_fee','50','2026-03-31 19:46:46');
INSERT INTO site_settings VALUES('6','free_delivery_min','1000','2026-03-31 19:46:46');


DROP TABLE IF EXISTS transactions;
CREATE TABLE `transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `mpesa_code` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO transactions VALUES('1','','','','','failed','2026-03-27 10:32:44');
INSERT INTO transactions VALUES('2','','','','','failed','2026-03-27 10:58:02');
INSERT INTO transactions VALUES('3','0','UCRLXAIC7F','2.00','254740226915','success','2026-03-27 10:59:17');
INSERT INTO transactions VALUES('4','0','UCRH2AG2TZ','2.00','254706683704','success','2026-03-27 11:05:02');
INSERT INTO transactions VALUES('5','0','UCRLXAJJPW','52.00','254740226915','success','2026-03-27 15:48:55');
INSERT INTO transactions VALUES('6','','','','','failed','2026-03-27 15:52:16');
INSERT INTO transactions VALUES('7','','','','','failed','2026-03-27 15:54:41');
INSERT INTO transactions VALUES('8','0','UCSLXAM4PT','2.00','254740226915','success','2026-03-28 09:18:21');
INSERT INTO transactions VALUES('9','0','UCSLXAM3F3','10.00','254740226915','success','2026-03-28 09:29:39');
INSERT INTO transactions VALUES('10','','','','','failed','2026-03-28 09:45:14');
INSERT INTO transactions VALUES('11','','','','','failed','2026-03-28 09:45:52');
INSERT INTO transactions VALUES('12','','','','','failed','2026-03-28 09:45:57');
INSERT INTO transactions VALUES('13','','','','','failed','2026-03-28 09:46:11');
INSERT INTO transactions VALUES('14','','','','','failed','2026-03-29 08:13:41');
INSERT INTO transactions VALUES('15','0','UCTLXAPXE7','2.00','254740226915','success','2026-03-29 08:27:26');
INSERT INTO transactions VALUES('16','0','UCTO9AHPRW','2.00','254740315229','success','2026-03-29 10:13:18');
INSERT INTO transactions VALUES('17','0','UCTO9AHKK2','2.00','254740315229','success','2026-03-29 10:17:24');
INSERT INTO transactions VALUES('18','0','UCTO9AHSRJ','2.00','254740315229','success','2026-03-29 10:35:13');
INSERT INTO transactions VALUES('19','0','UCTO9AHNLG','2.00','254740315229','success','2026-03-29 10:38:38');
INSERT INTO transactions VALUES('20','0','UCTO9AHQ80','2.00','254740315229','success','2026-03-29 10:42:13');
INSERT INTO transactions VALUES('21','0','UCTO9AHVSA','2.00','254740315229','success','2026-03-29 11:02:57');
INSERT INTO transactions VALUES('22','0','UCTO9AHXGY','2.00','254740315229','success','2026-03-29 11:18:06');
INSERT INTO transactions VALUES('23','0','UCTO9AI02L','2.00','254740315229','success','2026-03-29 11:19:32');
INSERT INTO transactions VALUES('24','0','UCTO9AHXRY','2.00','254740315229','success','2026-03-29 11:37:24');
INSERT INTO transactions VALUES('25','0','UCTO9AHZBC','2.00','254740315229','success','2026-03-29 11:41:49');
INSERT INTO transactions VALUES('26','0','UCTO9AI51A','4.00','254740315229','success','2026-03-29 12:21:48');
INSERT INTO transactions VALUES('27','0','UCTO9AIIZM','2.00','254740315229','success','2026-03-29 14:12:41');
INSERT INTO transactions VALUES('28','0','UCTO9AIKPR','2.00','254740315229','success','2026-03-29 14:25:11');
INSERT INTO transactions VALUES('29','0','UCTLXAR49I','2.00','254740226915','success','2026-03-29 14:28:11');
INSERT INTO transactions VALUES('30','0','UCUO9AM9M3','2.00','254740315229','success','2026-03-30 14:28:18');
INSERT INTO transactions VALUES('31','0','UCVO9APG5Z','10.00','254740315229','success','2026-03-31 10:34:52');
INSERT INTO transactions VALUES('32','0','UCVO9AQHBC','2.00','254740315229','success','2026-03-31 16:03:35');
INSERT INTO transactions VALUES('33','0','UCVO9ARBKC','100.00','254740315229','success','2026-03-31 18:17:36');


DROP TABLE IF EXISTS vendors;
CREATE TABLE `vendors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `shop_name` varchar(100) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive','busy') DEFAULT 'active',
  `description` text DEFAULT NULL,
  `delivery_enabled` tinyint(4) DEFAULT 1,
  `delivery_fee` decimal(10,2) DEFAULT 50.00,
  `free_delivery_min` decimal(10,2) DEFAULT 1000.00,
  `business_hours` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO vendors VALUES('1','justus Kimundi','jkimundi2001@gmail.com','254740226915','kimshop','31.60850000','-106.45830000','$2y$10$ln4k5VUKM3PfMPLTyQL29Ogyx0b7bFl4WrnrRTIb00T3aBXC0KdtO','2026-03-24 12:52:43','active','','1','50.00','1000.00','','');
INSERT INTO vendors VALUES('2','kim','shopkim@gmail.com','254740226915','shopkim','31.65348200','-108.45832100','$2y$10$puD.mbufA0gK7msR0C2xL.28J5IxjkGBe9xHtInuPqTYRIYy1vABi','2026-03-24 19:02:36','active','','1','50.00','1000.00','','');
INSERT INTO vendors VALUES('3','justus Kimundi','mitushcollections@gmail.com','254740226915','mitushcollections','33.65348200','-106.45832100','$2y$10$jXunM7OsIvDPBQPR1Gr0W.450/PHYQmRzcLC4SrTqp7YyObx0mIc2','2026-03-27 22:42:18','active','','1','50.00','1000.00','','meru university');
INSERT INTO vendors VALUES('4','jkim','justuskimundi54@gmail.com','254740315229','jykim','31.65348200','-106.45832100','$2y$10$.pKNQn87WYyWtWGo1TJ9huELdEV5znzkn0E6sBJgy.xPe7fMH7lJm','2026-03-30 22:45:26','active','','1','50.00','1000.00','','');


