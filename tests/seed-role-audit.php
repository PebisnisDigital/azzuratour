<?php
if(getenv('APP_ENV')!=='testing'||getenv('DB_DATABASE')!=='azzura_audit'||getenv('DB_HOST')!=='127.0.0.1')exit(1);
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
if(DB::table('portal_admin_accounts')->where('role','superadmin')->count()!==2)throw new RuntimeException('Both owner accounts must be Superadmin');
foreach(['superadmin','admin','editor','marketing','finance','affiliate'] as $role){
 $existing=$role==='superadmin'?DB::table('portal_admin_accounts')->where('role','superadmin')->first():null;
 $data=['name'=>'Audit '.$role,'email'=>$role.'@example.invalid','role'=>$role,'enabled'=>true,'password_hash'=>password_hash('Audit-only-password-123',PASSWORD_BCRYPT),'updated_at'=>now()];
 if($existing)DB::table('portal_admin_accounts')->where('id',$existing->id)->update($data);
 else DB::table('portal_admin_accounts')->insert($data+['created_at'=>now()]);
}
