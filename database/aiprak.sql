CREATE DATABASE IF NOT EXISTS aiprak;
USE aiprak;

-- 1. Membuat Tabel Roles
CREATE TABLE IF NOT EXISTS roles (
    id_role INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL
);

-- 2. Membuat Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    id_role INT NOT NULL,
    password VARCHAR(255) NOT NULL,
    FOREIGN KEY (id_role) REFERENCES roles(id_role) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- 3. Membuat Tabel Production Histories
CREATE TABLE IF NOT EXISTS production_histories (
    id_history INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    calc_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    input_req INT NOT NULL,
    input_inv INT NOT NULL,
    output_res INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Data master role default
INSERT INTO roles (role_name) VALUES ('Pemilik'), ('Manajer Produksi')
ON DUPLICATE KEY UPDATE role_name = VALUES(role_name);

-- Data user default
INSERT INTO users (name, email, id_role, password) VALUES 
('Zaskia Rania Zaini', 'pemilik.freshstock@gmail.com', 1, '12345'),
('Syifa Aulia', 'production.freshstock@gmail.com', 2, '12345')
ON DUPLICATE KEY UPDATE name = VALUES(name), id_role = VALUES(id_role), password = VALUES(password);

CREATE INDEX idx_history_user_date ON production_histories(id_user, calc_date);
