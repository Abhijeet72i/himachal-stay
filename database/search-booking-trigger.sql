USE himachalstay_admin;

DROP TRIGGER IF EXISTS trg_lead_to_booking;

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
    DECLARE detail_taxi VARCHAR(100);
    DECLARE detail_tour VARCHAR(100);
    DECLARE detail_activity VARCHAR(150);
    DECLARE detail_rooms INT UNSIGNED;
    DECLARE visible_note TEXT;

    SET service_lower=LOWER(COALESCE(NEW.service,''));
    IF NEW.details_json IS NOT NULL AND JSON_VALID(NEW.details_json) THEN
        SET detail_guests=COALESCE(
            CAST(JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.guests')) AS UNSIGNED),
            CAST(JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.passengers')) AS UNSIGNED),
            CAST(JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.travelers')) AS UNSIGNED),1
        );
        SET detail_rooms=CAST(JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.rooms')) AS UNSIGNED);
        SET detail_end=STR_TO_DATE(JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.check_out')),'%Y-%m-%d');
        SET detail_pickup=JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.pickup'));
        SET detail_dropoff=JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.dropoff'));
        SET detail_taxi=JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.taxi_type'));
        SET detail_tour=JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.tour_type'));
        SET detail_activity=JSON_UNQUOTE(JSON_EXTRACT(NEW.details_json,'$.activity_category'));
    END IF;

    SET visible_note=CONCAT_WS('\n',
        NULLIF(NEW.message,''),
        IF(detail_tour IS NULL OR detail_tour='',NULL,CONCAT('Tour type: ',detail_tour)),
        IF(detail_activity IS NULL OR detail_activity='',NULL,CONCAT('Activity: ',detail_activity)),
        IF(detail_taxi IS NULL OR detail_taxi='',NULL,CONCAT('Taxi: ',detail_taxi)),
        IF(detail_pickup IS NULL OR detail_pickup='',NULL,CONCAT('Route: ',detail_pickup,' to ',COALESCE(detail_dropoff,'Destination'))),
        IF(detail_guests IS NULL,NULL,CONCAT('Travellers/guests: ',detail_guests)),
        IF(detail_rooms IS NULL,NULL,CONCAT('Rooms: ',detail_rooms))
    );

    IF service_lower NOT LIKE '%rental%' THEN
        INSERT INTO bookings (
            lead_id,reference,customer_name,email,phone,order_title,booking_type,destination,
            booking_date,start_date,end_date,guests,payment_status,status,customer_note
        ) VALUES (
            NEW.id,
            CONCAT('HSB-',DATE_FORMAT(NEW.created_at,'%y%m%d'),'-',LPAD(NEW.id,5,'0')),
            NEW.name,NEW.email,COALESCE(NULLIF(NEW.phone,''),'Not provided'),
            CASE
                WHEN service_lower LIKE '%taxi%' AND detail_pickup IS NOT NULL
                    THEN CONCAT(detail_pickup,' to ',COALESCE(detail_dropoff,'Destination'),' — ',COALESCE(detail_taxi,'Taxi'))
                WHEN service_lower LIKE '%experience%' AND detail_activity IS NOT NULL
                    THEN CONCAT(COALESCE(NULLIF(NEW.destination,''),'Himachal'),' — ',detail_activity)
                WHEN service_lower LIKE '%tour%' AND detail_tour IS NOT NULL
                    THEN CONCAT(COALESCE(NULLIF(NEW.destination,''),'Himachal'),' — ',detail_tour)
                ELSE CONCAT(COALESCE(NULLIF(NEW.destination,''),'Himachal'),' — ',COALESCE(NULLIF(NEW.service,''),'Website enquiry'))
            END,
            COALESCE(NULLIF(NEW.service,''),'Website enquiry'),NEW.destination,
            COALESCE(NEW.travel_date,DATE(NEW.created_at)),NEW.travel_date,detail_end,
            GREATEST(COALESCE(detail_guests,1),1),'unpaid','wait_for_approval',visible_note
        );
    END IF;
END//
DELIMITER ;
