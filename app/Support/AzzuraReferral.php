<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class AzzuraReferral {
 const COOKIE='azzura_ref_v2';
 const PREF='azzura_ref_choice';
 public static function settings(){return DB::table('affiliate_referral_settings')->where('id',1)->first();}
 public static function save(Request $r):void {
  $v=$r->validate(['cookie_enabled'=>'required|in:0,1','cookie_days'=>'required|integer|min:1|max:365','attribution'=>'required|in:first,last','lock_enabled'=>'required|in:0,1','lock_mode'=>'required|in:permanent,days,transaction','lock_days'=>'required|integer|min:1|max:3650']);
  DB::transaction(function()use($v){
   $s=DB::table('affiliate_referral_settings')->where('id',1)->lockForUpdate()->first();
   $changed=(bool)$s->cookie_enabled!==(bool)$v['cookie_enabled']||(int)$s->cookie_days!==(int)$v['cookie_days']||$s->attribution!==$v['attribution'];
   DB::table('affiliate_referral_settings')->where('id',1)->update($v+['cookie_version'=>(int)$s->cookie_version+($changed?1:0),'updated_at'=>now()]);
  });
 }
 public static function current(Request $r,$s=null){
  if($r->attributes->has('azzura_referral_resolved'))return $r->attributes->get('azzura_referral_resolved');
  $s=$s??self::settings();$result=null;$raw=$r->cookie(self::COOKIE);
  if($s&&$s->cookie_enabled&&$r->cookie(self::PREF)!=='deny'&&is_string($raw)){
   $v=json_decode($raw,true);
   if(is_array($v)&&isset($v['id'],$v['exp'],$v['version'])&&is_int($v['id'])&&is_int($v['exp'])&&is_int($v['version'])&&$v['version']===(int)$s->cookie_version&&$v['exp']>time())
    $result=AzzuraDutaManual::query()->where('a.id',$v['id'])->where('a.enabled',true)->where('p.status','approved')->first();
  }
  $r->attributes->set('azzura_referral_resolved',$result);return $result;
 }
 public static function redirect(Request $r,$a,string $path){
  $s=self::settings();$response=redirect($path)->header('Cache-Control','no-store, private');
  if(!$s->cookie_enabled||$r->cookie(self::PREF)==='deny')return $response->withoutCookie(self::COOKIE);
  $old=self::current($r,$s);
  if($old&&$s->attribution==='first')return $response;
  $minutes=(int)$s->cookie_days*1440;
  $payload=json_encode(['id'=>(int)$a->id,'exp'=>time()+$minutes*60,'version'=>(int)$s->cookie_version]);
  return $response->cookie(self::COOKIE,$payload,$minutes,'/',null,true,true,false,'lax');
 }
 public static function preference(Request $r){
  $choice=$r->input('choice');$response=redirect('/privasi-cookie')->header('Cache-Control','no-store, private')->cookie(self::PREF,$choice,365*1440,'/',null,true,true,false,'lax');
  if($choice==='deny')$response->withoutCookie(self::COOKIE);
  return $response;
 }
 public static function suffix(?string $slug=null):string {
  $a=self::current(request());if(!$a)return '';
  if($slug!==null&&!AzzuraAffiliatePrograms::program($slug))return '';
  return "\nKode referral Duta Baitullah: ".$a->code;
 }
 public static function message(string $text,?string $slug=null):string {return $text.self::suffix($slug);}
 // Use the approved referral account's current contact; do not trust URL-supplied phone numbers.
 public static function contact(){
  $a=self::current(request());if(!$a)return null;
  try{AzzuraDutaManual::phone((string)$a->whatsapp);}catch(ValidationException $e){return null;}
  return $a;
 }
 public static function whatsapp():string {
  $a=self::contact();return $a?AzzuraDutaManual::phone((string)$a->whatsapp):AzzuraSite::whatsapp();
 }
 public static function wa(string $text,?string $slug=null):string {return 'https://wa.me/'.self::whatsapp().'?text='.rawurlencode(self::message($text,$slug));}
 public static function lockActive($lock):bool {
  if(!$lock||$lock->released_at)return false;
  if($lock->mode==='days'&&(!$lock->locked_until||\Illuminate\Support\Carbon::parse($lock->locked_until)->lte(now())))return false;
  if($lock->mode==='transaction'&&$lock->transaction_id){
   $status=DB::table('jamaah_transactions')->where('id',$lock->transaction_id)->value('status');
   if(in_array($status,['paid','cancelled'],true))return false;
  }
  return true;
 }
 public static function locks(){
  return DB::table('jamaah_affiliate_locks as l')->join('affiliate_accounts as a','a.id','=','l.affiliate_id')->join('affiliate_applications as p','p.id','=','a.application_id')->select('l.*','a.code','p.name')->orderByDesc('l.updated_at')->paginate(30);
 }
 public static function audit(){return DB::table('affiliate_lock_audit')->orderByDesc('id')->limit(30)->get();}
 public static function changeLock(Request $r):void {
  $v=$r->validate(['whatsapp'=>'required|string|max:24','action'=>'required|in:assign,release','affiliate_id'=>'nullable|integer|min:1','reason'=>'required|string|min:5|max:1000','confirmed'=>'accepted']);
  $phone=AzzuraDutaManual::phone($v['whatsapp']);
  DB::transaction(function()use($v,$phone){
   $s=DB::table('affiliate_referral_settings')->where('id',1)->lockForUpdate()->first();
   $old=DB::table('jamaah_affiliate_locks')->where('whatsapp',$phone)->lockForUpdate()->first();
   if($v['action']==='release'){
    if(!$old||!self::lockActive($old))throw ValidationException::withMessages(['whatsapp'=>'Tidak ada lock aktif untuk nomor ini.']);
    DB::table('jamaah_affiliate_locks')->where('whatsapp',$phone)->update(['released_at'=>now(),'updated_at'=>now()]);
    $new=null;
   }else{
    if(!$s->lock_enabled)throw ValidationException::withMessages(['action'=>'Aktifkan fitur lock terlebih dahulu.']);
    if($s->lock_mode==='transaction')throw ValidationException::withMessages(['action'=>'Lock sampai transaksi selesai dibuat pada checkout manual, bukan dari form ini.']);
    $a=AzzuraDutaManual::query()->where('a.id',$v['affiliate_id']??0)->where('a.enabled',true)->where('p.status','approved')->first();
    if(!$a)throw ValidationException::withMessages(['affiliate_id'=>'Pilih affiliate aktif.']);
    $new=(int)$a->id;
    DB::table('jamaah_affiliate_locks')->upsert([['whatsapp'=>$phone,'affiliate_id'=>$new,'mode'=>$s->lock_mode,'locked_until'=>$s->lock_mode==='days'?now()->addDays((int)$s->lock_days):null,'transaction_id'=>null,'released_at'=>null,'created_at'=>now(),'updated_at'=>now()]],['whatsapp'],['affiliate_id','mode','locked_until','transaction_id','released_at','updated_at']);
   }
   DB::table('affiliate_lock_audit')->insert(['whatsapp'=>$phone,'previous_affiliate_id'=>$old->affiliate_id??null,'affiliate_id'=>$new,'action'=>$v['action'],'reason'=>$v['reason'],'created_at'=>now()]);
  });
 }
}
