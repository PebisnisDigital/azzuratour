<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class AzzuraDutaCrm {
 const STAGES=['new'=>'Calon Jamaah Baru','contacted'=>'Sudah Dihubungi','consultation'=>'Sedang Konsultasi','interested'=>'Tertarik Berangkat','not_interested'=>'Belum Berminat'];
 const LABELS=self::STAGES+['booking'=>'Booking / Belum Bayar','dp'=>'DP / Cicilan','paid'=>'Lunas','cancelled'=>'Dibatalkan','rejected'=>'Ditolak Admin','review'=>'Perlu Verifikasi'];
 public static function today():string{return now('Asia/Jakarta')->toDateString();}
 public static function query(int $affiliate){
  $latest=DB::table('duta_crm_events')->where('affiliate_id',$affiliate)->select('claim_id')->selectRaw('MAX(id) as event_id')->groupBy('claim_id');
  return DB::table('duta_jamaah_claims as c')->where('c.affiliate_id',$affiliate)
   ->leftJoinSub($latest,'latest','latest.claim_id','=','c.id')->leftJoin('duta_crm_events as e','e.id','=','latest.event_id')
   ->leftJoin('jamaah_transactions as t',function($j){$j->on('t.id','=','c.transaction_id')->on('t.affiliate_id','=','c.affiliate_id');})
   ->select('c.*','e.id as crm_event_id','e.note as last_note','e.next_contact','e.created_at as last_contact','t.status as payment_status','t.paid_amount','t.total')
   ->selectRaw("CASE WHEN c.status='rejected' THEN 'rejected' WHEN c.status='converted' THEN CASE WHEN t.status='paid' THEN 'paid' WHEN t.status='cancelled' THEN 'cancelled' WHEN t.status='pending' AND t.paid_amount>0 THEN 'dp' WHEN t.status='pending' THEN 'booking' ELSE 'review' END ELSE COALESCE(e.stage,'new') END as crm_stage");
 }
 public static function editable($row):bool{return in_array($row->crm_stage,['new','contacted','consultation','interested','not_interested','booking','dp'],true);}
 public static function owned(int $affiliate,int $id){
  $row=self::query($affiliate)->where('c.id',$id)->first();abort_unless($row,404);return $row;
 }
 public static function history(int $affiliate,int $id){
  return DB::table('duta_crm_events')->where('affiliate_id',$affiliate)->where('claim_id',$id)->orderByDesc('id')->paginate(20);
 }
 public static function filtered(int $affiliate,string $filter,string $search=''){
  $q=DB::query()->fromSub(self::query($affiliate),'crm');
  if($filter==='due')$q->whereIn('crm_stage',['new','contacted','consultation','interested','booking','dp'])->whereNotNull('next_contact')->where('next_contact','<=',self::today());
  elseif(isset(self::LABELS[$filter]))$q->where('crm_stage',$filter);
  $search=trim($search);
  if($search!==''){
   $phone=preg_match('/^[0-9+() .-]+$/D',$search)?preg_replace('/[^0-9]/','',$search):'';
   if(str_starts_with($phone,'0'))$phone='62'.substr($phone,1);
   $q->where(function($q)use($search,$phone){
    $q->whereRaw('LOCATE(LOWER(?),LOWER(name)) > 0',[$search]);
    if($phone!=='')$q->orWhereRaw('LOCATE(?,whatsapp) > 0',[$phone]);
   });
  }
  return $q->orderByRaw('CASE WHEN next_contact IS NULL THEN 1 ELSE 0 END')->orderBy('next_contact')->orderByDesc('id');
 }
 public static function counts(int $affiliate){
  return DB::query()->fromSub(self::query($affiliate),'crm')->select('crm_stage')->selectRaw('COUNT(*) as total')->groupBy('crm_stage')->pluck('total','crm_stage');
 }
 public static function save(Request $r,int $affiliate,int $id):void{
  $v=$r->validate(['stage'=>'nullable|in:new,contacted,consultation,interested,not_interested','note'=>'required|string|max:1500','next_contact'=>'nullable|date_format:Y-m-d']);
  if(!empty($v['next_contact'])&&$v['next_contact']<self::today())AzzuraFinance::fail('next_contact','Jadwal follow-up tidak boleh sebelum hari ini.');
  DB::transaction(function()use($v,$affiliate,$id){
   $claim=DB::table('duta_jamaah_claims')->where('id',$id)->where('affiliate_id',$affiliate)->lockForUpdate()->first();abort_unless($claim,404);
   $row=self::owned($affiliate,$id);
   if(!self::editable($row))AzzuraFinance::fail('stage','Calon jamaah ini sudah ditutup atau perlu verifikasi admin.');
   $stage=$claim->status==='pending'?($v['stage']??null):$row->crm_stage;
   if(!$stage)AzzuraFinance::fail('stage','Pilih tahap follow-up.');
   if($stage==='not_interested'&&!empty($v['next_contact']))AzzuraFinance::fail('next_contact','Kosongkan jadwal jika calon jamaah belum berminat.');
   DB::table('duta_crm_events')->insert(['claim_id'=>$id,'affiliate_id'=>$affiliate,'stage'=>$stage,'note'=>$v['note'],'next_contact'=>$v['next_contact']??null,'created_at'=>now()]);
  },3);
 }
}
