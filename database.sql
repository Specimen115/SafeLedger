CREATE DATABASE IF NOT EXISTS safeledger;
USE safeledger;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    account_number VARCHAR(20) UNIQUE NOT NULL,
    transaction_pin VARCHAR(4) DEFAULT '1234',
    account_balance DECIMAL(15,2) DEFAULT 10000.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sender_account VARCHAR(20),
    receiver_account VARCHAR(20),
    amount DECIMAL(15,2) NOT NULL,
    transaction_type ENUM('transfer', 'bill_payment', 'recharge') NOT NULL,
    description VARCHAR(255),
    status ENUM('success', 'failed', 'pending') DEFAULT 'success',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS bills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    biller_name VARCHAR(100),
    bill_type VARCHAR(50),
    amount DECIMAL(10,2),
    paid_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS recharges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    mobile_number VARCHAR(15),
    operator VARCHAR(50),
    plan_description VARCHAR(100),
    amount DECIMAL(10,2),
    recharged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert Sample Data
INSERT INTO users (full_name, email, password, phone, account_number, transaction_pin, account_balance) VALUES
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543210', 'SL10000001', '1234', 50000.00), -- password: password
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543211', 'SL10000002', '1234', 15000.00);

INSERT INTO transactions (sender_account, receiver_account, amount, transaction_type, description, status, created_at) VALUES
('SL10000001', 'SL10000002', 2000.00, 'transfer', 'Rent Share', 'success', DATE_SUB(NOW(), INTERVAL 5 DAY)),
('SL10000002', 'SL10000001', 500.00, 'transfer', 'Dinner split', 'success', DATE_SUB(NOW(), INTERVAL 4 DAY)),
('SL10000001', 'Biller', 1200.00, 'bill_payment', 'Electricity Bill', 'success', DATE_SUB(NOW(), INTERVAL 3 DAY)),
('SL10000001', 'Recharge', 599.00, 'recharge', 'Jio Annual Plan', 'success', DATE_SUB(NOW(), INTERVAL 2 DAY)),
('SL10000002', 'Biller', 800.00, 'bill_payment', 'Water Bill', 'success', DATE_SUB(NOW(), INTERVAL 1 DAY)),
('SL10000001', 'SL10000002', 1500.00, 'transfer', 'Gift', 'success', NOW());
