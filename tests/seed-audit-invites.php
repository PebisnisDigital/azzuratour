<?php
if(getenv('APP_ENV')!=='testing'||getenv('DB_DATABASE')!=='azzura_audit'||getenv('DB_HOST')!=='127.0.0.1')exit(1);
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
foreach([['admin','a'],['admin','b'],['duta','c'],['duta','d']] as [$role,$letter]){
 $id=$role==='admin'?DB::table('portal_admin_accounts')->insertGetId(['name'=>'Audit '.$letter,'created_at'=>now(),'updated_at'=>now()]):null;
 DB::table('portal_invitations')->insert(['role'=>$role,'label'=>'Audit '.$letter,'token_hash'=>hash('sha256',str_repeat($letter,64)),'admin_id'=>$id,'expires_at'=>now()->addDay(),'created_at'=>now(),'updated_at'=>now()]);
}
