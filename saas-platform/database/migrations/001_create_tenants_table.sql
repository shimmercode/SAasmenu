-- ================================================
-- MIGRATION: Create Tenants Table
-- Description: Multi-tenant foundation
-- ================================================

CREATE TABLE IF NOT EXISTS tenants (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    subdomain VARCHAR(63) NOT NULL UNIQUE,
    custom_domain VARCHAR(255) NULL,
    status ENUM('active', 'suspended', 'pending', 'expired') DEFAULT 'pending',
    settings JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_subdomain (subdomain),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default platform tenant
INSERT INTO tenants (subdomain, status, settings) VALUES 
('platform', 'active', '{"name": "Platform Admin", "is_platform": true}');
