<?php
declare(strict_types=1);
$root=dirname(__DIR__).'/azzura-private';
$expected=trim((string)@file_get_contents($root.'/preview-password'));
$user=$_SERVER['PHP_AUTH_USER']??'';
$password=$_SERVER['PHP_AUTH_PW']??'';
if ($user==='' && preg_match('/^Basic (.+)$/i',$_SERVER['HTTP_AUTHORIZATION']??$_SERVER['REDIRECT_HTTP_AUTHORIZATION']??'',$m)) {
    $decoded=base64_decode($m[1],true);
    if(is_string($decoded)&&str_contains($decoded,':')) [$user,$password]=explode(':',$decoded,2);
}
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: private, no-store');
if($expected==='' || !hash_equals('azzura-preview',$user) || !hash_equals($expected,$password)){
    header('WWW-Authenticate: Basic realm="Azzura private preview"');
    http_response_code(401); exit('Private preview');
}
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH);
$method=$_SERVER['REQUEST_METHOD']??'GET';
if(!in_array($method,['GET','HEAD'],true)&&!($method==='POST'&&in_array($path,['/admin/login','/admin/logout'],true))){
    http_response_code(403); exit('Preview read-only: business changes disabled until cutover.');
}
if(preg_match('~^/(?:r/|akses/|konsultasi(?:/|$)|admin/seo-integrations/callback(?:/|$))~',$path??'')){
    http_response_code(403); exit('Preview: external actions disabled.');
}
define('LARAVEL_START',microtime(true));
$appRoot=$root.'/releases/920ed2f7aa37af8c1b6dae5365500b3001c8d85b';
require $appRoot.'/vendor/autoload.php';
$app=require $appRoot.'/bootstrap/app.php';
$app->usePublicPath(__DIR__);
$app->handleRequest(Illuminate\Http\Request::capture());
