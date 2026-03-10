CREATE DATABASE IF NOT EXISTS honeypot CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE honeypot;

-- ============================================
-- Posts table (for Bulletin Board - XSS target)
-- ============================================
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    body TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO posts (name, body, created_at) VALUES
('Admin', 'Welcome to the CyberGyudon bulletin board! Please follow our posting guidelines.', '2024-01-15 09:00:00'),
('Tanaka', 'The new server migration is scheduled for next Friday. Please back up your data.', '2024-01-16 10:30:00'),
('Suzuki', 'Does anyone have the credentials for the staging environment? I need access for testing.', '2024-01-17 14:20:00'),
('Admin', 'Reminder: Please update your passwords by the end of this month.', '2024-01-18 08:45:00'),
('Yamada', 'The quarterly report template has been uploaded to the shared drive.', '2024-01-19 11:00:00');

-- ============================================
-- Products table (for Search - SQL Injection target)
-- ============================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    category VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO products (name, description, price, stock, category) VALUES
('CyberGyudon Standard', 'Our flagship gyudon bowl with premium wagyu beef', 980, 150, 'Food'),
('CyberGyudon Deluxe', 'Deluxe gyudon with extra toppings and miso soup', 1280, 80, 'Food'),
('CyberGyudon Mega', 'Extra large portion for the hungry hacker', 1580, 45, 'Food'),
('Security Toolkit Pro', 'Professional penetration testing toolkit subscription', 49800, 999, 'Software'),
('Network Analyzer v3', 'Advanced packet capture and analysis software', 32000, 500, 'Software'),
('Firewall Appliance FW-100', 'Hardware firewall for small business networks', 128000, 25, 'Hardware'),
('IDS Sensor Module', 'Intrusion detection sensor for network monitoring', 85000, 30, 'Hardware'),
('Wireless AP SecureWave', 'Enterprise-grade secure wireless access point', 45000, 60, 'Hardware'),
('VPN Gateway VG-500', 'High-performance VPN gateway appliance', 198000, 15, 'Hardware'),
('Log Manager Enterprise', 'Centralized log management and SIEM solution', 75000, 200, 'Software'),
('Encryption Suite Standard', 'File and disk encryption software package', 12800, 350, 'Software'),
('Backup Server BS-2000', 'Automated backup server with deduplication', 256000, 10, 'Hardware'),
('Training Course: Web Security', 'Online course covering OWASP Top 10 vulnerabilities', 29800, 999, 'Training'),
('Training Course: Network Defense', 'Hands-on network security fundamentals', 34800, 999, 'Training'),
('CyberGyudon Bento Box', 'Take-out bento with gyudon and side dishes', 1100, 200, 'Food');

-- ============================================
-- Users table (dummy credentials for discovery)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(200),
    role VARCHAR(20) DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, password, email, role) VALUES
('admin', 'admin123', 'admin@cybergyudon.local', 'admin'),
('tanaka', 'password', 'tanaka@cybergyudon.local', 'user'),
('suzuki', 'suzuki2024', 'suzuki@cybergyudon.local', 'user'),
('yamada', 'qwerty', 'yamada@cybergyudon.local', 'user'),
('root', 'toor', 'root@cybergyudon.local', 'admin');

-- ============================================
-- Secret table (hidden data for SQLi discovery)
-- ============================================
CREATE TABLE IF NOT EXISTS secret_flags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flag_name VARCHAR(100) NOT NULL,
    flag_value VARCHAR(255) NOT NULL,
    hint TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO secret_flags (flag_name, flag_value, hint) VALUES
('FLAG_SQL_INJECTION', 'CTF{sql_1nj3ct10n_m4st3r_2024}', 'You found the secret flags table via SQL Injection!'),
('FLAG_DATABASE_DUMP', 'CTF{d4t4b4s3_dump_succ3ss}', 'Full database enumeration achieved'),
('INTERNAL_API_KEY', 'sk-cybergyudon-4p1-k3y-s3cr3t-2024', 'Internal API key - should never be exposed');

GRANT ALL PRIVILEGES ON honeypot.* TO 'honeypot'@'%';
FLUSH PRIVILEGES;
