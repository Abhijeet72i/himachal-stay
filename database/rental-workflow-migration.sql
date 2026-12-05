USE himachalstay_admin;

ALTER TABLE rentals
    ADD COLUMN IF NOT EXISTS lead_id BIGINT UNSIGNED NULL AFTER id,
    ADD COLUMN IF NOT EXISTS booking_date DATE NULL AFTER quantity,
    ADD COLUMN IF NOT EXISTS payment_status ENUM(
        'unpaid','receipt_submitted','online_paid','deposit_paid','partial','paid','refunded'
    ) NOT NULL DEFAULT 'unpaid' AFTER amount,
    ADD COLUMN IF NOT EXISTS payment_method VARCHAR(80) NULL AFTER payment_status,
    ADD COLUMN IF NOT EXISTS payment_reference VARCHAR(120) NULL AFTER payment_method,
    ADD COLUMN IF NOT EXISTS customer_note TEXT NULL AFTER status,
    ADD COLUMN IF NOT EXISTS deleted_at DATETIME NULL AFTER updated_at;

ALTER TABLE rentals
    MODIFY status ENUM(
        'enquiry','wait_for_approval','approved','reserved','collected',
        'returned','rejected','cancelled'
    ) NOT NULL DEFAULT 'wait_for_approval';

INSERT INTO rentals (
    lead_id, reference, customer_name, email, phone, item_id, quantity,
    booking_date, start_date, payment_status, status, customer_note
)
SELECT
    l.id,
    CONCAT('HSR-', DATE_FORMAT(l.created_at, '%y%m%d'), '-', LPAD(l.id, 5, '0')),
    l.name,
    l.email,
    COALESCE(NULLIF(l.phone, ''), 'Not provided'),
    (SELECT id FROM rental_items WHERE active=1 ORDER BY id LIMIT 1),
    1,
    DATE(l.created_at),
    l.travel_date,
    'unpaid',
    'wait_for_approval',
    l.message
FROM leads l
LEFT JOIN rentals r ON r.lead_id=l.id
WHERE r.id IS NULL
  AND LOWER(COALESCE(l.service, '')) LIKE '%rental%';

DROP TRIGGER IF EXISTS trg_lead_to_rental;

DELIMITER //
CREATE TRIGGER trg_lead_to_rental
AFTER INSERT ON leads
FOR EACH ROW
BEGIN
    DECLARE default_item_id INT UNSIGNED;
    IF LOWER(COALESCE(NEW.service, '')) LIKE '%rental%' THEN
        SELECT id INTO default_item_id FROM rental_items WHERE active=1 ORDER BY id LIMIT 1;
        INSERT INTO rentals (
            lead_id, reference, customer_name, email, phone, item_id, quantity,
            booking_date, start_date, payment_status, status, customer_note
        ) VALUES (
            NEW.id,
            CONCAT('HSR-', DATE_FORMAT(NEW.created_at, '%y%m%d'), '-', LPAD(NEW.id, 5, '0')),
            NEW.name,
            NEW.email,
            COALESCE(NULLIF(NEW.phone, ''), 'Not provided'),
            default_item_id,
            1,
            DATE(NEW.created_at),
            NEW.travel_date,
            'unpaid',
            'wait_for_approval',
            NEW.message
        );
    END IF;
END//
DELIMITER ;
