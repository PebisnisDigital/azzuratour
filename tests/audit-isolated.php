<?php
// This script intentionally refuses any non-CI database.
if(getenv('APP_ENV')!=='testing'||getenv('DB_DATABASE')!=='azzura_audit'||getenv('DB_HOST')!=='127.0.0.1')exit("Refusing non-isolated database.\n");
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
$passed=0;$failed=0;
function check($name,$fn){global $passed,$failed;try{if($fn()!==true)throw new RuntimeException('Assertion false');echo "PASS $name\n";$passed++;}catch(Throwable $e){echo "FAIL $name: ".get_class($e)." ".$e->getMessage()."\n";$failed++;}}
function req($data=[]){$r=Request::create('/audit','POST',$data);$s=app('session')->driver();$s->start();$r->setLaravelSession($s);return $r;}
function rejects($fn){try{$fn();return false;}catch(ValidationException $e){return true;}}
$a=0;$b=0;$id=0;$w=0;$program=0;$unit=34950000;$phone='6281234567890';
check('admin creates two affiliates',function()use(&$a,&$b){$a=AzzuraDutaManual::save(req(['name'=>'Audit A','whatsapp'=>'081234567891','email'=>'audit-a@example.invalid','code'=>'audit-a','enabled'=>1,'confirmed'=>1]));$b=AzzuraDutaManual::save(req(['name'=>'Audit B','whatsapp'=>'081234567892','email'=>'audit-b@example.invalid','code'=>'audit-b','enabled'=>1,'confirmed'=>1]));return $a>0&&$b>0&&$a!==$b;});
check('magic link hash, one-time redemption and revocation',function()use(&$a){$token=explode('#',AzzuraDutaManual::issue($a))[1];$row=DB::table('affiliate_accounts')->where('id',$a)->first();if($row->magic_hash!==hash('sha256',$token))return false;$r=req(['token'=>$token]);AzzuraDutaManual::redeem($r);if(AzzuraDutaManual::account($r)->id!=$a||!rejects(fn()=>AzzuraDutaManual::redeem(req(['token'=>$token]))))return false;AzzuraDutaManual::issue($a);return AzzuraDutaManual::account($r)===null;});
check('global commission and active package',function()use(&$program){AzzuraCommissionAdmin::saveGlobal(req(['mode'=>'percent','value'=>'5','minimum_withdrawal'=>100000]));$program=DB::table('cms_items')->where('slug','nisfu-syaban')->value('id');$p=json_decode(DB::table('cms_items')->where('id',$program)->value('payload'),true);$p['departure']=now()->addDays(30)->format('Y-m-d');DB::table('cms_items')->where('id',$program)->update(['payload'=>json_encode($p)]);AzzuraAffiliatePrograms::save(req(['enabled'=>'1']),$program);return AzzuraAffiliatePrograms::active()->contains('id',$program)&&AzzuraFinance::policy()->value==500;});
check('referral cookie first and last click',function()use(&$a,&$b){$aa=AzzuraDutaManual::query()->where('a.id',$a)->first();$bb=AzzuraDutaManual::query()->where('a.id',$b)->first();$settings=['cookie_enabled'=>'1','cookie_days'=>30,'attribution'=>'first','lock_enabled'=>'1','lock_mode'=>'permanent','lock_days'=>30];AzzuraReferral::save(req($settings));$res=AzzuraReferral::redirect(req(),$aa,'/');$cookies=$res->headers->getCookies();$cookie=collect($cookies)->first(fn($c)=>$c->getName()===AzzuraReferral::COOKIE);if(!$cookie||!$cookie->isSecure()||!$cookie->isHttpOnly())return false;$r=Request::create('/','GET',[],[AzzuraReferral::COOKIE=>$cookie->getValue()]);if(AzzuraReferral::current($r)->id!=$a)return false;if(count(AzzuraReferral::redirect($r,$bb,'/')->headers->getCookies())!==0)return false;$settings['attribution']='last';AzzuraReferral::save(req($settings));$res=AzzuraReferral::redirect(req(),$bb,'/');$cookie=collect($res->headers->getCookies())->first(fn($c)=>$c->getName()===AzzuraReferral::COOKIE);$r=Request::create('/','GET',[],[AzzuraReferral::COOKIE=>$cookie->getValue()]);return AzzuraReferral::current($r)->id==$b;});
check('checkout DP, correct price and lock, idempotency',function()use(&$a,&$program,&$id,$phone,$unit){$data=['checkout_key'=>(string)Str::uuid(),'name'=>'Audit Jamaah','whatsapp'=>$phone,'program_id'=>$program,'room'=>'Quad','quantity'=>1,'affiliate_id'=>$a,'initial_payment'=>1000000,'reference'=>'audit-dp','confirmed'=>1];$id=AzzuraCheckout::create(req($data));$t=AzzuraCheckout::query()->where('t.id',$id)->first();$l=DB::table('jamaah_affiliate_locks')->where('whatsapp',$phone)->first();return $id===AzzuraCheckout::create(req($data))&&(int)$t->total===$unit&&(int)$t->paid_amount===1000000&&(int)$t->commission_amount===intdiv($unit*5,100)&&$l->affiliate_id==$a&&AzzuraFinance::balance($a)['available']===0;});
check('conflicting affiliate rejected',function()use(&$b,&$program,$phone){return rejects(fn()=>AzzuraCheckout::create(req(['checkout_key'=>(string)Str::uuid(),'name'=>'Audit Jamaah','whatsapp'=>$phone,'program_id'=>$program,'room'=>'Quad','quantity'=>1,'affiliate_id'=>$b,'initial_payment'=>0,'confirmed'=>1])));});
check('settlement credits correct commission and duplicate payment rejected',function()use(&$a,&$id,$unit){$data=['action'=>'payment','amount'=>$unit-1000000,'reference'=>'audit-lunas','confirmed'=>1];AzzuraCheckout::update(req($data),$id);return AzzuraFinance::balance($a)['available']===intdiv($unit*5,100)&&rejects(fn()=>AzzuraCheckout::update(req($data),$id));});
check('withdrawal reservation, idempotency and amount bound',function()use(&$a,&$w){$data=['amount'=>500000,'request_key'=>(string)Str::uuid(),'confirmed'=>1];AzzuraFinance::requestWithdrawal(req($data),$a);AzzuraFinance::requestWithdrawal(req($data),$a);$w=DB::table('commission_withdrawals')->where('affiliate_id',$a)->value('id');return DB::table('commission_withdrawals')->where('affiliate_id',$a)->count()===1&&AzzuraFinance::balance($a)['reserved']===500000&&rejects(fn()=>AzzuraFinance::requestWithdrawal(req(['amount'=>2000000000,'request_key'=>(string)Str::uuid(),'confirmed'=>1]),$a));});
check('approval then verified manual payout',function()use(&$a,&$w){AzzuraFinance::updateWithdrawal(req(['action'=>'approved','confirmed'=>1]),$w);AzzuraFinance::updateWithdrawal(req(['action'=>'paid','transfer_reference'=>'audit-transfer','confirmed'=>1]),$w);return AzzuraFinance::balance($a)['paid']===500000&&AzzuraFinance::balance($a)['reserved']===0&&DB::table('commission_withdrawal_events')->where('withdrawal_id',$w)->count()===3;});
check('refund after payout blocks new withdrawal and reports deficit',function()use(&$a,&$id){AzzuraCheckout::update(req(['action'=>'refund','amount'=>1000000,'reference'=>'audit-refund','note'=>'Test refund','confirmed'=>1]),$id);$balance=AzzuraFinance::balance($a);return $balance['available']===0&&$balance['deficit']===500000&&$balance['paid']===500000&&rejects(fn()=>AzzuraFinance::requestWithdrawal(req(['amount'=>100000,'request_key'=>(string)Str::uuid(),'confirmed'=>1]),$a));});
check('reject malformed phone and normalize valid Indonesia number',function(){return rejects(fn()=>AzzuraDutaManual::phone('abc081234567890'))&&AzzuraDutaManual::phone('+62 812-3456-7890')==='6281234567890';});
check('admin cannot silently change existing affiliate code',function()use(&$a){return rejects(fn()=>AzzuraDutaManual::save(req(['name'=>'Audit A','whatsapp'=>'081234567891','email'=>'audit-a@example.invalid','code'=>'stolen-code','enabled'=>1,'confirmed'=>1]),$a));});
check('transaction lock stays released after refund',function()use(&$a,&$b,&$program,$unit){
 AzzuraReferral::save(req(['cookie_enabled'=>'1','cookie_days'=>30,'attribution'=>'first','lock_enabled'=>'1','lock_mode'=>'transaction','lock_days'=>30]));
 $phone='6281234567899';
 $data=['checkout_key'=>(string)Str::uuid(),'name'=>'Audit Lock','whatsapp'=>$phone,'program_id'=>$program,'room'=>'Quad','quantity'=>1,'affiliate_id'=>$b,'initial_payment'=>$unit,'reference'=>'audit-lock-lunas','confirmed'=>1];
 $tx=AzzuraCheckout::create(req($data));$l=DB::table('jamaah_affiliate_locks')->where('whatsapp',$phone)->first();
 if(!$l||!$l->released_at||AzzuraReferral::lockActive($l))return false;
 AzzuraCheckout::update(req(['action'=>'refund','amount'=>1000000,'reference'=>'audit-lock-refund','note'=>'Audit refund','confirmed'=>1]),$tx);
 $l=DB::table('jamaah_affiliate_locks')->where('whatsapp',$phone)->first();
 return !AzzuraReferral::lockActive($l)&&DB::table('jamaah_transactions')->where('id',$tx)->value('affiliate_id')==$b;
});
check('self-service code aliases preserve accounts, transactions and locks',function()use(&$a,&$b,&$id){
 $before=AzzuraFinance::balance($a);$old=DB::table('affiliate_accounts')->where('id',$a)->first();
 AzzuraAffiliateCodes::change(req(['code'=>'Audit-New']),$a);
 if(AzzuraAffiliateCodes::account('audit-new')->id!=$a||AzzuraAffiliateCodes::account('audit-a')->id!=$a)return false;
 if(!rejects(fn()=>AzzuraAffiliateCodes::change(req(['code'=>'audit-a']),$b))||!rejects(fn()=>AzzuraAffiliateCodes::change(req(['code'=>'program']),$b))||!rejects(fn()=>AzzuraAffiliateCodes::change(req(['code'=>'audit-new']),$b)))return false;
 if(!rejects(fn()=>AzzuraDutaManual::save(req(['name'=>'Audit C','whatsapp'=>'081234567893','email'=>'audit-c@example.invalid','code'=>'audit-a','enabled'=>1,'confirmed'=>1]))))return false;
 if(AzzuraFinance::balance($a)!==$before||DB::table('jamaah_transactions')->where('id',$id)->value('affiliate_id')!=$a||DB::table('affiliate_accounts')->where('id',$a)->value('auth_version')!=$old->auth_version)return false;
 AzzuraAffiliateCodes::change(req(['code'=>'audit-a']),$a);
 return AzzuraAffiliateCodes::account('audit-new')->id==$a&&DB::table('affiliate_code_aliases')->where('affiliate_id',$a)->count()===2;
});
check('Duta lead registration, duplicate protection and automatic checkout attribution',function()use(&$a,&$b,&$program){
 $v=['name'=>'Audit New Lead','whatsapp'=>'081234567895','program_id'=>$program,'consent'=>1];
 $lead=AzzuraDutaLeads::create(req($v),$a);
 if($lead!==AzzuraDutaLeads::create(req($v),$a)||!rejects(fn()=>AzzuraDutaLeads::create(req($v),$b)))return false;
 $lookup=AzzuraCheckout::lookup(req(['whatsapp'=>$v['whatsapp']]));
 if($lookup['affiliate_id']!=$a||$lookup['source']!=='claim')return false;
 $data=['checkout_key'=>(string)Str::uuid(),'name'=>$v['name'],'whatsapp'=>$v['whatsapp'],'program_id'=>$program,'room'=>'Quad','quantity'=>1,'initial_payment'=>0,'confirmed'=>1];
 if(!rejects(fn()=>AzzuraCheckout::create(req($data+['affiliate_id'=>$b]))))return false;
 $tx=AzzuraCheckout::create(req($data));$claim=DB::table('duta_jamaah_claims')->where('id',$lead)->first();
 return $claim->status==='converted'&&$claim->active_phone===null&&$claim->transaction_id==$tx&&DB::table('jamaah_transactions')->where('id',$tx)->value('affiliate_id')==$a;
});
check('admin can reject and release unverified claim',function()use(&$a,&$b,&$program){
 $v=['name'=>'Audit Rejected Lead','whatsapp'=>'081234567896','program_id'=>$program,'consent'=>1];$id=AzzuraDutaLeads::create(req($v),$a);
 AzzuraDutaLeads::reject(req(['reason'=>'Audit verification']),$id);
 return DB::table('duta_jamaah_claims')->where('id',$id)->value('status')==='rejected'&&AzzuraDutaLeads::create(req($v),$b)!==$id;
});
check('affiliate performance aggregates without double counting and isolates accounts',function()use(&$a,&$b){
 $aa=AzzuraAffiliatePerformance::query()->where('a.id',$a)->first();$bb=AzzuraAffiliatePerformance::query()->where('a.id',$b)->first();$tot=AzzuraAffiliatePerformance::totals();
 if(!$aa||!$bb||$aa->leads!=2||$aa->lead_converted!=1||$aa->lead_rejected!=1||$bb->leads!=1||$bb->lead_pending!=1||AzzuraAffiliatePerformance::rate($aa)!=='50,0%')return false;
 foreach([$aa,$bb] as $x){
  $tx=DB::table('jamaah_transactions')->where('affiliate_id',$x->id)->whereIn('status',['pending','paid'])->get();
  if($x->orders!=$tx->count()||$x->booked_value!=$tx->sum('total')||$x->received!=$tx->sum(fn($t)=>AzzuraCheckout::amount($t))||$x->commission_earned!=AzzuraFinance::balance((int)$x->id)['earned'])return false;
 }
 return $tot->leads==$aa->leads+$bb->leads&&$tot->orders==$aa->orders+$bb->orders&&$tot->received==$aa->received+$bb->received;
});
check('CRM stages, follow-up history, ownership and payment status isolation',function()use(&$a,&$b){
 $lead=DB::table('duta_jamaah_claims')->where('affiliate_id',$b)->where('status','pending')->first();
 $id=(int)$lead->id;$today=AzzuraDutaCrm::today();
 if(AzzuraDutaCrm::owned($b,$id)->crm_stage!=='new')return false;
 try{AzzuraDutaCrm::save(req(['stage'=>'contacted','note'=>'Unauthorized']),$a,$id);return false;}catch(\Symfony\Component\HttpKernel\Exception\HttpException $e){if($e->getStatusCode()!==404)return false;}
 if(!rejects(fn()=>AzzuraDutaCrm::save(req(['stage'=>'paid','note'=>'Fake payment']),$b,$id)))return false;
 AzzuraDutaCrm::save(req(['stage'=>'contacted','note'=>'First contact','next_contact'=>$today]),$b,$id);
 AzzuraDutaCrm::save(req(['stage'=>'interested','note'=>'Interested','next_contact'=>$today]),$b,$id);
 $row=AzzuraDutaCrm::owned($b,$id);
 if($row->crm_stage!=='interested'||AzzuraDutaCrm::history($b,$id)->total()!==2||AzzuraDutaCrm::filtered($b,'due')->count()!==1||AzzuraDutaCrm::filtered($a,'due')->count()!==0)return false;
 $booked=DB::table('duta_jamaah_claims')->where('affiliate_id',$a)->where('status','converted')->first();
 AzzuraDutaCrm::save(req(['stage'=>'interested','note'=>'Payment reminder','next_contact'=>$today]),$a,(int)$booked->id);
 return AzzuraDutaCrm::owned($a,(int)$booked->id)->crm_stage==='booking'&&DB::table('jamaah_transactions')->where('id',$booked->transaction_id)->value('paid_amount')==0;
});
check('notifications derive verified activity and due reminders, read state is isolated and idempotent',function()use(&$a,&$b){
 $rows=AzzuraDutaNotifications::query($a)->get();$other=AzzuraDutaNotifications::query($b)->get();
 foreach(['booking','payment','refund','withdrawal_approved','withdrawal_paid','due','rejected'] as $kind)if(!$rows->contains('kind',$kind))return false;
 if(!$other->contains('kind','due'))return false;
 $key=$rows->firstWhere('kind','booking')->event_key;$before=AzzuraDutaNotifications::unread($a);
 AzzuraDutaNotifications::mark($a,$key);AzzuraDutaNotifications::mark($a,$key);
 if(AzzuraDutaNotifications::unread($a)!==$before-1||AzzuraDutaNotifications::query($a)->where('n.event_key',$key)->first()->read_at===null)return false;
 try{AzzuraDutaNotifications::mark($b,$key);return false;}catch(\Symfony\Component\HttpKernel\Exception\HttpException $e){if($e->getStatusCode()!==404)return false;}
 $bCount=AzzuraDutaNotifications::unread($b);AzzuraDutaNotifications::markVisible($b,[$key,$other->first()->event_key]);
 return AzzuraDutaNotifications::unread($b)===$bCount-1;
});
check('daily agenda is exclusive, scoped and respects future schedules and closure',function()use(&$a,&$b,&$program){
 $today=AzzuraDutaCrm::today();
 $ac=AzzuraDutaAgenda::counts($a);$bc=AzzuraDutaAgenda::counts($b);
 if($ac['today']!==1||$bc['today']!==1||array_sum($ac)!==1||array_sum($bc)!==1)return false;
 $id=AzzuraDutaLeads::create(req(['name'=>'Audit Agenda New','whatsapp'=>'081234567894','program_id'=>$program,'consent'=>1]),$b);
 if(AzzuraDutaAgenda::counts($b)['new']!==1||AzzuraDutaAgenda::rows($a,'all')->where('id',$id)->exists())return false;
 $future=now('Asia/Jakarta')->addDay()->toDateString();
 AzzuraDutaCrm::save(req(['stage'=>'interested','note'=>'Scheduled later','next_contact'=>$future]),$b,$id);
 if(AzzuraDutaAgenda::rows($b,'all')->where('id',$id)->exists())return false;
 AzzuraDutaCrm::save(req(['stage'=>'not_interested','note'=>'Not interested']),$b,$id);
 if(AzzuraDutaAgenda::rows($b,'all')->where('id',$id)->exists())return false;
 $lead=DB::table('duta_jamaah_claims')->where('affiliate_id',$b)->where('status','pending')->where('id','!=',$id)->first();
 DB::table('duta_crm_events')->where('claim_id',$lead->id)->where('affiliate_id',$b)->update(['next_contact'=>now('Asia/Jakarta')->subDay()->toDateString()]);
 $bc=AzzuraDutaAgenda::counts($b);return $bc['overdue']===1&&$bc['today']===0&&array_sum($bc)===1;
});
check('content bank publishes only approved materials and renders per-affiliate link',function()use(&$a,&$b,&$program){
 $v=['title'=>'Audit Content Published','channel'=>'wa_status','body'=>'Info [PROGRAM] [LINK]','program_id'=>$program,'published'=>1];
 $id=AzzuraDutaContent::save(req($v));$draft=AzzuraDutaContent::save(req(array_merge($v,['title'=>'Audit Content Draft','published'=>0])));
 $aa=AzzuraDutaManual::query()->where('a.id',$a)->first();$bb=AzzuraDutaManual::query()->where('a.id',$b)->first();
 $data=AzzuraDutaContent::available($aa,$program,'wa_status');$other=AzzuraDutaContent::available($bb,$program,'wa_status');
 if(!$data['rows']->contains('id',$id)||$data['rows']->contains('id',$draft)||$data['link']===$other['link'])return false;
 if(AzzuraDutaContent::available($aa,null,'wa_status')['rows']->contains('id',$id))return false;
 if(!str_contains(AzzuraDutaContent::render('Info [PROGRAM] [LINK]',$data['link'],$data['programName']),$data['link']))return false;
 AzzuraDutaContent::save(req(array_merge($v,['published'=>0])),$id);
 return !AzzuraDutaContent::available($aa,$program,'wa_status')['rows']->contains('id',$id)&&AzzuraAdminRoles::allows('affiliate','admin/affiliate/bank-konten','POST')&&!AzzuraAdminRoles::allows('editor','admin/affiliate/bank-konten','POST');
});

check('admin permanent deletion: authorization, protected accounts, token cleanup, session invalidation and email reuse',function(){
 DB::beginTransaction();
 try{
  $request=function(array $data=[],?object $account=null){
   $r=Request::create('/audit','POST',$data);
   $s=new \Illuminate\Session\Store('admin-delete-audit',new \Illuminate\Session\ArraySessionHandler(120));$s->start();$r->setLaravelSession($s);
   if($account)AzzuraPortalAccounts::signIn($r,$account);
   return $r;
  };
  $insert=function(string $role,string $email){
   $id=DB::table('portal_admin_accounts')->insertGetId(['name'=>'Delete audit','email'=>$email,'role'=>$role,'enabled'=>true,'password_hash'=>password_hash('Delete-audit-only-123',PASSWORD_BCRYPT),'created_at'=>now(),'updated_at'=>now()]);
   return DB::table('portal_admin_accounts')->where('id',$id)->first();
  };
  $super=$insert('superadmin','delete-super@example.invalid');$owner=$request([],$super);
  $ordinary=$insert('admin','delete-ordinary@example.invalid');$staff=$request([],$ordinary);
  $pendingData=['name'=>'Delete pending','email'=>'delete-pending@example.invalid','role'=>'editor'];
  $link=AzzuraAdminRoles::create($request($pendingData,$super));$pending=DB::table('portal_admin_accounts')->where('email',$pendingData['email'])->first();
  try{AzzuraAdminRoles::delete($staff,$pending->id);return false;}catch(\Symfony\Component\HttpKernel\Exception\HttpException $e){if($e->getStatusCode()!==403)return false;}
  if(!rejects(fn()=>AzzuraAdminRoles::delete($owner,$super->id)))return false;
  DB::table('portal_admin_accounts')->where('role','superadmin')->where('id','!=',$super->id)->update(['enabled'=>false]);
  $legacy=$request();$legacy->session()->put('azzura_admin',true);
  if(!rejects(fn()=>AzzuraAdminRoles::delete($legacy,$super->id)))return false;
  $counts=[];foreach(['affiliate_accounts','jamaah_transactions','cms_items','commission_withdrawals'] as $table)$counts[$table]=DB::table($table)->count();
  AzzuraAdminRoles::delete($owner,$pending->id);
  if(DB::table('portal_admin_accounts')->where('id',$pending->id)->exists()||DB::table('portal_invitations')->where('admin_id',$pending->id)->exists())return false;
  $newLink=AzzuraAdminRoles::create($request($pendingData,$super));
  $new=DB::table('portal_admin_accounts')->where('email',$pendingData['email'])->first();
  if(!$new||$new->id===$pending->id||$newLink===$link||$new->enabled||$new->password_hash)return false;
  if(DB::table('portal_invitations')->where('token_hash',hash('sha256',explode('#',$link)[1]))->exists())return false;
  DB::table('portal_invitations')->insert(['role'=>'reset-admin','label'=>'Audit recovery','token_hash'=>hash('sha256',random_bytes(32)),'admin_id'=>$ordinary->id,'expires_at'=>now()->addDay(),'created_at'=>now(),'updated_at'=>now()]);
  if(!AzzuraPortalAccounts::validSession($staff))return false;
  AzzuraAdminRoles::delete($owner,$ordinary->id);
  if(AzzuraPortalAccounts::validSession($staff)||DB::table('portal_invitations')->where('admin_id',$ordinary->id)->exists())return false;
  if(DB::table('portal_admin_audit')->whereIn('target_id',[$pending->id,$ordinary->id])->where('action','delete')->count()!==2)return false;
  foreach($counts as $table=>$count)if(DB::table($table)->count()!==$count)return false;
  return true;
 }finally{DB::rollBack();}
});
echo "AUDIT: $passed passed, $failed failed\n";exit($failed?1:0);
