USE himachalstay_admin;

UPDATE bookings
SET order_title=TRIM(
    REPLACE(
        REPLACE(order_title,CONVERT(0xC394C387C3B6 USING utf8mb4),' - '),
        CONVERT(0xE28094 USING utf8mb4),' - '
    )
)
WHERE order_title IS NOT NULL;

ALTER TABLE bookings
    ADD COLUMN IF NOT EXISTS advance_amount DECIMAL(12,2) NULL AFTER amount,
    ADD COLUMN IF NOT EXISTS payment_due_date DATE NULL AFTER payment_reference,
    ADD COLUMN IF NOT EXISTS payment_instructions TEXT NULL AFTER payment_due_date,
    ADD COLUMN IF NOT EXISTS confirmation_sent_at DATETIME NULL AFTER departed_at,
    ADD COLUMN IF NOT EXISTS receipt_sent_at DATETIME NULL AFTER confirmation_sent_at;

ALTER TABLE rentals
    ADD COLUMN IF NOT EXISTS advance_amount DECIMAL(12,2) NULL AFTER amount,
    ADD COLUMN IF NOT EXISTS payment_due_date DATE NULL AFTER payment_reference,
    ADD COLUMN IF NOT EXISTS payment_instructions TEXT NULL AFTER payment_due_date,
    ADD COLUMN IF NOT EXISTS confirmation_sent_at DATETIME NULL AFTER updated_at,
    ADD COLUMN IF NOT EXISTS receipt_sent_at DATETIME NULL AFTER confirmation_sent_at;

CREATE TABLE IF NOT EXISTS communication_log (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    transaction_kind ENUM('booking','rental') NOT NULL,
    transaction_id BIGINT UNSIGNED NOT NULL,
    channel ENUM('email','whatsapp','print','download') NOT NULL,
    recipient VARCHAR(190) NULL,
    status ENUM('sent','opened','failed') NOT NULL,
    error_message TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_communication_transaction (transaction_kind,transaction_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO settings (setting_key,setting_value,is_secret) VALUES
('payment_upi_id','',0),
('payment_bank_details','',1),
('payment_link','',0),
('whatsapp_business_number','919816075319',0);

DROP TRIGGER IF EXISTS trg_booking_title_clean_insert;
DROP TRIGGER IF EXISTS trg_booking_title_clean_update;

DELIMITER //
CREATE TRIGGER trg_booking_title_clean_insert
BEFORE INSERT ON bookings
FOR EACH ROW
BEGIN
    IF NEW.order_title IS NOT NULL THEN
        SET NEW.order_title=TRIM(
            REPLACE(
                REPLACE(NEW.order_title,CONVERT(0xC394C387C3B6 USING utf8mb4),' - '),
                CONVERT(0xE28094 USING utf8mb4),' - '
            )
        );
    END IF;
END//

CREATE TRIGGER trg_booking_title_clean_update
BEFORE UPDATE ON bookings
FOR EACH ROW
BEGIN
    IF NEW.order_title IS NOT NULL THEN
        SET NEW.order_title=TRIM(
            REPLACE(
                REPLACE(NEW.order_title,CONVERT(0xC394C387C3B6 USING utf8mb4),' - '),
                CONVERT(0xE28094 USING utf8mb4),' - '
            )
        );
    END IF;
END//
DELIMITER ;
