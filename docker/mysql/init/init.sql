-- MySQL initialization script for SafePocket
-- This script runs when the MySQL container is first created

-- Create database if it doesn't exist (though it should be created by environment variables)
CREATE DATABASE IF NOT EXISTS safepocket_production CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Set optimal configurations for Laravel
SET GLOBAL sql_mode = 'STRICT_TRANS_TABLES,NO_ZERO_DATE,NO_ZERO_IN_DATE,ERROR_FOR_DIVISION_BY_ZERO';
SET GLOBAL innodb_buffer_pool_size = 512 * 1024 * 1024; -- 512MB
SET GLOBAL max_connections = 200;

-- Create additional user if needed (optional)
-- CREATE USER IF NOT EXISTS 'backup_user'@'%' IDENTIFIED BY 'secure_backup_password';
-- GRANT SELECT, LOCK TABLES, SHOW VIEW, EVENT, TRIGGER ON safepocket_production.* TO 'backup_user'@'%';

-- Flush privileges
FLUSH PRIVILEGES; 