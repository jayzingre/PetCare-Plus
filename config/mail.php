<?php
/* Optional Gmail SMTP for the internship reset-code flow.
   Set these in this file (or environment variables) to send real Gmail codes:
   PETCARE_GMAIL = your Gmail address
   PETCARE_GMAIL_APP_PASSWORD = your 16-character Google App Password
*/
function petcare_mail_config(){
  return [
    'host'=>'smtp.gmail.com','port'=>587,
    'user'=>getenv('PETCARE_GMAIL') ?: '',
    'pass'=>getenv('PETCARE_GMAIL_APP_PASSWORD') ?: ''
  ];
}
function petcare_send_code($to,$code){
  $c=petcare_mail_config();
  if(!$c['user'] || !$c['pass']) return false;
  $fp=@stream_socket_client('tcp://'.$c['host'].':'.$c['port'],$errno,$errstr,15);
  if(!$fp) return false;
  stream_set_timeout($fp,15);
  $read=function()use($fp){$out='';while(($line=fgets($fp,515))!==false){$out.=$line;if(isset($line[3])&&$line[3]===' ')break;}return $out;};
  $send=function($cmd)use($fp,$read){fwrite($fp,$cmd."\r\n");return $read();};
  $read(); $send('EHLO localhost'); $send('STARTTLS');
  $crypto=stream_socket_enable_crypto($fp,true,STREAM_CRYPTO_METHOD_TLS_CLIENT); if(!$crypto){fclose($fp);return false;}
  $send('EHLO localhost'); $r=$send('AUTH LOGIN'); if(strpos($r,'334')===false){fclose($fp);return false;}
  $r=$send(base64_encode($c['user'])); if(strpos($r,'334')===false){fclose($fp);return false;}
  $r=$send(base64_encode($c['pass'])); if(strpos($r,'235')===false){fclose($fp);return false;}
  $send('MAIL FROM:<'.$c['user'].'>'); $send('RCPT TO:<'.$to.'>'); $send('DATA');
  $subject='PetCare+ password reset code';
  $body="Your PetCare+ verification code is: {$code}\r\n\r\nThis code expires in 10 minutes. If you did not request a reset, ignore this email.";
  $msg="From: PetCare+ <{$c['user']}>\r\nTo: <{$to}>\r\nSubject: {$subject}\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n\r\n{$body}\r\n.";
  $r=$send($msg);$send('QUIT');fclose($fp);return strpos($r,'250')!==false;
}
?>
