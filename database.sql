-- =============================================================================
-- Waterlift Energy — MySQL Schema
-- Generated: 2026-05-14
-- =============================================================================
-- HOW TO USE:
--   OPTION A — Fresh database:   Run the entire file (Section 1 + Section 2).
--   OPTION B — Existing database: Run Section 1 ONLY (pending migrations).
-- =============================================================================

-- =============================================================================
-- SECTION 1: PENDING MIGRATIONS (Run these if tables are missing)
-- =============================================================================

-- 1a. Add compare_at_price column to products (if not already present)
ALTER TABLE `products`
    ADD COLUMN IF NOT EXISTS `compare_at_price` DECIMAL(10,2) NULL AFTER `price`;

-- 1b. Create product_reviews table
CREATE TABLE IF NOT EXISTS `product_reviews` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id`     BIGINT UNSIGNED NOT NULL,
    `user_id`        BIGINT UNSIGNED NULL,
    `reviewer_name`  VARCHAR(255)    NOT NULL,
    `reviewer_email` VARCHAR(255)    NOT NULL,
    `rating`         TINYINT UNSIGNED NOT NULL COMMENT '1 to 5',
    `title`          VARCHAR(255)    NULL,
    `body`           TEXT            NOT NULL,
    `is_approved`    TINYINT(1)      NOT NULL DEFAULT 0,
    `created_at`     TIMESTAMP       NULL,
    `updated_at`     TIMESTAMP       NULL,
    PRIMARY KEY (`id`),
    INDEX `product_reviews_product_id_is_approved_index` (`product_id`, `is_approved`),
    CONSTRAINT `product_reviews_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
    CONSTRAINT `product_reviews_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1c. Create faqs table  ← THIS IS THE ONE CAUSING THE CURRENT ERROR
CREATE TABLE IF NOT EXISTS `faqs` (
    `id`         BIGINT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `question`   VARCHAR(500)       NOT NULL,
    `answer`     TEXT               NOT NULL,
    `sort_order` SMALLINT UNSIGNED  NOT NULL DEFAULT 0,
    `is_active`  TINYINT(1)         NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP          NULL,
    `updated_at` TIMESTAMP          NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1d. Register all three migrations in the migrations table
--     (so Laravel does not try to re-run them via artisan migrate)
INSERT IGNORE INTO `migrations` (`migration`, `batch`)
SELECT migration, (SELECT COALESCE(MAX(batch), 0) + 1 FROM `migrations`) AS batch
FROM (
    SELECT '2026_05_12_070725_add_compare_at_price_to_products_table' AS migration
    UNION ALL
    SELECT '2026_05_13_114232_create_product_reviews_table'
    UNION ALL
    SELECT '2026_05_14_000001_create_faqs_table'
) AS pending
WHERE migration NOT IN (SELECT migration FROM `migrations`);


-- =============================================================================
-- SECTION 2: FULL SCHEMA (Fresh database — run everything below from scratch)
-- =============================================================================

-- Drop order respects foreign key constraints
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `faqs`;
DROP TABLE IF EXISTS `product_reviews`;
DROP TABLE IF EXISTS `product_specifications`;
DROP TABLE IF EXISTS `product_images`;
DROP TABLE IF EXISTS `cart_items`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `carts`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `newsletter_subscribers`;
DROP TABLE IF EXISTS `contact_submissions`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------------------------------
-- migrations (Laravel migration tracking)
-- -----------------------------------------------------------------------------
CREATE TABLE `migrations` (
    `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch`     INT          NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- users
-- -----------------------------------------------------------------------------
CREATE TABLE `users` (
    `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`              VARCHAR(255)    NOT NULL,
    `email`             VARCHAR(255)    NOT NULL,
    `email_verified_at` TIMESTAMP       NULL,
    `password`          VARCHAR(255)    NOT NULL,
    `phone`             VARCHAR(20)     NULL,
    `is_admin`          TINYINT(1)      NOT NULL DEFAULT 0,
    `shipping_address`  JSON            NULL,
    `remember_token`    VARCHAR(100)    NULL,
    `created_at`        TIMESTAMP       NULL,
    `updated_at`        TIMESTAMP       NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- password_reset_tokens
-- -----------------------------------------------------------------------------
CREATE TABLE `password_reset_tokens` (
    `email`      VARCHAR(255) NOT NULL,
    `token`      VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP    NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- sessions
-- -----------------------------------------------------------------------------
CREATE TABLE `sessions` (
    `id`            VARCHAR(255) NOT NULL,
    `user_id`       BIGINT UNSIGNED NULL,
    `ip_address`    VARCHAR(45)  NULL,
    `user_agent`    TEXT         NULL,
    `payload`       LONGTEXT     NOT NULL,
    `last_activity` INT          NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `sessions_user_id_index` (`user_id`),
    INDEX `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- cache
-- -----------------------------------------------------------------------------
CREATE TABLE `cache` (
    `key`        VARCHAR(255) NOT NULL,
    `value`      MEDIUMTEXT   NOT NULL,
    `expiration` INT          NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
    `key`        VARCHAR(255) NOT NULL,
    `owner`      VARCHAR(255) NOT NULL,
    `expiration` INT          NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- jobs / queues
-- -----------------------------------------------------------------------------
CREATE TABLE `jobs` (
    `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue`        VARCHAR(255)    NOT NULL,
    `payload`      LONGTEXT        NOT NULL,
    `attempts`     TINYINT UNSIGNED NOT NULL,
    `reserved_at`  INT UNSIGNED    NULL,
    `available_at` INT UNSIGNED    NOT NULL,
    `created_at`   INT UNSIGNED    NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
    `id`             VARCHAR(255) NOT NULL,
    `name`           VARCHAR(255) NOT NULL,
    `total_jobs`     INT          NOT NULL,
    `pending_jobs`   INT          NOT NULL,
    `failed_jobs`    INT          NOT NULL,
    `failed_job_ids` LONGTEXT     NOT NULL,
    `options`        MEDIUMTEXT   NULL,
    `cancelled_at`   INT          NULL,
    `created_at`     INT          NOT NULL,
    `finished_at`    INT          NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid`       VARCHAR(255)    NOT NULL,
    `connection` TEXT            NOT NULL,
    `queue`      TEXT            NOT NULL,
    `payload`    LONGTEXT        NOT NULL,
    `exception`  LONGTEXT        NOT NULL,
    `failed_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- categories
-- -----------------------------------------------------------------------------
CREATE TABLE `categories` (
    `id`          BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(255)      NOT NULL,
    `slug`        VARCHAR(255)      NOT NULL,
    `description` TEXT              NULL,
    `image_path`  VARCHAR(255)      NULL,
    `sort_order`  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`  TIMESTAMP         NULL,
    `updated_at`  TIMESTAMP         NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- products
-- -----------------------------------------------------------------------------
CREATE TABLE `products` (
    `id`                BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
    `category_id`       BIGINT UNSIGNED   NOT NULL,
    `name`              VARCHAR(255)      NOT NULL,
    `slug`              VARCHAR(255)      NOT NULL,
    `sku`               VARCHAR(255)      NOT NULL,
    `brand`             VARCHAR(255)      NULL,
    `short_description` TEXT              NULL,
    `description`       LONGTEXT          NULL,
    `price`             DECIMAL(10,2)     NOT NULL,
    `compare_at_price`  DECIMAL(10,2)     NULL,
    `stock_status`      ENUM('in_stock','out_of_stock','made_to_order') NOT NULL DEFAULT 'in_stock',
    `stock_quantity`    INT UNSIGNED      NULL,
    `primary_image_path` VARCHAR(255)     NULL,
    `is_featured`       TINYINT(1)        NOT NULL DEFAULT 0,
    `is_active`         TINYINT(1)        NOT NULL DEFAULT 1,
    `meta_title`        VARCHAR(255)      NULL,
    `meta_description`  VARCHAR(255)      NULL,
    `sort_order`        SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`        TIMESTAMP         NULL,
    `updated_at`        TIMESTAMP         NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `products_slug_unique` (`slug`),
    UNIQUE KEY `products_sku_unique` (`sku`),
    INDEX `products_slug_index` (`slug`),
    INDEX `products_category_id_index` (`category_id`),
    INDEX `products_is_active_index` (`is_active`),
    CONSTRAINT `products_category_id_foreign`
        FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- product_images
-- -----------------------------------------------------------------------------
CREATE TABLE `product_images` (
    `id`          BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
    `product_id`  BIGINT UNSIGNED   NOT NULL,
    `image_path`  VARCHAR(255)      NOT NULL,
    `alt_text`    VARCHAR(255)      NULL,
    `sort_order`  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`  TIMESTAMP         NULL,
    `updated_at`  TIMESTAMP         NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `product_images_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- product_specifications
-- -----------------------------------------------------------------------------
CREATE TABLE `product_specifications` (
    `id`          BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
    `product_id`  BIGINT UNSIGNED   NOT NULL,
    `spec_key`    VARCHAR(255)      NOT NULL,
    `spec_value`  VARCHAR(255)      NOT NULL,
    `sort_order`  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`  TIMESTAMP         NULL,
    `updated_at`  TIMESTAMP         NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `product_specifications_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- product_reviews
-- -----------------------------------------------------------------------------
CREATE TABLE `product_reviews` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id`     BIGINT UNSIGNED NOT NULL,
    `user_id`        BIGINT UNSIGNED NULL,
    `reviewer_name`  VARCHAR(255)    NOT NULL,
    `reviewer_email` VARCHAR(255)    NOT NULL,
    `rating`         TINYINT UNSIGNED NOT NULL COMMENT '1 to 5',
    `title`          VARCHAR(255)    NULL,
    `body`           TEXT            NOT NULL,
    `is_approved`    TINYINT(1)      NOT NULL DEFAULT 0,
    `created_at`     TIMESTAMP       NULL,
    `updated_at`     TIMESTAMP       NULL,
    PRIMARY KEY (`id`),
    INDEX `product_reviews_product_id_is_approved_index` (`product_id`, `is_approved`),
    CONSTRAINT `product_reviews_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
    CONSTRAINT `product_reviews_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- carts + cart_items
-- -----------------------------------------------------------------------------
CREATE TABLE `carts` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `session_id` VARCHAR(255)    NOT NULL,
    `user_id`    BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP       NULL,
    `updated_at` TIMESTAMP       NULL,
    PRIMARY KEY (`id`),
    INDEX `carts_session_id_index` (`session_id`),
    CONSTRAINT `carts_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cart_items` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `cart_id`    BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `quantity`   INT UNSIGNED    NOT NULL,
    `unit_price` DECIMAL(10,2)   NOT NULL,
    `created_at` TIMESTAMP       NULL,
    `updated_at` TIMESTAMP       NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `cart_items_cart_id_foreign`
        FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `cart_items_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- orders + order_items
-- -----------------------------------------------------------------------------
CREATE TABLE `orders` (
    `id`                         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reference`                  VARCHAR(255)    NOT NULL,
    `user_id`                    BIGINT UNSIGNED NULL,
    `customer_name`              VARCHAR(255)    NOT NULL,
    `customer_email`             VARCHAR(255)    NOT NULL,
    `customer_phone`             VARCHAR(20)     NOT NULL,
    `shipping_address`           JSON            NOT NULL,
    `subtotal`                   DECIMAL(10,2)   NOT NULL,
    `shipping_cost`              DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    `total`                      DECIMAL(10,2)   NOT NULL,
    `currency`                   VARCHAR(3)      NOT NULL DEFAULT 'KES',
    `status`                     ENUM('pending','paid','processing','shipped','delivered','cancelled','refunded') NOT NULL DEFAULT 'pending',
    `pesapal_order_tracking_id`  VARCHAR(255)    NULL,
    `pesapal_merchant_reference` VARCHAR(255)    NULL,
    `ga4_purchase_sent`          TINYINT(1)      NOT NULL DEFAULT 0,
    `internal_notes`             TEXT            NULL,
    `created_at`                 TIMESTAMP       NULL,
    `updated_at`                 TIMESTAMP       NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `orders_reference_unique` (`reference`),
    INDEX `orders_reference_index` (`reference`),
    INDEX `orders_pesapal_order_tracking_id_index` (`pesapal_order_tracking_id`),
    CONSTRAINT `orders_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `order_items` (
    `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id`     BIGINT UNSIGNED NOT NULL,
    `product_id`   BIGINT UNSIGNED NULL,
    `product_name` VARCHAR(255)    NOT NULL,
    `product_sku`  VARCHAR(255)    NOT NULL,
    `unit_price`   DECIMAL(10,2)   NOT NULL,
    `quantity`     INT UNSIGNED    NOT NULL,
    `subtotal`     DECIMAL(10,2)   NOT NULL,
    `created_at`   TIMESTAMP       NULL,
    `updated_at`   TIMESTAMP       NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `order_items_order_id_foreign`
        FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
    CONSTRAINT `order_items_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- contact_submissions + newsletter_subscribers
-- -----------------------------------------------------------------------------
CREATE TABLE `contact_submissions` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(255)    NOT NULL,
    `email`      VARCHAR(255)    NOT NULL,
    `phone`      VARCHAR(20)     NULL,
    `subject`    VARCHAR(255)    NULL,
    `message`    TEXT            NOT NULL,
    `is_read`    TINYINT(1)      NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP       NULL,
    `updated_at` TIMESTAMP       NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `newsletter_subscribers` (
    `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email`            VARCHAR(255)    NOT NULL,
    `subscribed_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `unsubscribed_at`  TIMESTAMP       NULL,
    `created_at`       TIMESTAMP       NULL,
    `updated_at`       TIMESTAMP       NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `newsletter_subscribers_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- faqs
-- -----------------------------------------------------------------------------
CREATE TABLE `faqs` (
    `id`         BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
    `question`   VARCHAR(500)      NOT NULL,
    `answer`     TEXT              NOT NULL,
    `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `is_active`  TINYINT(1)        NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP         NULL,
    `updated_at` TIMESTAMP         NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- END OF FILE
-- =============================================================================
