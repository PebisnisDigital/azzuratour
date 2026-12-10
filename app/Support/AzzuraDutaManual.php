<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class AzzuraDutaManual {
 public static function query(){
  return DB::table('affiliate_accounts as a')->join('affiliate_applications as p','p.id','=','a.application_id')
   ->select('a.id','a.application_id','a.email','a.code','a.enabled','a.referral_opens','a.admin_note','a.magic_expires_at','p.name','p.whatsapp','p.city','p.status');
 }
 public static function phone(string $raw):string {
  $raw=trim($raw);
  if(!preg_match('/^\+?[0-9][0-9 ()-]*$/D',$raw))throw ValidationException::withMessages(['whatsapp'=>'Nomor WhatsApp hanya boleh berisi angka, awalan +, spasi, kurung atau tanda hubung.']);
  $v=preg_replace('/\D/','',$raw);
  if(str_starts_with($v,'00'))$v=substr($v,2);
  if(str_starts_with($v,'0'))$v='62'.substr($v,1);
  if(!preg_match('/^[1-9][0-9]{7,14}$/D',$v)|| (str_starts_with($v,'62')&&!preg_match('/^628[1-9][0-9]{6,10}$/D',$v)))throw ValidationException::withMessages(['whatsapp'=>'Masukkan nomor WhatsApp yang valid dengan kode negara, atau nomor Indonesia berawalan 0.']);
  return $v;
 }
 public static function save(Request $r,?int $id=null):int {
  $rawCode=$r->input('code');
  if(is_string($rawCode))$r->merge(['code'=>trim($rawCode)===''?null:strtolower(trim($rawCode))]);
  $v=$r->validate(['name'=>'required|string|max:100','whatsapp'=>'required|string|max:24','email'=>'required|email|max:150','code'=>'nullable|string|regex:/^[a-z0-9][a-z0-9-]{2,31}$/D','city'=>'nullable|string|max:100','admin_note'=>'nullable|string|max:2000','confirmed'=>'accepted'],[
   'name.required'=>'Nama lengkap wajib diisi.','whatsapp.required'=>'Nomor WhatsApp wajib diisi.','email.required'=>'Email wajib diisi.','email.email'=>'Masukkan alamat email yang valid.','code.regex'=>'Kode affiliate harus 3–32 karakter: huruf, angka, atau tanda hubung. Karakter pertama wajib huruf atau angka. Huruf kapital otomatis menjadi huruf kecil.','confirmed.accepted'=>'Centang persetujuan affiliate sebelum menyimpan data.'
  ]);
  $phone=self::phone($v['whatsapp']);$email=strtolower(trim($v['email']));
  return DB::transaction(function()use($r,$v,$phone,$email,$id){
   $old=$id?DB::table('affiliate_accounts')->where('id',$id)->lockForUpdate()->first():null;
   abort_if($id&&!$old,404);
   $code=$v['code']??($old->code??'duta-'.Str::lower(Str::random(12)));
   if($old&&$code!==$old->code)throw ValidationException::withMessages(['code'=>'Kode dapat diubah oleh pemilik akun melalui dashboard Duta Baitullah.']);
   if(!$old)AzzuraAffiliateCodes::available($code);
   if(DB::table('affiliate_accounts')->where('email',$email)->when($id,fn($q)=>$q->where('id','!=',$id))->exists())throw ValidationException::withMessages(['email'=>'Email sudah digunakan akun Duta lain.']);
   if(DB::table('affiliate_accounts')->where('code',$code)->when($id,fn($q)=>$q->where('id','!=',$id))->exists())throw ValidationException::withMessages(['code'=>'Kode affiliate sudah digunakan.']);
   $enabled=$r->boolean('enabled');
   $profile=['name'=>$v['name'],'nickname'=>mb_substr($v['name'],0,60),'whatsapp'=>$phone,'email'=>$email,'city'=>$v['city']??'','updated_at'=>now()];
   if($old){
    $oldPhone=DB::table('affiliate_applications')->where('id',$old->application_id)->value('whatsapp');
    DB::table('affiliate_applications')->where('id',$old->application_id)->update($profile+['status'=>$enabled?'approved':'rejected']);
    $data=['email'=>$email,'code'=>$code,'enabled'=>$enabled,'admin_note'=>$v['admin_note']??null,'updated_at'=>now()];
    if(!$enabled||$email!==$old->email||$phone!==$oldPhone)$data+=['magic_hash'=>null,'magic_expires_at'=>null,'activation_hash'=>null,'activation_expires_at'=>null,'auth_version'=>DB::raw('auth_version + 1')];
    DB::table('affiliate_accounts')->where('id',$id)->update($data);
    return $id;
   }
   $app=DB::table('affiliate_applications')->insertGetId($profile+['source'=>'Pendaftaran manual admin','status'=>$enabled?'approved':'rejected','consented_at'=>now(),'created_at'=>now()]);
   $newId=DB::table('affiliate_accounts')->insertGetId(['application_id'=>$app,'email'=>$email,'code'=>$code,'enabled'=>$enabled,'admin_note'=>$v['admin_note']??null,'created_at'=>now(),'updated_at'=>now()]);
   AzzuraAffiliateCodes::claim($code,(int)$newId);return $newId;
  });
 }
 public static function issue(int $id):string {
  return DB::transaction(function()use($id){
   $a=DB::table('affiliate_accounts')->where('id',$id)->lockForUpdate()->first();abort_unless($a,404);
   if(!$a->enabled||!DB::table('affiliate_applications')->where('id',$a->application_id)->where('status','approved')->exists())throw ValidationException::withMessages(['enabled'=>'Aktifkan akun sebelum membuat magic link.']);
   $token=bin2hex(random_bytes(32));
   DB::table('affiliate_accounts')->where('id',$id)->update(['magic_hash'=>hash('sha256',$token),'magic_expires_at'=>now()->addHours(24),'activation_hash'=>null,'activation_expires_at'=>null,'auth_version'=>DB::raw('auth_version + 1'),'updated_at'=>now()]);
   return url('/duta/masuk').'#'.$token;
  });
 }
 public static function account(Request $r){
  $id=$r->session()->get('duta_id');if(!$id)return null;
  $a=self::query()->where('a.id',$id)->where('a.enabled',true)->where('p.status','approved')->addSelect('a.auth_version')->first();
  if(!$a||(int)$a->auth_version!==(int)$r->session()->get('duta_version')||(int)$r->session()->get('duta_until',0)<time()){$r->session()->forget(['duta_id','duta_version','duta_until']);return null;}return $a;
 }
 public static function redeem(Request $r):void {
  $v=$r->validate(['token'=>['required','string','regex:/^[a-f0-9]{64}$/']]);
  $a=DB::transaction(function()use($v){
   $a=DB::table('affiliate_accounts')->where('magic_hash',hash('sha256',$v['token']))->where('magic_expires_at','>',now())->where('enabled',true)->lockForUpdate()->first();
   if(!$a||!DB::table('affiliate_applications')->where('id',$a->application_id)->where('status','approved')->exists())throw ValidationException::withMessages(['token'=>'Link tidak valid, sudah digunakan, atau kedaluwarsa. Minta link baru kepada admin.']);
   DB::table('affiliate_accounts')->where('id',$a->id)->update(['magic_hash'=>null,'magic_expires_at'=>null,'updated_at'=>now()]);
   return $a;
  });
  $r->session()->invalidate();$r->session()->regenerateToken();
  $r->session()->put(['duta_id'=>$a->id,'duta_version'=>$a->auth_version,'duta_until'=>time()+86400*7]);
 }
}
class AzzuraManualDutaGate {
 public function handle(Request $r,\Closure $next){
  if(!AzzuraDutaManual::account($r))return redirect('/duta/masuk');
  $response=$next($r);$response->headers->set('Cache-Control','no-store, private');$response->headers->set('X-Robots-Tag','noindex, nofollow');$response->headers->set('Referrer-Policy','no-referrer');return $response;
 }
}