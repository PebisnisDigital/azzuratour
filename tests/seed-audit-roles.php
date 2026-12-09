<?php
if(getenv('APP_ENV')!=='testing'||getenv('DB_DATABASE')!=='azzura_audit'||getenv('DB_HOST')!=='127.0.0.1')exit(1);
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
$a=DB::table('portal_admin_accounts')->where('role','superadmin')->first();
if(!$a)exit(2);
DB::table('portal_admin_accounts')->where('id',$a->id)->update(['name'=>'Audit Owner','email'=>'owner@example.invalid','password_hash'=>password_hash('Audit-owner-only-123',PASSWORD_BCRYPT),'enabled'=>true]);
