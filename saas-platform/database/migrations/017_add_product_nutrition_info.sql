-- Adds optional nutrition_info JSON column to products (backward-compatible & MySQL 5.7/8.0 + MariaDB safe)
SET @col_exists := (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'products'
      AND COLUMN_NAME = 'nutrition_info'
);

SET @alter_sql := IF(
    @col_exists = 0,
    'ALTER TABLE products ADD COLUMN nutrition_info JSON NULL DEFAULT NULL AFTER allergens',
    'SELECT 1'
);

PREPARE stmt_add_nutrition FROM @alter_sql;
EXECUTE stmt_add_nutrition;
DEALLOCATE PREPARE stmt_add_nutrition;
