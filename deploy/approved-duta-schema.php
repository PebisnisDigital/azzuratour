<?php
// Explicitly approved 2026-12-12: Azzura Tour only; Notification read-state table. Prior claims and CRM approvals consumed.
// Never run arbitrary pending migrations, and never expose backup data or credentials.
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
function ensure($condition,string $message):void{if(!$condition)throw new RuntimeException($message);}
$stage='bootstrap';
try{
 $mode=$argv[1]??'';ensure(in_array($mode,['prepare','apply'],true),'Invalid migration phase');
 $expected='u776350088_azzuratour';
 $migration='2026_12_12_100000_create_duta_notification_reads';
 $stage='database-target';
 $db=DB::connection();
 ensure($db->getDriverName()==='mysql'&&$db->getDatabaseName()===$expected,'Unexpected database target');
 ensure(DB::selectOne('SELECT DATABASE() AS db')->db===$expected,'Unexpected connected database');
 ensure(config('app.url')==='https://azzuratour.com','Unexpected application target');
 $root=realpath(__DIR__.'/../../..');
 $allowed=realpath(getenv('HOME').'/domains/azzuratour.com/azzura-private');
 ensure($root!==false&&$root===$allowed,'Unexpected private release root');
 $stage='pending-migration';
 $work=realpath($argv[2]??'');
 ensure($work!==false&&dirname($work)===$root&&str_starts_with(basename($work),'.switch-')&&!is_link($work),'Invalid private work directory');
 $ran=DB::table('migrations')->pluck('migration')->all();
 $files=array_map(fn($f)=>basename($f,'.php'),glob(database_path('migrations/*.php')));
 $pending=array_values(array_diff($files,$ran));sort($pending);
 ensure($pending===[$migration],'Pending migration set is not exactly the approved migration');
 $migrationFile=file_get_contents(database_path('migrations/'.$migration.'.php'));
 ensure(is_string($migrationFile)&&sha1('blob '.strlen($migrationFile)."\0".$migrationFile)==='21ed3955ed17ad097e97e9f76419970d55f3b949','Approved migration content changed');
 ensure(!Schema::hasTable('duta_notification_reads'),'Target table unexpectedly already exists');
 $stage='existing-tables';
 $tables=array_map(fn($row)=>array_values((array)$row)[0],DB::select('SHOW FULL TABLES WHERE Table_type = \'BASE TABLE\''));
 ensure(in_array('jamaah_transactions',$tables,true)&&in_array('affiliate_accounts',$tables,true)&&in_array('migrations',$tables,true)&&in_array('duta_jamaah_claims',$tables,true)&&in_array('duta_crm_events',$tables,true),'Expected existing tables missing');
 $stage='private-backup-path';
 $dir=$root.'/schema-backups';
 ensure(!is_link($dir),'Unsafe backup directory');
 if(!is_dir($dir))ensure(mkdir($dir,0700),'Could not create private backup directory');
 ensure(realpath($dir)===$dir,'Unexpected backup path');chmod($dir,0700);
 if($mode==='prepare'){
  $stage='backup-credentials';
  $cfg=$db->getConfig();
  $options=['host'=>$cfg['host']??null,'port'=>(string)($cfg['port']??3306),'user'=>$cfg['username']??null,'password'=>(string)($cfg['password']??'')];
  if(!empty($cfg['unix_socket']))$options['socket']=$cfg['unix_socket'];
  $cnf="[client]\n";
  foreach($options as $key=>$value){
   ensure(is_string($value)&&!preg_match('/[\x00\r\n]/',$value),'Unsupported database option');
   $cnf.=$key.'="'.str_replace(['\\','"'],['\\\\','\\"'],$value).'"'."\n";
  }
  $file=$work.'/db.cnf';ensure(!file_exists($file)&&!is_link($file),'Credential file already exists');
  $fp=fopen($file,'xb');ensure($fp!==false,'Could not create private credential file');
  chmod($file,0600);$written=fwrite($fp,$cnf);fclose($fp);ensure($written===strlen($cnf),'Credential file incomplete');
  unset($cnf,$options,$cfg);
  echo "PASS: approved database and migration confirmed; private backup configuration prepared\n";exit(0);
 }
 $stage='backup-verification';
 $source=$work.'/db.sql';
 ensure(is_file($source)&&!is_link($source)&&filesize($source)>0,'Database dump missing');
 $name=$dir.'/azzuratour-before-notifications-'.gmdate('Ymd-His').'-'.bin2hex(random_bytes(4)).'.sql';
 ensure(!file_exists($name)&&!is_link($name),'Backup already exists');
 ensure(copy($source,$name),'Could not retain private backup');chmod($name,0600);
 $fp=fopen($name,'rb');ensure($fp!==false,'Backup cannot be read');
 $found=[];$finished=false;
 while(($line=fgets($fp))!==false){if(preg_match('/^CREATE TABLE `([^`]+)`/',$line,$m))$found[]=$m[1];if(str_starts_with($line,'-- Dump completed on '))$finished=true;}
 fclose($fp);
 ensure($finished&&!array_diff($tables,$found),'Backup verification failed: incomplete dump or missing tables');
 $hash=hash_file('sha256',$name);ensure(is_string($hash)&&strlen($hash)===64,'Backup checksum unavailable');
 file_put_contents($name.'.sha256',$hash."  ".basename($name)."\n",LOCK_EX);chmod($name.'.sha256',0600);
 ensure(hash_file('sha256',$name)===$hash,'Backup checksum mismatch');
 echo 'PASS: fresh Azzura database backup verified; '.count($tables).' existing tables; '.filesize($name)." bytes\n";
 $stage='approved-migration';
 $status=Artisan::call('migrate',['--path'=>'database/migrations/'.$migration.'.php','--force'=>true]);
 ensure($status===0&&Schema::hasTable('duta_notification_reads')&&DB::table('migrations')->where('migration',$migration)->exists(),'Approved migration did not complete');
 foreach($tables as $table)ensure(Schema::hasTable($table),'Existing table missing after migration');
 ensure(DB::table('duta_notification_reads')->count()===0,'New table unexpectedly contains records');
 echo "PASS: only approved Duta notification reads migration applied; existing tables retained\n";
 }catch(Throwable $e){
 // Never print arbitrary exception messages that could contain DB details.
 fwrite(STDERR,"STOP: approved migration failed at ".$stage." (".get_class($e).", line ".$e->getLine()."). No automatic destructive rollback.\n");exit(3);
 }

