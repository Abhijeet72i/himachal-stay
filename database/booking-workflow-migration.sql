USE himachalstay_admin;

ALTER TABLE bookings
    ADD COLUMN IF NOT EXISTS order_title VARCHAR(190) NULL AFTER phone,
    ADD COLUMN IF NOT EXISTS booking_date DATE NULL AFTER destination,
    ADD COLUMN IF NOT EXISTS payment_method VARCHAR(80) NULL AFTER payment_status,
    ADD COLUMN IF NOT EXISTS payment_reference VARCHAR(120) NULL AFTER payment_method,
    ADD COLUMN IF NOT EXISTS customer_note TEXT NULL AFTER status,
    ADD COLUMN IF NOT EXISTS approved_at DATETIME NULL AFTER notes,
    ADD COLUMN IF NOT EXISTS departed_at DATETIME NULL AFTER approved_at,
    ADD COLUMN IF NOT EXISTS deleted_at DATETIME NULL AFTER departed_at;

ALTER TABLE bookings
    MODIFY payment_status ENUM(
        'unpaid','receipt_submitted','online_paid','deposit_paid','partial','paid','refunded'
    ) NOT NULL DEFAULT 'unpaid',
    MODIFY status ENUM(
        'pending','wait_for_approval','approved','confirmed','departed',
        'in_progress','completed','rejected','cancel','cancelled'
    ) NOT NULL DEFAULT 'wait_for_approval';

INSERT INTO bookings (
    lead_id, reference, customer_name, email, phone, order_title, booking_type,
    destination, booking_date, start_date, payment_status, status, customer_note
)
SELECT
    l.id,
    CONCAT('HSB-', DATE_FORMAT(l.created_at, '%y%m%d'), '-', LPAD(l.id, 5, '0')),
    l.name,
    l.email,
    COALESCE(NULLIF(l.phone, ''), 'Not provided'),
    CONCAT(COALESCE(NULLIF(l.destination, ''), 'Himachal'), ' — ', COALESCE(NULLIF(l.service, ''), 'Website enquiry')),
    COALESCE(NULLIF(l.service, ''), 'Website enquiry'),
    l.destination,
    COALESCE(l.travel_date, DATE(l.created_at)),
    l.travel_date,
    'unpaid',
    'wait_for_approval',
    l.message
FROM leads l
LEFT JOIN bookings b ON b.lead_id = l.id
WHERE b.id IS NULL
  AND LOWER(COALESCE(l.service, '')) NOT LIKE '%rental%';

DROP TRIGGER IF EXISTS trg_lead_to_booking;

DELIMITER //
CREATE TRIGGER trg_lead_to_booking
AFTER INSERT ON leads
FOR EACH ROW
BEGIN
    IF LOWER(COALESCE(NEW.service, '')) NOT LIKE '%rental%' THEN
        INSERT INTO bookings (
            lead_id, reference, customer_name, email, phone, order_title, booking_type,
            destination, booking_date, start_date, payment_status, status, customer_note
        ) VALUES (
            NEW.id,
            CONCAT('HSB-', DATE_FORMAT(NEW.created_at, '%y%m%d'), '-', LPAD(NEW.id, 5, '0')),
            NEW.name,
            NEW.email,
            COALESCE(NULLIF(NEW.phone, ''), 'Not provided'),
            CONCAT(COALESCE(NULLIF(NEW.destination, ''), 'Himachal'), ' — ', COALESCE(NULLIF(NEW.service, ''), 'Website enquiry')),
            COALESCE(NULLIF(NEW.service, ''), 'Website enquiry'),
            NEW.destination,
            COALESCE(NEW.travel_date, DATE(NEW.created_at)),
            NEW.travel_date,
            'unpaid',
            'wait_for_approval',
            NEW.message
        );
    END IF;
END//
DELIMITER ;
