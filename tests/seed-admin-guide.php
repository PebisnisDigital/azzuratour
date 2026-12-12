<?php
// Screenshot-only fixture: never execute against production.
if(getenv('APP_ENV')!=='testing'||getenv('DB_DATABASE')!=='azzura_audit'||getenv('DB_HOST')!=='127.0.0.1')throw new RuntimeException('Refusing non-isolated database.');
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
function guideRequest($data){$r=Request::create('/audit','POST',$data);$s=app('session')->driver();$s->start();$r->setLaravelSession($s);return $r;}
try {
$affiliateByEmail=fn(string $email)=>DB::table('affiliate_accounts as a')->join('affiliate_applications as p','p.id','=','a.application_id')->where('p.email',$email)->where('a.enabled',true)->where('p.status','approved')->value('a.id');
$b=$affiliateByEmail('audit-b@example.invalid');
$program=DB::table('cms_items')->where('kind','program')->where('slug','nisfu-syaban')->value('id');
$article=DB::table('cms_items')->where('kind','article')->where('slug','audit-article-private-sentinel')->where('published',true)->value('id');
$a=$affiliateByEmail('audit-a@example.invalid');
$guideTx=DB::table('jamaah_payment_entries')->where('reference','audit-dp')->value('transaction_id');
foreach(['affiliate A'=>$a,'affiliate B'=>$b,'program'=>$program,'published article'=>$article,'transaction'=>$guideTx] as $label=>$value){
 if(!$value)throw new RuntimeException('Missing guide fixture: '.$label);
}
if((int)$a===(int)$b)throw new RuntimeException('Guide accounts unexpectedly identical');
echo "PASS: stable guide fixture IDs resolved independently of current referral code\n";
$tx=AzzuraCheckout::create(guideRequest(['checkout_key'=>(string)Str::uuid(),'name'=>'Jamaah Contoh Panduan','whatsapp'=>'6281234567899','program_id'=>$program,'room'=>'Quad','quantity'=>1,'affiliate_id'=>$b,'initial_payment'=>34950000,'reference'=>'guide-training-paid','confirmed'=>1]));
AzzuraFinance::requestWithdrawal(guideRequest(['amount'=>100000,'request_key'=>(string)Str::uuid(),'confirmed'=>1]),$b);
$w=DB::table('commission_withdrawals')->where('affiliate_id',$b)->where('status','pending')->latest('id')->value('id');
if(!$tx||!$w)throw new RuntimeException('Missing screenshot transaction');
$crmLead=DB::table('duta_jamaah_claims')->where('affiliate_id',$b)->where('status','pending')->orderBy('id')->value('id');
if(!$crmLead)throw new RuntimeException('Missing guide CRM lead');
$manifest=json_encode(['affiliate_b'=>(int)$b,'program'=>(int)$program,'crm_lead'=>(int)$crmLead,'withdrawal'=>(int)$w,'transaction'=>(int)$guideTx,'paid_transaction'=>(int)$tx,'article'=>(int)$article,'affiliate'=>(int)$a],JSON_THROW_ON_ERROR);
if(file_put_contents('/tmp/azzura-guide-fixtures.json',$manifest,LOCK_EX)!==strlen($manifest))throw new RuntimeException('Could not write guide fixture manifest');
echo "PASS: synthetic paid transaction and pending withdrawal prepared for guide\n";
} catch (Throwable $e) {
 fwrite(STDERR,"STOP: guide fixture preparation failed: ".$e->getMessage()."\n");
 exit(1);
}
