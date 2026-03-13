CREATE DATABASE IF NOT EXISTS supportcircle;
USE supportcircle;

-- =========================
-- ADMIN TABLE
-- =========================
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (name, email, password) VALUES
('Admin', 'admin@supportcircle.com', 'admin123');

-- =========================
-- USERS TABLE
-- =========================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role ENUM('user','beneficiary') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (full_name, email, password, phone, role) VALUES
('Shwetha', 'shwetha@gmail.com', '123456', '9876543210', 'beneficiary'),
('Rahul', 'rahul@gmail.com', '123456', '9876543211', 'user'),
('Priya', 'priya@gmail.com', '123456', '9876543212', 'user'),
('Arjun', 'arjun@gmail.com', '123456', '9876543213', 'beneficiary');

-- =========================
-- CAMPAIGNS / HELP REQUESTS TABLE
-- =========================
CREATE TABLE help_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    category ENUM('Health','Education','Emergency','Other') DEFAULT 'Other',
    description TEXT NOT NULL,
    required_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    amount_raised DECIMAL(10,2) NOT NULL DEFAULT 0,
    proof_file VARCHAR(255) DEFAULT NULL,
    image_file VARCHAR(255) DEFAULT NULL,
    qr_code VARCHAR(255) DEFAULT NULL,
    status ENUM('pending','verified','rejected','completed','closed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO help_requests (user_id, title, category, description, required_amount, amount_raised, status) VALUES
(1, 'Heart Surgery Support for Mother', 'Health', 'Need urgent support for heart surgery treatment and hospital expenses.', 50000, 18500, 'verified'),
(4, 'College Fee for Final Semester', 'Education', 'Need help paying final semester engineering college fee.', 30000, 9200, 'verified'),
(1, 'Emergency Medicine for Child', 'Health', 'Need emergency funds for medicines and tests.', 15000, 5000, 'pending'),
(4, 'School Books & Uniform Support', 'Education', 'Need support for books, uniform, and school essentials.', 10000, 10000, 'completed'),
(1, 'Accident Recovery Fund', 'Emergency', 'Need short-term help for recovery and treatment after accident.', 25000, 3000, 'rejected');

-- =========================
-- DONATIONS TABLE
-- =========================
CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campaign_id INT NOT NULL,
    donor_name VARCHAR(150) NOT NULL,
    donor_email VARCHAR(150),
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'UPI',
    payment_status ENUM('success','pending','failed') DEFAULT 'success',
    donated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (campaign_id) REFERENCES help_requests(id) ON DELETE CASCADE
);

INSERT INTO donations (campaign_id, donor_name, donor_email, amount, payment_method, payment_status) VALUES
(1, 'Rahul', 'rahul@gmail.com', 1000, 'UPI', 'success'),
(1, 'Priya', 'priya@gmail.com', 500, 'UPI', 'success'),
(1, 'Anjali', 'anjali@gmail.com', 2000, 'UPI', 'success'),
(2, 'Rahul', 'rahul@gmail.com', 1200, 'UPI', 'success'),
(2, 'Vikram', 'vikram@gmail.com', 1000, 'UPI', 'success'),
(3, 'Sneha', 'sneha@gmail.com', 500, 'UPI', 'pending');

-- Optional: Sync amount_raised from donations (simulated demo values are already inserted above)
