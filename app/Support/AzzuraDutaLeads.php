<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class AzzuraDutaLeads {
 public static function pending(string $phone,bool $lock=false){
  $q=DB::table('duta_jamaah_claims')->where('active_phone',$phone)->where('status','pending');
  return ($lock?$q->lockForUpdate():$q)->first();
 }
 public static function query(){
  return DB::table('duta_jamaah_claims as c')->leftJoin('affiliate_accounts as a','a.id','=','c.affiliate_id')->leftJoin('affiliate_applications as p','p.id','=','a.application_id')->select('c.*','a.code as affiliate_code','p.name as affiliate_name');
 }
 public static function create(Request $r,int $affiliate):int{
  $v=$r->validate(['name'=>'required|string|max:100','whatsapp'=>'required|string|max:24','program_id'=>'required|integer|min:1','consent'=>'accepted']);
  $phone=AzzuraDutaManual::phone($v['whatsapp']);
  return DB::transaction(function()use($v,$phone,$affiliate){
   // Same serialization order as checkout and lock changes; no competing phone claims.
   $s=DB::table('affiliate_referral_settings')->where('id',1)->lockForUpdate()->first();
   $p=DB::table('cms_items')->where('kind','program')->where('id',$v['program_id'])->lockForUpdate()->first();
   $data=$p?json_decode($p->payload,true):null;
   $rule=$p?DB::table('program_policies')->where('program_id',$p->id)->lockForUpdate()->first():null;
   $today=(new \DateTimeImmutable('today',new \DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
   if(!$p||!$p->published||!($rule->affiliate_enabled??false)||!is_array($data)||empty($data['departure'])||$data['departure']<$today||empty($data['prices']))AzzuraFinance::fail('program_id','Pilih program affiliate yang masih tersedia.');
   $lock=DB::table('jamaah_affiliate_locks')->where('whatsapp',$phone)->lockForUpdate()->first();
   if($s->lock_enabled&&AzzuraReferral::lockActive($lock)&&(int)$lock->affiliate_id!==$affiliate)AzzuraFinance::fail('whatsapp','Nomor ini sudah terdaftar. Hubungi admin untuk verifikasi.');
   $a=DB::table('affiliate_accounts')->where('id',$affiliate)->lockForUpdate()->first();
   $profile=$a&&$a->enabled?DB::table('affiliate_applications')->where('id',$a->application_id)->where('status','approved')->first():null;
   abort_unless($profile,403);
   if(AzzuraDutaManual::phone((string)$profile->whatsapp)===$phone)AzzuraFinance::fail('whatsapp','Gunakan nomor calon jamaah, bukan nomor Duta sendiri.');
   $existing=self::pending($phone,true);
   if($existing){
    if((int)$existing->affiliate_id!==$affiliate)AzzuraFinance::fail('whatsapp','Nomor ini sudah terdaftar. Hubungi admin untuk verifikasi.');
    return (int)$existing->id;
   }
   if(DB::table('jamaah_transactions as t')->join('consultation_leads as l','l.id','=','t.lead_id')->where('l.whatsapp',$phone)->where('t.status','pending')->exists())AzzuraFinance::fail('whatsapp','Nomor ini memiliki pemesanan aktif. Hubungi admin untuk verifikasi.');
   return DB::table('duta_jamaah_claims')->insertGetId(['affiliate_id'=>$affiliate,'name'=>$v['name'],'whatsapp'=>$phone,'active_phone'=>$phone,'program_id'=>$p->id,'program'=>mb_substr((string)($data['name']??$p->slug),0,180),'status'=>'pending','consented_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
  },3);
 }
 public static function reject(Request $r,int $id):void{
  $v=$r->validate(['reason'=>'required|string|min:5|max:1000']);
  DB::transaction(function()use($r,$id,$v){
   DB::table('affiliate_referral_settings')->where('id',1)->lockForUpdate()->first();
   $c=DB::table('duta_jamaah_claims')->where('id',$id)->lockForUpdate()->first();abort_unless($c,404);
   if($c->status!=='pending')AzzuraFinance::fail('reason','Pendaftaran sudah diproses.');
   DB::table('duta_jamaah_claims')->where('id',$id)->update(['status'=>'rejected','active_phone'=>null,'review_reason'=>$v['reason'],'reviewed_by'=>$r->session()->get('azzura_admin_id'),'updated_at'=>now()]);
  },3);
 }
 public static function convert($claim,int $id,Request $r):void{
  DB::table('duta_jamaah_claims')->where('id',$claim->id)->where('status','pending')->update(['status'=>'converted','active_phone'=>null,'transaction_id'=>$id,'reviewed_by'=>$r->session()->get('azzura_admin_id'),'updated_at'=>now()]);
 }
}
