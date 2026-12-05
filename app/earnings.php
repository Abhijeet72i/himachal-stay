<?php
declare(strict_types=1);

function hs_revenue_expression(string $alias=''):string
{
    $p=$alias!==''?$alias.'.':'';
    return "CASE
        WHEN {$p}payment_status IN ('paid','online_paid') THEN COALESCE({$p}amount,0)
        WHEN {$p}payment_status IN ('deposit_paid','partial') THEN COALESCE({$p}advance_amount,0)
        ELSE 0 END";
}

function hs_earnings_union():string
{
    $bookingRevenue=hs_revenue_expression('b');
    $rentalRevenue=hs_revenue_expression('r');
    return "SELECT 'Booking' source,b.id,b.reference,b.customer_name,b.booking_type service,
            $bookingRevenue revenue,COALESCE(b.payment_recorded_at,b.updated_at) paid_at,b.payment_status
        FROM bookings b WHERE b.deleted_at IS NULL AND b.payment_status IN ('deposit_paid','partial','online_paid','paid')
        UNION ALL
        SELECT 'Rental',r.id,r.reference,r.customer_name,i.name,
            $rentalRevenue,COALESCE(r.payment_recorded_at,r.updated_at),r.payment_status
        FROM rentals r JOIN rental_items i ON i.id=r.item_id
        WHERE r.deleted_at IS NULL AND r.payment_status IN ('deposit_paid','partial','online_paid','paid')";
}

function hs_earnings_summary(PDO $pdo):array
{
    $union=hs_earnings_union();
    $row=$pdo->query("SELECT COALESCE(SUM(revenue),0) total,COUNT(*) transactions,
        COALESCE(AVG(NULLIF(revenue,0)),0) average,
        COALESCE(SUM(CASE WHEN paid_at>=DATE_FORMAT(NOW(),'%Y-%m-01') THEN revenue ELSE 0 END),0) this_month
        FROM ($union) earnings")->fetch();
    return ['total'=>(float)$row['total'],'transactions'=>(int)$row['transactions'],
        'average'=>(float)$row['average'],'this_month'=>(float)$row['this_month']];
}

function hs_earnings_report(PDO $pdo,string $period):array
{
    $config=[
        'week'=>['days'=>7,'format'=>'%Y-%m-%d','label'=>'d M'],
        'month'=>['days'=>30,'format'=>'%Y-%m-%d','label'=>'d M'],
        '6months'=>['days'=>183,'format'=>'%Y-%m','label'=>'M Y'],
        'year'=>['days'=>365,'format'=>'%Y-%m','label'=>'M Y'],
    ][$period]??['days'=>30,'format'=>'%Y-%m-%d','label'=>'d M'];
    $union=hs_earnings_union();
    $stmt=$pdo->prepare("SELECT DATE_FORMAT(paid_at,?) bucket,COALESCE(SUM(revenue),0) total,COUNT(*) transactions
        FROM ($union) earnings WHERE paid_at>=DATE_SUB(CURDATE(),INTERVAL {$config['days']} DAY)
        GROUP BY bucket ORDER BY bucket");
    $stmt->execute([$config['format']]);
    $rows=$stmt->fetchAll();
    foreach($rows as &$row){
        $date=$config['format']==='%Y-%m'?$row['bucket'].'-01':$row['bucket'];
        $row['label']=date($config['label'],strtotime($date));
        $row['total']=(float)$row['total'];$row['transactions']=(int)$row['transactions'];
    }
    return $rows;
}
