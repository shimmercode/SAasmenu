-- Idempotent upgrade migration: registers Persian themes 14-16 and updates international/fitness themes 05, 07, 11, 12, 13
INSERT INTO themes (slug, name, description, version, is_active, is_premium) VALUES
('theme-05', 'گریل و کافه شبانه', 'رستوران استیک، برگر زغالی و لانژ شبانه با تم ذغالی و مس', '3.0.0', TRUE, TRUE),
('theme-07', 'رنگین‌نوار جهانی', 'کافه و رستوران بین‌المللی با نواربندی فرهنگی و بوم عاجی گرم', '3.0.0', TRUE, TRUE),
('theme-11', 'Lumière', 'پوستر ادیتوریال فرنگی لاروش', '2.1.0', TRUE, TRUE),
('theme-12', 'مدرن بلو فیتنس', 'گریل‌خانه مدرن بلو و تغذیه ورزشی با نمایش شفاف ماکروها', '3.0.0', TRUE, TRUE),
('theme-13', 'Coffee Split', 'پوستر موج‌دار دوپنل کاکائو و کرم', '2.1.0', TRUE, TRUE),
('theme-14', 'خانه ایرانی', 'معماری ارسی، کاغذ گچی گرم و مطبخ سنتی ایران', '1.0.0', TRUE, TRUE),
('theme-15', 'ایوان فیروزه‌ای', 'عمارت شبانه لاجوردی با کاشی فیروزه و شربت‌خانه حوض', '1.0.0', TRUE, TRUE),
('theme-16', 'سفره‌خانه اصیل', 'سفره‌نامه چوب گردو و ترمه یزدی با مجمعه مسی و سماورخانه', '1.0.0', TRUE, TRUE)
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    description = VALUES(description),
    version = VALUES(version),
    is_active = VALUES(is_active);
