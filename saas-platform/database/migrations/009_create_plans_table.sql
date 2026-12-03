CREATE TABLE IF NOT EXISTS plans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    price_monthly DECIMAL(10,2) NOT NULL,
    price_yearly DECIMAL(10,2) NOT NULL,
    features JSON NOT NULL,
    limits JSON NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    is_popular BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_slug (slug),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default plans
INSERT INTO plans (name, slug, description, price_monthly, price_yearly, features, limits, is_active, is_popular, sort_order) VALUES
('رایگان', 'free', 'برای شروع و تست', 0, 0, '["3 دسته‌بندی","15 محصول","1 قالب پایه","پشتیبانی ایمیل"]', '{"categories":3,"products":15,"themes":1,"storage_mb":100}', TRUE, FALSE, 1),
('حرفه‌ای', 'pro', 'برای کسب‌وکارهای در حال رشد', 299000, 2990000, '["دسته‌بندی نامحدود","100 محصول","5 قالب","دامنه اختصاصی","پشتیبانی اولویت‌دار","QR Code سفارشی"]', '{"categories":-1,"products":100,"themes":5,"storage_mb":1000}', TRUE, TRUE, 2),
('سازمانی', 'enterprise', 'برای زنجیره‌ها و برند‌های بزرگ', 799000, 7990000, '["همه امکانات حرفه‌ای","محصول نامحدود","تمام قالب‌ها","API دسترسی","مدیر چندرستوران","پشتیبانی 24/7","SLA اختصاصی"]', '{"categories":-1,"products":-1,"themes":-1,"storage_mb":-1}', TRUE, FALSE, 3);
