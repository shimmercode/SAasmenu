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

-- Insert default themes (16 themes: 13 core + 3 traditional Persian themes)
INSERT INTO themes (slug, name, description, version, is_active, is_premium) VALUES
('theme-01', 'Asian Card', 'هویت آسیایی مدرن', '2.0.0', TRUE, FALSE),
('theme-02', 'Bakery Poster', 'طراحی پوستر شیرینی‌فروشی', '2.0.0', TRUE, FALSE),
('theme-03', 'Green Zigzag', 'طراحی زیگزاگی سبز', '2.0.0', TRUE, FALSE),
('theme-04', 'Harbani Coffee', 'کافه مدرن گرم', '2.0.0', TRUE, TRUE),
('theme-05', 'گریل و کافه شبانه', 'رستوران استیک، برگر زغالی و لانژ شبانه با تم ذغالی و مس', '3.0.0', TRUE, TRUE),
('theme-06', 'Neumorphic', 'طراحی نرم و مدرن', '2.0.0', TRUE, TRUE),
('theme-07', 'رنگین‌نوار جهانی', 'کافه و رستوران بین‌المللی با نواربندی فرهنگی و بوم عاجی گرم', '3.0.0', TRUE, TRUE),
('theme-08', 'Resto Green', 'رستوران سبز حرفه‌ای', '2.0.0', TRUE, TRUE),
('theme-09', 'Dark Editorial', 'تایم‌لاین تاریک', '2.0.0', TRUE, TRUE),
('theme-10', 'Korean Menu', 'منوی کره‌ای منظم', '2.0.0', TRUE, TRUE),
('theme-11', 'Lumière', 'پوستر ادیتوریال فرنگی لاروش', '2.1.0', TRUE, TRUE),
('theme-12', 'مدرن بلو فیتنس', 'گریل‌خانه مدرن بلو و تغذیه ورزشی با نمایش شفاف ماکروها', '3.0.0', TRUE, TRUE),
('theme-13', 'Coffee Split', 'پوستر موج‌دار دوپنل کاکائو و کرم', '2.1.0', TRUE, TRUE),
('theme-14', 'خانه ایرانی', 'معماری ارسی، کاغذ گچی گرم و مطبخ سنتی ایران', '1.0.0', TRUE, TRUE),
('theme-15', 'ایوان فیروزه‌ای', 'عمارت شبانه لاجوردی با کاشی فیروزه و شربت‌خانه حوض', '1.0.0', TRUE, TRUE),
('theme-16', 'سفره‌خانه اصیل', 'سفره‌نامه چوب گردو و ترمه یزدی با مجمعه مسی و سماورخانه', '1.0.0', TRUE, TRUE);
