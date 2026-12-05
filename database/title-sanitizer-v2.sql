USE himachalstay_admin;

UPDATE bookings
SET order_title=TRIM(
    CONVERT(
        REPLACE(
            REPLACE(CAST(order_title AS BINARY),UNHEX('C394C387C3B6'),_binary' - '),
            UNHEX('E28094'),_binary' - '
        ) USING utf8mb4
    )
)
WHERE order_title IS NOT NULL;

DROP TRIGGER IF EXISTS trg_booking_title_clean_insert;
DROP TRIGGER IF EXISTS trg_booking_title_clean_update;

DELIMITER //
CREATE TRIGGER trg_booking_title_clean_insert
BEFORE INSERT ON bookings
FOR EACH ROW
BEGIN
    IF NEW.order_title IS NOT NULL THEN
        SET NEW.order_title=TRIM(
            CONVERT(
                REPLACE(
                    REPLACE(CAST(NEW.order_title AS BINARY),UNHEX('C394C387C3B6'),_binary' - '),
                    UNHEX('E28094'),_binary' - '
                ) USING utf8mb4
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
            CONVERT(
                REPLACE(
                    REPLACE(CAST(NEW.order_title AS BINARY),UNHEX('C394C387C3B6'),_binary' - '),
                    UNHEX('E28094'),_binary' - '
                ) USING utf8mb4
            )
        );
    END IF;
END//
DELIMITER ;
