
USE smartcomplaints;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100),
 email VARCHAR(100) UNIQUE,
 password VARCHAR(255),
 address TEXT,
 phone VARCHAR(15),
 role ENUM('user','admin') DEFAULT 'user'
);

CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_email VARCHAR(100) NOT NULL,
    complaint TEXT NOT NULL,
    product_rating INT CHECK (product_rating BETWEEN 1 AND 5),
    service_rating INT CHECK (service_rating BETWEEN 1 AND 5),
    phone VARCHAR(15),
    file VARCHAR(255),
    sentiment VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO users (name, email, password, role)
VALUES ('Admin', 'admin@gmail.com', 'admin123', 'admin');
INSERT INTO complaints 
(user_email, complaint, product_rating, service_rating, phone, sentiment)
VALUES
('test@gmail.com', 'Product is very good', 5, 5, '9876543210', 'Positive'),
('user2@gmail.com', 'Service is very bad', 2, 1, '9123456780', 'Negative');
