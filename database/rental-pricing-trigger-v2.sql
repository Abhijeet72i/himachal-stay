USE himachalstay_admin;

DROP TRIGGER IF EXISTS trg_lead_to_rental;

DELIMITER //
CREATE TRIGGER trg_lead_to_rental
AFTER INSERT ON leads
FOR EACH ROW
BEGIN
    DECLARE selected_item_id INT UNSIGNED;
    DECLARE selected_item_name VARCHAR(150);
    DECLARE selected_daily_rate DECIMAL(10,2) DEFAULT 0;
    DECLARE detail_quantity INT UNSIGNED DEFAULT 1;
    DECLARE detail_days INT UNSIGNED DEFAULT 1;
    DECLARE detail_end DATE;
    DECLARE detail_total DECIMAL(12,2) DEFAULT 0;
    DECLARE advance_preference VARCHAR(50);
    DECLARE rental_note TEXT;

    IF LOWER(COALESCE(NEW.service,'')) LIKE '%rental%' THEN
        IF NEW.details_json IS NOT NULL AND JSON_VALID(NEW.details_json) THEN
            SET selected_item_name = JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.rental_item'));
            SET detail_quantity = GREATEST(COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.quantity')) AS UNSIGNED),1),1);
            SET detail_end = STR_TO_DATE(JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.return_date')),'%Y-%m-%d');
            SET advance_preference = JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.advance_preference'));
        END IF;

        SELECT id, COALESCE(price_per_day,0)
          INTO selected_item_id, selected_daily_rate
          FROM rental_items
         WHERE active=1
         ORDER BY (name=selected_item_name) DESC,id
         LIMIT 1;

        IF NEW.travel_date IS NOT NULL AND detail_end IS NOT NULL THEN
            SET detail_days = GREATEST(DATEDIFF(detail_end,NEW.travel_date),1);
        END IF;
        SET detail_total = selected_daily_rate * detail_days * detail_quantity;
        SET rental_note = CONCAT(
            COALESCE(selected_item_name,'Rental accessory'),
            ' for ',detail_days,' day',IF(detail_days=1,'','s'),'.',
            IF(COALESCE(NEW.message,'')='','',CONCAT('\n',NEW.message))
        );

        INSERT INTO rentals (
            lead_id,reference,customer_name,email,phone,item_id,quantity,booking_date,
            start_date,end_date,amount,payment_status,status,customer_note,payment_instructions,notes
        ) VALUES (
            NEW.id,CONCAT('HSR-',DATE_FORMAT(NEW.created_at,'%y%m%d'),'-',LPAD(NEW.id,5,'0')),
            NEW.name,NEW.email,COALESCE(NULLIF(NEW.phone,''),'Not provided'),selected_item_id,
            detail_quantity,DATE(NEW.created_at),NEW.travel_date,detail_end,detail_total,
            'unpaid','wait_for_approval',rental_note,
            CONCAT('Advance preference: ',COALESCE(NULLIF(advance_preference,''),'To be confirmed')),
            CONCAT('Automatically calculated at ₹',FORMAT(selected_daily_rate,2),'/day for ',detail_days,' day(s).')
        );
    END IF;
END//
DELIMITER ;
