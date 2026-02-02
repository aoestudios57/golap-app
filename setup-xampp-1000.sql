-- XAMPP MySQL Setup für GoLap
-- Führe diese Befehle in phpMyAdmin oder MySQL Terminal aus

-- 1. Datenbank erstellen (falls nicht vorhanden)
CREATE DATABASE IF NOT EXISTS GoLap CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 2. Datenbank verwenden
USE GoLap;

-- 3. Users Tabelle
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    avatar_url VARCHAR(500),
    is_premium BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 4. User Preferences Tabelle
CREATE TABLE IF NOT EXISTS user_preferences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    notifications BOOLEAN DEFAULT TRUE,
    sound_effects BOOLEAN DEFAULT TRUE,
    animations BOOLEAN DEFAULT TRUE,
    dark_mode BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5. Categories Tabelle
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    beruf VARCHAR(50) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Questions Tabelle
CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    frage TEXT NOT NULL,
    antwort_a VARCHAR(500) NOT NULL,
    antwort_b VARCHAR(500) NOT NULL,
    antwort_c VARCHAR(500) NOT NULL,
    antwort_d VARCHAR(500) NOT NULL,
    richtige_antwort ENUM('A', 'B', 'C', 'D') NOT NULL,
    schwierigkeit ENUM('einfach', 'mittel', 'schwer') DEFAULT 'mittel',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- 7. User Statistics Tabelle
CREATE TABLE IF NOT EXISTS user_statistics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    beruf VARCHAR(50) NOT NULL,
    total_questions INT DEFAULT 0,
    correct_answers INT DEFAULT 0,
    wrong_answers INT DEFAULT 0,
    best_score INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_beruf (user_id, beruf)
);

-- 8. Quiz Sessions Tabelle
CREATE TABLE IF NOT EXISTS quiz_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    beruf VARCHAR(50) NOT NULL,
    session_type ENUM('lernen', 'pruefung') NOT NULL,
    total_questions INT NOT NULL,
    correct_answers INT NOT NULL,
    wrong_answers INT NOT NULL,
    score_percentage DECIMAL(5,2) NOT NULL,
    time_spent_seconds INT DEFAULT 0,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 9. Question Answers Tabelle
CREATE TABLE IF NOT EXISTS question_answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    question_id INT NOT NULL,
    selected_answer ENUM('A', 'B', 'C', 'D') NOT NULL,
    is_correct BOOLEAN NOT NULL,
    time_spent_seconds INT DEFAULT 0,
    answered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_question (user_id, question_id)
);

-- 10. Categories einfügen
INSERT IGNORE INTO categories (name, beruf, description) VALUES
-- Betriebstechnik
('Arbeitsplatzgestaltung', 'betriebstechnik', 'Ergonomie und Sicherheit am Arbeitsplatz'),
('Arbeitssicherheit', 'betriebstechnik', 'Schutzmaßnahmen und Vorschriften'),
('Technische Dokumentation', 'betriebstechnik', 'Handbücher und technische Unterlagen'),
('Datenschutz', 'betriebstechnik', 'DSGVO und Datenschutzgesetze'),
('IT-Security', 'betriebstechnik', 'Sicherheit von IT-Systemen'),
('Hardware', 'betriebstechnik', 'Computer und Peripheriegeräte'),
('Betriebssysteme', 'betriebstechnik', 'Windows, Linux, macOS'),
('Netzwerke', 'betriebstechnik', 'Netzwerktechnik und -dienste'),
('Server', 'betriebstechnik', 'Server-Systeme und -Verwaltung'),
('Projektmanagement', 'betriebstechnik', 'IT-Projekte und Qualitätssicherung'),

-- Applikationsentwicklung
('Grundlagen Programmierung', 'applikationsentwicklung', 'Programmiergrundlagen und Konzepte'),
('Programmiersprachen', 'applikationsentwicklung', 'Verschiedene Programmiersprachen'),
('Datenbanken', 'applikationsentwicklung', 'Datenmodelle und SQL'),
('Webentwicklung', 'applikationsentwicklung', 'Frontend und Backend Entwicklung'),
('APIs', 'applikationsentwicklung', 'Schnittstellen und Web Services'),
('Version Control', 'applikationsentwicklung', 'Git und Versionsverwaltung'),
('Testing', 'applikationsentwicklung', 'Unit- und Integrationstests'),
('Algorithmen', 'applikationsentwicklung', 'Datenstrukturen und Algorithmen'),
('Mobile Entwicklung', 'applikationsentwicklung', 'iOS und Android Apps'),
('Agile Methoden', 'applikationsentwicklung', 'Scrum, Kanban und Co.');
