-- Schéma de base de données pour la plateforme Artisans-Employeurs
-- Compatible MySQL 5.7+/MariaDB 10.3+ (UTF8MB4)

-- Recommandation: créer d'abord la base
-- CREATE DATABASE IF NOT EXISTS artisans_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE artisans_app;

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- TABLE: users
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `firstname` VARCHAR(100) NOT NULL,
  `lastname` VARCHAR(100) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `phone` VARCHAR(40) DEFAULT NULL,
  `profession` VARCHAR(80) DEFAULT NULL,
  `location` VARCHAR(120) DEFAULT NULL,
  `gender` ENUM('male','female','other') DEFAULT NULL,
  `birthdate` DATE DEFAULT NULL,
  `photo_url` VARCHAR(255) DEFAULT NULL,
  `password_hash` VARCHAR(255) DEFAULT NULL,
  `role` ENUM('artisan','employeur','admin') NOT NULL DEFAULT 'artisan',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_users_email` (`email`),
  KEY `idx_users_profession` (`profession`),
  KEY `idx_users_location` (`location`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLE: offers (appels d'offres)
DROP TABLE IF EXISTS `offers`;
CREATE TABLE `offers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL, -- auteur (employeur)
  `title` VARCHAR(180) NOT NULL,
  `description` TEXT NOT NULL,
  `location` VARCHAR(120) DEFAULT NULL,
  `category` VARCHAR(80) DEFAULT NULL, -- ex: Plomberie, Électricité
  `budget_min` INT UNSIGNED DEFAULT NULL,
  `budget_max` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_offers_user` (`user_id`),
  KEY `idx_offers_category` (`category`),
  KEY `idx_offers_location` (`location`),
  CONSTRAINT `fk_offers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLE: artisan_specialties (badges/spécialités)
DROP TABLE IF EXISTS `artisan_specialties`;
CREATE TABLE `artisan_specialties` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_specialties_user` (`user_id`),
  KEY `idx_specialties_name` (`name`),
  CONSTRAINT `fk_specialties_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Données de démonstration (facultatives)
INSERT INTO `users` (`firstname`, `lastname`, `email`, `phone`, `profession`, `location`, `gender`, `birthdate`, `photo_url`, `password_hash`, `role`)
VALUES
('Jean', 'Dupont', 'jean.dupont@example.com', '+33 1 23 45 67 89', 'Plombier', 'Paris', 'male', '1985-05-15', 'https://via.placeholder.com/150', '$2y$10$eB0WmJgqkQn2b1u7xqk5Nuvb3Hk6X0k0zKp7Y0m3Q7nS9Q8m0pKxW', 'artisan'),
('Sophie', 'Martin', 'sophie.martin@example.com', '+33 6 11 22 33 44', 'Employeur', 'Lyon', 'female', '1990-09-21', 'https://via.placeholder.com/150', '$2y$10$eB0WmJgqkQn2b1u7xqk5Nuvb3Hk6X0k0zKp7Y0m3Q7nS9Q8m0pKxW', 'employeur');

-- NB: le hash ci-dessus est un exemple de bcrypt (pour le mot de passe 'password').

INSERT INTO `artisan_specialties` (`user_id`, `name`) VALUES
(1, 'Chauffage'),
(1, 'Sanitaire'),
(1, 'Dépannage');

INSERT INTO `offers` (`user_id`, `title`, `description`, `location`, `category`, `budget_min`, `budget_max`) VALUES
(2, 'Rénovation salle de bain complète', 'Rénovation d\'une salle de bain de 8m²: carrelage, sanitaire et plomberie. Délai 2 semaines.', 'Paris', 'Plomberie', 1500, 2500),
(2, 'Installation prises électriques', 'Installation de 15 prises dans un appartement neuf de 70m². Conformité NFC 15-100 requise.', 'Lyon', 'Électricité', 500, 800);

-- Conseils de configuration:
-- 1) Importez ce fichier via phpMyAdmin, Adminer, ou mysql CLI.
-- 2) Créez un utilisateur MySQL dédié avec droits sur cette base.
-- 3) Dans le code PHP, utilisez password_hash/password_verify pour l\'auth réelle.


-- Table: products
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(180) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `category` VARCHAR(80) NOT NULL,
  `image_url` VARCHAR(255) DEFAULT NULL,
  `stock_quantity` INT UNSIGNED DEFAULT 0,
  `status` ENUM('active','inactive') DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_products_user` (`user_id`),
  KEY `idx_products_category` (`category`),
  CONSTRAINT `fk_products_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Données de démonstration pour les produits
INSERT INTO `products` (`user_id`, `name`, `description`, `price`, `category`, `image_url`, `stock_quantity`) VALUES
(1, 'Ciment 32.5R', 'Ciment haute résistance pour tous types de travaux de maçonnerie. Conditionné en sac de 50kg.', 25000.00, 'Matériaux', 'https://images.unsplash.com/photo-1563453392212-326f5e854473?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80', 100),
(1, 'Peinture Blanche Mate', 'Peinture acrylique de haute qualité, couvrance exceptionnelle pour murs intérieurs. Seau de 10L.', 18500.00, 'Peinture', 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80', 50),
(2, 'Tuyaux PVC 100mm', 'Tuyaux PVC pour évacuation d eau, diamètre 100mm, longueur 2m. Résistant et durable.', 8000.00, 'Plomberie', 'https://images.unsplash.com/photo-1572981779307-38f8b0456222?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80', 75);