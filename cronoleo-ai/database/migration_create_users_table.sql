-- Migration: Create users table
-- Date: 2025-11-14
-- Description: Creates the users table for authentication

-- Users table
CREATE TABLE IF NOT EXISTS "user" (
    id SERIAL PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    auth_key VARCHAR(255),
    access_token VARCHAR(255),
    status INTEGER NOT NULL DEFAULT 10,
    created_at INTEGER NOT NULL,
    updated_at INTEGER NOT NULL
);

-- Indexes for better performance
CREATE INDEX idx_user_username ON "user"(username);
CREATE INDEX idx_user_email ON "user"(email);
CREATE INDEX idx_user_access_token ON "user"(access_token);
CREATE INDEX idx_user_status ON "user"(status);

-- Comments
COMMENT ON TABLE "user" IS 'Stores user authentication information';
COMMENT ON COLUMN "user".status IS '0=deleted, 9=inactive, 10=active';
COMMENT ON COLUMN "user".auth_key IS 'Key for "remember me" functionality';
COMMENT ON COLUMN "user".access_token IS 'Token for API authentication';

-- Insert demo user (password: demo123)
-- Password hash generated with: Yii::$app->security->generatePasswordHash('demo123')
INSERT INTO "user" (username, email, password_hash, status, created_at, updated_at, auth_key, access_token)
VALUES (
    'demo',
    'demo@cronoleo.com',
    '$2y$13$EjVGvXbKwXJvBxKxTG8xJ.bS8.YvV4eU5Q6XxHcL7Hn8c3Ux5LjMK',
    10,
    EXTRACT(EPOCH FROM NOW())::INTEGER,
    EXTRACT(EPOCH FROM NOW())::INTEGER,
    'demo_auth_key_' || md5(random()::text),
    'demo_token_' || md5(random()::text)
);

-- Note: For production, you should create users through the application
-- The demo user password is: demo123
