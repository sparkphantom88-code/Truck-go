-- TruckGo Database Migrations
-- Run these commands to add missing columns and fix schema issues

-- 1. Add status column to users table (if not exists)
ALTER TABLE users ADD COLUMN status ENUM('active', 'restricted', 'inactive') DEFAULT 'active' AFTER role;

-- 2. Add status column to shipments table (if not exists)
ALTER TABLE shipments ADD COLUMN status VARCHAR(50) DEFAULT 'pending' AFTER weight_lbs;

-- 3. Create indexes for better query performance
CREATE UNIQUE INDEX IF NOT EXISTS idx_username ON users(username);
CREATE INDEX IF NOT EXISTS idx_client_shipments ON shipments(client_id);
CREATE INDEX IF NOT EXISTS idx_shipment_status ON shipments(status);
CREATE INDEX IF NOT EXISTS idx_driver_user ON drivers(user_id);
CREATE INDEX IF NOT EXISTS idx_client_user ON clients(user_id);

-- 4. Verify table structures
DESCRIBE users;
DESCRIBE drivers;
DESCRIBE clients;
DESCRIBE coordinators;
DESCRIBE shipments;
DESCRIBE tasks;
