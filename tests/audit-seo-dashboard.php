<?php
require __DIR__.'/../vendor/autoload.php';$app=require __DIR__.'/../bootstrap/app.php';$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;use Illuminate\Support\Facades\Crypt;use Illuminate\Support\Facades\Http;use Illuminate\Http\Request;
function check($ok,$label){if(!$ok){fwrite(STDERR,'FAIL '.$label.PHP_EOL);exit(1);}}
set_exception_handler(function(\Throwable $e){fwrite(STDERR,'FAIL '.$e->getMessage().PHP_EOL);exit(1);});
check(env('APP_ENV')==='testing'&&env('DB_DATABASE')==='azzura_audit','isolated');
$req=Request::create('/admin/content/article/seo-dashboard/performance','POST',['days'=>28]);
check(AzzuraSeoDashboard::performance($req)->getStatusCode()===422,'not connected');
$property=AzzuraSeo::origin().'/';$url=$property.'artikel/dashboard-test';
$id=DB::table('cms_items')->insertGetId(['kind'=>'article','slug'=>'dashboard-test','payload'=>json_encode(['title'=>'Dashboard test','body'=>'Test only']),'published'=>true,'created_at'=>now(),'updated_at'=>now()]);
DB::table('google_seo_settings')->where('id',1)->update(['client_id'=>'audit.apps.googleusercontent.com','client_secret'=>Crypt::encryptString('mock_secret'),'refresh_token'=>Crypt::encryptString('mock_refresh'),'property'=>$property]);
check(AzzuraSeoDashboard::scope()['matches'],'matching property');
Http::preventStrayRequests();Http::fake(function($r)use($url){
 if($r->url()===AzzuraGoogleSeo::TOKEN)return Http::response(['access_token'=>'mock_access'],200);
 if(str_contains($r->url(),'/searchAnalytics/query')){check($r['dataState']==='final'&&$r['type']==='web'&&$r['aggregationType']==='byPage','query data final');$row=['clicks'=>12,'impressions'=>100,'ctr'=>.12,'position'=>4.3];if(isset($r['dimensions']))$row['keys']=[$url];return Http::response(['rows'=>[$row]],200);}
 if(str_contains($r->url(),'urlInspection/index:inspect')){check($r['inspectionUrl']===$url,'fixed article url');return Http::response(['inspectionResult'=>['indexStatusResult'=>['verdict'=>'PASS','coverageState'=>'Indexed','googleCanonical'=>$url]]],200);}
 return Http::response([],500);
});
$a=AzzuraSeoDashboard::performance($req);check($a->getStatusCode()===200,'performance');$v=$a->getData(true)['data'];check($v['total']['clicks']===12&&$v['total']['ctr']===12&&$v['pages'][$url]['position']===4.3,'actual API values');
$n=count(Http::recorded());check(AzzuraSeoDashboard::performance($req)->getData(true)['cached']&&count(Http::recorded())===$n,'cache');
$inspect=AzzuraSeoDashboard::inspect($req,$id);check($inspect->getStatusCode()===200&&$inspect->getData(true)['data']['verdict']==='PASS','index inspection');DB::table('cms_items')->where('id',$id)->update(['published'=>false]);check(AzzuraSeoDashboard::inspect($req,$id)->getStatusCode()===422,'draft denied');
DB::table('google_seo_settings')->where('id',1)->update(['property'=>'sc-domain:unrelated.invalid']);check(AzzuraSeoDashboard::performance($req)->getStatusCode()===422,'wrong domain denied');
DB::table('google_seo_settings')->where('id',1)->update(['client_id'=>null,'client_secret'=>null,'refresh_token'=>null,'property'=>null]);check(AzzuraSeoDashboard::scope()['connected']===false,'disconnect');DB::table('cms_items')->where('id',$id)->delete();
echo "PASS GSC performance, article filter, CTR conversion, cache, inspection, draft/property rejection and disconnect\n";
