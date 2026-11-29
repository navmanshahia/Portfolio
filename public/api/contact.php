<?php
header('Content-Type: application/json');
function fail($code,$message){http_response_code($code);echo json_encode(['error'=>$message]);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST')fail(405,'Method not allowed.');
if((int)($_SERVER['CONTENT_LENGTH']??0)>16000)fail(413,'Message too large.');
$d=json_decode(file_get_contents('php://input'),true);if(!is_array($d)||!empty($d['website']))fail(400,'Invalid request.');
foreach(['name','email','message'] as $k){if(!isset($d[$k])||!is_string($d[$k]))fail(400,'Please complete all fields.');$d[$k]=trim($d[$k]);}
if(!$d['name']||strlen($d['name'])>100||!filter_var($d['email'],FILTER_VALIDATE_EMAIL)||strlen($d['email'])>254||!$d['message']||strlen($d['message'])>2000)fail(400,'Please check your details.');
$dir=dirname(__DIR__,2).'/storage';if(!is_dir($dir)&&!mkdir($dir,0700,true))fail(500,'Storage unavailable.');
$f=fopen($dir.'/messages.jsonl','c+');if(!$f||!flock($f,LOCK_EX))fail(500,'Please try again.');
$ip=hash('sha256',$_SERVER['REMOTE_ADDR']??'unknown');$recent=0;while(($line=fgets($f))!==false){$row=json_decode($line,true);if(($row['ip']??'')===$ip&&($row['time']??0)>time()-3600)$recent++;}if($recent>=5){fclose($f);fail(429,'Please try again later.');}
$entry=['time'=>time(),'ip'=>$ip,'name'=>$d['name'],'email'=>$d['email'],'message'=>$d['message']];fseek($f,0,SEEK_END);$encoded=json_encode($entry,JSON_INVALID_UTF8_SUBSTITUTE)."\n";$ok=fwrite($f,$encoded)===strlen($encoded);fflush($f);fclose($f);if(!$ok)fail(500,'Unable to save your note.');$to=getenv('PORTFOLIO_NOTIFY_EMAIL');$from=getenv('PORTFOLIO_FROM_EMAIL');if(filter_var($to,FILTER_VALIDATE_EMAIL)&&filter_var($from,FILTER_VALIDATE_EMAIL)){ $body="New portfolio correspondence\n\nName: ".$d['name']."\nEmail: ".$d['email']."\n\n".$d['message'];$sent=mail($to,'New portfolio correspondence',$body,['From'=>$from,'Reply-To'=>$d['email'],'Content-Type'=>'text/plain; charset=UTF-8']);if(!$sent)error_log('Portfolio: notification mail failed');}else{error_log('Portfolio: notification email configuration missing');}echo json_encode(['ok'=>true]);