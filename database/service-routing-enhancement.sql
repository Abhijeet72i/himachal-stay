USE himachalstay_admin;

DROP TRIGGER IF EXISTS trg_lead_to_booking;
DROP TRIGGER IF EXISTS trg_lead_to_rental;

DELIMITER //
CREATE TRIGGER trg_lead_to_booking
AFTER INSERT ON leads
FOR EACH ROW
BEGIN
    DECLARE service_lower VARCHAR(80);
    DECLARE detail_guests INT UNSIGNED DEFAULT 1;
    DECLARE detail_end DATE;
    DECLARE detail_pickup VARCHAR(190);
    DECLARE detail_dropoff VARCHAR(190);
    SET service_lower=LOWER(COALESCE(NEW.service,''));
    IF NEW.details_json IS NOT NULL AND JSON_VALID(NEW.details_json) THEN
        SET detail_guests=COALESCE(
            CAST(JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.guests')) AS UNSIGNED),
            CAST(JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.passengers')) AS UNSIGNED),
            1
        );
        SET detail_end=COALESCE(
            STR_TO_DATE(JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.check_out')),'%Y-%m-%d'),
            STR_TO_DATE(JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.return_date')),'%Y-%m-%d')
        );
        SET detail_pickup=JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.pickup'));
        SET detail_dropoff=JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.dropoff'));
    END IF;
    IF service_lower NOT LIKE '%rental%' THEN
        INSERT INTO bookings (
            lead_id,reference,customer_name,email,phone,order_title,booking_type,destination,
            booking_date,start_date,end_date,guests,payment_status,status,customer_note
        ) VALUES (
            NEW.id,
            CONCAT('HSB-',DATE_FORMAT(NEW.created_at,'%y%m%d'),'-',LPAD(NEW.id,5,'0')),
            NEW.name,NEW.email,COALESCE(NULLIF(NEW.phone,''),'Not provided'),
            CASE WHEN service_lower LIKE '%taxi%' AND detail_pickup IS NOT NULL
                THEN CONCAT(detail_pickup,' to ',COALESCE(detail_dropoff,'Destination'),' — Taxi')
                ELSE CONCAT(COALESCE(NULLIF(NEW.destination,''),'Himachal'),' — ',COALESCE(NULLIF(NEW.service,''),'Website enquiry')) END,
            COALESCE(NULLIF(NEW.service,''),'Website enquiry'),NEW.destination,
            COALESCE(NEW.travel_date,DATE(NEW.created_at)),NEW.travel_date,detail_end,
            GREATEST(COALESCE(detail_guests,1),1),'unpaid','wait_for_approval',NEW.message
        );
    END IF;
END//

CREATE TRIGGER trg_lead_to_rental
AFTER INSERT ON leads
FOR EACH ROW
BEGIN
    DECLARE selected_item_id INT UNSIGNED;
    DECLARE selected_item_name VARCHAR(150);
    DECLARE detail_quantity INT UNSIGNED DEFAULT 1;
    DECLARE detail_end DATE;
    IF LOWER(COALESCE(NEW.service,'')) LIKE '%rental%' THEN
        IF NEW.details_json IS NOT NULL AND JSON_VALID(NEW.details_json) THEN
            SET selected_item_name=JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.rental_item'));
            SET detail_quantity=COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.quantity')) AS UNSIGNED),1);
            SET detail_end=STR_TO_DATE(JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.return_date')),'%Y-%m-%d');
        END IF;
        SELECT id INTO selected_item_id FROM rental_items
        WHERE active=1 ORDER BY (name=selected_item_name) DESC,id LIMIT 1;
        INSERT INTO rentals (
            lead_id,reference,customer_name,email,phone,item_id,quantity,booking_date,
            start_date,end_date,payment_status,status,customer_note
        ) VALUES (
            NEW.id,CONCAT('HSR-',DATE_FORMAT(NEW.created_at,'%y%m%d'),'-',LPAD(NEW.id,5,'0')),
            NEW.name,NEW.email,COALESCE(NULLIF(NEW.phone,''),'Not provided'),selected_item_id,
            GREATEST(COALESCE(detail_quantity,1),1),DATE(NEW.created_at),NEW.travel_date,detail_end,
            'unpaid','wait_for_approval',NEW.message
        );
    END IF;
END//
DELIMITER ;
