<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class AzzuraAdminRoles {
 const ROLES=['superadmin'=>'Superadmin','admin'=>'Admin','editor'=>'Editor Artikel','marketing'=>'Marketing','finance'=>'Keuangan','affiliate'=>'Pengelola Affiliate'];
 public static function role(Request $r):?string{
  if(!AzzuraPortalAccounts::validSession($r))return null;
  $id=$r->session()->get('azzura_admin_id');
  return $id?DB::table('portal_admin_accounts')->where('id',$id)->value('role'):'superadmin';
 }
 public static function allows(?string $role,string $path,string $method='GET'):bool{
  $path=trim($path,'/');$read=in_array($method,['GET','HEAD'],true);
  if(!isset(self::ROLES[$role]))return false;
  if($path==='admin'||$path==='admin/logout')return true;
  if($role==='superadmin')return true;
  if($path==='admin/seo-integrations'||str_starts_with($path,'admin/seo-integrations/'))return false;
  if($path==='admin/admins'||str_starts_with($path,'admin/admins/'))return false;
  if($role==='admin')return true;
  return match($role){
   'editor'=>$path==='admin/content/article'||str_starts_with($path,'admin/content/article/'),
   'marketing'=>$read&&in_array($path,['admin/analytics','admin/analytics/live'],true),
   'finance'=>$path==='admin/jamaah'||str_starts_with($path,'admin/jamaah/')||$path==='admin/checkout'||str_starts_with($path,'admin/checkout/')||$path==='admin/affiliate/withdrawals'||str_starts_with($path,'admin/affiliate/withdrawals/'),
   'affiliate'=>$path==='admin/affiliate'||$path==='admin/affiliate/new'||$path==='admin/affiliate/programs'||preg_match('~^admin/affiliate/bank-konten(?:/[0-9]+)?$~D',$path)||preg_match('~^admin/affiliate/(?:[0-9]+(?:/magic)?|programs/[0-9]+)$~D',$path),
   default=>false
  };
 }
 public static function landing(?string $role):string{return match($role){'marketing'=>'/admin/analytics','finance'=>'/admin/jamaah','affiliate'=>'/admin/affiliate','editor'=>'/admin/content/article',default=>'/admin/content/article'};}
 public static function rows(){return DB::table('portal_admin_accounts')->select('id','name','email','role','enabled','created_at','updated_at')->selectRaw('CASE WHEN password_hash IS NULL THEN 0 ELSE 1 END as activated')->orderBy('id')->get();}
 public static function audit(){return DB::table('portal_admin_audit as l')->leftJoin('portal_admin_accounts as a','a.id','=','l.actor_id')->leftJoin('portal_admin_accounts as t','t.id','=','l.target_id')->select('l.*','a.name as actor','t.name as target')->orderByDesc('l.id')->limit(30)->get();}
 private static function authorize(Request $r):void{abort_unless(self::role($r)==='superadmin',403);}
 private static function log(Request $r,int $id,string $action,string $detail):void{
  DB::table('portal_admin_audit')->insert(['actor_id'=>$r->session()->get('azzura_admin_id'),'target_id'=>$id,'action'=>$action,'detail'=>$detail,'created_at'=>now()]);
 }
 private static function invite(object $a):string{
  DB::table('portal_invitations')->where('admin_id',$a->id)->where('role','admin')->whereNull('used_at')->update(['expires_at'=>now()->subSecond(),'updated_at'=>now()]);
  $token=bin2hex(random_bytes(32));
  DB::table('portal_invitations')->insert(['role'=>'admin','label'=>$a->name,'token_hash'=>hash('sha256',$token),'admin_id'=>$a->id,'expires_at'=>now()->addDays(7),'created_at'=>now(),'updated_at'=>now()]);
  return url('/akses/aktivasi/admin').'#'.$token;
 }
 public static function create(Request $r):string{
  self::authorize($r);$v=$r->validate(['name'=>'required|string|max:100','email'=>'required|email|max:150','role'=>'required|in:'.implode(',',array_keys(self::ROLES))]);$email=strtolower(trim($v['email']));
  return DB::transaction(function()use($r,$v,$email){
   if($email===strtolower(trim((string)env('AZZURA_ADMIN_EMAIL')))||DB::table('portal_admin_accounts')->where('email',$email)->exists())throw ValidationException::withMessages(['email'=>'Email sudah digunakan.']);
   $id=DB::table('portal_admin_accounts')->insertGetId(['name'=>$v['name'],'email'=>$email,'role'=>$v['role'],'enabled'=>false,'created_at'=>now(),'updated_at'=>now()]);
   $a=DB::table('portal_admin_accounts')->where('id',$id)->first();self::log($r,$id,'create','Role: '.$v['role']);return self::invite($a);
  },3);
 }
 public static function update(Request $r,int $id):void{
  self::authorize($r);$v=$r->validate(['role'=>'required|in:'.implode(',',array_keys(self::ROLES)),'enabled'=>'required|in:0,1']);
  DB::transaction(function()use($r,$id,$v){
   $rows=DB::table('portal_admin_accounts')->orderBy('id')->lockForUpdate()->get();$a=$rows->firstWhere('id',$id);abort_unless($a,404);
   $actor=$r->session()->get('azzura_admin_id');if($actor){$current=$rows->firstWhere('id',(int)$actor);abort_unless($current&&$current->enabled&&$current->role==='superadmin'&&(int)$current->auth_version===(int)$r->session()->get('azzura_admin_version'),403);}
   $enabled=(bool)$v['enabled'];$role=$v['role'];
   if(!$a->password_hash&&$enabled)throw ValidationException::withMessages(['enabled'=>'Akun harus diaktifkan melalui undangan terlebih dahulu.']);
   if($actor&&(int)$actor===$id&&(!$enabled||$role!=='superadmin'))throw ValidationException::withMessages(['role'=>'Anda tidak dapat menurunkan role atau menonaktifkan akun sendiri.']);
   if($a->role==='superadmin'&&$a->enabled&&(!$enabled||$role!=='superadmin')&&$rows->filter(fn($x)=>$x->enabled&&$x->role==='superadmin'&&(int)$x->id!==$id)->isEmpty())throw ValidationException::withMessages(['role'=>'Minimal satu Superadmin aktif harus dipertahankan.']);
   if($role===$a->role&&$enabled===(bool)$a->enabled)return;
   DB::table('portal_admin_accounts')->where('id',$id)->update(['role'=>$role,'enabled'=>$enabled,'auth_version'=>DB::raw('auth_version + 1'),'updated_at'=>now()]);
   if(!$enabled)DB::table('portal_invitations')->where('admin_id',$id)->whereNull('used_at')->update(['expires_at'=>now()->subSecond(),'updated_at'=>now()]);
   self::log($r,$id,'update',$a->role.' → '.$role.'; '.($a->enabled?'aktif':'nonaktif').' → '.($enabled?'aktif':'nonaktif'));
  },3);
 }
 public static function delete(Request $r,int $id):void{
  self::authorize($r);
  DB::transaction(function()use($r,$id){
   $rows=DB::table('portal_admin_accounts')->orderBy('id')->lockForUpdate()->get();
   $actor=$r->session()->get('azzura_admin_id');
   if($actor){
    $current=$rows->firstWhere('id',(int)$actor);
    abort_unless($current&&$current->enabled&&$current->role==='superadmin'&&(int)$current->auth_version===(int)$r->session()->get('azzura_admin_version'),403);
    if((int)$actor===$id)throw ValidationException::withMessages(['admin'=>'Anda tidak dapat menghapus akun sendiri.']);
   }
   $a=$rows->firstWhere('id',$id);abort_unless($a,404);
   if($a->role==='superadmin'&&$a->enabled&&$rows->filter(fn($x)=>$x->enabled&&$x->role==='superadmin'&&(int)$x->id!==$id)->isEmpty())throw ValidationException::withMessages(['admin'=>'Superadmin aktif terakhir tidak dapat dihapus.']);
   // Remove all account-linked invitations, including recovery tokens, but preserve audit and operational records.
   DB::table('portal_invitations')->where('admin_id',$id)->delete();
   self::log($r,$id,'delete','Akun #'.$id.' dihapus permanen; role: '.$a->role);
   DB::table('portal_admin_accounts')->where('id',$id)->delete();
  },3);
 }
 public static function reissue(Request $r,int $id):string{
  self::authorize($r);return DB::transaction(function()use($r,$id){$a=DB::table('portal_admin_accounts')->where('id',$id)->lockForUpdate()->first();abort_unless($a,404);if($a->password_hash||$a->enabled)throw ValidationException::withMessages(['email'=>'Akun sudah pernah diaktifkan.']);self::log($r,$id,'invite','Undangan baru diterbitkan');return self::invite($a);},3);
 }
 public static function cancel(Request $r,int $id):void{
  self::authorize($r);DB::transaction(function()use($r,$id){$a=DB::table('portal_admin_accounts')->where('id',$id)->lockForUpdate()->first();abort_unless($a&&!$a->password_hash&&!$a->enabled,404);DB::table('portal_invitations')->where('admin_id',$id)->whereNull('used_at')->update(['expires_at'=>now()->subSecond(),'updated_at'=>now()]);self::log($r,$id,'cancel','Undangan dibatalkan');},3);
 }
}
