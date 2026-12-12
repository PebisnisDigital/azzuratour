<?php
use Illuminate\Support\Facades\DB;
class AzzuraDutaAgenda {
 const LABELS=['overdue'=>'Follow-up terlewat','today'=>'Follow-up hari ini','new'=>'Belum dihubungi','payment'=>'Tindak lanjut pembayaran','interested'=>'Calon jamaah tertarik','consultation'=>'Lanjutkan konsultasi'];
 public static function query(int $affiliate){
  $today=AzzuraDutaCrm::today();
  // No inferred financial due date: unscheduled payment and consultation check-ins are suggestions after three days.
  $cutoff=now()->subDays(3)->toDateTimeString();
  $base=DB::query()->fromSub(AzzuraDutaCrm::query($affiliate),'crm')
   ->whereIn('crm_stage',['new','contacted','consultation','interested','booking','dp'])
   ->select('crm.*')
   ->selectRaw("CASE
    WHEN next_contact < ? THEN 'overdue'
    WHEN next_contact = ? THEN 'today'
    WHEN next_contact IS NOT NULL THEN NULL
    WHEN crm_stage='new' AND last_contact IS NULL THEN 'new'
    WHEN COALESCE(last_contact,updated_at) <= ? AND crm_stage IN ('booking','dp') THEN 'payment'
    WHEN COALESCE(last_contact,created_at) <= ? AND crm_stage='interested' THEN 'interested'
    WHEN COALESCE(last_contact,created_at) <= ? AND crm_stage IN ('new','contacted','consultation') THEN 'consultation'
    ELSE NULL END as agenda_kind",[$today,$today,$cutoff,$cutoff,$cutoff]);
  return DB::query()->fromSub($base,'agenda')->whereNotNull('agenda_kind');
 }
 public static function counts(int $affiliate):array{
  $counts=self::query($affiliate)->select('agenda_kind')->selectRaw('COUNT(*) as total')->groupBy('agenda_kind')->pluck('total','agenda_kind');
  return array_map(fn($key)=>(int)$counts->get($key,0),array_combine(array_keys(self::LABELS),array_keys(self::LABELS)));
 }
 public static function rows(int $affiliate,string $filter){
  $q=self::query($affiliate);if(isset(self::LABELS[$filter]))$q->where('agenda_kind',$filter);
  return $q->orderByRaw("CASE agenda_kind WHEN 'overdue' THEN 1 WHEN 'today' THEN 2 WHEN 'new' THEN 3 WHEN 'payment' THEN 4 WHEN 'interested' THEN 5 ELSE 6 END")->orderBy('next_contact')->orderBy('created_at')->orderBy('id');
 }
}
