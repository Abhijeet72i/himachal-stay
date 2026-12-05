<?php
declare(strict_types=1);
require_once __DIR__.'/../app/bootstrap.php';
require_once __DIR__.'/../app/tour-review-schema-v2.php';
$admin=hs_admin();if(!$admin)hs_json_response(['ok'=>false,'message'=>'Unauthorized'],401);
$pdo=hs_db();hs_ensure_tour_review_schema($pdo);$key='notification_last_seen_'.$admin['id'];
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(($_SERVER['HTTP_X_REQUESTED_WITH']??'')!=='XMLHttpRequest')hs_json_response(['ok'=>false],403);
    hs_set_setting($key,date('Y-m-d H:i:s'));hs_json_response(['ok'=>true]);
}
$lastSeen=hs_setting($key,date('Y-m-d H:i:s',strtotime('-7 days')));
$sql="(SELECT CONCAT('lead-',id) uid,'lead' kind,CONCAT('New ',COALESCE(service,'enquiry')) title,CONCAT(name,' · ',COALESCE(phone,'')) subtitle,created_at,'index.php?page=leads' url FROM leads WHERE created_at>=DATE_SUB(NOW(),INTERVAL 7 DAY))
UNION ALL (SELECT CONCAT('booking-',id),'booking',CONCAT('Booking ',reference),CONCAT(customer_name,' · ',COALESCE(order_title,booking_type)),created_at,CONCAT('orders.php?view=',id) FROM bookings WHERE deleted_at IS NULL AND created_at>=DATE_SUB(NOW(),INTERVAL 7 DAY))
UNION ALL (SELECT CONCAT('rental-',r.id),'rental',CONCAT('Rental ',r.reference),CONCAT(r.customer_name,' · ',i.name),r.created_at,CONCAT('rental-orders.php?view=',r.id) FROM rentals r JOIN rental_items i ON i.id=r.item_id WHERE r.deleted_at IS NULL AND r.created_at>=DATE_SUB(NOW(),INTERVAL 7 DAY))
UNION ALL (SELECT CONCAT('review-',id),'review',CONCAT('Review awaiting approval'),CONCAT(customer_name,' · ',tour_title),created_at,'reviews.php?status=pending' FROM tour_reviews WHERE status='pending' AND created_at>=DATE_SUB(NOW(),INTERVAL 7 DAY))
ORDER BY created_at DESC LIMIT 30";
$items=$pdo->query($sql)->fetchAll();$unread=0;
foreach($items as &$item){$item['unread']=$item['created_at']>$lastSeen;if($item['unread'])$unread++;}
hs_json_response(['ok'=>true,'unread'=>$unread,'items'=>$items]);
