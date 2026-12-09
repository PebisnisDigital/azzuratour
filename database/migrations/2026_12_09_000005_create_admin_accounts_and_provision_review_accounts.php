<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void{
  if(!Schema::hasTable('admin_accounts'))Schema::create('admin_accounts',function(Blueprint $t){$t->id();$t->string('email',150)->unique();$t->string('name',100);$t->string('password_hash');$t->boolean('enabled')->default(true);$t->unsignedInteger('auth_version')->default(1);$t->timestamps();});
  $seeds=[];
  foreach(['VINI'=>'Vini','KLIEN'=>'Klien Azzura'] as $key=>$name){
   $password=(string)env('AZZURA_PROVISION_'.$key.'_ADMIN_HASH','');$token=(string)env('AZZURA_PROVISION_'.$key.'_DUTA_HASH','');
   if($password===''&&$token==='')continue;
   if(!preg_match('/^\$2[aby]\$12\$[.\/A-Za-z0-9]{53}$/D',$password)||!preg_match('/^[a-f0-9]{64}$/D',$token))throw new \RuntimeException('Invalid account provisioning configuration.');
   $seeds[]=[$key,$name,$password,$token];
  }
  DB::transaction(function()use($seeds){
   foreach($seeds as [$key,$name,$password,$token]){
    $prefix=strtolower($key);$email=$prefix.'.admin@azzuratour.test';$dutaEmail=$prefix.'.duta@azzuratour.test';$code=$prefix==='vini'?'vini-azzura':'klien-azzura';
    if(DB::table('admin_accounts')->where('email',$email)->exists()||strtolower((string)env('AZZURA_ADMIN_EMAIL'))===$email)throw new \RuntimeException('Admin login ID already exists.');
    if(DB::table('affiliate_accounts')->where('email',$dutaEmail)->orWhere('code',$code)->exists()||DB::table('affiliate_code_aliases')->where('code',$code)->exists())throw new \RuntimeException('Duta login ID or code already exists.');
    DB::table('admin_accounts')->insert(['email'=>$email,'name'=>$name,'password_hash'=>$password,'enabled'=>true,'created_at'=>now(),'updated_at'=>now()]);
    $app=DB::table('affiliate_applications')->insertGetId(['name'=>$name,'nickname'=>$name,'whatsapp'=>'','email'=>$dutaEmail,'city'=>'','source'=>'Provisioning akun internal oleh pengelola','status'=>'approved','consented_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
    $id=DB::table('affiliate_accounts')->insertGetId(['application_id'=>$app,'email'=>$dutaEmail,'code'=>$code,'enabled'=>true,'admin_note'=>'Akun akses internal. Email ini ID login, bukan alamat email aktif. Lengkapi kontak asli dan verifikasi sebelum pencairan.','magic_hash'=>$token,'magic_expires_at'=>now()->addHours(24),'created_at'=>now(),'updated_at'=>now()]);
    DB::table('affiliate_code_aliases')->insert(['code'=>$code,'affiliate_id'=>$id,'created_at'=>now()]);
   }
  });
 }
 public function down():void{throw new \RuntimeException('Account provisioning is intentionally irreversible; disable accounts instead.');}
};
