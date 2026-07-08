-- ============================================================
-- GARAGE INSPECTION SYSTEM - DATABASE SCHEMA
-- Run this once in phpMyAdmin or MySQL command line
-- ============================================================

CREATE DATABASE IF NOT EXISTS garageds_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE garageds_db;

-- ------------------------------------------------------------
-- SHOP SETTINGS (one row only)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS settings (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    shop_name_ar  VARCHAR(255) NOT NULL DEFAULT 'اسم الورشة',
    shop_name_en  VARCHAR(255) NOT NULL DEFAULT 'Workshop Name',
    shop_address  VARCHAR(500),
    shop_phone    VARCHAR(100),
    shop_email    VARCHAR(255),
    logo_path     VARCHAR(500),
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO settings (shop_name_ar, shop_name_en) VALUES ('اسم الورشة', 'Workshop Name');

-- ------------------------------------------------------------
-- REPORTS (master record, one per inspection)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS reports (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    report_number   VARCHAR(50) UNIQUE NOT NULL,
    plate_number    VARCHAR(50),
    chassis_number  VARCHAR(100),
    brand           VARCHAR(100),
    model           VARCHAR(100),
    year            YEAR,
    fuel_type       ENUM('Petrol','Diesel','Electric','Hybrid','Gas') DEFAULT 'Petrol',
    mileage         INT,
    package_type    VARCHAR(100),
    date_inspection DATE,
    time_in         TIME,
    time_out        TIME,
    license_seen    TINYINT(1) DEFAULT 0,
    customer_name   VARCHAR(255),
    customer_phone  VARCHAR(100),
    seller_name     VARCHAR(255),
    seller_phone    VARCHAR(100),
    status          ENUM('draft','complete') DEFAULT 'draft',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- PAGE 1 - TOP LEVEL INSPECTION CHECKLIST (16 items)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS checklist_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    report_id   INT NOT NULL,
    item_key    VARCHAR(100) NOT NULL,
    name_ar     VARCHAR(255),
    name_en     VARCHAR(255),
    result      ENUM('pass','fail','not_checked') DEFAULT 'not_checked',
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- PAGE 2 - DYNAMOMETER / ENGINE PERFORMANCE
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS dyno_results (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    report_id           INT NOT NULL UNIQUE,
    original_kw         DECIMAL(8,2),
    original_hp         DECIMAL(8,2),
    measured_kw         DECIMAL(8,2),
    measured_hp         DECIMAL(8,2),
    performance_percent DECIMAL(5,2),
    notes               TEXT,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- PAGE 2 - BRAKE SYSTEM (per wheel + handbrake + slip)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS brake_results (
    id                      INT AUTO_INCREMENT PRIMARY KEY,
    report_id               INT NOT NULL UNIQUE,
    front_left_force        DECIMAL(8,2),
    front_left_status       ENUM('good','warning','fail') DEFAULT 'good',
    front_right_force       DECIMAL(8,2),
    front_right_status      ENUM('good','warning','fail') DEFAULT 'good',
    rear_left_force         DECIMAL(8,2),
    rear_left_status        ENUM('good','warning','fail') DEFAULT 'good',
    rear_right_force        DECIMAL(8,2),
    rear_right_status       ENUM('good','warning','fail') DEFAULT 'good',
    front_deviation_pct     DECIMAL(5,2),
    front_deviation_status  ENUM('pass','fail') DEFAULT 'pass',
    rear_deviation_pct      DECIMAL(5,2),
    rear_deviation_status   ENUM('pass','fail') DEFAULT 'pass',
    handbrake_deviation_pct DECIMAL(5,2),
    handbrake_status        ENUM('good','warning','fail') DEFAULT 'good',
    slip_front_pct          DECIMAL(5,2),
    slip_front_status       ENUM('good','warning','fail') DEFAULT 'good',
    slip_rear_pct           DECIMAL(5,2),
    slip_rear_status        ENUM('good','warning','fail') DEFAULT 'good',
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- PAGE 2 - SUSPENSION SYSTEM (per wheel)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS suspension_results (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    report_id           INT NOT NULL UNIQUE,
    front_left_pct      DECIMAL(5,2),
    front_left_status   ENUM('good','warning','fail') DEFAULT 'good',
    front_right_pct     DECIMAL(5,2),
    front_right_status  ENUM('good','warning','fail') DEFAULT 'good',
    rear_left_pct       DECIMAL(5,2),
    rear_left_status    ENUM('good','warning','fail') DEFAULT 'good',
    rear_right_pct      DECIMAL(5,2),
    rear_right_status   ENUM('good','warning','fail') DEFAULT 'good',
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- PAGES 3-4 - GENERAL INSPECTION CHECKS
-- Covers: engine, underbody, electrical, airbag, interior,
--         accessories — all in one flexible table
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS inspection_checks (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    report_id   INT NOT NULL,
    section     VARCHAR(100) NOT NULL,  -- e.g. 'engine', 'electrical', 'interior'
    item_key    VARCHAR(150) NOT NULL,
    name_ar     VARCHAR(255),
    name_en     VARCHAR(255),
    result      ENUM('good','none','light','medium','bad','not_checked') DEFAULT 'none',
    notes       TEXT,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- PAGES 5-6 - BODY PANEL MAP
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS body_panels (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    report_id   INT NOT NULL,
    panel_key   VARCHAR(100) NOT NULL,  -- e.g. 'hood', 'front_left_door'
    name_ar     VARCHAR(255),
    name_en     VARCHAR(255),
    status      ENUM('original','painted','replaced','repaired','spot_paint','plastic') DEFAULT 'original',
    has_disassembly  TINYINT(1) DEFAULT 0,
    has_foil         TINYINT(1) DEFAULT 0,
    has_damage       TINYINT(1) DEFAULT 0,
    notes       TEXT,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- SECTION NOTES (free text per section per report)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS section_notes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    report_id   INT NOT NULL,
    section     VARCHAR(100) NOT NULL,
    note_text   TEXT,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DONE. All tables created.
-- ============================================================
