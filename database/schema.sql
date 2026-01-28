-- Flash Loan Blockchain Database Schema
-- Create database
CREATE DATABASE IF NOT EXISTS flashloan_db;
USE flashloan_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    wallet_address VARCHAR(42) UNIQUE,
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    full_name VARCHAR(255),
    phone VARCHAR(20),
    role ENUM('user', 'admin') DEFAULT 'user',
    balance DECIMAL(18, 8) DEFAULT 0.00000000,
    is_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Wallet connections table
CREATE TABLE wallet_connections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    wallet_type ENUM('metamask', 'paystack') NOT NULL,
    wallet_address VARCHAR(255),
    access_token TEXT,
    refresh_token TEXT,
    expires_at TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Flash loan requests table
CREATE TABLE flash_loan_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    amount DECIMAL(18, 8) NOT NULL,
    token_address VARCHAR(42),
    token_symbol VARCHAR(10),
    status ENUM('pending', 'approved', 'executed', 'failed', 'repaid') DEFAULT 'pending',
    transaction_hash VARCHAR(66),
    repayment_amount DECIMAL(18, 8),
    fee_amount DECIMAL(18, 8),
    executed_at TIMESTAMP NULL,
    repaid_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Transactions table
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    type ENUM('deposit', 'withdrawal', 'flash_loan', 'repayment', 'fee') NOT NULL,
    amount DECIMAL(18, 8) NOT NULL,
    token_address VARCHAR(42),
    transaction_hash VARCHAR(66),
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Admin logs table
CREATE TABLE admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    action VARCHAR(255) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Create admin user
INSERT INTO users (wallet_address, email, password, full_name, role, is_verified) 
VALUES (
    '0x0000000000000000000000000000000000000000',
    'admin@flashloan.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: admin123
    'Administrator',
    'admin',
    TRUE
);