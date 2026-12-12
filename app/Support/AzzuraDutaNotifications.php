<?php
use Illuminate\Support\Facades\DB;
class AzzuraDutaNotifications {
 public static function events(int $affiliate){
  $orders=DB::table('jamaah_transactions as t')->where('t.affiliate_id',$affiliate)
   ->selectRaw("CONCAT('booking:',t.id) as event_key, 'booking' as kind, t.id as subject_id, t.program as subject, t.total as amount, t.created_at as event_time");
  $payments=DB::table('jamaah_payment_entries as e')->join('jamaah_transactions as t','t.id','=','e.transaction_id')->where('t.affiliate_id',$affiliate)->whereIn('e.kind',['payment','refund'])
   ->selectRaw("CONCAT('payment:',e.id) as event_key, e.kind as kind, t.id as subject_id, t.program as subject, e.amount as amount, e.created_at as event_time");
  $paid=DB::table('jamaah_transactions as t')->where('t.affiliate_id',$affiliate)->where('t.status','paid')->whereNotNull('t.paid_at')
   ->selectRaw("CONCAT('paid:',t.id,':',UNIX_TIMESTAMP(t.paid_at)) as event_key, 'paid' as kind, t.id as subject_id, t.program as subject, t.commission_amount as amount, t.paid_at as event_time");
  $cancelled=DB::table('jamaah_transactions as t')->where('t.affiliate_id',$affiliate)->where('t.status','cancelled')
   ->selectRaw("CONCAT('cancelled:',t.id) as event_key, 'cancelled' as kind, t.id as subject_id, t.program as subject, 0 as amount, t.updated_at as event_time");
  $rejected=DB::table('duta_jamaah_claims as c')->where('c.affiliate_id',$affiliate)->where('c.status','rejected')
   ->selectRaw("CONCAT('rejected:',c.id) as event_key, 'rejected' as kind, c.id as subject_id, c.name as subject, 0 as amount, c.updated_at as event_time");
  $withdrawals=DB::table('commission_withdrawal_events as e')->join('commission_withdrawals as w','w.id','=','e.withdrawal_id')->where('w.affiliate_id',$affiliate)->where('e.actor','admin')->whereIn('e.action',['approved','paid','rejected'])
   ->selectRaw("CONCAT('withdrawal:',e.id) as event_key, CONCAT('withdrawal_',e.action) as kind, w.id as subject_id, 'Pencairan komisi' as subject, w.amount as amount, e.created_at as event_time");
  $due=DB::query()->fromSub(AzzuraDutaCrm::filtered($affiliate,'due')->reorder(),'due')
   ->selectRaw("CONCAT('due:',id,':',crm_event_id) as event_key, 'due' as kind, id as subject_id, name as subject, 0 as amount, next_contact as event_time");
  return $orders->unionAll($payments)->unionAll($paid)->unionAll($cancelled)->unionAll($rejected)->unionAll($withdrawals)->unionAll($due);
 }
 public static function query(int $affiliate){
  return DB::query()->fromSub(self::events($affiliate),'n')->leftJoin('duta_notification_reads as r',function($j)use($affiliate){$j->on('r.event_key','=','n.event_key')->where('r.affiliate_id','=',$affiliate);})->select('n.*','r.read_at');
 }
 public static function unread(int $affiliate):int{return self::query($affiliate)->whereNull('r.read_at')->count();}
 public static function mark(int $affiliate,string $key):void{
  abort_unless(self::query($affiliate)->where('n.event_key',$key)->exists(),404);
  DB::table('duta_notification_reads')->insertOrIgnore(['affiliate_id'=>$affiliate,'event_key'=>$key,'read_at'=>now()]);
 }
 public static function markVisible(int $affiliate,array $keys):void{
  $valid=self::query($affiliate)->whereIn('n.event_key',$keys)->pluck('n.event_key')->all();
  if(!$valid)return;
  DB::table('duta_notification_reads')->insertOrIgnore(array_map(fn($key)=>['affiliate_id'=>$affiliate,'event_key'=>$key,'read_at'=>now()],$valid));
 }
 public static function title($n):string{return match($n->kind){
  'booking'=>'Pemesanan dicatat admin','payment'=>'Pembayaran diterima','refund'=>'Refund dicatat','paid'=>'Pemesanan lunas','cancelled'=>'Pemesanan dibatalkan','rejected'=>'Pendaftaran ditolak admin','withdrawal_approved'=>'Pencairan disetujui','withdrawal_paid'=>'Pencairan ditransfer','withdrawal_rejected'=>'Pencairan ditolak','due'=>'Follow-up jatuh tempo',default=>'Pembaruan'};
 }
 public static function description($n):string{
  $money=AzzuraFinance::money($n->amount);
  return match($n->kind){
   'booking'=>$n->subject.' · Nilai booking '.$money,
   'payment'=>$n->subject.' · '.$money.' terverifikasi',
   'refund'=>$n->subject.' · '.$money.' dikembalikan',
   'paid'=>$n->subject.' · Komisi terverifikasi '.$money.'. Saldo pencairan mengikuti rekonsiliasi.',
   'withdrawal_approved','withdrawal_paid','withdrawal_rejected'=>'Pengajuan #'.$n->subject_id.' · '.$money,
   'due'=>$n->subject.' · Jadwal '.$n->event_time,
   default=>$n->subject};
 }
 public static function link($n):string{return match($n->kind){
  'due','rejected'=>'/duta/crm/'.$n->subject_id,
  'withdrawal_approved','withdrawal_paid','withdrawal_rejected'=>'/duta#pencairan',
  default=>'/duta#order-referral'};
 }
}
