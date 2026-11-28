CREATE DATABASE IF NOT EXISTS expense_db;
USE expense_db;

DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS budget_settings;
DROP TABLE IF EXISTS savings_goals;

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    category VARCHAR(50) NOT NULL,
    tx_date DATE NOT NULL
);

CREATE TABLE budget_settings (
    id INT PRIMARY KEY,
    monthly_limit DECIMAL(10, 2) NOT NULL DEFAULT 50000.00
);

CREATE TABLE savings_goals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    goal_name VARCHAR(100) NOT NULL,
    target_amount DECIMAL(10, 2) NOT NULL,
    saved_amount DECIMAL(10, 2) NOT NULL DEFAULT 0.00
);

-- Default Budget & Sample Data
INSERT INTO budget_settings (id, monthly_limit) VALUES (1, 45000.00);

INSERT INTO transactions (title, amount, type, category, tx_date) VALUES
('Part-time Web Project', 35000.00, 'income', 'Salary', CURDATE() - INTERVAL 5 DAY),
('Monthly Allowance', 15000.00, 'income', 'Salary', CURDATE() - INTERVAL 4 DAY),
('Boarding Fee', 12000.00, 'expense', 'Bills', CURDATE() - INTERVAL 4 DAY),
('University Lunch & Tea', 1850.00, 'expense', 'Food', CURDATE() - INTERVAL 3 DAY),
('Dialog Fiber & Mobile Data', 2400.00, 'expense', 'Bills', CURDATE() - INTERVAL 2 DAY),
('Bus & Train Pass', 1500.00, 'expense', 'Transport', CURDATE() - INTERVAL 1 DAY),
('Udemy Course & Books', 3200.00, 'expense', 'Education', CURDATE());

INSERT INTO savings_goals (goal_name, target_amount, saved_amount) VALUES
('New Coding Laptop', 180000.00, 65000.00),
('Emergency Fund', 50000.00, 20000.00);