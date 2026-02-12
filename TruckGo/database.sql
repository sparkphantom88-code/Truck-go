-- TruckGo Database Schema
-- Run this SQL to set up your database

CREATE DATABASE IF NOT EXISTS truckgo;
USE truckgo;

-- Users table (core authentication)
CREATE TABLE IF NOT EXISTS users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100),
  role ENUM('driver', 'client', 'coordinator', 'admin') NOT NULL DEFAULT 'client',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Drivers table
CREATE TABLE IF NOT EXISTS drivers (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  full_name VARCHAR(100),
  phone VARCHAR(20),
  license_no VARCHAR(50) UNIQUE,
  vehicle_type VARCHAR(50),
  plate VARCHAR(20),
  status ENUM('available', 'busy', 'offline') DEFAULT 'offline',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Clients table
CREATE TABLE IF NOT EXISTS clients (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  company VARCHAR(100),
  contact_name VARCHAR(100),
  contact_phone VARCHAR(20),
  email VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Coordinators table
CREATE TABLE IF NOT EXISTS coordinators (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  full_name VARCHAR(100),
  phone VARCHAR(20),
  region VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Shipments table
CREATE TABLE IF NOT EXISTS shipments (
  id INT PRIMARY KEY AUTO_INCREMENT,
  external_id VARCHAR(50) UNIQUE,
  client_id INT,
  driver_id INT,
  coordinator_id INT,
  pickup VARCHAR(255) NOT NULL,
  delivery VARCHAR(255) NOT NULL,
  truck_type VARCHAR(50),
  weight_lbs INT,
  weight_kg INT,
  status ENUM('pending', 'assigned', 'in-transit', 'delivered', 'cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE SET NULL,
  FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE SET NULL,
  FOREIGN KEY (coordinator_id) REFERENCES coordinators(id) ON DELETE SET NULL
);

-- Tasks table (for coordinators)
CREATE TABLE IF NOT EXISTS tasks (
  id INT PRIMARY KEY AUTO_INCREMENT,
  coordinator_id INT NOT NULL,
  title VARCHAR(255),
  note TEXT,
  status ENUM('pending', 'in-progress', 'completed') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (coordinator_id) REFERENCES coordinators(id) ON DELETE CASCADE
);

-- Trucks table
CREATE TABLE IF NOT EXISTS trucks (
  id INT PRIMARY KEY AUTO_INCREMENT,
  driver_id INT,
  type VARCHAR(50),
  plate VARCHAR(20),
  distance_miles INT,
  eta_mins INT,
  status ENUM('available', 'busy') DEFAULT 'available',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE SET NULL
);

-- Create indexes for better query performance
CREATE INDEX idx_user_role ON users(role);
CREATE INDEX idx_driver_user ON drivers(user_id);
CREATE INDEX idx_client_user ON clients(user_id);
CREATE INDEX idx_coordinator_user ON coordinators(user_id);
CREATE INDEX idx_shipment_status ON shipments(status);
CREATE INDEX idx_shipment_client ON shipments(client_id);
CREATE INDEX idx_shipment_driver ON shipments(driver_id);
CREATE INDEX idx_task_coordinator ON tasks(coordinator_id);
