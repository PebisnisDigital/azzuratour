<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class AzzuraPolicies {
 public static function programs(){
  return DB::table('cms_items')->where('kind','program')->orderByDesc('id')->get()->map(function($row){$p=json_decode($row->payload,true);$row->name=$p['name']??$row->slug;return $row;});
 }
 public static function get(int $id){return DB::table('program_policies')->where('program_id',$id)->first();}
 public static function bySlug(string $slug){
  $id=DB::table('cms_items')->where('kind','program')->where('slug',$slug)->where('published',true)->value('id');
  return $id?self::get((int)$id):null;
 }
 public static function save(Request $r,int $id):void {
  abort_unless(DB::table('cms_items')->where('id',$id)->where('kind','program')->exists(),404);
  $v=$r->validate(['commission_mode'=>'required|in:inherit,disabled,fixed,percent','commission_value'=>'nullable|numeric|min:0|max:2000000000','dp_mode'=>'required|in:unset,fixed,percent','dp_value'=>'nullable|numeric|min:0|max:2000000000','installments'=>'nullable|integer|min:1|max:120','settlement_days'=>'nullable|integer|min:0|max:3650','payment_terms'=>'nullable|string|max:10000','cancellation_terms'=>'nullable|string|max:10000','refund_terms'=>'nullable|string|max:10000']);
  foreach(['commission','dp'] as $prefix){
   $mode=$v[$prefix.'_mode'];$value=$v[$prefix.'_value']??null;
   if(in_array($mode,['fixed','percent'],true)){
    if($value===null||($prefix==='commission'&&(float)$value<=0))AzzuraFinance::fail($prefix.'_value','Isi nilai yang sesuai dengan jenis aturan.');
    if($mode==='percent'){
     if((float)$value>100||!preg_match('/^\d+(\.\d{1,2})?$/',(string)$value))AzzuraFinance::fail($prefix.'_value','Persentase 0–100, maksimal dua angka desimal.');
     $value=(int)round((float)$value*100);
    }else{if((float)$value!==floor((float)$value))AzzuraFinance::fail($prefix.'_value','Nominal rupiah harus bilangan bulat.');$value=(int)$value;}
   }else $value=null;
   $v[$prefix.'_value']=$value;
  }
  $v['publish_terms']=$r->boolean('publish_terms');$v['updated_at']=now();
  DB::table('program_policies')->upsert([$v+['program_id'=>$id,'created_at'=>now()]],['program_id'],array_keys($v));
 }
 public static function commissionFor(string $name,?int $id):object {
  $global=AzzuraFinance::policy();
  if(!$id){
   $matches=self::programs()->filter(fn($p)=>$p->name===$name);
   if($matches->count()>1)AzzuraFinance::fail('program_id','Nama program tidak unik. Pilih paket yang tepat.');
   $id=$matches->count()===1?(int)$matches->first()->id:null;
  }else{
   $p=DB::table('cms_items')->where('kind','program')->where('id',$id)->first();
   if(!$p)AzzuraFinance::fail('program_id','Program tidak ditemukan.');
   if((json_decode($p->payload,true)['name']??null)!==$name)AzzuraFinance::fail('program_id','Paket harus sesuai nama program calon jamaah.');
  }
  $p=$id?self::get($id):null;
  if(!$p||$p->commission_mode==='inherit')return $global;
  return (object)['mode'=>$p->commission_mode,'value'=>$p->commission_value??0];
 }
 public static function displayValue(?string $mode,$value){return $value===null?'':($mode==='percent'?rtrim(rtrim(number_format($value/100,2,'.',''),'0'),'.'):$value);}
}
