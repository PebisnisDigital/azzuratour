<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
class AzzuraPortalAccounts {
 public static function configured():bool {
  return self::legacyConfigured()||DB::table('portal_admin_accounts')->where('enabled',true)->exists();
 }
 private static function legacyConfigured():bool{return strlen((string)env('AZZURA_ADMIN_PASSWORD'))>=12&&(bool)env('AZZURA_ADMIN_EMAIL');}
 public static function validSession(Request $r):bool{
  if(!$r->session()->get('azzura_admin'))return false;
  $id=$r->session()->get('azzura_admin_id');
  if(!$id)return self::legacyConfigured();
  $a=DB::table('portal_admin_accounts')->where('id',$id)->where('enabled',true)->first();
  if(!$a||(int)$a->auth_version!==(int)$r->session()->get('azzura_admin_version')){$r->session()->forget(['azzura_admin','azzura_admin_id','azzura_admin_version','azzura_admin_name']);return false;}
  return true;
 }
 public static function signIn(Request $r,?object $a=null):void{
  $r->session()->invalidate();$r->session()->regenerateToken();
  $r->session()->put(['azzura_admin'=>true,'azzura_admin_name'=>$a->name??'Administrator']);
  if($a)$r->session()->put(['azzura_admin_id'=>$a->id,'azzura_admin_version'=>$a->auth_version]);
 }
 public static function login(Request $r){
  $v=$r->validate(['email'=>'required|email|max:150','password'=>'required|string|max:200']);$email=strtolower(trim($v['email']));
  $a=DB::table('portal_admin_accounts')->where('email',$email)->first();
  if($a&&$a->enabled&&$a->password_hash&&password_verify($v['password'],$a->password_hash)){self::signIn($r,$a);return redirect('/admin');}
  if(!$a&&self::legacyConfigured()&&hash_equals(strtolower((string)env('AZZURA_ADMIN_EMAIL')),$email)&&hash_equals((string)env('AZZURA_ADMIN_PASSWORD'),$v['password'])){self::signIn($r);return redirect('/admin');}
  return back()->withErrors(['email'=>'Kredensial tidak valid atau akun belum diaktifkan.'])->withInput(['email'=>$v['email']]);
 }
 public static function resetPassword(Request $r){
  $v=$r->validate(['token'=>'required|string|regex:/^[a-f0-9]{64}$/D','email'=>'required|email|max:150','password'=>'required|string|min:12|max:72|confirmed']);
  $email=strtolower(trim($v['email']));
  if(strlen($v['password'])>72)throw ValidationException::withMessages(['password'=>'Password maksimal 72 byte.']);
  DB::transaction(function()use($v,$email){
   $invite=DB::table('portal_invitations')->where('token_hash',hash('sha256',$v['token']))->where('role','reset-admin')->whereNull('used_at')->where('expires_at','>',now())->lockForUpdate()->first();
   if(!$invite)throw ValidationException::withMessages(['token'=>'Link pemulihan tidak valid, sudah digunakan atau kedaluwarsa.']);
   $a=DB::table('portal_admin_accounts')->where('id',$invite->admin_id)->where('enabled',true)->lockForUpdate()->first();
   if(!$a||$email!=='cuanify25@gmail.com'||$invite->label!=='Pemulihan Admin Teh Vini'||strtolower(trim((string)env('AZZURA_ADMIN_EMAIL')))===$email||DB::table('portal_admin_accounts')->where('email',$email)->where('id','!=',$a->id)->exists())throw ValidationException::withMessages(['email'=>'Akun tidak cocok dengan undangan pemulihan. Hubungi pengelola.']);
   DB::table('portal_admin_accounts')->where('id',$a->id)->update(['email'=>$email,'password_hash'=>password_hash($v['password'],PASSWORD_BCRYPT),'auth_version'=>DB::raw('auth_version + 1'),'updated_at'=>now()]);
   DB::table('portal_invitations')->where('id',$invite->id)->update(['used_at'=>now(),'updated_at'=>now()]);
  },3);
  $r->session()->invalidate();$r->session()->regenerateToken();
  return response()->json(['redirect'=>'/admin/login'])->header('Cache-Control','no-store, private');
 }
 public static function activate(Request $r,string $role){
  abort_unless(in_array($role,['admin','duta'],true),404);
  $v=$r->validate(['token'=>'required|string|regex:/^[a-f0-9]{64}$/D','name'=>'required|string|max:100','email'=>'required|email|max:150','password'=>$role==='admin'?'required|string|min:12|max:72|confirmed':'nullable','whatsapp'=>$role==='duta'?'required|string|max:24':'nullable','code'=>$role==='duta'?'nullable|string|regex:/^[a-z0-9][a-z0-9-]{2,31}$/D':'nullable','confirmed'=>'accepted']);
  $email=strtolower(trim($v['email']));if($role==='admin'&&strlen($v['password'])>72)throw ValidationException::withMessages(['password'=>'Password maksimal 72 byte.']);
  $account=DB::transaction(function()use($r,$v,$role,$email){
   $invite=DB::table('portal_invitations')->where('token_hash',hash('sha256',$v['token']))->where('role',$role)->whereNull('used_at')->where('expires_at','>',now())->lockForUpdate()->first();
   if(!$invite)throw ValidationException::withMessages(['token'=>'Undangan tidak valid, sudah digunakan atau kedaluwarsa.']);
   if($role==='admin'){
    $id=(int)$invite->admin_id;
    $row=DB::table('portal_admin_accounts')->where('id',$id)->where('enabled',false)->lockForUpdate()->first();
    if(!$row||$row->password_hash)throw ValidationException::withMessages(['token'=>'Akun sudah diaktifkan.']);
    if($row->email&&$email!==strtolower(trim($row->email)))throw ValidationException::withMessages(['email'=>'Gunakan email yang tercantum dalam undangan admin.']);
    if($email===strtolower(trim((string)env('AZZURA_ADMIN_EMAIL')))||DB::table('portal_admin_accounts')->where('email',$email)->where('id','!=',$id)->exists())throw ValidationException::withMessages(['email'=>'Email sudah dipakai admin. Pilih email login lain.']);
    DB::table('portal_admin_accounts')->where('id',$id)->update(['name'=>$v['name'],'email'=>$email,'password_hash'=>password_hash($v['password'],PASSWORD_BCRYPT),'enabled'=>true,'updated_at'=>now()]);
    $a=DB::table('portal_admin_accounts')->where('id',$id)->first();
   }else{
    $r->merge(['enabled'=>1,'confirmed'=>1,'admin_note'=>'Akun undangan pribadi: '.$invite->label]);
    $id=AzzuraDutaManual::save($r);
    $a=DB::table('affiliate_accounts')->where('id',$id)->first();
   }
   DB::table('portal_invitations')->where('id',$invite->id)->update(['used_at'=>now(),'affiliate_id'=>$role==='duta'?$a->id:null,'updated_at'=>now()]);
   return $a;
  },3);
  if($role==='admin')self::signIn($r,$account);
  else{$r->session()->invalidate();$r->session()->regenerateToken();$r->session()->put(['duta_id'=>$account->id,'duta_version'=>$account->auth_version,'duta_until'=>time()+86400*7]);}
  return response()->json(['redirect'=>$role==='admin'?'/admin':'/duta'])->header('Cache-Control','no-store, private')->header('Referrer-Policy','no-referrer');
 }
}
