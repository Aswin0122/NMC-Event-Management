-- NMC Event Management Database
-- Run this file to set up the database

CREATE DATABASE IF NOT EXISTS nmc_event_management;
USE nmc_event_management;

-- Admin Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students Table (college_name is optional - removed from registration)
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    college_name VARCHAR(150),
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events Table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(200) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    event_location VARCHAR(200) NOT NULL,
    event_description TEXT NOT NULL,
    event_image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Event Registrations Table
CREATE TABLE IF NOT EXISTS event_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    student_id INT NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (event_id, student_id)
);

-- Insert Default Admin (Username: admin, Password: admin123)
-- Password is hashed using PHP's password_hash()
INSERT INTO `admins` (`id`, `username`, `password`, `email`, `created_at`) VALUES (NULL, 'admin', 'admin123', 'admin@event.com', '2026-03-14 08:28:18')
-- Insert Sample Events (6 events)
INSERT INTO events (event_name, event_date, event_time, event_location, event_description, event_image) VALUES
('Tech Fest 2026', '2026-04-15', '09:00:00', 'Main Auditorium', 'Annual technology festival featuring coding competitions, robotics showcase, and tech talks by industry experts.', 'tech-fest.jpg'),
('Cultural Night', '2026-04-20', '18:00:00', 'Open Air Theater', 'A vibrant cultural night showcasing dance performances, music, drama, and fashion show.', 'cultural-night.jpg'),
('Sports Day', '2026-04-25', '08:00:00', 'Sports Complex', 'Annual sports day with various athletic events including running, jumping, and team sports.', 'sports-day.jpg'),
('Workshop on AI & ML', '2026-05-01', '10:00:00', 'Computer Science Lab', 'Hands-on workshop on Artificial Intelligence and Machine Learning. Learn to build your first ML model!', 'ai-workshop.jpg'),
('Guest Lecture: Career Guidance', '2026-05-05', '14:00:00', 'Conference Hall', 'Expert guidance on career opportunities and interview preparation from top IT company!', 'guest-lecture.jpg'),
('Hackathon 2026', '2026-05-10', '09:00:00', 'Innovation Lab', '24-hour hackathon for students. Build innovative solutions and win exciting prizes!', 'hackathon.jpg');
