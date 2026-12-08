<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
class AzzuraFinance {
 public static function policy(){return DB::table('commission_settings')->where('id',1)->first();}
 public static function money($amount):string {return 'Rp '.number_format((int)$amount,0,',','.');}
 public static function balance(int $affiliate):array {
  $earned=(int)DB::table('jamaah_transactions')->where('affiliate_id',$affiliate)->where('status','paid')->sum('commission_amount');
  $reserved=(int)DB::table('commission_withdrawals')->where('affiliate_id',$affiliate)->whereIn('status',['pending','approved'])->sum('amount');
  $paid=(int)DB::table('commission_withdrawals')->where('affiliate_id',$affiliate)->where('status','paid')->sum('amount');
  $pending=(int)DB::table('jamaah_transactions')->where('affiliate_id',$affiliate)->where('status','pending')->sum('commission_amount');
  return ['earned'=>$earned,'reserved'=>$reserved,'paid'=>$paid,'available'=>max(0,$earned-$reserved-$paid),'pending'=>$pending,'deficit'=>max(0,$paid-$earned),'shortfall'=>max(0,$reserved+$paid-$earned)];
 }
 public static function fail(string $key,string $message):void {throw ValidationException::withMessages([$key=>$message]);}
 public static function create(Request $r):void {
  $v=$r->validate(['lead_id'=>'required|integer|min:1','total'=>'required|integer|min:1|max:2000000000','program_id'=>'nullable|integer|min:1']);
  DB::transaction(function()use($v){
   $lead=DB::table('consultation_leads')->where('id',$v['lead_id'])->lockForUpdate()->first();abort_unless($lead,404);
   if(DB::table('jamaah_transactions')->where('lead_id',$lead->id)->exists())self::fail('lead_id','Calon jamaah ini sudah memiliki transaksi.');
   $policy=$lead->affiliate_id?AzzuraPolicies::commissionFor($lead->program,isset($v['program_id'])?(int)$v['program_id']:null):self::policy();$mode=$lead->affiliate_id?$policy->mode:'disabled';$value=$lead->affiliate_id?(int)$policy->value:0;
   if($lead->affiliate_id&&$mode==='disabled'){ $configured=isset($v['program_id'])?AzzuraPolicies::get((int)$v['program_id']):null; if(!$configured||$configured->commission_mode!=='disabled')self::fail('lead_id','Atur komisi terlebih dahulu atau pilih paket dengan aturan Tanpa Komisi yang eksplisit.'); }
   $total=(int)$v['total'];$amount=$mode==='fixed'?$value:($mode==='percent'?intdiv($total*$value,10000):0);
   if($amount>$total)self::fail('total','Komisi melebihi nilai transaksi.');
   DB::table('jamaah_transactions')->insert(['lead_id'=>$lead->id,'affiliate_id'=>$lead->affiliate_id,'program'=>$lead->program,'total'=>$total,'commission_mode'=>$mode,'commission_value'=>$value,'commission_amount'=>$amount,'status'=>'pending','created_at'=>now(),'updated_at'=>now()]);
  });
 }
 public static function settle(Request $r,int $id):void {
  $v=$r->validate(['action'=>'required|in:paid,cancelled','payment_reference'=>'nullable|string|max:150','confirmed'=>'accepted']);
  DB::transaction(function()use($v,$id){
   $initial=DB::table('jamaah_transactions')->where('id',$id)->first();abort_unless($initial,404);
   if($initial->affiliate_id)DB::table('affiliate_accounts')->where('id',$initial->affiliate_id)->lockForUpdate()->first();
   $tx=DB::table('jamaah_transactions')->where('id',$id)->lockForUpdate()->first();if($tx->status!=='pending')self::fail('action','Transaksi sudah final dan tidak dapat diubah.');
   $data=['status'=>$v['action'],'updated_at'=>now()];
   if($v['action']==='paid'){
    $ref=trim($v['payment_reference']??'');if(!$ref)self::fail('payment_reference','Masukkan bukti atau referensi pembayaran yang telah diverifikasi.');
    if(DB::table('jamaah_transactions')->where('payment_reference',$ref)->exists())self::fail('payment_reference','Referensi pembayaran sudah digunakan.');
    $data+=['payment_reference'=>$ref,'paid_at'=>now()];
   }
   DB::table('jamaah_transactions')->where('id',$id)->update($data);
  });
 }
 public static function withdrawalQuery(){
  return DB::table('commission_withdrawals as w')->join('affiliate_accounts as a','a.id','=','w.affiliate_id')->join('affiliate_applications as p','p.id','=','a.application_id')->select('w.*','a.code','p.name','p.whatsapp');
 }
 public static function withdrawalStatus(string $status):string {return ['pending'=>'Menunggu verifikasi','approved'=>'Disetujui','rejected'=>'Ditolak','paid'=>'Sudah ditransfer'][$status]??$status;}
 public static function requestWithdrawal(Request $r,int $affiliate):void {
  $v=$r->validate(['amount'=>'required|integer|min:1|max:2000000000','request_key'=>'required|uuid','confirmed'=>'accepted']);
  DB::transaction(function()use($v,$affiliate){
   $a=DB::table('affiliate_accounts')->where('id',$affiliate)->lockForUpdate()->first();abort_unless($a&&$a->enabled&&DB::table('affiliate_applications')->where('id',$a->application_id)->where('status','approved')->exists(),403);
   $existing=DB::table('commission_withdrawals')->where('request_key',$v['request_key'])->first();if($existing){abort_unless((int)$existing->affiliate_id===$affiliate,403);return;}
   $minimum=self::policy()->minimum_withdrawal;if($minimum!==null&&(int)$v['amount']<(int)$minimum)self::fail('amount','Minimal pencairan '.self::money($minimum).'.');
   if((int)$v['amount']>self::balance($affiliate)['available'])self::fail('amount','Saldo tersedia tidak mencukupi.');
   $id=DB::table('commission_withdrawals')->insertGetId(['affiliate_id'=>$affiliate,'amount'=>(int)$v['amount'],'request_key'=>$v['request_key'],'status'=>'pending','created_at'=>now(),'updated_at'=>now()]);
   DB::table('commission_withdrawal_events')->insert(['withdrawal_id'=>$id,'action'=>'pending','actor'=>'affiliate','created_at'=>now()]);
  },3);
 }
 public static function updateWithdrawal(Request $r,int $id):void {
  $v=$r->validate(['action'=>'required|in:approved,rejected,paid','transfer_reference'=>'nullable|string|max:150','admin_note'=>'nullable|string|max:500','confirmed'=>'accepted']);
  $initial=DB::table('commission_withdrawals')->where('id',$id)->first();abort_unless($initial,404);
  DB::transaction(function()use($v,$id,$r,$initial){
   DB::table('affiliate_accounts')->where('id',$initial->affiliate_id)->lockForUpdate()->first();
   $w=DB::table('commission_withdrawals')->where('id',$id)->lockForUpdate()->first();
   $allowed=['pending'=>['approved','rejected'],'approved'=>['paid','rejected']];
   if(!in_array($v['action'],$allowed[$w->status]??[],true))self::fail('action','Perubahan status ini tidak diizinkan.');
   $balance=self::balance((int)$w->affiliate_id);
   if($v['action']==='approved'&&$balance['shortfall']>0)self::fail('action','Saldo komisi tidak mencukupi seluruh pengajuan. Rekonsiliasi atau tolak pengajuan yang belum ditransfer.');
   if($v['action']==='rejected'&&trim($v['admin_note']??'')==='')self::fail('admin_note','Alasan penolakan wajib diisi.');
   $data=['status'=>$v['action'],'admin_note'=>$v['admin_note']??$w->admin_note,'updated_at'=>now()];
   if($v['action']==='paid'){
    $ref=trim($v['transfer_reference']??'');if(!$ref)self::fail('transfer_reference','Masukkan referensi transfer yang sudah berhasil.');
    if(DB::table('commission_withdrawals')->where('transfer_reference',$ref)->exists())self::fail('transfer_reference','Referensi transfer sudah digunakan.');
    if($balance['shortfall']>0&&(!$r->boolean('reconcile')||trim($v['admin_note']??'')===''))self::fail('action','Saldo berubah. Hanya catat transfer yang benar-benar telah dilakukan, dengan konfirmasi rekonsiliasi dan catatan.');
    $data+=['transfer_reference'=>$ref,'paid_at'=>now()];
   }
   DB::table('commission_withdrawals')->where('id',$id)->update($data);
   DB::table('commission_withdrawal_events')->insert(['withdrawal_id'=>$id,'action'=>$v['action'],'actor'=>'admin','note'=>$v['admin_note']??null,'created_at'=>now()]);
  },3);
 }
}
