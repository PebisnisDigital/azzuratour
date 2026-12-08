<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class AzzuraAffiliatePrograms {
 public static function all(){
  $today=(new \DateTimeImmutable('today',new \DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
  $global=AzzuraFinance::policy();
  return AzzuraCommissionAdmin::programs()->map(function($p)use($today,$global){
   $p->data=json_decode($p->payload,true)??[];
   $p->available=(bool)$p->published&&is_string($p->departure)&&$p->departure>=$today;
   $p->enabled=(bool)($p->rule->affiliate_enabled??false);
   $p->mode=$p->rule->commission_mode??'inherit';
   $p->commission=$p->mode==='inherit'?$global:(object)['mode'=>$p->mode,'value'=>$p->rule->commission_value??0];
   return $p;
  });
 }
 public static function active(){return self::all()->filter(fn($p)=>$p->enabled&&$p->available)->values();}
 public static function save(Request $r,int $id):void {
  $r->validate(['enabled'=>'required|in:0,1']);
  DB::transaction(function()use($r,$id){
   $p=DB::table('cms_items')->where('id',$id)->where('kind','program')->lockForUpdate()->first();abort_unless($p,404);
   $data=json_decode($p->payload,true)??[];
   $today=(new \DateTimeImmutable('today',new \DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
   if($r->boolean('enabled')&&(!$p->published||empty($data['departure'])||$data['departure']<$today))throw ValidationException::withMessages(['enabled'=>'Hanya paket publik dengan jadwal yang belum berlalu dapat diaktifkan.']);
   DB::table('program_policies')->upsert([['program_id'=>$id,'affiliate_enabled'=>$r->boolean('enabled'),'created_at'=>now(),'updated_at'=>now()]],['program_id'],['affiliate_enabled','updated_at']);
  });
 }
 public static function referralAccount(string $code){
  return AzzuraDutaManual::query()->where('a.code',$code)->where('a.enabled',true)->where('p.status','approved')->first();
 }
 public static function program(string $slug){return self::active()->firstWhere('slug',$slug);}
}
