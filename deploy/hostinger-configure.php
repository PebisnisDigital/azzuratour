<?php
declare(strict_types=1);
try{
 $input=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR);
 $password=base64_decode($input['db'],true);
 $key=base64_decode($input['key'],true);
 if(!is_string($password)||$password===''||!is_string($key)||!str_starts_with($key,'base64:')||strlen((string)base64_decode(substr($key,7),true))!==32)throw new RuntimeException('Invalid config');
 $root=$argv[1];
 require $root.'/vendor/autoload.php';
 $values=['APP_ENV'=>'production','APP_DEBUG'=>'false','APP_URL'=>'https://rainy-lavenderblush-gazelle-28.hostingersite.com','APP_KEY'=>$key,'DB_CONNECTION'=>'mysql','DB_HOST'=>'localhost','DB_PORT'=>'3306','DB_DATABASE'=>'u776350088_azzuratour','DB_USERNAME'=>'u776350088_azzura_admin','DB_PASSWORD'=>$password,'SESSION_DRIVER'=>'file','SESSION_SECURE_COOKIE'=>'true','CACHE_STORE'=>'file','LOG_CHANNEL'=>'single','AZZURA_INDEX_PUBLIC'=>'false'];
 $env='';
 foreach($values as $k=>$v){
  if(str_contains($v,"\n")||str_contains($v,"\r")||str_contains($v,"\0"))throw new RuntimeException('Invalid config');
  $env.=$k.'="'.str_replace(['\\','"','$'],['\\\\','\\"','\\$'],$v).'"'."\n";
 }
 $parsed=Dotenv\Dotenv::parse($env);
 foreach($values as $k=>$v)if(($parsed[$k]??null)!==$v)throw new RuntimeException('Invalid config');
 if(file_exists($root.'/.env')||is_link($root.'/.env'))throw new RuntimeException('Config already exists');
 if(file_put_contents($root.'/.env',$env,LOCK_EX)!==strlen($env))throw new RuntimeException('Write failed');
 chmod($root.'/.env',0600);
 echo "PASS: original APP_KEY and target configuration saved privately\n";
}catch(Throwable $e){fwrite(STDERR,"STOP: private configuration failed; details withheld\n");exit(1);}
