<?php
declare(strict_types=1);
require __DIR__.'/../app/bootstrap.php';
$checks=[
    'email_enabled'=>hs_setting('email_enabled')==='1',
    'notification_emails'=>count(array_filter(array_map('trim',explode(',',hs_setting('notification_emails')))))>=1,
    'smtp_host'=>hs_setting('smtp_host')!=='',
    'smtp_username'=>hs_setting('smtp_username')!=='',
    'smtp_password'=>hs_setting('smtp_password')!=='',
    'hubspot_enabled'=>hs_setting('hubspot_enabled')==='1',
    'hubspot_token'=>hs_setting('hubspot_token')!=='',
    'google_sheets_enabled'=>hs_setting('google_sheets_enabled')==='1',
    'google_sheets_webhook'=>hs_setting('google_sheets_webhook')!=='',
];
foreach($checks as $name=>$ok)echo ($ok?'PASS ':'FAIL ').$name.PHP_EOL;
exit(in_array(false,$checks,true)?1:0);
