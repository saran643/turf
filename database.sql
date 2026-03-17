CREATE DATABASE IF NOT EXISTS turf_booking;
USE turf_booking;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS turfs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    location VARCHAR(255) NOT NULL,
    price_per_hour DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    turf_id INT NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (turf_id) REFERENCES turfs(id) ON DELETE CASCADE
);

-- Sample Data (Password is 'password123' hashed using bcrypt)
INSERT INTO users (name, email, password_hash, role) VALUES 
('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

INSERT INTO turfs (name, location, price_per_hour, image_url, description) VALUES
('Green Valley Turf', 'Downtown Area, City Center', 1500.00, 'https://images.unsplash.com/photo-1518605368461-1ee02ee1debd?auto=format&fit=crop&q=80', 'Premium astroturf suitable for 5a-side and 7a-side football matches. Includes floodlights and changing rooms.'),
('City Sports Arena', 'West Side, Sports Complex', 2000.00, 'https://images.unsplash.com/photo-1459865264687-595d652de67e?auto=format&fit=crop&q=80', 'Professional grade turf with stadium seating and VIP dugout. Perfect for tournaments.'),
('Elite Kickoff Pitch', 'North Avenue', 1200.00, 'https://images.unsplash.com/photo-1551958219-acbc608c6377?auto=format&fit=crop&q=80', 'An affordable yet well-maintained turf for everyday games with friends. Open 24/7.');
