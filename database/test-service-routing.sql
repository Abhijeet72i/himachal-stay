USE himachalstay_admin;
START TRANSACTION;

INSERT INTO leads (name,email,phone,source,service,destination,travel_date,message,details_json) VALUES
('Hotel Test','hotel@test.local','9001','test','Hotels','Manali','2026-09-01','Lake view','{"check_out":"2026-09-04","guests":"3","rooms":"2"}'),
('Taxi Test','taxi@test.local','9002','test','Taxi',NULL,'2026-09-02','Child seat','{"pickup":"Shimla","dropoff":"Manali","passengers":"4","taxi_type":"Innova"}'),
('Rental Test','rental@test.local','9003','test','Rental accessories',NULL,'2026-09-03','For trek','{"rental_item":"Sleeping Bag","quantity":"3","return_date":"2026-09-08"}');

SELECT reference,order_title,booking_type,start_date,end_date,guests,status
FROM bookings WHERE email LIKE '%@test.local' ORDER BY id;

SELECT r.reference,i.name,r.quantity,r.start_date,r.end_date,r.status
FROM rentals r JOIN rental_items i ON i.id=r.item_id
WHERE r.email='rental@test.local';

ROLLBACK;
