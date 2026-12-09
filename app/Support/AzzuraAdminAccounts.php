<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class AzzuraAdminAccounts {
 public static function configured():bool{return DB::table('admin_accounts')->where('enabled',true)->exists()||((bool)env('AZZURA_ADMIN_EMAIL')&&strlen((string)env('AZZURA_ADMIN_PASSWORD'))>=12);}
 public static function authenticate(string $email,string $password):?array{
  $email=strtolower(trim($email));
  $a=DB::table('admin_accounts')->where('email',$email)->first();
  if($a){if(!$a->enabled||!password_verify($password,$a->password_hash))return null;return ['azzura_admin'=>true,'azzura_admin_id'=>$a->id,'azzura_admin_version'=>$a->auth_version,'azzura_admin_name'=>$a->name];}
  $legacyEmail=(string)env('AZZURA_ADMIN_EMAIL');$legacyPassword=(string)env('AZZURA_ADMIN_PASSWORD');
  if(!$legacyEmail||strlen($legacyPassword)<12||!hash_equals(strtolower($legacyEmail),$email)||!hash_equals($legacyPassword,$password))return null;
  return ['azzura_admin'=>true,'azzura_admin_name'=>'Administrator'];
 }
 public static function active(Request $r):bool{
  if(!$r->session()->get('azzura_admin'))return false;
  $id=$r->session()->get('azzura_admin_id');if(!$id)return true; // Preserve existing legacy admin sessions.
  $a=DB::table('admin_accounts')->where('id',$id)->where('enabled',true)->first();
  if(!$a||(int)$a->auth_version!==(int)$r->session()->get('azzura_admin_version')){$r->session()->forget(['azzura_admin','azzura_admin_id','azzura_admin_version','azzura_admin_name']);return false;}
  return true;
 }
 public static function changePassword(Request $r):void{
  $id=$r->session()->get('azzura_admin_id');abort_unless($id,403);
  $v=$r->validate(['current_password'=>'required|string|max:200','password'=>'required|string|min:14|max:72|confirmed']);
  DB::transaction(function()use($r,$id,$v){
   $a=DB::table('admin_accounts')->where('id',$id)->where('enabled',true)->lockForUpdate()->first();
   abort_unless($a,403);
   if(!password_verify($v['current_password'],$a->password_hash))throw \Illuminate\Validation\ValidationException::withMessages(['current_password'=>'Password lama tidak sesuai.']);
   DB::table('admin_accounts')->where('id',$id)->update(['password_hash'=>password_hash($v['password'],PASSWORD_BCRYPT,['cost'=>12]),'auth_version'=>$a->auth_version+1,'updated_at'=>now()]);
   $r->session()->regenerate();$r->session()->put('azzura_admin_version',$a->auth_version+1);
  });
 }
}
