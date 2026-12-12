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
$b=DB::table('affiliate_accounts')->where('code','audit-b')->value('id');
$program=DB::table('cms_items')->where('kind','program')->where('slug','nisfu-syaban')->value('id');
$article=DB::table('cms_items')->where('kind','article')->where('slug','audit-article-private-sentinel')->where('published',true)->value('id');
$a=DB::table('affiliate_accounts')->where('code','audit-a')->value('id');
$guideTx=DB::table('jamaah_payment_entries')->where('reference','audit-dp')->value('transaction_id');
if(!$a||!$b||!$program||!$article||!$guideTx)throw new RuntimeException('Missing audit fixtures');
$tx=AzzuraCheckout::create(guideRequest(['checkout_key'=>(string)Str::uuid(),'name'=>'Jamaah Contoh Panduan','whatsapp'=>'6281234567894','program_id'=>$program,'room'=>'Quad','quantity'=>1,'affiliate_id'=>$b,'initial_payment'=>34950000,'reference'=>'guide-training-paid','confirmed'=>1]));
AzzuraFinance::requestWithdrawal(guideRequest(['amount'=>100000,'request_key'=>(string)Str::uuid(),'confirmed'=>1]),$b);
$w=DB::table('commission_withdrawals')->where('affiliate_id',$b)->where('status','pending')->latest('id')->value('id');
if(!$tx||!$w)throw new RuntimeException('Missing screenshot transaction');
file_put_contents('/tmp/azzura-guide-fixtures.json',json_encode(['withdrawal'=>(int)$w,'transaction'=>(int)$guideTx,'paid_transaction'=>(int)$tx,'article'=>(int)$article,'affiliate'=>(int)$a],JSON_THROW_ON_ERROR));
echo "PASS: synthetic paid transaction and pending withdrawal prepared for guide\n";
