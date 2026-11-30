<?php
$consultas = [];

// 1. Tabla users
$consultas[] = "CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `login` VARCHAR(50) NOT NULL,
  `password` VARCHAR(512) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `surname1` VARCHAR(100) NOT NULL,
  `surname2` VARCHAR(100) NULL DEFAULT NULL,
  `email` VARCHAR(100) NOT NULL,
  `foto_perfil` VARCHAR(255) DEFAULT 'genericUser.png',
  `biografia` TEXT DEFAULT NULL,
  `rol` VARCHAR(20) NOT NULL DEFAULT 'user',
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_login` (`login`),
  UNIQUE KEY `uk_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

// 2. Tabla peliculas
$consultas[] = "CREATE TABLE IF NOT EXISTS `peliculas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titulo` VARCHAR(150) NOT NULL,
  `director` VARCHAR(100) NOT NULL,
  `anio` SMALLINT UNSIGNED NOT NULL,
  `genero` VARCHAR(50) NOT NULL,
  `poster` VARCHAR(255) DEFAULT NULL,
  `sinopsis` TEXT DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

// 3. Tabla resenas
$consultas[] = "CREATE TABLE IF NOT EXISTS `resenas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `pelicula_id` INT UNSIGNED NOT NULL,
  `puntuacion` DECIMAL(3,1) NOT NULL,
  `comentario` TEXT DEFAULT NULL,
  `fecha_vista` DATE DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_resenas_user_pelicula` (`user_id`, `pelicula_id`),
  KEY `idx_resenas_user` (`user_id`),
  KEY `idx_resenas_pelicula` (`pelicula_id`),
  CONSTRAINT `fk_resenas_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_resenas_pelicula` FOREIGN KEY (`pelicula_id`) REFERENCES `peliculas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

// 4. Tabla watchlist
$consultas[] = "CREATE TABLE IF NOT EXISTS `watchlist` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `pelicula_id` INT UNSIGNED NOT NULL,
  `fecha_anadida` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_watchlist_user_pelicula` (`user_id`, `pelicula_id`),
  KEY `idx_watchlist_user` (`user_id`),
  KEY `idx_watchlist_pelicula` (`pelicula_id`),
  CONSTRAINT `fk_watchlist_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_watchlist_pelicula` FOREIGN KEY (`pelicula_id`) REFERENCES `peliculas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

// 5. Tabla favoritos
$consultas[] = "CREATE TABLE IF NOT EXISTS `favoritos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `pelicula_id` INT UNSIGNED NOT NULL,
  `fecha_anadida` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_favoritos_user_pelicula` (`user_id`, `pelicula_id`),
  KEY `idx_favoritos_user` (`user_id`),
  KEY `idx_favoritos_pelicula` (`pelicula_id`),
  CONSTRAINT `fk_favoritos_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_favoritos_pelicula` FOREIGN KEY (`pelicula_id`) REFERENCES `peliculas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

// 6. Datos iniciales de ejemplo para el catálogo (no se duplican si ya existen)
$consultas[] = "INSERT IGNORE INTO `peliculas` (`id`, `titulo`, `director`, `anio`, `genero`, `poster`, `sinopsis`) VALUES
(1, 'El Padrino', 'Francis Ford Coppola', 1972, 'Drama', NULL, 'Don Vito Corleone es el respetado y temido jefe de una de las cinco familias de la mafia de Nueva York.'),
(2, 'Blade Runner', 'Ridley Scott', 1982, 'Ciencia Ficción', NULL, 'En un futuro distópico de Los Ángeles, un ex-policía debe dar caza a cuatro replicantes fugitivos.'),
(3, 'Parásitos', 'Bong Joon-ho', 2019, 'Suspense', NULL, 'Toda la familia de Ki-taek está en el paro y se interesa vivamente por el tren de vida de los adinerados Park.'),
(4, 'El viaje de Chihiro', 'Hayao Miyazaki', 2001, 'Animación', NULL, 'Durante una mudanza, una niña de diez años queda atrapada en un mundo mágico gobernado por espíritus y brujas.');";
