<?php
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if(env('APP_ENV')!=='testing'||env('DB_DATABASE')!=='azzura_audit')throw new RuntimeException('Isolated test only');
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
function check($ok,$label){if(!$ok){fwrite(STDERR,'FAIL '.$label.PHP_EOL);exit(1);}}
set_exception_handler(function(\Throwable $e){fwrite(STDERR,'FAIL '.$e->getMessage().PHP_EOL);exit(1);});
check(AzzuraGoogleSeo::validProperty('sc-domain:azzuratour.com'),'domain');
check(AzzuraGoogleSeo::validProperty('https://azzuratour.com/'),'prefix');
check(!AzzuraGoogleSeo::validProperty('javascript:bad'),'bad property');
check(!AzzuraAdminRoles::allows('admin','admin/seo-integrations'),'admin denied');
check(!AzzuraAdminRoles::allows('editor','admin/seo-integrations/callback'),'editor denied');
check(AzzuraAdminRoles::allows('superadmin','admin/seo-integrations'),'superadmin allowed');
$session=$app['session']->driver();$session->start();$session->put('azzura_admin',true);

function requestFor($session,array $data=[],bool $get=false){
 $r=Request::create('http://127.0.0.1:8080/admin/seo-integrations',$get?'GET':'POST',$data);$r->setLaravelSession($session);return $r;
}
$api='mock_audit_key_1234567890123456789';$secret='mock_audit_secret_123456789';$refresh='mock_audit_refresh';$property='sc-domain:azzuratour.com';
Http::preventStrayRequests();
Http::fake([
 AzzuraGoogleSeo::PSI.'*'=>Http::response(['lighthouseResult'=>['categories'=>['seo'=>['score'=>0.92]]]],200),
 AzzuraGoogleSeo::TOKEN=>Http::response(['access_token'=>'mock_access','refresh_token'=>$refresh,'expires_in'=>3600],200),
 AzzuraGoogleSeo::SITES=>Http::response(['siteEntry'=>[['siteUrl'=>$property,'permissionLevel'=>'siteOwner']]],200),
]);
AzzuraGoogleSeo::savePsi(requestFor($session,['api_key'=>$api]));
$row=DB::table('google_seo_settings')->where('id',1)->first();
check($row->psi_key!==$api&&Crypt::decryptString($row->psi_key)===$api,'encrypted key');
AzzuraGoogleSeo::testPsi(requestFor($session));check(AzzuraGoogleSeo::state()['psi_checked']!==null,'mocked PSI success');
AzzuraGoogleSeo::saveGsc(requestFor($session,['client_id'=>'123-mock.apps.googleusercontent.com','client_secret'=>$secret,'property'=>$property]));
$row=DB::table('google_seo_settings')->where('id',1)->first();check($row->client_secret!==$secret&&Crypt::decryptString($row->client_secret)===$secret,'encrypted client secret');
$link=AzzuraGoogleSeo::connect(requestFor($session))->getTargetUrl();parse_str(parse_url($link,PHP_URL_QUERY),$query);
check($query['scope']===AzzuraGoogleSeo::SCOPE&&$query['code_challenge_method']==='S256','readonly and PKCE');
AzzuraGoogleSeo::callback(requestFor($session,['state'=>$query['state'],'code'=>'mock_code'],true));
$row=DB::table('google_seo_settings')->where('id',1)->first();
check(AzzuraGoogleSeo::state()['connected']&&$row->refresh_token!==$refresh&&Crypt::decryptString($row->refresh_token)===$refresh,'encrypted token after verified property');
$count=count(Http::recorded());AzzuraGoogleSeo::callback(requestFor($session,['state'=>$query['state'],'code'=>'replay'],true));check(count(Http::recorded())===$count,'replay blocked');
AzzuraGoogleSeo::testGsc(requestFor($session));check(AzzuraGoogleSeo::state()['gsc_checked']!==null,'mocked refresh and verify');
check(Http::recorded()->contains(fn($pair)=> (fn($r)=>str_starts_with($r->url(),AzzuraGoogleSeo::PSI)&&$r['key']===$api)($pair[0])),'PSI request');
check(Http::recorded()->contains(fn($pair)=> (fn($r)=>$r->url()===AzzuraGoogleSeo::TOKEN&&$r['grant_type']==='authorization_code'&&isset($r['code_verifier']))($pair[0])),'OAuth code request');
check(Http::recorded()->contains(fn($pair)=> (fn($r)=>$r->url()===AzzuraGoogleSeo::TOKEN&&$r['grant_type']==='refresh_token')($pair[0])),'OAuth refresh request');
AzzuraGoogleSeo::disconnect(requestFor($session));check(!AzzuraGoogleSeo::state()['connected'],'disconnect');
AzzuraGoogleSeo::removeGsc(requestFor($session));AzzuraGoogleSeo::removePsi(requestFor($session));check(!AzzuraGoogleSeo::state()['psi_saved']&&!AzzuraGoogleSeo::state()['secret_saved'],'remove secrets');
echo "PASS property validation, role gates, encrypted secrets, simulated PSI and OAuth success, verified property, refresh, replay prevention, disconnect, removal\n";
