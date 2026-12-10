<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
class AzzuraTechnicalSeo {
 const COOLDOWN=900;
 private static function fingerprint(object $row):string{return hash('sha256',$row->payload.'|'.$row->updated_at.'|'.$row->published);}
 private static function url(object $row):string{return AzzuraSeo::origin().'/artikel/'.$row->slug;}
 public static function results(object $row):array{
  $out=[];
  foreach(DB::table('article_technical_seo')->where('article_id',$row->id)->get() as $a){
   $data=json_decode($a->result,true)??[];
   if(!isset($data['score']))continue;
   $data['audited_at']=$a->audited_at;
   $data['stale']=$a->fingerprint!==self::fingerprint($row)||$a->url!==self::url($row)||!$row->published;
   $data['url']=$a->url;$out[$a->strategy]=$data;
  }
  return $out;
 }
 public static function viewData(?object $row):array{
  return ['configured'=>AzzuraGoogleSeo::state()['psi_saved'],'published'=>(bool)($row->published??false),'indexing'=>AzzuraSeo::enabled(),'results'=>$row?self::results($row):[]];
 }
 public static function run(Request $r,int $id){
  $v=$r->validate(['strategy'=>'required|in:mobile,desktop']);
  $row=DB::table('cms_items')->where('kind','article')->where('id',$id)->first();abort_unless($row,404);
  if(!$row->published)return response()->json(['message'=>'Publikasikan dan simpan artikel terlebih dahulu.'],422);
  if(!AzzuraGoogleSeo::state()['psi_saved'])return response()->json(['message'=>'Superadmin perlu menyimpan API key PageSpeed terlebih dahulu.'],422);
  $strategy=$v['strategy'];$url=self::url($row);$fingerprint=self::fingerprint($row);
  $lock=Cache::lock('technical-seo:'.$id.':'.$strategy,100);
  if(!$lock->get())return response()->json(['message'=>'Audit untuk perangkat ini sedang berjalan.'],409);
  try{
   $stored=DB::table('article_technical_seo')->where('article_id',$id)->where('strategy',$strategy)->first();
   if($stored&&$stored->fingerprint===$fingerprint&&$stored->url===$url&&\Illuminate\Support\Carbon::parse($stored->audited_at)->timestamp>time()-self::COOLDOWN){
    return response()->json(['results'=>self::results($row),'message'=>'Menampilkan hasil audit tersimpan (maks. 15 menit).','cached'=>true]);
   }
   if(!Cache::add('technical-seo-attempt:'.$id.':'.$strategy,1,60))return response()->json(['message'=>'Tunggu 60 detik sebelum mencoba audit lagi.'],429);
   try{$l=AzzuraGoogleSeo::auditArticle($url,$strategy);}catch(\Throwable){return response()->json(['message'=>'Audit Google gagal atau melebihi batas waktu. Periksa key, kuota dan akses publik. Hasil lama dipertahankan.'],502);}
   $category=$l['categories']['seo']??[];$raw=$category['score']??null;
   if(!is_numeric($raw)||$raw<0||$raw>1||!empty($l['runtimeError']))return response()->json(['message'=>'Google tidak mengembalikan skor SEO yang valid.'],502);
   // Do not store scores from redirects to login, error, or unrelated pages.
   $final=$l['finalDisplayedUrl']??$l['finalUrl']??null;
   if(!is_string($final)||rtrim($final,'/')!==rtrim($url,'/'))return response()->json(['message'=>'Google mengaudit URL berbeda. Periksa redirect dan domain artikel.'],502);
   $checks=[];$audits=$l['audits']??[];
   foreach(array_slice((array)($category['auditRefs']??[]),0,60) as $ref){
    $auditId=$ref['id']??'';$a=$audits[$auditId]??null;if(!is_array($a))continue;
    $s=$a['score']??null;
    $checks[]=['id'=>mb_substr((string)$auditId,0,100),'title'=>mb_substr((string)($a['title']??$auditId),0,300),'description'=>mb_substr((string)($a['description']??''),0,1500),'score'=>is_numeric($s)&&$s>=0&&$s<=1?(float)$s:null,'mode'=>mb_substr((string)($a['scoreDisplayMode']??''),0,30)];
   }
   $result=['score'=>(int)round((float)$raw*100),'checks'=>$checks,'lighthouse_version'=>mb_substr((string)($l['lighthouseVersion']??''),0,40),'strategy'=>$strategy];
   $fresh=DB::table('cms_items')->where('kind','article')->where('id',$id)->first();
   if(!$fresh||!$fresh->published||self::fingerprint($fresh)!==$fingerprint||self::url($fresh)!==$url)return response()->json(['message'=>'Artikel berubah selama audit. Simpan dan jalankan ulang.'],409);
   DB::table('article_technical_seo')->upsert([['article_id'=>$id,'strategy'=>$strategy,'url'=>$url,'fingerprint'=>$fingerprint,'result'=>json_encode($result,JSON_UNESCAPED_UNICODE),'audited_at'=>now()]],['article_id','strategy'],['url','fingerprint','result','audited_at']);
   return response()->json(['results'=>self::results($fresh),'message'=>'Audit Lighthouse selesai.','cached'=>false]);
  }finally{$lock->release();}
 }
}
