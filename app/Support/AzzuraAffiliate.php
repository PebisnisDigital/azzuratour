<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class AzzuraAffiliate {
 public static function account(Request $r) {
  $id=$r->session()->get('duta_id');if(!$id)return null;
  $a=DB::table('affiliate_accounts')->join('affiliate_applications','affiliate_applications.id','=','affiliate_accounts.application_id')->where('affiliate_accounts.id',$id)->where('affiliate_accounts.enabled',true)->where('affiliate_applications.status','approved')->select('affiliate_accounts.*','affiliate_applications.name')->first();
  if(!$a||!$a->password_hash||(int)$a->auth_version!==(int)$r->session()->get('duta_version')){$r->session()->forget(['duta_id','duta_version']);return null;}
  return $a;
 }
 public static function referral(Request $r) {
  $code=$r->cookie('azzura_ref');
  if(!is_string($code)||!preg_match('/^[a-z0-9-]{3,32}$/',$code))return null;
  return DB::table('affiliate_accounts')->join('affiliate_applications','affiliate_applications.id','=','affiliate_accounts.application_id')->where('affiliate_accounts.code',$code)->where('affiliate_accounts.enabled',true)->whereNotNull('affiliate_accounts.password_hash')->where('affiliate_applications.status','approved')->select('affiliate_accounts.id','affiliate_accounts.code')->first();
 }
 public static function statuses(): array {return ['new'=>'Baru','contacted'=>'Dihubungi','interested'=>'Berminat','closed'=>'Selesai','cancelled'=>'Tidak lanjut'];}
 public static function issue(int $id,bool $reset=false): ?string {
  return DB::transaction(function()use($id,$reset){
   $app=DB::table('affiliate_applications')->where('id',$id)->lockForUpdate()->first();abort_unless($app,404);
   if($app->status!=='approved')throw ValidationException::withMessages(['status'=>'Setujui pengajuan terlebih dahulu.']);
   $a=DB::table('affiliate_accounts')->where('application_id',$id)->lockForUpdate()->first();
   if($a&&!$reset){DB::table('affiliate_accounts')->where('id',$a->id)->update(['enabled'=>true,'updated_at'=>now()]);return null;}
   $email=strtolower(trim($app->email));
   if(!$a&&DB::table('affiliate_accounts')->where('email',$email)->exists())throw ValidationException::withMessages(['status'=>'Email sudah digunakan akun Duta lain. Periksa duplikasi pengajuan.']);
   $token=Str::random(64);$data=['activation_hash'=>hash('sha256',$token),'activation_expires_at'=>now()->addHours(24),'updated_at'=>now()];
   if($a){DB::table('affiliate_accounts')->where('id',$a->id)->update($data+['auth_version'=>DB::raw('auth_version + 1')]);}
   else {
    $code='duta-'.Str::lower(Str::random(12));
    DB::table('affiliate_accounts')->insert($data+['application_id'=>$id,'email'=>$email,'code'=>$code,'enabled'=>true,'created_at'=>now()]);
   }
   return url('/duta/aktivasi').'#'.$token;
  });
 }
}
class AzzuraDutaGate {
 public function handle(Request $r,\Closure $next){
  if(!AzzuraAffiliate::account($r))return redirect('/duta/login');
  return $next($r)->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow')->header('Referrer-Policy','no-referrer');
 }
}
