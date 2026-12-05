<?php
declare(strict_types=1);

function hs_smtp_read($socket,array $expected):string
{
    $response='';
    while(($line=fgets($socket,515))!==false){
        $response.=$line;
        if(strlen($line)>=4 && $line[3]===' ')break;
    }
    $code=(int)substr($response,0,3);
    if(!in_array($code,$expected,true)){
        throw new RuntimeException('SMTP error '.$code.': '.trim(preg_replace('/\s+/',' ',$response)));
    }
    return $response;
}

function hs_smtp_command($socket,string $command,array $expected):string
{
    fwrite($socket,$command."\r\n");
    return hs_smtp_read($socket,$expected);
}

function hs_smtp_connect():array
{
    $host=hs_setting('smtp_host');
    $port=(int)hs_setting('smtp_port','465');
    $encryption=strtolower(hs_setting('smtp_encryption','ssl'));
    $username=hs_setting('smtp_username');
    $password=hs_setting('smtp_password');
    if($host===''||$username===''||$password===''){
        throw new RuntimeException('SMTP host, username, or password is missing.');
    }
    $transport=$encryption==='ssl'?'ssl://':'tcp://';
    $context=stream_context_create(['ssl'=>[
        'verify_peer'=>true,'verify_peer_name'=>true,'allow_self_signed'=>false,'peer_name'=>$host
    ]]);
    $socket=@stream_socket_client($transport.$host.':'.$port,$errorNumber,$errorMessage,20,STREAM_CLIENT_CONNECT,$context);
    if(!$socket)throw new RuntimeException('SMTP connection failed: '.$errorMessage.' ('.$errorNumber.')');
    stream_set_timeout($socket,20);
    hs_smtp_read($socket,[220]);
    hs_smtp_command($socket,'EHLO himachalstay.in',[250]);
    if(in_array($encryption,['tls','starttls'],true)){
        hs_smtp_command($socket,'STARTTLS',[220]);
        if(!stream_socket_enable_crypto($socket,true,STREAM_CRYPTO_METHOD_TLS_CLIENT)){
            fclose($socket);
            throw new RuntimeException('Unable to enable STARTTLS encryption.');
        }
        hs_smtp_command($socket,'EHLO himachalstay.in',[250]);
    }
    hs_smtp_command($socket,'AUTH LOGIN',[334]);
    hs_smtp_command($socket,base64_encode($username),[334]);
    hs_smtp_command($socket,base64_encode($password),[235]);
    return [$socket,$username];
}

function hs_smtp_test():bool
{
    [$socket]=hs_smtp_connect();
    hs_smtp_command($socket,'QUIT',[221]);
    fclose($socket);
    return true;
}

function hs_smtp_send(string $recipient,string $subject,string $html,string $replyTo=''):bool
{
    if(!filter_var($recipient,FILTER_VALIDATE_EMAIL))throw new RuntimeException('Invalid recipient email address.');
    [$socket,$from]=hs_smtp_connect();
    hs_smtp_command($socket,'MAIL FROM:<'.$from.'>',[250]);
    hs_smtp_command($socket,'RCPT TO:<'.$recipient.'>',[250,251]);
    hs_smtp_command($socket,'DATA',[354]);
    $boundary='hs_'.bin2hex(random_bytes(12));
    $headers=[
        'Date: '.date(DATE_RFC2822),
        'From: Himachal Stay <'.$from.'>',
        'To: <'.$recipient.'>',
        'Reply-To: '.($replyTo?:$from),
        'Subject: =?UTF-8?B?'.base64_encode($subject).'?=',
        'Message-ID: <'.bin2hex(random_bytes(12)).'@himachalstay.in>',
        'MIME-Version: 1.0',
        'Content-Type: multipart/alternative; boundary="'.$boundary.'"',
    ];
    $plain=trim(preg_replace('/\s+/',' ',strip_tags(str_replace(['<br>','<br/>','<br />'],"\n",$html))));
    $message=implode("\r\n",$headers)."\r\n\r\n";
    $message.='--'.$boundary."\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n".chunk_split(base64_encode($plain));
    $message.='--'.$boundary."\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n".chunk_split(base64_encode($html));
    $message.='--'.$boundary."--\r\n";
    $message=preg_replace('/(?m)^\./','..',$message);
    fwrite($socket,$message."\r\n.\r\n");
    hs_smtp_read($socket,[250]);
    hs_smtp_command($socket,'QUIT',[221]);
    fclose($socket);
    return true;
}
