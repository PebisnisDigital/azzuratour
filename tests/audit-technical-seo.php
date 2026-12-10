<?php
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
function check($ok,$label){if(!$ok){fwrite(STDERR,'FAIL '.$label.PHP_EOL);exit(1);}}
set_exception_handler(function(\Throwable $e){fwrite(STDERR,'FAIL '.$e->getMessage().PHP_EOL);exit(1);});
check(env('APP_ENV')==='testing'&&env('DB_DATABASE')==='azzura_audit','isolated DB');
$id=DB::table('cms_items')->insertGetId(['kind'=>'article','slug'=>'technical-audit-test','payload'=>json_encode(['title'=>'Technical audit test','body'=>'Test only']),'published'=>false,'created_at'=>now(),'updated_at'=>now()]);
$req=fn($strategy)=>Request::create('/admin/content/article/'.$id.'/technical-seo','POST',['strategy'=>$strategy]);
check(AzzuraTechnicalSeo::run($req('mobile'),$id)->getStatusCode()===422,'draft denied');
DB::table('cms_items')->where('id',$id)->update(['published'=>true]);check(AzzuraTechnicalSeo::run($req('mobile'),$id)->getStatusCode()===422,'no key');
$key='mock_technical_key_123456789012345';DB::table('google_seo_settings')->where('id',1)->update(['psi_key'=>Crypt::encryptString($key)]);
$url=AzzuraSeo::origin().'/artikel/technical-audit-test';$failure=false;
Http::preventStrayRequests();Http::fake(function($r)use($url,&$failure){if($failure)return Http::response(['error'=>['message'=>'Mock quota failure']],429);return Http::response(['lighthouseResult'=>['finalDisplayedUrl'=>$url,'lighthouseVersion'=>'12.0.0','categories'=>['seo'=>['score'=>$r['strategy']==='mobile'?.92:.98,'auditRefs'=>[['id'=>'meta-description']]]],'audits'=>['meta-description'=>['title'=>'Meta description','description'=>'Test only','score'=>0,'scoreDisplayMode'=>'binary']]]],200);});
$m=AzzuraTechnicalSeo::run($req('mobile'),$id);check($m->getStatusCode()===200,'mobile');$v=$m->getData(true);check($v['results']['mobile']['score']===92&&!$v['cached'],'Google score');
check($v['results']['mobile']['checks'][0]['score']===0,'Google audit reference');
$n=count(Http::recorded());$m=AzzuraTechnicalSeo::run($req('mobile'),$id);check($m->getData(true)['cached']&&count(Http::recorded())===$n,'cache');
$d=AzzuraTechnicalSeo::run($req('desktop'),$id);check($d->getData(true)['results']['desktop']['score']===98,'desktop independent');check(!str_contains($d->getContent(),$key),'secret not exposed');
DB::table('cms_items')->where('id',$id)->update(['payload'=>json_encode(['title'=>'Changed','body'=>'Test only'])]);$row=DB::table('cms_items')->where('id',$id)->first();check(AzzuraTechnicalSeo::results($row)['mobile']['stale'],'stale on update');Cache::forget('technical-seo-attempt:'.$id.':mobile');$failure=true;$fail=AzzuraTechnicalSeo::run($req('mobile'),$id);check($fail->getStatusCode()===502,'API failure');check(AzzuraTechnicalSeo::results($row)['mobile']['score']===92,'old score retained');
check(Http::recorded()->contains(fn($pair)=>$pair[0]['key']===$key&&$pair[0]['url']===$url&&$pair[0]['category']==='seo'),'fixed Google URL and params');
DB::table('cms_items')->where('id',$id)->delete();check(DB::table('article_technical_seo')->where('article_id',$id)->count()===0,'cascade deletion');
DB::table('google_seo_settings')->where('id',1)->update(['psi_key'=>null]);echo "PASS technical SEO: draft/key gates, mocked Google score, audit details, cache, independent devices, stale detection, failures, key secrecy, cascade deletion\n";
