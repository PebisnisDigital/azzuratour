<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;
class AzzuraSeoDashboard {
 const PATH='/admin/content/article/seo-dashboard';
 public static function scope():array{
  $s=AzzuraGoogleSeo::searchScope();return ['connected'=>$s!==null,'matches'=>$s['matches']??false,'property'=>$s['property']??null,'key'=>$s['key']??null];
 }
 public static function dates(int $days):array{
  $end=Carbon::now('America/Los_Angeles')->subDays(3)->startOfDay();
  return ['start'=>$end->copy()->subDays($days-1)->toDateString(),'end'=>$end->toDateString(),'days'=>$days];
 }
 private static function cacheKey(array $scope,string $kind,string $id):string{return 'azzura-gsc-v1:'.hash('sha256',$scope['key'].'|'.$kind.'|'.$id);}
 private static function metric($row):?array{
  if(!is_array($row)||!isset($row['clicks'],$row['impressions'],$row['ctr'],$row['position']))return null;
  foreach(['clicks','impressions','ctr','position'] as $k)if(!is_numeric($row[$k])||!is_finite((float)$row[$k])||$row[$k]<0)return null;
  if($row['ctr']>1)return null;
  return ['clicks'=>(int)$row['clicks'],'impressions'=>(int)$row['impressions'],'ctr'=>round(100*(float)$row['ctr'],2),'position'=>round((float)$row['position'],2)];
 }
 public static function saved(array $scope,string $kind,string $id):?array{
  if(!$scope['connected']||!$scope['matches'])return null;
  $v=Cache::get(self::cacheKey($scope,$kind,$id));return is_array($v)?$v:null;
 }
 private static function article(int $id):object{
  $row=DB::table('cms_items')->where('kind','article')->where('id',$id)->first();abort_unless($row,404);return $row;
 }
 private static function url(object $row):string{return AzzuraSeo::origin().'/artikel/'.$row->slug;}
 public static function page(Request $r):array{
  $scope=self::scope();$days=in_array((int)$r->query('days',28),[7,28,90],true)?(int)$r->query('days',28):28;$dates=self::dates($days);
  $base=DB::table('cms_items')->where('kind','article');$rows=(clone $base)->orderByDesc('updated_at')->paginate(20)->withQueryString();
  $items=[];foreach($rows as $row){$p=json_decode($row->payload,true)??[];$url=self::url($row);$items[]=['id'=>$row->id,'title'=>$p['title']??$row->slug,'published'=>(bool)$row->published,'content'=>AzzuraContentSeo::analyze($p,$row->slug)['score'],'technical'=>AzzuraTechnicalSeo::results($row),'url'=>$url,'inspection'=>$row->published?self::saved($scope,'inspection',$url):null];}
  return ['rows'=>$rows,'items'=>$items,'scope'=>array_diff_key($scope,['key'=>1]),'dates'=>$dates,'total'=>(clone $base)->count(),'published'=>(clone $base)->where('published',true)->count(),'summary'=>self::saved($scope,'performance',$dates['start'].'|'.$dates['end']),'indexing'=>AzzuraSeo::enabled()];
 }
 private static function unavailable(array $s){return response()->json(['message'=>$s['connected']?'Properti Search Console tidak mencakup domain website saat ini.':'Superadmin perlu menghubungkan Search Console terlebih dahulu.'],422);}
 private static function fetch(array $scope,string $kind,string $id,int $ttl,callable $fn){
  $key=self::cacheKey($scope,$kind,$id);$old=Cache::get($key);
  if(is_array($old)&&($old['fetched_epoch']??0)>time()-$ttl)return response()->json(['data'=>$old,'cached'=>true]);
  $lock=Cache::lock($key.':lock',100);if(!$lock->get())return response()->json(['message'=>'Permintaan data sedang berjalan.'],409);
  try{
   if(!Cache::add($key.':attempt',1,60))return response()->json(['message'=>'Tunggu 60 detik sebelum mencoba kembali.'],429);
   try{$data=$fn();}catch(\Throwable){return response()->json(['message'=>'Google belum mengembalikan data. Periksa koneksi, izin properti atau kuota. Hasil sebelumnya tetap tersedia.'],502);}
   $new=self::scope();if(!$new['connected']||$new['key']!==$scope['key'])return response()->json(['message'=>'Koneksi Google berubah. Muat ulang halaman.'],409);
   $data['fetched_at']=now('Asia/Jakarta')->format('d M Y H:i').' WIB';$data['fetched_epoch']=time();Cache::put($key,$data,now()->addDays(7));
   return response()->json(['data'=>$data,'cached'=>false]);
  }finally{$lock->release();}
 }
 public static function performance(Request $r){
  $v=$r->validate(['days'=>'required|in:7,28,90']);$scope=self::scope();if(!$scope['connected']||!$scope['matches'])return self::unavailable($scope);
  $d=self::dates((int)$v['days']);return self::fetch($scope,'performance',$d['start'].'|'.$d['end'],21600,function()use($d){
   $params=['startDate'=>$d['start'],'endDate'=>$d['end'],'type'=>'web','dataState'=>'final','aggregationType'=>'byPage','dimensionFilterGroups'=>[['groupType'=>'and','filters'=>[['dimension'=>'page','operator'=>'includingRegex','expression'=>'^'.preg_quote(AzzuraSeo::origin(),'/').'/artikel/']]]]];
   // Totals are queried directly, not summed from a potentially incomplete list of page rows.
   $total=AzzuraGoogleSeo::searchRead('performance',$params+['rowLimit'=>1]);
   $pages=AzzuraGoogleSeo::searchRead('performance',$params+['dimensions'=>['page'],'rowLimit'=>1000]);
   $rows=[];foreach((array)($pages['rows']??[]) as $p){$url=$p['keys'][0]??'';$m=self::metric($p);if($m&&is_string($url)&&str_starts_with($url,AzzuraSeo::origin().'/artikel/'))$rows[$url]=$m;}
   return ['dates'=>$d,'total'=>self::metric($total['rows'][0]??null),'pages'=>$rows,'page_limit'=>1000];
  });
 }
 public static function inspect(Request $r,int $id){
  $scope=self::scope();if(!$scope['connected']||!$scope['matches'])return self::unavailable($scope);
  $row=self::article($id);if(!$row->published)return response()->json(['message'=>'Inspeksi hanya untuk artikel publik.'],422);
  $url=self::url($row);return self::fetch($scope,'inspection',$url,86400,function()use($url){
   $data=AzzuraGoogleSeo::searchRead('inspection',['inspectionUrl'=>$url,'languageCode'=>'id-ID']);
   $i=$data['inspectionResult']['indexStatusResult']??null;if(!is_array($i)||!isset($i['verdict']))throw new \RuntimeException('Missing inspection result');
   $out=[];foreach(['verdict','coverageState','indexingState','robotsTxtState','pageFetchState','lastCrawlTime','googleCanonical','userCanonical'] as $k)$out[$k]=is_string($i[$k]??null)?mb_substr($i[$k],0,1000):null;
   return $out;
  });
 }
}
