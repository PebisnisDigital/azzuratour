<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class AzzuraAdminRoles {
 const ROLES=['superadmin'=>'Superadmin','admin'=>'Admin','editor'=>'Editor','marketing'=>'Marketing','finance'=>'Finance'];
 const DESCRIPTIONS=['superadmin'=>'Semua fitur dan pengelolaan akun admin.','admin'=>'Seluruh operasional website, tanpa pengelolaan akun admin.','editor'=>'Dashboard artikel, tulis, edit, publikasi dan hapus artikel.','marketing'=>'Lihat Live Analytics, tanpa mengubah konfigurasi tracking.','finance'=>'Data jamaah, checkout manual, pembayaran dan pencairan komisi.'];
 public static function role(Request $r):?string{
  if($r->attributes->has('azzura_current_role'))return $r->attributes->get('azzura_current_role');
  if(!AzzuraPortalAccounts::validSession($r))return null;
  $id=$r->session()->get('azzura_admin_id');
  $role=$id?DB::table('portal_admin_accounts')->where('id',$id)->where('enabled',true)->value('role'):'superadmin';
  $role=isset(self::ROLES[$role])?$role:null;$r->attributes->set('azzura_current_role',$role);return $role;
 }
 public static function can(Request $r,string $path,string $method='GET'):bool{
  $role=self::role($r);if(!$role)return false;
  $path=trim($path,'/');$method=strtoupper($method);
  if($path==='admin/logout')return $method==='POST';
  if($path==='admin')return in_array($method,['GET','HEAD'],true);
  if($path==='admin/admins'||str_starts_with($path,'admin/admins/'))return $role==='superadmin';
  $read=in_array($method,['GET','HEAD'],true);
  $articles=$path==='admin/content/article'||str_starts_with($path,'admin/content/article/');
  $analytics=$path==='admin/analytics'||str_starts_with($path,'admin/analytics/');
  $finance=$path==='admin/jamaah'||str_starts_with($path,'admin/jamaah/')||$path==='admin/checkout'||str_starts_with($path,'admin/checkout/')||$path==='admin/affiliate/withdrawals'||str_starts_with($path,'admin/affiliate/withdrawals/');
  $affiliate=$path==='admin/affiliate'||str_starts_with($path,'admin/affiliate/');
  if(in_array($role,['admin','superadmin'],true))return $articles||$analytics||$finance||$affiliate;
  return match($role){'editor'=>$articles,'marketing'=>$analytics&&$read&&in_array($path,['admin/analytics','admin/analytics/live'],true),'finance'=>$finance,default=>false};
 }
 public static function requireSuper(Request $r):void{abort_unless(self::role($r)==='superadmin',403);}
 public static function landing(Request $r):?string{return match(self::role($r)){'marketing'=>'/admin/analytics','finance'=>'/admin/jamaah',default=>null};}
 public static function legacy():?array{
  $email=trim((string)env('AZZURA_ADMIN_EMAIL'));return $email&&strlen((string)env('AZZURA_ADMIN_PASSWORD'))>=12?['email'=>$email,'name'=>'Admin Cadangan Server']:null;
 }
 public static function accounts(){return DB::table('portal_admin_accounts')->select('id','name','email','role','enabled','created_at','updated_at')->selectRaw('CASE WHEN password_hash IS NULL THEN 0 ELSE 1 END AS activated')->orderByRaw("CASE WHEN role = 'superadmin' THEN 0 ELSE 1 END")->orderBy('id')->paginate(25);}
 private static function audit(Request $r,int $id,string $action,string $detail):void{
  DB::table('portal_admin_audit')->insert(['actor_id'=>$r->session()->get('azzura_admin_id'),'actor_name'=>mb_substr((string)$r->session()->get('azzura_admin_name','Administrator'),0,100),'target_id'=>$id,'action'=>$action,'detail'=>$detail,'created_at'=>now()]);
 }
 private static function invite(int $id,string $name):string{
  DB::table('portal_invitations')->where('role','admin')->where('admin_id',$id)->whereNull('used_at')->update(['expires_at'=>now(),'updated_at'=>now()]);
  $token=bin2hex(random_bytes(32));
  DB::table('portal_invitations')->insert(['role'=>'admin','label'=>$name,'token_hash'=>hash('sha256',$token),'admin_id'=>$id,'expires_at'=>now()->addDays(7),'created_at'=>now(),'updated_at'=>now()]);
  return url('/akses/aktivasi/admin').'#'.$token;
 }
 public static function create(Request $r):string{
  self::requireSuper($r);
  $v=$r->validate(['name'=>'required|string|max:100','email'=>'required|email|max:150','role'=>'required|in:'.implode(',',array_keys(self::ROLES))]);
  $email=strtolower(trim($v['email']));
  return DB::transaction(function()use($r,$v,$email){
   if($email===strtolower(trim((string)env('AZZURA_ADMIN_EMAIL')))||DB::table('portal_admin_accounts')->where('email',$email)->exists())throw ValidationException::withMessages(['email'=>'Email ini sudah terdaftar. Gunakan akun yang ada.']);
   $id=DB::table('portal_admin_accounts')->insertGetId(['name'=>$v['name'],'email'=>$email,'role'=>$v['role'],'enabled'=>false,'created_at'=>now(),'updated_at'=>now()]);
   $link=self::invite($id,$v['name']);self::audit($r,$id,'invite','Undangan admin baru · '.self::ROLES[$v['role']]);return $link;
  },3);
 }
 public static function update(Request $r,int $id):void{
  self::requireSuper($r);
  $v=$r->validate(['name'=>'required|string|max:100','role'=>'required|in:'.implode(',',array_keys(self::ROLES)),'enabled'=>'required|in:0,1']);
  DB::transaction(function()use($r,$id,$v){
   $all=DB::table('portal_admin_accounts')->orderBy('id')->lockForUpdate()->get();$a=$all->firstWhere('id',$id);abort_unless($a,404);
   $enabled=(bool)$v['enabled'];$changed=$a->role!==$v['role']||(bool)$a->enabled!==$enabled;
   if((int)$r->session()->get('azzura_admin_id')===$id&&$changed)throw ValidationException::withMessages(['role'=>'Role dan status akun Anda sendiri tidak dapat diubah dari sesi ini.']);
   if($enabled&&!$a->password_hash)throw ValidationException::withMessages(['enabled'=>'Akun belum aktivasi. Gunakan undangan terlebih dahulu.']);
   if($a->role==='superadmin'&&$a->enabled&&($v['role']!=='superadmin'||!$enabled)&&$all->filter(fn($x)=>$x->id!=$id&&$x->role==='superadmin'&&$x->enabled)->isEmpty())throw ValidationException::withMessages(['role'=>'Minimal satu Superadmin aktif harus dipertahankan.']);
   $data=['name'=>$v['name'],'role'=>$v['role'],'enabled'=>$enabled,'updated_at'=>now()];
   if($changed)$data['auth_version']=DB::raw('auth_version + 1');
   DB::table('portal_admin_accounts')->where('id',$id)->update($data);
   if((int)$r->session()->get('azzura_admin_id')===$id)$r->session()->put('azzura_admin_name',$v['name']);
   self::audit($r,$id,'update',self::ROLES[$a->role].' → '.self::ROLES[$v['role']].' | '.($enabled?'Aktif':'Nonaktif'));
  },3);
 }
 public static function reissue(Request $r,int $id):string{
  self::requireSuper($r);
  return DB::transaction(function()use($r,$id){
   $a=DB::table('portal_admin_accounts')->where('id',$id)->lockForUpdate()->first();abort_unless($a,404);
   if($a->password_hash||$a->enabled)throw ValidationException::withMessages(['account'=>'Akun telah diaktivasi. Undangan tidak dapat diterbitkan ulang.']);
   $link=self::invite($id,$a->name);self::audit($r,$id,'reissue','Undangan baru; undangan sebelumnya dibatalkan.');return $link;
  },3);
 }
}
