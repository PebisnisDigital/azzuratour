<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class AzzuraCommissionAdmin {
 public static function value(string $mode,$raw):int {
  if(in_array($mode,['disabled','inherit'],true))return 0;
  if($raw===null||$raw==='')throw ValidationException::withMessages(['value'=>'Isi nilai komisi terlebih dahulu.']);
  $s=(string)$raw;
  if($mode==='percent'){
   if(!preg_match('/^\d{1,3}(\.\d{1,2})?$/',$s)||(float)$s<=0||(float)$s>100)throw ValidationException::withMessages(['value'=>'Persentase harus lebih dari 0 sampai 100, maksimal dua angka desimal.']);
   return (int)round((float)$s*100);
  }
  if(!preg_match('/^\d{1,10}$/',$s)||(float)$s<1||(float)$s>2000000000)throw ValidationException::withMessages(['value'=>'Nominal harus berupa rupiah bulat antara 1 dan 2 miliar.']);
  return (int)$s;
 }
 public static function label(string $mode,$value):string {
  return match($mode){'fixed'=>AzzuraFinance::money($value).' / transaksi','percent'=>AzzuraPolicies::displayValue('percent',$value).'% dari nilai transaksi','inherit'=>'Ikuti aturan umum',default=>'Nonaktif / belum ditetapkan'};
 }
 public static function programs(){
  $policies=DB::table('program_policies')->get()->keyBy('program_id');
  return AzzuraPolicies::programs()->map(function($p)use($policies){
   $data=json_decode($p->payload,true)??[];
   $p->rule=$policies->get($p->id);
   $p->departure=$data['departure']??null;
   return $p;
  });
 }
 public static function saveGlobal(Request $r):void {
  $v=$r->validate(['mode'=>'required|in:disabled,fixed,percent','value'=>'nullable|string|max:20','minimum_withdrawal'=>'nullable|integer|min:1|max:2000000000','payout_schedule'=>'nullable|string|max:2000','terms'=>'nullable|string|max:10000']);
  $value=self::value($v['mode'],$v['value']??null);
  DB::table('commission_settings')->where('id',1)->update(['mode'=>$v['mode'],'value'=>$value,'minimum_withdrawal'=>$v['minimum_withdrawal']??null,'payout_schedule'=>$v['payout_schedule']??null,'terms'=>$v['terms']??null,'updated_at'=>now()]);
 }
 public static function saveProgram(Request $r,int $id):void {
  $v=$r->validate(['mode'=>'required|in:inherit,disabled,fixed,percent','value'=>'nullable|string|max:20']);
  $value=self::value($v['mode'],$v['value']??null);
  DB::transaction(function()use($id,$v,$value){
   $program=DB::table('cms_items')->where('id',$id)->where('kind','program')->lockForUpdate()->first();abort_unless($program,404);
   $data=['commission_mode'=>$v['mode'],'commission_value'=>in_array($v['mode'],['inherit','disabled'],true)?null:$value,'updated_at'=>now()];
   DB::table('program_policies')->upsert([$data+['program_id'=>$id,'created_at'=>now()]],['program_id'],array_keys($data));
  });
 }
}
