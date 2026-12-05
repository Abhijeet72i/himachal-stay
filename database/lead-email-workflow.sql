USE himachalstay_admin;

CREATE TABLE IF NOT EXISTS lead_email_deliveries (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lead_id BIGINT UNSIGNED NOT NULL,
    email_type ENUM('customer_thank_you','admin_notification') NOT NULL,
    recipient VARCHAR(190) NOT NULL,
    status ENUM('sent','failed') NOT NULL,
    error_message TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_lead_email_delivery (lead_id,email_type,recipient),
    CONSTRAINT fk_lead_email_delivery FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO settings (setting_key,setting_value,is_secret) VALUES
('notification_poll_seconds','60',0);
