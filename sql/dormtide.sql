CREATE DATABASE IF NOT EXISTS dormtide CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dormtide;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    room_number VARCHAR(20) NOT NULL,
    phone_number VARCHAR(20) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    account_status ENUM('Active','Inactive') DEFAULT 'Active'
);

CREATE TABLE admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    admin_name VARCHAR(100) NOT NULL,
    admin_email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('Warden','Technician') NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(50) NOT NULL,
    description VARCHAR(255) NULL,
    priority_level ENUM('Low','Medium','High') DEFAULT 'Medium'
);

CREATE TABLE complaints (
    complaint_id INT AUTO_INCREMENT PRIMARY KEY,
    tracking_number VARCHAR(20) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(50) NOT NULL,
    photo_path VARCHAR(255) NULL,
    status ENUM('Pending','In Progress','Resolved') DEFAULT 'Pending',
    urgency ENUM('Normal','Urgent') DEFAULT 'Normal',
    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    resolved_at DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);

CREATE TABLE assignments (
    assignment_id INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id INT NOT NULL,
    admin_id INT NOT NULL,
    technician_id INT NOT NULL,
    assigned_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    assignment_status ENUM('Assigned','Accepted','Completed') DEFAULT 'Assigned',
    FOREIGN KEY (complaint_id) REFERENCES complaints(complaint_id),
    FOREIGN KEY (admin_id) REFERENCES admins(admin_id),
    FOREIGN KEY (technician_id) REFERENCES admins(admin_id)
);

CREATE TABLE status_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id INT NOT NULL,
    admin_id INT NULL,
    old_status ENUM('Pending','In Progress','Resolved') NULL,
    new_status ENUM('Pending','In Progress','Resolved') NOT NULL,
    remarks TEXT NULL,
    changed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(complaint_id),
    FOREIGN KEY (admin_id) REFERENCES admins(admin_id)
);

CREATE TABLE feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id INT UNIQUE NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comments TEXT NULL,
    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(complaint_id)
);

INSERT INTO categories (category_name, description, priority_level) VALUES
('Plumbing', 'Water leakage, taps, pipes, toilets', 'High'),
('Electrical', 'Lights, sockets, wiring, power issues', 'High'),
('Furniture', 'Beds, chairs, tables, doors', 'Medium'),
('Networking', 'WiFi, internet, network ports', 'Medium');

-- Default admin (password: admin123)
INSERT INTO admins (admin_name, admin_email, password_hash, role) VALUES
('Warden Admin', 'warden@dormtide.test', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1H9l6t3jI3v0h5Q3KZ6kZ1qg5bQk9qK', 'Warden');
-- Default technician (password: tech123)
INSERT INTO admins (admin_name, admin_email, password_hash, role) VALUES
('Technician One', 'tech@dormtide.test', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1H9l6t3jI3v0h5Q3KZ6kZ1qg5bQk9qK', 'Technician');