-- Services table schema
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    icon VARCHAR(50), -- Emoji or class name
    price VARCHAR(100),
    features TEXT, -- Comma separated or JSON
    order_index INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Initial data
INSERT INTO services (title, description, icon, price, features) VALUES
('Portraiture', 'High-fidelity studio and environmental portraits tailored for executives, artists, and families.', '📸', 'From ₵150', 'Editorial Styling, Retouching, 48h Turnaround'),
('Cinematography', 'Wedding films and commercial productions shot on cinema-grade cameras with masterful grading.', '🎬', 'From ₵1,200', '6K/8K Resolution, Drone Coverage, Sound Design'),
('Corporate', 'Elevate your brand with professional headshots, event coverage, and promotional documentaries.', '🏢', 'From ₵500', 'Brand Strategy, Multi-Cam Setup, Live Streaming'),
('Event Coverage', 'Comprehensive photography and videography for festivals, concerts, and cultural ceremonies.', '📸', 'From ₵800', 'Multiple Angles, Live Highlights, Digital Delivery');

-- Admin users table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- Default admin user (password: admin123)
INSERT INTO admin_users (username, password) VALUES
('admin', '$2y$10$8K1p/a0dL1LXMIgoEDFrwOfMQkFDt1wUrj5a2gEqhZnQ8cg.7peIS');

-- Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_id INT NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    message TEXT,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    payment_reference VARCHAR(100) NULL,
    amount_paid DECIMAL(10, 2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);
