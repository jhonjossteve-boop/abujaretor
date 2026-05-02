-- =====================================================
-- ABUJA PROPERTY AGENCY - DATABASE SCHEMA
-- Import this file via phpMyAdmin in cPanel
-- =====================================================

-- Create database (optional - usually created in cPanel)
-- CREATE DATABASE IF NOT EXISTS abuja_property CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE abuja_property;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+01:00";

-- =====================================================
-- Table: admins
-- =====================================================
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin user (username: admin, password: admin123)
-- IMPORTANT: Change password after first login!
INSERT INTO `admins` (`username`, `password`, `full_name`, `email`) VALUES
('admin', '$2y$10$YQ8XzZ0kF7eQs4vH2.rB6.8Q5wU9oL1pN3mK6jR4tS7vW0xY1zA8e', 'Site Administrator', 'admin@abujaproperty.ng');

-- =====================================================
-- Table: listings
-- =====================================================
DROP TABLE IF EXISTS `listings`;
CREATE TABLE `listings` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `property_type` ENUM('land','house','apartment','commercial') NOT NULL,
  `listing_type` ENUM('sale','rent') NOT NULL DEFAULT 'sale',
  `area` VARCHAR(100) NOT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `price` DECIMAL(15,2) NOT NULL,
  `bedrooms` INT(3) DEFAULT 0,
  `bathrooms` INT(3) DEFAULT 0,
  `size_sqm` VARCHAR(50) DEFAULT NULL,
  `title_document` VARCHAR(100) DEFAULT NULL,
  `description` TEXT NOT NULL,
  `features` TEXT DEFAULT NULL,
  `featured_image` VARCHAR(255) DEFAULT NULL,
  `agent_name` VARCHAR(100) DEFAULT 'Abuja Property Agency',
  `agent_phone` VARCHAR(30) DEFAULT NULL,
  `agent_whatsapp` VARCHAR(30) DEFAULT NULL,
  `is_featured` TINYINT(1) DEFAULT 0,
  `status` ENUM('available','sold','pending') DEFAULT 'available',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_property_type` (`property_type`),
  KEY `idx_area` (`area`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: listing_images
-- =====================================================
DROP TABLE IF EXISTS `listing_images`;
CREATE TABLE `listing_images` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `listing_id` INT(11) NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `display_order` INT(3) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `listing_id` (`listing_id`),
  CONSTRAINT `fk_listing_images` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: inquiries (Contact / Inspection requests)
-- =====================================================
DROP TABLE IF EXISTS `inquiries`;
CREATE TABLE `inquiries` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `listing_id` INT(11) DEFAULT NULL,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `message` TEXT NOT NULL,
  `inquiry_type` ENUM('general','inspection','agent_contact') DEFAULT 'general',
  `status` ENUM('new','contacted','closed') DEFAULT 'new',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `listing_id` (`listing_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: property_requests
-- =====================================================
DROP TABLE IF EXISTS `property_requests`;
CREATE TABLE `property_requests` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `request_type` ENUM('land','house','apartment','commercial') NOT NULL,
  `budget_min` DECIMAL(15,2) DEFAULT NULL,
  `budget_max` DECIMAL(15,2) DEFAULT NULL,
  `preferred_location` VARCHAR(255) NOT NULL,
  `bedrooms` INT(3) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `status` ENUM('new','processing','fulfilled','closed') DEFAULT 'new',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: errand_requests
-- =====================================================
DROP TABLE IF EXISTS `errand_requests`;
CREATE TABLE `errand_requests` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `service_type` ENUM('inspection','document_verification','property_search','meeting_agent','information_gathering','other') NOT NULL,
  `location` VARCHAR(255) NOT NULL,
  `preferred_date` DATE DEFAULT NULL,
  `details` TEXT NOT NULL,
  `status` ENUM('new','assigned','completed','closed') DEFAULT 'new',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- SAMPLE LISTINGS - ABUJA PROPERTIES
-- =====================================================
INSERT INTO `listings` (`title`, `slug`, `property_type`, `listing_type`, `area`, `address`, `price`, `bedrooms`, `bathrooms`, `size_sqm`, `title_document`, `description`, `features`, `featured_image`, `agent_name`, `agent_phone`, `agent_whatsapp`, `is_featured`, `status`) VALUES
('Luxury 5-Bedroom Duplex in Maitama', 'luxury-5-bedroom-duplex-maitama', 'house', 'sale', 'Maitama', 'Mississippi Street, Maitama District, Abuja', 250000000.00, 5, 6, '650', 'C of O', 'A magnificent 5-bedroom fully detached duplex situated in the prestigious Maitama District. This property features modern architecture, spacious rooms, an elegant living area, fitted kitchen, swimming pool, and a 2-bedroom BQ. Perfect for executives and diplomats.', 'Swimming Pool, BQ, Fitted Kitchen, CCTV, Borehole, Solar Inverter, Standby Generator', 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734219052_abea7d02.jpg', 'Mr. Ibrahim Suleiman', '+2348012345678', '+2348012345678', 1, 'available'),

('Modern 4-Bedroom Terrace in Asokoro', 'modern-4-bedroom-terrace-asokoro', 'house', 'sale', 'Asokoro', 'T.Y. Danjuma Street, Asokoro, Abuja', 180000000.00, 4, 5, '450', 'C of O', 'Beautifully designed 4-bedroom terrace duplex in the heart of Asokoro. Features include all-room ensuite, fully fitted kitchen, family lounge, ample parking space, and 24-hour security in a serene neighborhood.', 'All Rooms Ensuite, Fitted Kitchen, Family Lounge, 24/7 Security, Borehole, Solar Power', 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734246977_bfa1938e.png', 'Mrs. Aisha Bello', '+2348023456789', '+2348023456789', 1, 'available'),

('4-Bedroom Semi-Detached Duplex in Jahi', 'semi-detached-duplex-jahi', 'house', 'sale', 'Jahi', 'Jahi District, behind Gilmor, Abuja', 95000000.00, 4, 5, '350', 'C of O', 'Newly built 4-bedroom semi-detached duplex with BQ in a serene estate. Comes with modern finishing, POP ceiling, fitted kitchen, and ample parking space.', 'BQ, Fitted Kitchen, POP Ceiling, Ample Parking, Estate Security', 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734218443_daeb5fa2.jpg', 'Mr. Chinedu Okafor', '+2348034567890', '+2348034567890', 1, 'available'),

('Elegant 5-Bedroom Detached House in Gwarinpa', 'elegant-detached-house-gwarinpa', 'house', 'sale', 'Gwarinpa', '7th Avenue, Gwarinpa Estate, Abuja', 120000000.00, 5, 6, '500', 'C of O', 'Spacious 5-bedroom detached duplex in the popular Gwarinpa Estate. Features include large compound, BQ, generator house, and modern interior finishing.', 'BQ, Large Compound, Generator House, Modern Interior, Estate Security', 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734221023_6c32a17c.jpg', 'Mr. Ibrahim Suleiman', '+2348012345678', '+2348012345678', 0, 'available'),

('Luxury 3-Bedroom Apartment in Wuse 2', 'luxury-3-bedroom-apartment-wuse2', 'apartment', 'sale', 'Wuse 2', 'Aminu Kano Crescent, Wuse 2, Abuja', 75000000.00, 3, 4, '180', 'C of O', 'Stunning 3-bedroom luxury apartment in a serviced building with elevator, gym, and 24/7 security. All rooms ensuite with fitted kitchen and balcony with city views.', 'Elevator, Gym, Swimming Pool, 24/7 Security, Fitted Kitchen, Balcony, Parking', 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734263386_447e0aa6.jpg', 'Mrs. Aisha Bello', '+2348023456789', '+2348023456789', 1, 'available'),

('Spacious 2-Bedroom Apartment in Jabi', 'spacious-2-bedroom-apartment-jabi', 'apartment', 'sale', 'Jabi', 'Jabi Lake area, Abuja', 45000000.00, 2, 3, '120', 'C of O', 'Modern 2-bedroom apartment near Jabi Lake. Features include open plan living, fitted kitchen, swimming pool access, and dedicated parking.', 'Swimming Pool, Fitted Kitchen, Open Plan, Parking, Security', 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734274207_9145981f.jpg', 'Mr. Chinedu Okafor', '+2348034567890', '+2348034567890', 0, 'available'),

('Executive 4-Bedroom Penthouse in Central Area', 'executive-4-bedroom-penthouse-central', 'apartment', 'sale', 'Central Area', 'Central Business District, Abuja', 220000000.00, 4, 5, '280', 'C of O', 'Top floor luxury penthouse with panoramic views of Abuja city. Features rooftop terrace, private elevator access, smart home features, and concierge services.', 'Rooftop Terrace, Private Elevator, Smart Home, Concierge, Pool, Gym', 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734275372_3c5378aa.png', 'Mr. Ibrahim Suleiman', '+2348012345678', '+2348012345678', 1, 'available'),

('1000sqm Land in Katampe Extension', '1000sqm-land-katampe-extension', 'land', 'sale', 'Katampe', 'Katampe Extension, Abuja', 65000000.00, 0, 0, '1000', 'C of O', 'Prime 1000 square meter plot of land in fast-developing Katampe Extension. Suitable for residential development. Already fenced with gate.', 'Fenced, Gated, Tarred Road, Dry Land, Survey Plan Available', 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734292195_3e60a770.jpg', 'Mrs. Aisha Bello', '+2348023456789', '+2348023456789', 1, 'available'),

('600sqm Plot in Lokogoma', '600sqm-plot-lokogoma', 'land', 'sale', 'Lokogoma', 'Lokogoma District, Abuja', 28000000.00, 0, 0, '600', 'R of O', 'Affordable 600sqm plot in Lokogoma, perfect for building your dream home. Good road network and developing neighborhood.', 'Good Road Network, Developing Area, Survey Plan, Dry Land', 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734295545_6119855e.jpg', 'Mr. Chinedu Okafor', '+2348034567890', '+2348034567890', 0, 'available'),

('Commercial Office Space in CBD', 'commercial-office-space-cbd', 'commercial', 'sale', 'Central Area', 'Adetokunbo Ademola Crescent, CBD, Abuja', 350000000.00, 0, 4, '450', 'C of O', 'Prime commercial office space in the Central Business District. 3 floors with elevator, parking for 20 cars, conference rooms, and modern facilities. Perfect for corporate headquarters.', 'Elevator, Parking, Conference Rooms, Fiber Internet Ready, Backup Generator, CCTV', 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734324104_e56d25bf.png', 'Mr. Ibrahim Suleiman', '+2348012345678', '+2348012345678', 1, 'available'),

('Retail Plaza in Wuse Zone 5', 'retail-plaza-wuse-zone5', 'commercial', 'sale', 'Wuse', 'Wuse Zone 5, Abuja', 180000000.00, 0, 6, '600', 'C of O', 'Two-story retail plaza with 8 shops on ground floor and 4 office suites upstairs. Excellent rental yield. Located on a busy commercial street.', 'Multiple Shops, Office Suites, Parking, Generator, Security, High Traffic Area', 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734314593_1fb66ac2.jpg', 'Mrs. Aisha Bello', '+2348023456789', '+2348023456789', 0, 'available'),

('3-Bedroom Apartment in Kubwa', '3-bedroom-apartment-kubwa', 'apartment', 'sale', 'Kubwa', 'Kubwa, Phase 4, Abuja', 32000000.00, 3, 3, '140', 'R of O', 'Affordable 3-bedroom apartment in Kubwa. Great for family living with all rooms ensuite, fitted kitchen, and dedicated parking.', 'All Rooms Ensuite, Fitted Kitchen, Parking, Estate Security, Borehole', 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734246977_bfa1938e.png', 'Mr. Chinedu Okafor', '+2348034567890', '+2348034567890', 0, 'available');

-- =====================================================
-- Sample listing images
-- =====================================================
INSERT INTO `listing_images` (`listing_id`, `image_path`, `display_order`) VALUES
(1, 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734219052_abea7d02.jpg', 1),
(1, 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734246977_bfa1938e.png', 2),
(1, 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734221023_6c32a17c.jpg', 3),
(2, 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734246977_bfa1938e.png', 1),
(2, 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734218443_daeb5fa2.jpg', 2),
(5, 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734263386_447e0aa6.jpg', 1),
(5, 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734274207_9145981f.jpg', 2),
(8, 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734292195_3e60a770.jpg', 1),
(8, 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734295545_6119855e.jpg', 2),
(10, 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734324104_e56d25bf.png', 1),
(10, 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734314593_1fb66ac2.jpg', 2);

-- =====================================================
-- END OF SCHEMA
-- =====================================================
