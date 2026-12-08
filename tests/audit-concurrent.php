<?php
if(getenv('APP_ENV')!=='testing'||getenv('DB_DATABASE')!=='azzura_audit'||getenv('DB_HOST')!=='127.0.0.1')exit(2);
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
function rq($data){return Request::create('/audit','POST',$data);}
$a=DB::table('affiliate_accounts')->where('code','audit-a')->value('id');
$program=DB::table('cms_items')->where('slug','nisfu-syaban')->value('id');
if(($argv[1]??'')==='worker'){
 try{AzzuraFinance::requestWithdrawal(rq(['amount'=>2000000,'request_key'=>(string)Str::uuid(),'confirmed'=>1]),(int)$a);echo "ACCEPTED\n";exit(0);}
 catch(ValidationException $e){echo "REJECTED\n";exit(0);}
}
AzzuraCheckout::create(rq(['checkout_key'=>(string)Str::uuid(),'name'=>'Concurrency audit','whatsapp'=>'6281234567888','program_id'=>$program,'room'=>'Quad','quantity'=>2,'affiliate_id'=>$a,'initial_payment'=>69900000,'reference'=>'concurrency-full','confirmed'=>1]));
// Available = 3,495,000 - 500,000 historic payout = 2,995,000. Two 2m requests cannot both pass.
$jobs=[];for($i=0;$i<2;$i++){
 $pipes=[];$proc=proc_open([PHP_BINARY,__FILE__,'worker'],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);
 if(!is_resource($proc))exit(2);fclose($pipes[0]);$jobs[]=[$proc,$pipes];
}
$out=[];foreach($jobs as [$proc,$pipes]){$out[]=trim(stream_get_contents($pipes[1]));$err=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);if(proc_close($proc)!==0){echo $err;exit(1);}}
sort($out);if($out!==['ACCEPTED','REJECTED']){echo json_encode($out);exit(1);}
echo "PASS concurrent withdrawals cannot exceed available balance\n";
