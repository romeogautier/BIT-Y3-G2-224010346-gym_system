CREATE DATABASE IF NOT EXISTS gym_booking;
USE gym_booking;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'member') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE trainers (
    trainer_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100),
    hourly_rate DECIMAL(10,2) NOT NULL
);

CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    trainer_id INT,
    member_id INT,
    session_date DATETIME NOT NULL,
    duration INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (trainer_id) REFERENCES trainers(trainer_id),
    FOREIGN KEY (member_id) REFERENCES members(member_id)
);

-- Insert Dummy Data (Passwords: admin123, member123)
INSERT INTO users (username, email, password_hash, role) VALUES 
('Admin', 'admin@gym.com', '$2y$10$eImiTXuWVxfM37uY4JANjQ==q9q9q9q9q9q9q9q9q9q9q9', 'admin'),
('John Doe', 'john@email.com', '$2y$10$eImiTXuWVxfM37uY4JANjQ==q9q9q9q9q9q9q9q9q9q9q9', 'member');

INSERT INTO trainers (full_name, specialization, hourly_rate) VALUES 
('Sarah Connor', 'Strength Training', 50.00),
('Mike Tyson', 'Boxing', 80.00);

INSERT INTO members (full_name, phone, email) VALUES 
('John Doe', '0788111222', 'john@email.com');