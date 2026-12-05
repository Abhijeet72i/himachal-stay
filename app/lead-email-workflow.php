<?php
declare(strict_types=1);
require_once __DIR__.'/smtp-mailer.php';

function hs_lead_delivery_done(PDO $pdo,int $leadId,string $type,string $recipient):bool
{
    $stmt=$pdo->prepare("SELECT status FROM lead_email_deliveries WHERE lead_id=? AND email_type=? AND recipient=?");
    $stmt->execute([$leadId,$type,$recipient]);
    return $stmt->fetchColumn()==='sent';
}

function hs_record_lead_delivery(PDO $pdo,int $leadId,string $type,string $recipient,string $status,?string $error=null):void
{
    $stmt=$pdo->prepare("INSERT INTO lead_email_deliveries (lead_id,email_type,recipient,status,error_message)
        VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status),error_message=VALUES(error_message),updated_at=NOW()");
    $stmt->execute([$leadId,$type,$recipient,$status,$error]);
}

function hs_send_lead_message(PDO $pdo,array $lead,string $type,string $recipient,string $subject,string $html):bool
{
    if(hs_lead_delivery_done($pdo,(int)$lead['id'],$type,$recipient))return true;
    try{
        hs_smtp_send($recipient,$subject,$html,hs_setting('email_from','info@himachalstay.in'));
        hs_record_lead_delivery($pdo,(int)$lead['id'],$type,$recipient,'sent');
        return true;
    }catch(Throwable $e){
        hs_record_lead_delivery($pdo,(int)$lead['id'],$type,$recipient,'failed',mb_substr($e->getMessage(),0,2000));
        return false;
    }
}

function hs_process_recent_lead_email():void
{
    if(hs_setting('email_enabled')!=='1')return;
    $pdo=hs_db();
    $stmt=$pdo->query("SELECT q.id queue_id,l.* FROM integration_queue q
        JOIN leads l ON l.id=q.lead_id
        WHERE q.channel='email' AND q.status IN ('pending','failed')
          AND l.source<>'system-test' AND l.created_at>=DATE_SUB(NOW(),INTERVAL 10 MINUTE)
        ORDER BY q.id DESC LIMIT 1");
    $lead=$stmt->fetch();
    if(!$lead)return;

    $referenceStmt=$pdo->prepare("SELECT reference FROM bookings WHERE lead_id=? UNION ALL SELECT reference FROM rentals WHERE lead_id=? LIMIT 1");
    $referenceStmt->execute([$lead['id'],$lead['id']]);
    $reference=$referenceStmt->fetchColumn()?:('LEAD-'.str_pad((string)$lead['id'],5,'0',STR_PAD_LEFT));
    $service=hs_e($lead['service']?:'travel enquiry');
    $destination=hs_e($lead['destination']?:'Himachal Pradesh');
    $travelDate=hs_e($lead['travel_date']?:'To be confirmed');

    $customerOk=true;
    if(!empty($lead['email'])&&filter_var($lead['email'],FILTER_VALIDATE_EMAIL)){
        $customerHtml='<!doctype html><html><body style="margin:0;background:#f3f6f3;font-family:Arial,sans-serif;color:#203027">
        <div style="max-width:680px;margin:24px auto;background:#fff;border-radius:16px;overflow:hidden">
        <div style="padding:24px 28px;background:#173f2b;color:#fff"><h1 style="margin:0">Thank you, '.hs_e($lead['name']).'!</h1><p style="margin:7px 0 0;color:#cbd9cf">We received your request.</p></div>
        <div style="padding:28px"><p>Our Himachal Stay travel team will review availability and contact you shortly.</p>
        <table style="width:100%;border-collapse:collapse;margin:20px 0">
        <tr><td style="padding:10px;border-bottom:1px solid #e3e8e4">Reference</td><td style="padding:10px;border-bottom:1px solid #e3e8e4;text-align:right"><strong>'.hs_e($reference).'</strong></td></tr>
        <tr><td style="padding:10px;border-bottom:1px solid #e3e8e4">Service</td><td style="padding:10px;border-bottom:1px solid #e3e8e4;text-align:right">'.$service.'</td></tr>
        <tr><td style="padding:10px;border-bottom:1px solid #e3e8e4">Destination</td><td style="padding:10px;border-bottom:1px solid #e3e8e4;text-align:right">'.$destination.'</td></tr>
        <tr><td style="padding:10px">Travel date</td><td style="padding:10px;text-align:right">'.$travelDate.'</td></tr></table>
        <p>If anything changes, reply to this email or WhatsApp <strong>+91 9816075319</strong>.</p>
        <p>Warm regards,<br><strong>Himachal Stay</strong></p></div></div></body></html>';
        $customerOk=hs_send_lead_message($pdo,$lead,'customer_thank_you',$lead['email'],
            'Thank you - we received your '.$lead['service'].' request | Himachal Stay',$customerHtml);
    }

    $adminHtml='<!doctype html><html><body style="font-family:Arial,sans-serif;color:#203027"><h2>New website lead #'.(int)$lead['id'].'</h2>
    <p><strong>'.hs_e($lead['name']).'</strong> submitted a '.hs_e($lead['service']).' request.</p>
    <table cellpadding="8" cellspacing="0" style="border-collapse:collapse">
    <tr><td><strong>Reference</strong></td><td>'.hs_e($reference).'</td></tr>
    <tr><td><strong>Email</strong></td><td>'.hs_e($lead['email']).'</td></tr>
    <tr><td><strong>Phone</strong></td><td>'.hs_e($lead['phone']).'</td></tr>
    <tr><td><strong>Destination</strong></td><td>'.$destination.'</td></tr>
    <tr><td><strong>Travel date</strong></td><td>'.$travelDate.'</td></tr>
    <tr><td><strong>Source</strong></td><td>'.hs_e($lead['source']).'</td></tr>
    <tr><td><strong>Message</strong></td><td>'.nl2br(hs_e($lead['message'])).'</td></tr></table>
    <p>Open the Himachal Stay admin panel to approve and manage this request.</p></body></html>';
    $adminOk=true;
    $recipients=array_unique(array_filter(array_map('trim',explode(',',hs_setting('notification_emails')))));
    foreach($recipients as $recipient){
        if(!filter_var($recipient,FILTER_VALIDATE_EMAIL))continue;
        $adminOk=hs_send_lead_message($pdo,$lead,'admin_notification',$recipient,
            'New '.$lead['service'].' lead: '.$lead['name'].' | Himachal Stay',$adminHtml)&&$adminOk;
    }
    $status=$customerOk&&$adminOk?'sent':'failed';
    $error=$status==='sent'?null:'One or more SMTP deliveries failed; see lead_email_deliveries.';
    $pdo->prepare("UPDATE integration_queue SET status=?,attempts=attempts+1,last_error=?,processed_at=IF(?='sent',NOW(),processed_at) WHERE id=?")
        ->execute([$status,$error,$status,$lead['queue_id']]);
}
