USE himachalstay_admin;

CREATE TABLE IF NOT EXISTS payment_submissions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    transaction_kind ENUM('booking','rental') NOT NULL,
    transaction_id BIGINT UNSIGNED NOT NULL,
    customer_email VARCHAR(190) NULL,
    customer_phone VARCHAR(40) NULL,
    amount DECIMAL(12,2) NOT NULL,
    payment_type ENUM('advance','full','other') NOT NULL DEFAULT 'advance',
    payment_method VARCHAR(80) NOT NULL,
    payment_reference VARCHAR(120) NOT NULL,
    status ENUM('submitted','verified','rejected') NOT NULL DEFAULT 'submitted',
    verified_by INT UNSIGNED NULL,
    verified_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_payment_submission_reference (transaction_kind,transaction_id,payment_reference),
    INDEX idx_payment_submission_status (status,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin_password_resets (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id INT UNSIGNED NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_password_reset_admin FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE,
    INDEX idx_password_reset_expiry (expires_at,used_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE bookings
    MODIFY status ENUM(
        'pending','wait_for_approval','wait_for_arrival','approved','confirmed',
        'departed','in_progress','completed','rejected','cancel','cancelled'
    ) NOT NULL DEFAULT 'wait_for_approval';

ALTER TABLE rentals
    MODIFY status ENUM(
        'enquiry','wait_for_approval','wait_for_arrival','approved','reserved',
        'collected','returned','rejected','cancelled'
    ) NOT NULL DEFAULT 'wait_for_approval';
