CREATE TABLE Users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
);

CREATE TABLE Admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_active (is_active)
);

CREATE TABLE Events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    host_id INT NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    description TEXT,
    location VARCHAR(300),
    is_public BOOLEAN DEFAULT TRUE,
    is_visible BOOLEAN DEFAULT TRUE,
    max_attendees INT DEFAULT NULL,
    available_tickets INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('draft', 'published', 'cancelled', 'completed') DEFAULT 'published',
    
    FOREIGN KEY (host_id) REFERENCES Users(id) ON DELETE CASCADE,
    
    INDEX idx_host (host_id),
    INDEX idx_date (event_date),
    INDEX idx_public_visible (is_public, is_visible),
    INDEX idx_status (status),
    
    CONSTRAINT chk_tickets CHECK (available_tickets >= 0 OR available_tickets IS NULL),
    CONSTRAINT chk_max_attendees CHECK (max_attendees > 0 OR max_attendees IS NULL)
);

CREATE TABLE Tags (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) UNIQUE NOT NULL
);

CREATE TABLE Event_Tags (
    event_id INT NOT NULL,
    tag_id INT NOT NULL,
    
    PRIMARY KEY (event_id, tag_id),
    
    FOREIGN KEY (event_id) REFERENCES Events(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES Tags(id) ON DELETE CASCADE
);