-- NGO Admin Panel — Database Schema
-- Import this via Hostinger's phpMyAdmin (or `mysql -u user -p dbname < schema.sql`)

CREATE TABLE IF NOT EXISTS admins (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    email         VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS initiatives (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(190) NOT NULL,
    description TEXT,
    link        VARCHAR(255),
    photo       VARCHAR(255),
    status      ENUM('active','inactive') DEFAULT 'active',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS gallery (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    image         VARCHAR(255) NOT NULL,
    caption       VARCHAR(255),
    category      VARCHAR(100),
    display_order INT DEFAULT 0,
    status        ENUM('visible','hidden') DEFAULT 'visible',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS team_members (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(190) NOT NULL,
    role       VARCHAR(100),
    type       ENUM('trustee','intern','staff','volunteer') DEFAULT 'trustee',
    quote      TEXT,
    photo      VARCHAR(255),
    status     ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS events (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(190) NOT NULL,
    description TEXT,
    event_date  DATE,
    location    VARCHAR(190),
    banner      VARCHAR(255),
    status      ENUM('upcoming','past','cancelled') DEFAULT 'upcoming',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS news (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(190) NOT NULL,
    body         LONGTEXT,
    cover_image  VARCHAR(255),
    publish_date DATE,
    status       ENUM('draft','published') DEFAULT 'draft',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS partners (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(190) NOT NULL,
    website    VARCHAR(255),
    logo       VARCHAR(255),
    type       ENUM('Corporate','NGO','Government') DEFAULT 'Corporate',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contact_info (
    id       INT PRIMARY KEY DEFAULT 1,
    phone    VARCHAR(50),
    email    VARCHAR(190),
    address  VARCHAR(255),
    facebook VARCHAR(255),
    instagram VARCHAR(255),
    twitter  VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO contact_info (id, phone, email, address) VALUES (1, '', '', '');
