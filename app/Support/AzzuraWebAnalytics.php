<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class AzzuraWebAnalytics {
 const PREF='azzura_analytics_choice';
 const VISITOR='azzura_analytics_visitor';
 const PAGES=['beranda','program','detail_program','halalove','umroh_prive','galeri','tentang','artikel','detail_artikel','kontak','duta','privasi'];
 const EVENTS=['page_view','section_view','whatsapp_click','duta_click','gallery_open','video_play','consultation_click','heartbeat'];
 const SOURCES=['langsung','google','instagram','facebook','whatsapp','tiktok','youtube','affiliate','lainnya'];
 public static function settings():object{
  try{return DB::table('web_analytics_settings')->where('id',1)->first()??(object)['enabled'=>false,'provider'=>'none','tag_id'=>null];}
  catch(\Throwable $e){report($e);return (object)['enabled'=>false,'provider'=>'none','tag_id'=>null];}
 }
 public static function excluded(Request $r):bool{return (bool)$r->session()->get('azzura_admin')||(bool)$r->session()->get('azzura_review_role');}
 public static function allowed(Request $r):bool{return !self::excluded($r)&&$r->cookie(self::PREF)==='allow'&&$r->header('Sec-GPC')!=='1';}
 private static function landingSource(Request $r):string{
  if($r->cookie(AzzuraReferral::COOKIE)!==null)return 'affiliate';
  $map=['google'=>'google','instagram'=>'instagram','ig'=>'instagram','facebook'=>'facebook','fb'=>'facebook','whatsapp'=>'whatsapp','wa'=>'whatsapp','tiktok'=>'tiktok','youtube'=>'youtube'];
  $u=$r->query('utm_source');if(is_string($u)&&$u!=='')return $map[strtolower($u)]??'lainnya';
  $host=strtolower((string)parse_url((string)$r->headers->get('referer'),PHP_URL_HOST));
  if($host===''||$host===$r->getHost())return 'langsung';
  foreach(['google','instagram','facebook','whatsapp','tiktok','youtube'] as $name){if(preg_match('~(^|\\.)'.$name.'\\.~',$host))return $name;}
  return 'lainnya';
 }
 public static function config(Request $r):array{
  $s=self::settings();
  return ['enabled'=>(bool)$s->enabled,'provider'=>$s->provider,'tagId'=>$s->tag_id,'choice'=>$r->cookie(self::PREF),'allowed'=>self::allowed($r),'csrf'=>csrf_token(),'landingSource'=>$r->session()->get('analytics_landing_source',self::landingSource($r)),'affiliate'=>!self::excluded($r)&&$r->cookie(AzzuraReferral::COOKIE)!==null];
 }
 public static function consent(Request $r){
  $v=$r->validate(['choice'=>'required|in:allow,deny','return_path'=>'nullable|string|max:220','source'=>'nullable|in:'.implode(',',self::SOURCES)]);
  $choice=$r->header('Sec-GPC')==='1'?'deny':$v['choice'];
  $path=$v['return_path']??'/privasi-cookie';
  if(!preg_match('~^/(?:program(?:/[a-z0-9-]+)?|artikel(?:/[a-z0-9-]+)?|tentang-kami|kontak|daftar-affiliate|privasi-cookie)?$~D',$path))$path='/privasi-cookie';
  if($choice==='allow'&&!$r->expectsJson())$r->session()->flash('analytics_landing_source',$v['source']??'langsung');
  $response=$r->expectsJson()?response()->json(['choice'=>$choice,'allowed'=>$choice==='allow'&&!self::excluded($r)&&self::settings()->enabled]):redirect()->to($path);
  $response->header('Cache-Control','no-store, private')->cookie(self::PREF,$choice,365*1440,'/',null,($r->isSecure()||(bool)config('session.secure')),true,false,'lax');
  if($choice==='deny'){
   $id=self::visitor($r);
   if($id)DB::table('web_analytics_visitors')->upsert([['visitor'=>$id,'page'=>'privasi','source'=>'langsung','seen_at'=>now('UTC'),'revoked_at'=>now('UTC')]],['visitor'],['revoked_at']);
   return $response->cookie(self::VISITOR,'',-2628000,'/',null,($r->isSecure()||(bool)config('session.secure')),true,false,'lax');
  }
  $token=$r->cookie(self::VISITOR);
  if(!is_string($token)||!Str::isUuid($token)||DB::table('web_analytics_visitors')->where('visitor',hash_hmac('sha256',$token,(string)config('app.key')))->whereNotNull('revoked_at')->exists())$token=(string)Str::uuid();
  return $response->cookie(self::VISITOR,$token,365*1440,'/',null,($r->isSecure()||(bool)config('session.secure')),true,false,'lax');
 }
 private static function visitor(Request $r):?string{
  $token=$r->cookie(self::VISITOR);
  return is_string($token)&&Str::isUuid($token)?hash_hmac('sha256',$token,(string)config('app.key')):null;
 }
 public static function collect(Request $r){
  $s=self::settings();$id=self::visitor($r);
  if(!$s->enabled||!self::allowed($r)||!$id)return response()->noContent();
  $v=$r->validate(['event'=>'required|in:'.implode(',',self::EVENTS),'page'=>'required|in:'.implode(',',self::PAGES),'source'=>'required|in:'.implode(',',self::SOURCES),'key'=>'required|uuid']);
  $now=now('UTC');$source=$v['source'];
  DB::transaction(function()use($id,$v,$now,$source){
   DB::table('web_analytics_visitors')->insertOrIgnore(['visitor'=>$id,'page'=>$v['page'],'source'=>$source,'seen_at'=>$now,'revoked_at'=>null]);
   $row=DB::table('web_analytics_visitors')->where('visitor',$id)->lockForUpdate()->first();
   if(!$row||$row->revoked_at)return;
   DB::table('web_analytics_visitors')->where('visitor',$id)->update(['page'=>$v['page'],'source'=>$source,'seen_at'=>$now]);
   if($v['event']!=='heartbeat')DB::table('web_analytics_events')->insertOrIgnore(['visitor'=>$id,'event_key'=>$v['key'],'event'=>$v['event'],'page'=>$v['page'],'source'=>$source,'created_at'=>$now]);
  });
  try{self::prune();}catch(\Throwable $e){report($e);}
  return response()->noContent();
 }
 private static function prune():void{
  if(Cache::add('azzura_analytics_prune_v1',1,86400)){
   DB::table('web_analytics_events')->where('created_at','<',now('UTC')->subDays(90))->delete();
   DB::table('web_analytics_visitors')->whereNull('revoked_at')->where('seen_at','<',now('UTC')->subDays(1))->delete();
   DB::table('web_analytics_visitors')->where('revoked_at','<',now('UTC')->subDays(365))->delete();
  }
 }
 public static function save(Request $r):void{
  $v=$r->validate(['enabled'=>'required|in:0,1','provider'=>'required|in:none,ga4,gtm','tag_id'=>'nullable|string|max:32']);
  $tag=strtoupper(trim($v['tag_id']??''));$provider=$v['provider'];
  if($provider!=='none'&&!preg_match($provider==='ga4'?'/^G-[A-Z0-9]{4,20}$/':'/^GTM-[A-Z0-9]{4,20}$/',$tag))throw ValidationException::withMessages(['tag_id'=>'ID tracking tidak sesuai format provider.']);
  DB::table('web_analytics_settings')->where('id',1)->update(['enabled'=>(bool)$v['enabled'],'provider'=>$provider,'tag_id'=>$provider==='none'?null:$tag,'updated_at'=>now()]);
 }
 public static function data(int $days=7):array{
  $days=in_array($days,[1,7,30,90],true)?$days:7;
  try{self::prune();}catch(\Throwable $e){report($e);}
  $now=now('UTC');$today=$now->copy()->setTimezone('Asia/Jakarta')->startOfDay()->utc();$from=$today->copy()->subDays($days-1);
  $active=DB::table('web_analytics_visitors')->whereNull('revoked_at')->where('seen_at','>=',$now->copy()->subSeconds(75));
  $todayEvents=DB::table('web_analytics_events')->where('created_at','>=',$today);
  $period=DB::table('web_analytics_events')->where('created_at','>=',$from);
  $todayViews=(clone $todayEvents)->where('event','page_view');
  $periodViews=(clone $period)->where('event','page_view');
  $sourceRows=(clone $periodViews)->selectRaw('source, COUNT(DISTINCT visitor) as total')->groupBy('source')->orderByDesc('total')->get();
  $pageRows=(clone $active)->selectRaw('page, COUNT(*) as total')->groupBy('page')->orderByDesc('total')->get();
  $top=(clone $period)->whereIn('event',['page_view','section_view'])->selectRaw('page, COUNT(*) as total')->groupBy('page')->orderByDesc('total')->get();
  $recent=DB::table('web_analytics_events')->select('event','page','source','created_at')->where('created_at','>=',$now->copy()->subMinutes(30))->orderByDesc('id')->limit(20)->get();
  $minute=$now->copy()->startOfMinute();$series=[];
  for($i=5;$i>=0;$i--){$a=$minute->copy()->subMinutes(5*$i+4);$b=$minute->copy()->subMinutes(5*$i)->addMinute();$series[]=['label'=>$a->copy()->setTimezone('Asia/Jakarta')->format('H:i'),'total'=>DB::table('web_analytics_events')->where('event','page_view')->where('created_at','>=',$a)->where('created_at','<',$b)->count()];}
  $daily= (clone $periodViews)->selectRaw("DATE(DATE_ADD(created_at, INTERVAL 7 HOUR)) as day, COUNT(*) as views, COUNT(DISTINCT visitor) as visitors")->groupByRaw("DATE(DATE_ADD(created_at, INTERVAL 7 HOUR))")->get()->keyBy('day');
  $history=[];for($i=0;$i<$days;$i++){$d=$from->copy()->addDays($i)->setTimezone('Asia/Jakarta');$row=$daily->get($d->format('Y-m-d'));$history[]=['label'=>$d->format('d/m'),'views'=>(int)($row->views??0),'visitors'=>(int)($row->visitors??0)];}
  $paid=DB::table('jamaah_transactions')->where('status','paid')->where('paid_at','>=',$today);
  return ['updated'=>$now->copy()->setTimezone('Asia/Jakarta')->format('H:i:s').' WIB','enabled'=>(bool)self::settings()->enabled,'days'=>$days,'active'=>$active->count(),'today_visitors'=>(clone $todayViews)->distinct()->count('visitor'),'today_views'=>$todayViews->count(),'whatsapp'=>(clone $todayEvents)->where('event','whatsapp_click')->count(),'duta_clicks'=>(clone $todayEvents)->where('event','duta_click')->count(),'gallery'=>(clone $todayEvents)->where('event','gallery_open')->count(),'applications'=>DB::table('affiliate_applications')->where('created_at','>=',$today)->count(),'jamaah'=>DB::table('jamaah_transactions')->where('created_at','>=',$today)->count(),'paid'=>$paid->count(),'affiliate_jamaah'=>DB::table('jamaah_transactions')->where('created_at','>=',$today)->whereNotNull('affiliate_id')->count(),'period_visitors'=>(clone $periodViews)->distinct()->count('visitor'),'period_views'=>$periodViews->count(),'sources'=>$sourceRows,'pages'=>$pageRows,'top'=>$top,'recent'=>$recent,'series'=>$series,'history'=>$history];
 }
}
