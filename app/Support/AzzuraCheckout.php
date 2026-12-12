<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class AzzuraCheckout {
 public static function query(){
  return DB::table('jamaah_transactions as t')->join('consultation_leads as l','l.id','=','t.lead_id')->leftJoin('affiliate_accounts as a','a.id','=','t.affiliate_id')->leftJoin('affiliate_applications as p','p.id','=','a.application_id')->select('t.*','l.name','l.whatsapp','a.code as affiliate_code','p.name as affiliate_name');
 }
 public static function programs(){return AzzuraAffiliatePrograms::all()->filter(fn($p)=>$p->available&&!empty($p->data['prices']))->values();}
 public static function status($t):string {return match($t->status){'paid'=>'Lunas','cancelled'=>'Dibatalkan',default=>((int)$t->paid_amount>0?'DP / Cicilan':'Belum bayar')};}
 public static function amount($t):int {return $t->checkout_key===null&&$t->status==='paid'?(int)$t->total:(int)$t->paid_amount;}
 public static function lookup(Request $r):array {
  $v=$r->validate(['whatsapp'=>'required|string|max:24']);$phone=AzzuraDutaManual::phone($v['whatsapp']);
  $s=AzzuraReferral::settings();$l=DB::table('jamaah_affiliate_locks')->where('whatsapp',$phone)->first();
  $a=$s->lock_enabled&&AzzuraReferral::lockActive($l)?AzzuraDutaManual::query()->where('a.id',$l->affiliate_id)->first():null;
  $claim=AzzuraDutaLeads::pending($phone);$source=$a?'lock':null;
  if(!$a&&$claim){$a=AzzuraDutaManual::query()->where('a.id',$claim->affiliate_id)->first();$source='claim';}
  return ['phone'=>$phone,'source'=>$source,'locked'=>(bool)$a,'affiliate_id'=>$a->id??null,'name'=>$a->name??null,'code'=>$a->code??null,'enabled'=>$a?(bool)$a->enabled&&$a->status==='approved':null];
 }
 public static function create(Request $r):int {
  $v=$r->validate(['checkout_key'=>'required|uuid','name'=>'required|string|max:100','whatsapp'=>'required|string|max:24','email'=>'nullable|email|max:150','program_id'=>'required|integer|min:1','room'=>'required|string|max:30','quantity'=>'required|integer|min:1|max:100','affiliate_id'=>'nullable|integer|min:1','initial_payment'=>'required|integer|min:0|max:2000000000','reference'=>'nullable|string|max:150','admin_note'=>'nullable|string|max:2000','confirmed'=>'accepted']);
  $phone=AzzuraDutaManual::phone($v['whatsapp']);
  return DB::transaction(function()use($v,$phone,$r){
   $s=DB::table('affiliate_referral_settings')->where('id',1)->lockForUpdate()->first();
   $existing=DB::table('jamaah_transactions')->where('checkout_key',$v['checkout_key'])->first();if($existing)return (int)$existing->id;
   $row=DB::table('cms_items')->where('id',$v['program_id'])->where('kind','program')->lockForUpdate()->first();
   $p=$row?json_decode($row->payload,true):null;$today=(new \DateTimeImmutable('today',new \DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
   if(!$row||!$row->published||!is_array($p)||empty($p['departure'])||$p['departure']<$today)AzzuraFinance::fail('program_id','Pilih paket publik dengan jadwal yang masih tersedia.');
   $unit=$p['prices'][$v['room']]??null;
   if(!is_numeric($unit)||(int)$unit<=0)AzzuraFinance::fail('room','Pilih tipe kamar yang tersedia pada paket ini.');
   $total=(int)$unit*(int)$v['quantity'];if($total>2000000000)AzzuraFinance::fail('quantity','Total transaksi melebihi batas pencatatan.');
   $paid=(int)$v['initial_payment'];if($paid>$total)AzzuraFinance::fail('initial_payment','Pembayaran melebihi total transaksi.');
   $rule=DB::table('program_policies')->where('program_id',$row->id)->lockForUpdate()->first();
   $eligible=(bool)($rule->affiliate_enabled??false);
   $lock=DB::table('jamaah_affiliate_locks')->where('whatsapp',$phone)->lockForUpdate()->first();
   $active=$s->lock_enabled&&AzzuraReferral::lockActive($lock);
   $affiliate=isset($v['affiliate_id'])?(int)$v['affiliate_id']:null;
   if(!$eligible&&$affiliate)AzzuraFinance::fail('affiliate_id','Program ini tidak aktif untuk affiliate. Pilih tanpa affiliate.');
   if($eligible&&$active){
    if($affiliate!==null&&$affiliate!==(int)$lock->affiliate_id)AzzuraFinance::fail('affiliate_id','Nomor ini terkunci ke affiliate lain. Koreksi melalui menu Lock & Cookie dengan alasan.');
    if($lock->mode==='transaction')AzzuraFinance::fail('whatsapp','Masih ada transaksi aktif yang mengunci nomor ini. Selesaikan transaksi tersebut atau koreksi lock melalui admin.');
    $affiliate=(int)$lock->affiliate_id;
   }
   $claim=AzzuraDutaLeads::pending($phone,true);
   if($eligible&&$claim){
    if($affiliate!==null&&$affiliate!==(int)$claim->affiliate_id)AzzuraFinance::fail('affiliate_id','Calon jamaah terdaftar pada Duta lain. Verifikasi atau tolak pendaftaran di Data Jamaah terlebih dahulu.');
    $affiliate=(int)$claim->affiliate_id;
   }
   $mode='disabled';$value=0;$commission=0;
   if($affiliate){
    $a=DB::table('affiliate_accounts')->where('id',$affiliate)->lockForUpdate()->first();
    if(!$a||!$a->enabled||!DB::table('affiliate_applications')->where('id',$a->application_id)->where('status','approved')->exists())AzzuraFinance::fail('affiliate_id','Affiliate tidak aktif. Periksa akun atau koreksi lock terlebih dahulu.');
    $policy=(!$rule||$rule->commission_mode==='inherit')?DB::table('commission_settings')->where('id',1)->lockForUpdate()->first():(object)['mode'=>$rule->commission_mode,'value'=>$rule->commission_value??0];
    $mode=$policy->mode;$value=(int)$policy->value;
    if($mode==='disabled'&&!$r->boolean('accept_zero'))AzzuraFinance::fail('affiliate_id','Komisi belum aktif / tanpa komisi. Konfirmasi transaksi tanpa komisi atau atur komisi terlebih dahulu.');
    $commission=$mode==='fixed'?$value:($mode==='percent'?intdiv($total*$value,10000):0);
    if($commission>$total)AzzuraFinance::fail('affiliate_id','Komisi melebihi nilai transaksi.');
   }
   $name=$p['name']??$row->slug;
   $lead=DB::table('consultation_leads')->insertGetId(['affiliate_id'=>$affiliate,'name'=>$v['name'],'whatsapp'=>$phone,'program'=>$name,'status'=>'closed','consented_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
   $id=DB::table('jamaah_transactions')->insertGetId(['lead_id'=>$lead,'affiliate_id'=>$affiliate,'program'=>$name,'program_id'=>$row->id,'room'=>$v['room'],'quantity'=>(int)$v['quantity'],'unit_price'=>(int)$unit,'total'=>$total,'paid_amount'=>0,'email'=>$v['email']??null,'admin_note'=>$v['admin_note']??null,'checkout_key'=>$v['checkout_key'],'commission_mode'=>$mode,'commission_value'=>$value,'commission_amount'=>$commission,'status'=>'pending','created_at'=>now(),'updated_at'=>now()]);
   if($eligible&&$claim)AzzuraDutaLeads::convert($claim,$id,$r);
   if($paid>0)self::entry($id,'payment',$paid,$v['reference']??null,'Pembayaran awal diverifikasi admin.');
   if($s->lock_enabled&&$affiliate&&!$active){
    $mode=$s->lock_mode;
    DB::table('jamaah_affiliate_locks')->upsert([['whatsapp'=>$phone,'affiliate_id'=>$affiliate,'mode'=>$mode,'locked_until'=>$mode==='days'?now()->addDays((int)$s->lock_days):null,'transaction_id'=>$mode==='transaction'?$id:null,'released_at'=>null,'created_at'=>now(),'updated_at'=>now()]],['whatsapp'],['affiliate_id','mode','locked_until','transaction_id','released_at','updated_at']);
    DB::table('affiliate_lock_audit')->insert(['whatsapp'=>$phone,'previous_affiliate_id'=>$lock->affiliate_id??null,'affiliate_id'=>$affiliate,'action'=>'checkout','reason'=>'Atribusi diverifikasi admin saat checkout #'.$id,'created_at'=>now()]);
   }
   if($paid===$total)self::releaseTransactionLock($id,'Pelunasan terverifikasi');
   return $id;
  },3);
 }
 private static function releaseTransactionLock(int $id,string $reason):void {
  $locks=DB::table('jamaah_affiliate_locks')->where('transaction_id',$id)->where('mode','transaction')->whereNull('released_at')->lockForUpdate()->get();
  foreach($locks as $l){
   DB::table('jamaah_affiliate_locks')->where('whatsapp',$l->whatsapp)->update(['released_at'=>now(),'updated_at'=>now()]);
   DB::table('affiliate_lock_audit')->insert(['whatsapp'=>$l->whatsapp,'previous_affiliate_id'=>$l->affiliate_id,'affiliate_id'=>null,'action'=>'release','reason'=>$reason.' #'.$id,'created_at'=>now()]);
  }
 }
 private static function entry(int $id,string $kind,int $amount,?string $reference,?string $note):void {
  $ref=trim($reference??'');if($ref==='')AzzuraFinance::fail('reference','Masukkan referensi pembayaran / refund yang telah diverifikasi.');
  if(DB::table('jamaah_payment_entries')->where('reference',$ref)->exists()||DB::table('jamaah_transactions')->where('payment_reference',$ref)->exists())AzzuraFinance::fail('reference','Referensi sudah digunakan.');
  $t=DB::table('jamaah_transactions')->where('id',$id)->lockForUpdate()->first();abort_unless($t,404);
  if($t->checkout_key===null||!in_array($t->status,['pending','paid'],true)||($t->status==='paid'&&$kind!=='refund'))AzzuraFinance::fail('amount','Transaksi tidak menerima tindakan pembayaran ini.');
  $next=(int)$t->paid_amount+($kind==='payment'?$amount:-$amount);
  if($amount<=0||$next<0||$next>(int)$t->total)AzzuraFinance::fail('amount','Nominal melebihi sisa tagihan atau saldo pembayaran.');
  DB::table('jamaah_payment_entries')->insert(['transaction_id'=>$id,'kind'=>$kind,'amount'=>$amount,'reference'=>$ref,'note'=>$note,'created_at'=>now()]);
  $final=$next===(int)$t->total;
  DB::table('jamaah_transactions')->where('id',$id)->update(['paid_amount'=>$next,'status'=>$final?'paid':'pending','paid_at'=>$final?now():null,'updated_at'=>now()]);
  if($final)self::releaseTransactionLock($id,'Pelunasan terverifikasi');
 }
 public static function update(Request $r,int $id):void {
  $v=$r->validate(['action'=>'required|in:payment,refund,cancel','amount'=>'nullable|integer|min:1|max:2000000000','reference'=>'nullable|string|max:150','note'=>'nullable|string|max:2000','confirmed'=>'accepted']);
  $initial=DB::table('jamaah_transactions')->where('id',$id)->first();abort_unless($initial,404);
  DB::transaction(function()use($v,$id,$initial){
   DB::table('affiliate_referral_settings')->where('id',1)->lockForUpdate()->first();
   if($initial->affiliate_id)DB::table('affiliate_accounts')->where('id',$initial->affiliate_id)->lockForUpdate()->first();
   $t=DB::table('jamaah_transactions')->where('id',$id)->lockForUpdate()->first();
   if($t->checkout_key===null||!in_array($t->status,['pending','paid'],true)||($t->status==='paid'&&$v['action']!=='refund'))AzzuraFinance::fail('action','Transaksi historis atau batal tidak dapat diubah. Transaksi lunas hanya menerima refund terverifikasi.');
   if($v['action']==='cancel'){
    if((int)$t->paid_amount!==0)AzzuraFinance::fail('action','Catat refund yang benar-benar dikembalikan terlebih dahulu hingga pembayaran bersih nol.');
    if(trim($v['note']??'')==='')AzzuraFinance::fail('note','Alasan pembatalan wajib diisi.');
    DB::table('jamaah_transactions')->where('id',$id)->update(['status'=>'cancelled','cancellation_reason'=>$v['note'],'updated_at'=>now()]);self::releaseTransactionLock($id,'Pembatalan terverifikasi');return;
   }
   if(!isset($v['amount']))AzzuraFinance::fail('amount','Masukkan nominal.');
   if($v['action']==='refund'&&trim($v['note']??'')==='')AzzuraFinance::fail('note','Alasan refund wajib diisi.');
   self::entry($id,$v['action'],(int)$v['amount'],$v['reference']??null,$v['note']??null);
  },3);
 }
}
