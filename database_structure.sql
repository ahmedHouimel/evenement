-- Structure de la table users pour le système Cinema
-- Assurez-vous que cette table existe dans votre base de données 'projet'

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `number` varchar(20) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('participant','moderator','admin') DEFAULT 'participant',
  `picture` varchar(255) DEFAULT NULL,
  `face_descriptor` longtext DEFAULT NULL,
  `banni` tinyint(1) DEFAULT 0,
  `raison_ban` text DEFAULT NULL,
  `date_ban` timestamp NULL DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_number` (`number`),
  KEY `idx_role` (`role`),
  KEY `idx_banni` (`banni`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ajouter la colonne role si elle n'existe pas
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `role` enum('participant','moderator','admin') DEFAULT 'participant' AFTER `password`;

-- Ajouter la colonne created_at si elle n'existe pas
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `created_at` timestamp DEFAULT CURRENT_TIMESTAMP AFTER `face_descriptor`;

-- Ajouter la colonne picture si elle n'existe pas
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `picture` varchar(255) DEFAULT NULL AFTER `face_descriptor`;

-- Ajouter les colonnes de bannissement si elles n'existent pas
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `banni` tinyint(1) DEFAULT 0 AFTER `face_descriptor`;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `raison_ban` text DEFAULT NULL AFTER `banni`;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `date_ban` timestamp NULL DEFAULT NULL AFTER `raison_ban`;

-- Insérer quelques utilisateurs de test si la table est vide
INSERT INTO `users` (`nom`, `prenom`, `email`, `number`, `password`, `role`, `picture`) 
SELECT * FROM (
    SELECT 'Admin', 'System', 'admin@cinema.com', 'ADMIN001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL
) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM `users` WHERE `email` = 'admin@cinema.com'
) LIMIT 1;

INSERT INTO `users` (`nom`, `prenom`, `email`, `number`, `password`, `role`, `picture`) 
SELECT * FROM (
    SELECT 'Moderateur', 'Test', 'mod@cinema.com', 'MOD001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'moderator', NULL
) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM `users` WHERE `email` = 'mod@cinema.com'
) LIMIT 1;

INSERT INTO `users` (`nom`, `prenom`, `email`, `number`, `password`, `role`, `picture`) 
SELECT * FROM (
    SELECT 'Participant', 'Test', 'user@cinema.com', 'USER001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'participant', NULL
) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM `users` WHERE `email` = 'user@cinema.com'
) LIMIT 1;
