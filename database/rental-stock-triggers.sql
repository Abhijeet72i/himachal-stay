USE himachalstay_admin;

DROP TRIGGER IF EXISTS trg_rental_stock_collect;
DROP TRIGGER IF EXISTS trg_rental_stock_return;

DELIMITER //
CREATE TRIGGER trg_rental_stock_collect
BEFORE UPDATE ON rentals
FOR EACH ROW
BEGIN
    DECLARE available_stock INT;
    IF NEW.status='collected' AND OLD.status<>'collected' THEN
        SELECT quantity INTO available_stock FROM rental_items WHERE id=NEW.item_id FOR UPDATE;
        IF available_stock < NEW.quantity THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Not enough rental stock available for collection';
        END IF;
        UPDATE rental_items SET quantity=quantity-NEW.quantity WHERE id=NEW.item_id;
    END IF;
END//

CREATE TRIGGER trg_rental_stock_return
AFTER UPDATE ON rentals
FOR EACH ROW
BEGIN
    IF OLD.status='collected' AND NEW.status IN ('returned','cancelled','rejected') THEN
        UPDATE rental_items SET quantity=quantity+OLD.quantity WHERE id=OLD.item_id;
    END IF;
END//
DELIMITER ;
