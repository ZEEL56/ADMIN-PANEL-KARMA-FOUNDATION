-- NGO Admin Panel — Database Schema (PostgreSQL for Render.com)
-- Import this via pgAdmin Query Tool

DROP TABLE IF EXISTS contact_info;
DROP TABLE IF EXISTS partners;
DROP TABLE IF EXISTS news;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS team_members;
DROP TABLE IF EXISTS gallery;
DROP TABLE IF EXISTS initiatives;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
    id            SERIAL PRIMARY KEY,
    email         VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE initiatives (
    id          SERIAL PRIMARY KEY,
    name        VARCHAR(190) NOT NULL,
    description TEXT,
    link        VARCHAR(255),
    photo       VARCHAR(255),
    status      VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active','inactive')),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE gallery (
    id            SERIAL PRIMARY KEY,
    image         VARCHAR(255) NOT NULL,
    caption       VARCHAR(255),
    category      VARCHAR(100),
    display_order INT DEFAULT 0,
    status        VARCHAR(20) DEFAULT 'visible' CHECK (status IN ('visible','hidden')),
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE team_members (
    id         SERIAL PRIMARY KEY,
    name       VARCHAR(190) NOT NULL,
    role       VARCHAR(100),
    type       VARCHAR(20) DEFAULT 'trustee' CHECK (type IN ('trustee','intern','staff','volunteer')),
    quote      TEXT,
    photo      VARCHAR(255),
    status     VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active','inactive')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE events (
    id          SERIAL PRIMARY KEY,
    title       VARCHAR(190) NOT NULL,
    description TEXT,
    event_date  DATE,
    location    VARCHAR(190),
    banner      VARCHAR(255),
    status      VARCHAR(20) DEFAULT 'upcoming' CHECK (status IN ('upcoming','past','cancelled')),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE news (
    id           SERIAL PRIMARY KEY,
    title        VARCHAR(190) NOT NULL,
    body         TEXT,
    cover_image  VARCHAR(255),
    publish_date DATE,
    status       VARCHAR(20) DEFAULT 'draft' CHECK (status IN ('draft','published')),
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE partners (
    id         SERIAL PRIMARY KEY,
    name       VARCHAR(190) NOT NULL,
    website    VARCHAR(255),
    logo       VARCHAR(255),
    type       VARCHAR(20) DEFAULT 'Corporate' CHECK (type IN ('Corporate','NGO','Government')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE contact_info (
    id       INT PRIMARY KEY DEFAULT 1,
    phone    VARCHAR(50),
    email    VARCHAR(190),
    address  VARCHAR(255),
    facebook VARCHAR(255),
    instagram VARCHAR(255),
    twitter  VARCHAR(255)
);

INSERT INTO contact_info (id, phone, email, address) 
VALUES (1, '', '', '');
