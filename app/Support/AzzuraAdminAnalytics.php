<?php
use Illuminate\Support\Facades\DB;
class AzzuraAdminAnalytics {
 public static function data(int $days):array {
  $days=in_array($days,[7,30,90],true)?$days:30;
  $end=new \DateTimeImmutable('today',new \DateTimeZone('Asia/Jakarta'));
  $start=$end->modify('-'.($days-1).' days');$utc=new \DateTimeZone('UTC');
  $from=$start->setTimezone($utc)->format('Y-m-d H:i:s');$until=$end->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s');
  $paid=DB::table('jamaah_transactions')->where('status','paid')->where('paid_at','>=',$from)->where('paid_at','<',$until);
  $leads=DB::table('consultation_leads')->where('created_at','>=',$from)->where('created_at','<',$until);
  $revenue=(int)(clone $paid)->sum('total');$orders=(clone $paid)->count();
  $leadCount=(clone $leads)->count();
  $active=DB::table('affiliate_accounts')->join('affiliate_applications','affiliate_applications.id','=','affiliate_accounts.application_id')->where('affiliate_accounts.enabled',true)->whereNotNull('affiliate_accounts.password_hash')->where('affiliate_applications.status','approved')->count();
  $daily=(clone $paid)->selectRaw("DATE(DATE_ADD(paid_at, INTERVAL 7 HOUR)) as day, SUM(total) as amount")->groupByRaw("DATE(DATE_ADD(paid_at, INTERVAL 7 HOUR))")->pluck('amount','day');
  $series=[];for($i=0;$i<$days;$i++){$date=$start->modify('+'.$i.' days');$series[]=['date'=>$date->format('d/m'),'amount'=>(int)($daily[$date->format('Y-m-d')]??0)];}
  $programs=(clone $paid)->selectRaw('program, SUM(total) as amount, COUNT(*) as count')->groupBy('program')->orderByDesc('amount')->get();
  $categories=[];$other=0;foreach($programs as $i=>$p){if($i<4)$categories[]=['label'=>$p->program,'amount'=>(int)$p->amount];else $other+=(int)$p->amount;}if($other>0)$categories[]=['label'=>'Lainnya','amount'=>$other];
  $recent=DB::table('jamaah_transactions')->join('consultation_leads','consultation_leads.id','=','jamaah_transactions.lead_id')->select('jamaah_transactions.id','jamaah_transactions.program','jamaah_transactions.total','jamaah_transactions.status','consultation_leads.name')->orderByDesc('jamaah_transactions.id')->limit(5)->get();
  $recentLeads=DB::table('consultation_leads')->leftJoin('affiliate_accounts','affiliate_accounts.id','=','consultation_leads.affiliate_id')->select('consultation_leads.id','consultation_leads.name','consultation_leads.program','consultation_leads.status','affiliate_accounts.code')->orderByDesc('consultation_leads.id')->limit(5)->get();
  $counts=[];foreach(AzzuraCms::kinds() as $key=>$label)$counts[$key]=DB::table('cms_items')->where('kind',$key)->count();
  $counts['affiliate']=DB::table('affiliate_applications')->count();
  $pending=DB::table('commission_withdrawals')->whereIn('status',['pending','approved'])->count();
  return compact('days','revenue','orders','leadCount','active','series','categories','programs','recent','recentLeads','counts','pending')+['referralLeads'=>(clone $leads)->whereNotNull('affiliate_id')->count(),'directLeads'=>(clone $leads)->whereNull('affiliate_id')->count(),'period'=>$start->format('d/m/Y').' – '.$end->format('d/m/Y')];
 }
}
