USE himachalstay_admin;
START TRANSACTION;
INSERT INTO leads (name,email,phone,source,service,destination,travel_date,message,details_json) VALUES
('Tour Search Test','tour-search@test.local','9001','homepage-tours-search','Tour booking','Shimla','2026-10-01','Family trip','{"tour_type":"Family Tour","travelers":"4"}'),
('Hotel Search Test','hotel-search@test.local','9002','homepage-hotels-search','Hotels','Manali','2026-10-02','','{"check_out":"2026-10-05","guests":"3","children":"1","rooms":"2"}'),
('Taxi Search Test','taxi-search@test.local','9003','homepage-taxi-search','Taxi',NULL,'2026-10-03','','{"taxi_type":"Innova","pickup":"Shimla","dropoff":"Manali","passengers":"5"}'),
('Experience Search Test','experience-search@test.local','9004','homepage-experience-search','Experience booking','Kinnaur','2026-10-04','','{"activity_category":"Trekking & Camping","travelers":"2"}');
SELECT reference,order_title,booking_type,destination,start_date,end_date,guests,status,customer_note
FROM bookings WHERE email LIKE '%-search@test.local' ORDER BY id;
ROLLBACK;
