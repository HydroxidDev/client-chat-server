-- ============================================================
--  RELAY — MySQL/MariaDB schema
--  Import via phpMyAdmin: Import → Choose this file
-- ============================================================

CREATE DATABASE IF NOT EXISTS relay CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE relay;

-- ------------------------------------------------------------
-- TABLE: utilisateurs
-- Stores all user accounts.
--   role     → 'user' (normal) or 'admin'
--   password → always hashed with password_hash(), never plain text
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS utilisateurs (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom        VARCHAR(100)  NOT NULL,
    prenom     VARCHAR(100)  NOT NULL,
    email      VARCHAR(255)  NOT NULL UNIQUE,
    password   VARCHAR(255)  NOT NULL,
    role       ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Demo data (optional — delete if you want to start empty)
-- Password for all demo accounts: Demo1234
-- ------------------------------------------------------------
INSERT INTO utilisateurs (nom, prenom, email, password, role) VALUES
    ('Admin',  'Super', 'admin@relay.local', '$2y$10$XsomhpF8v/w2.hNBm30K6.BtNUwr4PxT8ztoRAkJIlxZ6c6V8PUZi', 'admin'),
    ('Dupont', 'Alice', 'alice@relay.local', '$2y$10$XsomhpF8v/w2.hNBm30K6.BtNUwr4PxT8ztoRAkJIlxZ6c6V8PUZi', 'user'),
    ('Martin', 'Bob',   'bob@relay.local',   '$2y$10$XsomhpF8v/w2.hNBm30K6.BtNUwr4PxT8ztoRAkJIlxZ6c6V8PUZi', 'user');
