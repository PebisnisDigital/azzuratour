<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
class AzzuraAffiliateCodes {
 const RESERVED=['akses','admin','panduan-admin','duta','demo','program','artikel','tentang-kami','kontak','privasi-cookie','daftar-affiliate','daftar-affilaite','konsultasi','analytics','images','videos','api','login','logout','register','dashboard','affiliate','affiliates','checkout','assets','storage','public','index','sitemap','robots','favicon','up','health','healthz','support','help','www','r','halalove','umroh-prive','galeri','tentang','home','beranda','privacy','terms','payment','payments','webhook','webhooks'];
 public static function reserved(string $code):bool{return in_array(strtolower($code),self::RESERVED,true);}
 public static function valid(string $code):bool{return (bool)preg_match('/^[a-z0-9][a-z0-9-]{2,31}$/D',$code)&&!self::reserved($code);}
 public static function validate(string $code):void{
  if(!self::valid($code))throw ValidationException::withMessages(['code'=>'Kode harus 3–32 karakter, huruf kecil, angka atau tanda hubung, dan bukan alamat halaman yang dilindungi.']);
 }
 public static function available(string $code,?int $id=null):void{
  self::validate($code);
  $owner=DB::table('affiliate_code_aliases')->where('code',$code)->value('affiliate_id');
  if($owner!==null&&(int)$owner!==$id)throw ValidationException::withMessages(['code'=>'Kode sudah dimiliki Duta lain. Pilih kode berbeda.']);
  if(DB::table('affiliate_accounts')->where('code',$code)->when($id,fn($q)=>$q->where('id','!=',$id))->exists())throw ValidationException::withMessages(['code'=>'Kode sudah dimiliki Duta lain. Pilih kode berbeda.']);
 }
 public static function claim(string $code,int $id):void{
  DB::table('affiliate_code_aliases')->insertOrIgnore(['code'=>$code,'affiliate_id'=>$id,'created_at'=>now()]);
  if((int)DB::table('affiliate_code_aliases')->where('code',$code)->lockForUpdate()->value('affiliate_id')!==$id)throw ValidationException::withMessages(['code'=>'Kode sudah dimiliki Duta lain. Pilih kode berbeda.']);
 }
 public static function change(Request $r,int $id):void{
  $r->merge(['code'=>is_string($r->input('code'))?strtolower(trim($r->input('code'))):$r->input('code')]);
  $v=$r->validate(['code'=>'required|string|max:32|regex:/^[a-z0-9][a-z0-9-]{2,31}$/D']);
  DB::transaction(function()use($v,$id){
   $a=DB::table('affiliate_accounts')->where('id',$id)->lockForUpdate()->first();
   abort_unless($a&&$a->enabled&&DB::table('affiliate_applications')->where('id',$a->application_id)->where('status','approved')->exists(),403);
   $code=$v['code'];if($a->code===$code)return;
   self::available($code,$id);
   self::claim($a->code,$id);self::claim($code,$id);
   DB::table('affiliate_accounts')->where('id',$id)->update(['code'=>$code,'updated_at'=>now()]);
  },3);
 }
 public static function account(string $code){
  return AzzuraDutaManual::query()->where('a.enabled',true)->where('p.status','approved')->where(function($q)use($code){$q->where('a.code',$code)->orWhereIn('a.id',DB::table('affiliate_code_aliases')->select('affiliate_id')->where('code',$code));})->first();
 }
 public static function link(string $code,?string $slug=null):string{
  return url((self::valid($code)?'/':'/r/').$code.($slug===null?'':'/'.$slug));
 }
 public static function history(int $id){return DB::table('affiliate_code_aliases')->where('affiliate_id',$id)->orderByDesc('created_at')->pluck('code');}
 public static function visit(Request $r,string $code,?string $slug=null){
  $a=self::account($code);abort_unless($a,404);
  $path='/';
  if($slug!==null){$p=AzzuraAffiliatePrograms::program($slug);abort_unless($p,404);$path='/program/'.$p->slug;}
  DB::table('affiliate_accounts')->where('id',$a->id)->increment('referral_opens');
  return AzzuraReferral::redirect($r,$a,$path)->header('X-Robots-Tag','noindex, nofollow');
 }
}
