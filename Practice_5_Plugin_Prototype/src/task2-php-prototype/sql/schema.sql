CREATE DATABASE IF NOT EXISTS `practice5_plugin`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `practice5_plugin`;

DROP TABLE IF EXISTS `cs2_binds`;
DROP TABLE IF EXISTS `bind_categories`;

CREATE TABLE `bind_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(32) NOT NULL,
  `title` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_bind_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cs2_binds` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(120) NOT NULL,
  `command_template` VARCHAR(255) NOT NULL,
  `default_key` VARCHAR(20) NOT NULL,
  `description` VARCHAR(255) NOT NULL DEFAULT '',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_cs2_binds_active` (`is_active`),
  CONSTRAINT `fk_binds_category`
    FOREIGN KEY (`category_id`) REFERENCES `bind_categories` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `bind_categories` (`slug`, `title`) VALUES
  ('movement', 'Движение'),
  ('weapons', 'Оружие и гранаты'),
  ('audio_ui', 'Интерфейс и звук');

INSERT INTO `cs2_binds` (`category_id`, `title`, `command_template`, `default_key`, `description`, `is_active`) VALUES
  (1, 'Прыжок на колесико вниз', 'bind "{KEY}" "+jump"', 'MWHEELDOWN', 'Удобный распрыг (bunnyhop) прокруткой колеса мыши', 1),
  (1, 'Приседание и прыжок (Crouch Jump)', 'alias "+cjump" "+jump; +duck"; alias "-cjump" "-jump; -duck"; bind "{KEY}" "+cjump"', 'SPACE', 'Высокий прыжок на ящики одним нажатием', 1),
  (2, 'Быстрый выбор дымовой гранаты', 'bind "{KEY}" "slot8"', 'X', 'Мгновенное доставание Smoke без перебора слотов', 1),
  (2, 'Быстрый выбор флешки (Flashbang)', 'bind "{KEY}" "slot7"', 'F', 'Мгновенное доставание световой гранаты', 1),
  (2, 'Быстрый сброс бомбы (C4)', 'bind "{KEY}" "use weapon_c4; drop"', 'H', 'Выбрасывает C4 без переключения основного оружия', 1),
  (3, 'Увеличение громкости в клатче', 'bind "{KEY}" "toggle volume 0.35 0.85"', 'V', 'Переключает громкость шагов в ответственный момент', 1);
