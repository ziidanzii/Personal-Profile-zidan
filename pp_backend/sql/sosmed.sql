-- Table structure for table `sosmed`
CREATE TABLE IF NOT EXISTS `sosmed` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(255) NOT NULL,
  `icon` VARCHAR(255) NOT NULL,
  `link` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- If your database already exists, run this to add the column safely:
-- ALTER TABLE `sosmed` ADD COLUMN `judul` VARCHAR(255) NOT NULL DEFAULT '';

