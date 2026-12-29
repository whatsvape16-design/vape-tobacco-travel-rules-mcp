<?php
declare(strict_types=1);
ini_set('display_errors','0');
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
function result($code,$body){http_response_code($code);echo json_encode($body,JSON_UNESCAPED_UNICODE);exit;}

set_exception_handler(function($e){result(503,['error'=>'Review inbox unavailable. Try again later.']);});
if($_SERVER['REQUEST_METHOD']==='OPTIONS'){http_response_code(204);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST') result(405,['error'=>'Submit by POST only. Reviews are private.']);
if((int)($_SERVER['CONTENT_LENGTH']??0)>16384)result(413,['error'=>'Request too large']);
$mime=strtolower(trim(explode(';',$_SERVER['CONTENT_TYPE']??'')[0]));
$raw=file_get_contents('php://input',false,null,0,16385);
if(strlen($raw)>16384)result(413,['error'=>'Request too large']);
if($mime==='application/json') $body=json_decode($raw,true,8);
elseif($mime==='application/x-www-form-urlencoded') $body=$_POST;
else result(415,['error'=>'Use application/json or application/x-www-form-urlencoded.']);
define('TML_INBOX',true);
require __DIR__.'/inbox.php';
[$status,$reply]=travel_review($body);
if($status===429)header('Retry-After: 3600');
result($status,$reply);
