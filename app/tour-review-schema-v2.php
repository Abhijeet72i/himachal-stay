<?php
declare(strict_types=1);

function hs_ensure_tour_review_schema(PDO $pdo): void
{
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS tour_reviews (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            tour_slug VARCHAR(190) NOT NULL,
            tour_title VARCHAR(220) NOT NULL,
            customer_name VARCHAR(150) NOT NULL,
            email VARCHAR(190) NULL,
            overall_rating TINYINT UNSIGNED NOT NULL,
            transport_rating TINYINT UNSIGNED NOT NULL,
            food_rating TINYINT UNSIGNED NOT NULL,
            hospitality_rating TINYINT UNSIGNED NOT NULL,
            destination_rating TINYINT UNSIGNED NOT NULL,
            review_text TEXT NOT NULL,
            status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
            reviewed_by BIGINT UNSIGNED NULL,
            reviewed_at DATETIME NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_tour_status (tour_slug,status),
            INDEX idx_status_created (status,created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
}
