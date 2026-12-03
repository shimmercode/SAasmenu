CREATE TABLE IF NOT EXISTS themes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    version VARCHAR(20) DEFAULT '1.0.0',
    preview_image VARCHAR(255) NULL,
    is_active BOOLEAN DEFAULT TRUE,
    is_premium BOOLEAN DEFAULT FALSE,
    settings_schema JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_slug (slug),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default themes
INSERT INTO themes (slug, name, description, version, is_active, is_premium) VALUES
('theme-01', 'Asian Card', 'هویت آسیایی مدرن', '1.0.0', TRUE, FALSE),
('theme-02', 'Bakery Poster', 'طراحی پوستر شیرینی‌فروشی', '1.0.0', TRUE, FALSE),
('theme-03', 'Green Zigzag', 'طراحی زیگزاگی سبز', '1.0.0', TRUE, FALSE),
('theme-04', 'Harbani Coffee', 'کافه مدرن نعنایی', '1.0.0', TRUE, TRUE),
('theme-05', 'Dark Food', 'تم تاریک حرفه‌ای', '1.0.0', TRUE, TRUE),
('theme-06', 'Neumorphic', 'طراحی نرم و مدرن', '1.0.0', TRUE, TRUE),
('theme-07', 'Color Bands', 'نوارهای رنگی تمام‌عرض', '1.0.0', TRUE, TRUE),
('theme-08', 'Resto Green', 'رستوران سبز حرفه‌ای', '1.0.0', TRUE, TRUE),
('theme-09', 'Dark Editorial', 'تایم‌لاین تاریک', '1.0.0', TRUE, TRUE),
('theme-10', 'Korean Menu', 'منوی کره‌ای منظم', '1.0.0', TRUE, TRUE),
('theme-11', 'Lumière', 'اروپایی لوکس', '1.0.0', TRUE, TRUE),
('theme-12', 'YumGo', 'گرید قرمز و سفید', '1.0.0', TRUE, TRUE),
('theme-13', 'Coffee Split', 'دو پنل قهوه و دسر', '1.0.0', TRUE, TRUE);
