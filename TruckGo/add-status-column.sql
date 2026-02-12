-- Add status column to users table if it doesn't exist
ALTER TABLE users ADD COLUMN IF NOT EXISTS status ENUM('active', 'restricted', 'inactive') DEFAULT 'active' AFTER role;

-- Update existing users to have 'active' status (if they don't have one)
UPDATE users SET status = 'active' WHERE status IS NULL;
