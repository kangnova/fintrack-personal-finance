-- ============================================================
-- FinTrack Personal Finance Tracker & Budget Planner
-- Database Schema — Fase 1 (PHP-MySQL Monolith)
-- Sesuai PRD_FinTrack_System.pdf — Bab 5
-- ============================================================

CREATE DATABASE IF NOT EXISTS fintrack_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE fintrack_db;

-- ------------------------------------------------------------
-- 1. Tabel Dompet / Sumber Dana
-- ------------------------------------------------------------
CREATE TABLE wallets (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    balance     DECIMAL(15, 2) DEFAULT 0.00,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. Tabel Kategori Transaksi
-- ------------------------------------------------------------
CREATE TABLE categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    type        ENUM('income', 'expense') NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Tabel Riwayat Transaksi Finansial
-- ------------------------------------------------------------
CREATE TABLE transactions (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    wallet_id         INT NOT NULL,
    category_id       INT NOT NULL,
    type              ENUM('income', 'expense') NOT NULL,
    amount            DECIMAL(15, 2) NOT NULL,
    transaction_date  DATE NOT NULL,
    notes             TEXT NULL,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (wallet_id)   REFERENCES wallets(id)    ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. Tabel Alokasi Anggaran / Target Bulanan
-- ------------------------------------------------------------
CREATE TABLE budgets (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    category_id          INT NOT NULL,
    allocated_percentage DECIMAL(5, 2) NOT NULL,
    allocated_amount     DECIMAL(15, 2) NOT NULL,
    period_month         INT NOT NULL,
    period_year          INT NOT NULL,
    created_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
