<?php
// Explicitly approved 2026-12-12: Azzura Tour only; one additive migration.
// Never run arbitrary pending migrations, and never expose backup data or credentials.
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
function ensure($condition,string $message):void{if(!$condition)throw new RuntimeException($message);}
try{
 $expected='u776350088_azzuratour';
 $migration='2026_12_12_080000_create_duta_jamaah_claims';
 $db=DB::connection();
 ensure($db->getDriverName()==='mysql'&&$db->getDatabaseName()===$expected,'Unexpected database target');
 ensure(DB::selectOne('SELECT DATABASE() AS db')->db===$expected,'Unexpected connected database');
 ensure(config('app.url')==='https://azzuratour.com','Unexpected application target');
 $root=realpath(__DIR__.'/../../..');
 $allowed=realpath(getenv('HOME').'/domains/azzuratour.com/azzura-private');
 ensure($root!==false&&$root===$allowed,'Unexpected private release root');
 $ran=DB::table('migrations')->pluck('migration')->all();
 $files=array_map(fn($f)=>basename($f,'.php'),glob(database_path('migrations/*.php')));
 $pending=array_values(array_diff($files,$ran));sort($pending);
 ensure($pending===[$migration],'Pending migration set is not exactly the approved migration');
 $migrationFile=file_get_contents(database_path('migrations/'.$migration.'.php'));
 ensure(is_string($migrationFile)&&sha1('blob '.strlen($migrationFile)."\0".$migrationFile)==='d2c7024510324113844f357ff5e421ffd07b9454','Approved migration content changed');
 ensure(!Schema::hasTable('duta_jamaah_claims'),'Target table unexpectedly already exists');
 $tables=array_map(fn($row)=>array_values((array)$row)[0],DB::select('SHOW FULL TABLES WHERE Table_type = \'BASE TABLE\''));
 ensure(in_array('jamaah_transactions',$tables,true)&&in_array('affiliate_accounts',$tables,true)&&in_array('migrations',$tables,true),'Expected existing tables missing');
 $dir=$root.'/schema-backups';
 ensure(!is_link($dir),'Unsafe backup directory');
 if(!is_dir($dir))ensure(mkdir($dir,0700),'Could not create private backup directory');
 ensure(realpath($dir)===$dir,'Unexpected backup path');chmod($dir,0700);
 $name=$dir.'/azzuratour-before-duta-'.gmdate('Ymd-His').'-'.bin2hex(random_bytes(4)).'.sql';
 $err=$name.'.stderr';
 $cfg=$db->getConfig();
 ensure(is_string($cfg['host']??null)&&is_string($cfg['username']??null),'Unsupported DB configuration');
 $dump=$argv[1]??'';
 ensure(in_array(basename($dump),['mysqldump','mariadb-dump'],true)&&is_executable($dump),'Database dump binary not available');
 $args=[$dump,'--host='.$cfg['host'],'--port='.($cfg['port']??3306),'--user='.$cfg['username'],'--single-transaction','--quick','--skip-lock-tables','--no-tablespaces','--hex-blob',$expected];
 if(!empty($cfg['unix_socket']))array_splice($args,1,0,['--socket='.$cfg['unix_socket']]);
 $env=getenv();$env['MYSQL_PWD']=(string)($cfg['password']??'');
 $proc=proc_open($args,[0=>['file','/dev/null','r'],1=>['file',$name,'x'],2=>['file',$err,'x']],$pipes,null,$env);
 unset($env);
 ensure(is_resource($proc),'Could not start database backup');$exit=proc_close($proc);
 chmod($name,0600);chmod($err,0600);
 ensure($exit===0&&filesize($name)>0,'Database backup failed; private error log retained');
 $fp=fopen($name,'rb');ensure($fp!==false,'Backup cannot be read');
 $found=[];$finished=false;
 while(($line=fgets($fp))!==false){if(preg_match('/^CREATE TABLE `([^`]+)`/',$line,$m))$found[]=$m[1];if(str_starts_with($line,'-- Dump completed on '))$finished=true;}
 fclose($fp);
 ensure($finished&&!array_diff($tables,$found),'Backup verification failed: incomplete dump or missing tables');
 $hash=hash_file('sha256',$name);ensure(is_string($hash)&&strlen($hash)===64,'Backup checksum unavailable');
 file_put_contents($name.'.sha256',$hash."  ".basename($name)."\n",LOCK_EX);chmod($name.'.sha256',0600);
 ensure(hash_file('sha256',$name)===$hash,'Backup checksum mismatch');
 echo 'PASS: fresh Azzura database backup verified; '.count($tables).' existing tables; '.filesize($name)." bytes\n";
 $status=Artisan::call('migrate',['--path'=>'database/migrations/'.$migration.'.php','--force'=>true]);
 ensure($status===0&&Schema::hasTable('duta_jamaah_claims')&&DB::table('migrations')->where('migration',$migration)->exists(),'Approved migration did not complete');
 foreach($tables as $table)ensure(Schema::hasTable($table),'Existing table missing after migration');
 ensure(DB::table('duta_jamaah_claims')->count()===0,'New table unexpectedly contains records');
 echo "PASS: only approved Duta claims migration applied; existing tables retained\n";
}catch(Throwable $e){fwrite(STDERR,"STOP: approved migration or backup verification failed (".get_class($e)."). No automatic destructive rollback.\n");exit(3);}
