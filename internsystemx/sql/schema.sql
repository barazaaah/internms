CREATE DATABASE IF NOT EXISTS internsystemx;
USE internsystemx;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- MD5 hash (for simplicity in this starter)
    role ENUM('admin','hr','supervisor','intern') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    date DATE NOT NULL,
    check_in DATETIME NULL,
    check_out DATETIME NULL,
    duration TIME NULL,
    UNIQUE KEY uniq_user_date (user_id, date),
    CONSTRAINT fk_att_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tasks (
    task_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    task_description TEXT NOT NULL,
    task_date DATE NOT NULL,
    supervisor_comments TEXT NULL,
    CONSTRAINT fk_task_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- SAMPLE USERS (password = 'password')
INSERT INTO users (name, email, password, role) VALUES
('System Admin', 'admin@company.com', MD5('password'), 'admin'),
('HR Manager', 'hr@company.com', MD5('password'), 'hr'),
('Jane Supervisor', 'supervisor@company.com', MD5('password'), 'supervisor'),
('John Intern', 'intern@company.com', MD5('password'), 'intern');
