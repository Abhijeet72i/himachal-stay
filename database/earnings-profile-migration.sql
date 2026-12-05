USE himachalstay_admin;

ALTER TABLE bookings
    ADD COLUMN IF NOT EXISTS payment_recorded_at DATETIME NULL AFTER receipt_sent_at;
ALTER TABLE rentals
    ADD COLUMN IF NOT EXISTS payment_recorded_at DATETIME NULL AFTER receipt_sent_at;

UPDATE bookings SET payment_recorded_at=updated_at
WHERE payment_recorded_at IS NULL AND payment_status IN ('deposit_paid','partial','online_paid','paid');
UPDATE rentals SET payment_recorded_at=updated_at
WHERE payment_recorded_at IS NULL AND payment_status IN ('deposit_paid','partial','online_paid','paid');

INSERT IGNORE INTO settings (setting_key,setting_value,is_secret) VALUES
('admin_website','https://himachalstay.in',0),
('admin_photo_url','',0);

DROP TRIGGER IF EXISTS trg_booking_payment_timestamp;
DROP TRIGGER IF EXISTS trg_rental_payment_timestamp;

DELIMITER //
CREATE TRIGGER trg_booking_payment_timestamp
BEFORE UPDATE ON bookings
FOR EACH ROW
BEGIN
    IF NEW.payment_status<>OLD.payment_status
       OR COALESCE(NEW.amount,0)<>COALESCE(OLD.amount,0)
       OR COALESCE(NEW.advance_amount,0)<>COALESCE(OLD.advance_amount,0) THEN
        IF NEW.payment_status IN ('deposit_paid','partial','online_paid','paid') THEN
            SET NEW.payment_recorded_at=NOW();
        END IF;
    END IF;
END//

CREATE TRIGGER trg_rental_payment_timestamp
BEFORE UPDATE ON rentals
FOR EACH ROW
BEGIN
    IF NEW.payment_status<>OLD.payment_status
       OR COALESCE(NEW.amount,0)<>COALESCE(OLD.amount,0)
       OR COALESCE(NEW.advance_amount,0)<>COALESCE(OLD.advance_amount,0) THEN
        IF NEW.payment_status IN ('deposit_paid','partial','online_paid','paid') THEN
            SET NEW.payment_recorded_at=NOW();
        END IF;
    END IF;
END//
DELIMITER ;
