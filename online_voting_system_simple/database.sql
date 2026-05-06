-- Create Database
CREATE DATABASE IF NOT EXISTS online_voting_system;
USE online_voting_system;

-- Table for candidates
DROP TABLE IF EXISTS candidates;
CREATE TABLE IF NOT EXISTS candidates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- Table for voters
DROP TABLE IF EXISTS voters;
CREATE TABLE IF NOT EXISTS voters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    surname VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    age INT NOT NULL,
    dob DATE NOT NULL,
    state VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,
    phone_no VARCHAR(20) NOT NULL,
    voter_id_no VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    voted INT DEFAULT 0,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    document_path VARCHAR(255) DEFAULT NULL,
    last_login DATETIME DEFAULT NULL,
    login_count INT DEFAULT 0
);

-- Table for admin users
DROP TABLE IF EXISTS admins;
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    last_login DATETIME DEFAULT NULL,
    login_count INT DEFAULT 0
);

-- Table for votes
DROP TABLE IF EXISTS votes;
CREATE TABLE IF NOT EXISTS votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voter_id INT NOT NULL,
    candidate_id INT NOT NULL,
    voted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (voter_id) REFERENCES voters(id),
    FOREIGN KEY (candidate_id) REFERENCES candidates(id)
);

-- Table for pre-recorded eligible voters
DROP TABLE IF EXISTS eligible_voters;
CREATE TABLE IF NOT EXISTS eligible_voters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    surname VARCHAR(100) NOT NULL,
    phone_no VARCHAR(20) NOT NULL,
    dob DATE NOT NULL,
    voter_id_no VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE
);

-- Insert sample eligible voters for verification (matching the test voter in database.sql)
INSERT INTO eligible_voters (name, surname, phone_no, dob, voter_id_no, email) VALUES
('Sparah', 'Agrawal', '909-871-1837', '2004-04-17', '2303244', 'agrawalsparsh1704@gmail.com'),
('Sparsh1', 'Agrawal1', '626-712-9763', '2004-04-17', '2303245', 'agrawalsparsh69@gmail.com');

-- Table for voting date and results visibility
DROP TABLE IF EXISTS voting_dates;
CREATE TABLE IF NOT EXISTS voting_dates (
    id INT PRIMARY KEY,
    voting_date DATE NOT NULL,
    results_enabled TINYINT(1) DEFAULT 0
);

-- Default configuration for voting
INSERT IGNORE INTO voting_dates (id, voting_date, results_enabled) VALUES (1, '2026-04-10', 0);

-- Insert a sample admin (password: admin123)
INSERT INTO admins (username, password, email) VALUES
('admin', '$2y$10$ixGcqEsO0iaaWIql4W.Ss.UMl92n37/N4UwsYL5yY3XVdxML7MNRe', 'sparshagrawal50495@gmail.com');

-- Insert a sample voter for testing (password: password123)

-- Insert some candidates
INSERT INTO candidates (name) VALUES
('Candidate A'),
('Candidate B'),
('Candidate C'),
('Candidate D');
