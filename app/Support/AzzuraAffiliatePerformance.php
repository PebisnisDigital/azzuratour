<?php
use Illuminate\Support\Facades\DB;
class AzzuraAffiliatePerformance {
 const FIELDS=['clicks','leads','lead_pending','lead_converted','lead_rejected','orders','unpaid_orders','paid_orders','cancelled_orders','participants','booked_value','received','commission_earned','commission_pending'];
 public static function query(){
  $leads=DB::table('duta_jamaah_claims')->select('affiliate_id')->selectRaw("COUNT(*) as leads, SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) as lead_pending, SUM(CASE WHEN status='converted' THEN 1 ELSE 0 END) as lead_converted, SUM(CASE WHEN status='rejected' THEN 1 ELSE 0 END) as lead_rejected")->groupBy('affiliate_id');
  $orders=DB::table('jamaah_transactions')->whereNotNull('affiliate_id')->select('affiliate_id')->selectRaw("SUM(CASE WHEN status IN ('pending','paid') THEN 1 ELSE 0 END) as orders, SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) as unpaid_orders, SUM(CASE WHEN status='paid' THEN 1 ELSE 0 END) as paid_orders, SUM(CASE WHEN status='cancelled' THEN 1 ELSE 0 END) as cancelled_orders, SUM(CASE WHEN status IN ('pending','paid') THEN quantity ELSE 0 END) as participants, SUM(CASE WHEN status IN ('pending','paid') THEN total ELSE 0 END) as booked_value, SUM(CASE WHEN status IN ('pending','paid') THEN CASE WHEN checkout_key IS NULL AND status='paid' THEN total ELSE paid_amount END ELSE 0 END) as received, SUM(CASE WHEN status='paid' THEN commission_amount ELSE 0 END) as commission_earned, SUM(CASE WHEN status='pending' THEN commission_amount ELSE 0 END) as commission_pending")->groupBy('affiliate_id');
  $q=AzzuraDutaManual::query()->leftJoinSub($leads,'lead_stats','lead_stats.affiliate_id','=','a.id')->leftJoinSub($orders,'order_stats','order_stats.affiliate_id','=','a.id')->selectRaw('COALESCE(a.referral_opens,0) as clicks');
  foreach(array_slice(self::FIELDS,1) as $field){$source=str_starts_with($field,'lead')?'lead_stats':'order_stats';$q->selectRaw("COALESCE($source.$field,0) as $field");}
  return $q;
 }
 public static function totals():object{
  $q=DB::query()->fromSub(self::query(),'performance');
  foreach(self::FIELDS as $field)$q->selectRaw("COALESCE(SUM($field),0) as $field");
  return $q->first();
 }
 public static function rate($r):?string {
  return (int)$r->leads>0?number_format(100*(int)$r->lead_converted/(int)$r->leads,1,',','.').'%':null;
 }
 public static function ranking(string $sort){
  $columns=['orders'=>'orders','paid'=>'paid_orders','leads'=>'leads','clicks'=>'clicks','revenue'=>'booked_value','received'=>'received'];
  return self::query()->orderByDesc($columns[$sort]??'orders')->orderBy('a.id');
 }
}
