<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
require_once base_path('app/Support/AzzuraCms.php');
require_once base_path('app/Support/AzzuraAffiliate.php');
require_once base_path('app/Support/AzzuraFinance.php');
require_once base_path('app/Support/AzzuraSite.php');
require_once base_path('app/Support/AzzuraAdminAnalytics.php');
require_once base_path('app/Support/AzzuraSeo.php');
require_once base_path('app/Support/AzzuraPolicies.php');
Route::view('/', 'home');
Route::get('/program',function(Request $r){
 $today=(new \DateTimeImmutable('today',new \DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
 $programs=AzzuraCms::published('program');$filter=$r->query('status','active');if(!in_array($filter,['active','archive','all'],true))$filter='active';
 $programs=array_filter($programs,fn($p)=>$filter==='all'||($filter==='active'?($p['departure']??'')>=$today:($p['departure']??'')<$today));
 uasort($programs,fn($a,$b)=>strcmp($a['departure'],$b['departure']));
 return view('public.catalog',compact('programs','today','filter'));
});
Route::view('/tentang-kami','public.about');
Route::view('/kontak','public.contact');
Route::get('/robots.txt',function(){return response(AzzuraSeo::enabled()?"User-agent: *\nDisallow: /admin\nDisallow: /duta\nDisallow: /r/\nDisallow: /konsultasi\nSitemap: ".AzzuraSeo::origin()."/sitemap.xml\n":"User-agent: *\nDisallow: /\n",200,['Content-Type'=>'text/plain; charset=UTF-8']);});
Route::get('/sitemap.xml',function(){abort_unless(AzzuraSeo::enabled(),404);$xml='<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';foreach(AzzuraSeo::urls() as $path)$xml.='<url><loc>'.htmlspecialchars(AzzuraSeo::origin().$path,ENT_XML1|ENT_QUOTES,'UTF-8').'</loc></url>';return response($xml.'</urlset>',200,['Content-Type'=>'application/xml; charset=UTF-8']);});

Route::get('/program/{slug}', function (string $slug) {
    $programs = AzzuraCms::published('program');
    abort_unless(isset($programs[$slug]), 404);
    return view('program-detail', ['p'=>$programs[$slug],'slug'=>$slug]);
})->where('slug','[a-z0-9-]+');

Route::view('/daftar-affiliate', 'affiliate-register')->name('affiliate.register');
Route::redirect('/daftar-affilaite', '/daftar-affiliate', 301);

Route::get('/images/{file}',[AzzuraCms::class,'media'])->where('file','[A-Za-z0-9_-]+\.(webp|jpg|jpeg|png)');
Route::get('/artikel',fn()=>view('articles',['articles'=>AzzuraCms::published('article'),'article'=>null]));
Route::get('/artikel/{slug}',function($slug){$articles=AzzuraCms::published('article');abort_unless(isset($articles[$slug]),404);return view('articles',['articles'=>[],'article'=>$articles[$slug]]);});
Route::post('/daftar-affiliate',function(Request $r){
    $v=$r->validate(['name'=>'required|string|max:100','nickname'=>'required|string|max:60','whatsapp'=>'required|string|regex:/^[+0-9 ()-]{8,24}$/','email'=>'required|email|max:150','city'=>'required|string|max:100','social'=>'nullable|string|max:180','channel'=>'nullable|array|max:8','channel.*'=>'string|max:100','source'=>'required|string|max:100','consent'=>'accepted']);
    $digits=preg_replace('/\D/','',$v['whatsapp']);if(strlen($digits)<8||strlen($digits)>15)throw \Illuminate\Validation\ValidationException::withMessages(['whatsapp'=>'Nomor WhatsApp tidak valid.']);
    try {DB::table('affiliate_applications')->insert(['name'=>$v['name'],'nickname'=>$v['nickname'],'whatsapp'=>$v['whatsapp'],'email'=>$v['email'],'city'=>$v['city'],'social'=>$v['social']??null,'channels'=>json_encode($v['channel']??[],JSON_UNESCAPED_UNICODE),'source'=>$v['source'],'status'=>'pending','consented_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);}
    catch(\Throwable $e){report($e);return back()->withErrors(['database'=>'Pendaftaran belum tersimpan. Silakan coba kembali atau hubungi tim Azzura.'])->withInput();}
    return redirect('/daftar-affiliate#pendaftaran')->with('affiliate_success',true);
})->middleware('throttle:5,1');
Route::get('/admin/login',function(Request $r){if($r->session()->get('azzura_admin'))return redirect('/admin');return response()->view('admin.login',['configured'=>strlen((string)env('AZZURA_ADMIN_PASSWORD'))>=12 && (bool)env('AZZURA_ADMIN_EMAIL')])->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow');});
Route::post('/admin/login',function(Request $r){
    $v=$r->validate(['email'=>'required|email|max:150','password'=>'required|string|max:200']);
    $email=(string)env('AZZURA_ADMIN_EMAIL');$password=(string)env('AZZURA_ADMIN_PASSWORD');
    if(!$email||strlen($password)<12||!hash_equals(strtolower($email),strtolower($v['email']))||!hash_equals($password,$v['password']))return back()->withErrors(['email'=>'Kredensial tidak valid atau admin belum dikonfigurasi.'])->withInput(['email'=>$v['email']]);
    $r->session()->regenerate();$r->session()->put('azzura_admin',true);return redirect('/admin');
})->middleware('throttle:5,1');
Route::prefix('admin')->middleware(AzzuraAdminGate::class)->group(function(){
    Route::get('/',function(Request $r){
        $days=(int)$r->query('days',30);if(!in_array($days,[7,30,90],true))$days=30;
        try{$analytics=AzzuraAdminAnalytics::data($days);$ready=true;}catch(\Throwable $e){report($e);$analytics=null;$ready=false;}
        return view('admin.panel',['page'=>'dashboard','analytics'=>$analytics,'ready'=>$ready,'days'=>$days]);
    });
    Route::post('/logout',function(Request $r){$r->session()->invalidate();$r->session()->regenerateToken();return redirect('/admin/login');});
    Route::get('/content/{kind}',function($kind){abort_unless(isset(AzzuraCms::kinds()[$kind]),404);return view('admin.panel',['page'=>'list','kind'=>$kind,'rows'=>DB::table('cms_items')->where('kind',$kind)->orderByDesc('id')->get()]);});
    Route::get('/content/{kind}/new',function($kind){abort_unless(isset(AzzuraCms::kinds()[$kind]),404);return view('admin.panel',['page'=>'edit','kind'=>$kind,'row'=>null,'p'=>[]]);});
    Route::get('/content/{kind}/{id}',function($kind,$id){abort_unless(isset(AzzuraCms::kinds()[$kind]),404);$row=DB::table('cms_items')->where('kind',$kind)->where('id',$id)->first();abort_unless($row,404);return view('admin.panel',['page'=>'edit','kind'=>$kind,'row'=>$row,'p'=>json_decode($row->payload,true)??[]]);})->whereNumber('id');
    Route::post('/content/{kind}/{id?}',function(Request $r,$kind,$id=null){
        abort_unless(isset(AzzuraCms::kinds()[$kind]),404);$row=$id?DB::table('cms_items')->where('kind',$kind)->where('id',$id)->first():null;abort_if($id&&!$row,404);
        DB::transaction(function()use($r,$kind,$id,$row){$p=AzzuraCms::data($r,$kind,$row?json_decode($row->payload,true):[]);$data=['payload'=>json_encode($p,JSON_UNESCAPED_UNICODE),'published'=>$r->boolean('published'),'updated_at'=>now()];if($id)DB::table('cms_items')->where('id',$id)->update($data);else DB::table('cms_items')->insert($data+['kind'=>$kind,'slug'=>substr(Str::slug($p['name']??$p['title']??$p['alt']??'konten'),0,150).'-'.Str::lower(Str::random(6)),'created_at'=>now()]);});
        return redirect('/admin/content/'.$kind)->with('success','Konten berhasil disimpan.');
    })->where('id','[0-9]+');
    Route::post('/content/{kind}/{id}/delete',function($kind,$id){abort_unless(isset(AzzuraCms::kinds()[$kind]),404);DB::table('cms_items')->where('id',$id)->where('kind',$kind)->delete();return redirect('/admin/content/'.$kind)->with('success','Konten dihapus.');})->whereNumber('id');
    Route::get('/affiliate',fn()=>view('admin.panel',['page'=>'affiliate','rows'=>DB::table('affiliate_applications')->leftJoin('affiliate_accounts','affiliate_accounts.application_id','=','affiliate_applications.id')->select('affiliate_applications.*','affiliate_accounts.code as affiliate_code','affiliate_accounts.password_hash as account_password','affiliate_accounts.enabled as account_enabled','affiliate_accounts.referral_opens')->orderByDesc('affiliate_applications.id')->paginate(30)]));
    Route::post('/affiliate/{id}',function(Request $r,$id){
        $v=$r->validate(['status'=>'required|in:pending,contacted,approved,rejected']);
        $link=DB::transaction(function()use($id,$v){
          $app=DB::table('affiliate_applications')->where('id',$id)->lockForUpdate()->first();abort_unless($app,404);
          DB::table('affiliate_applications')->where('id',$id)->update(['status'=>$v['status'],'updated_at'=>now()]);
          if($v['status']==='approved')return AzzuraAffiliate::issue((int)$id);
          DB::table('affiliate_accounts')->where('application_id',$id)->update(['enabled'=>false,'activation_hash'=>null,'activation_expires_at'=>null,'auth_version'=>DB::raw('auth_version + 1'),'updated_at'=>now()]);return null;
        });
        $res=redirect('/admin/affiliate')->with('success','Status pengajuan diperbarui.');if($link)$res->with('activation_link',$link);return $res;
    })->whereNumber('id');
    Route::post('/affiliate/{id}/activation',function($id){
       $link=AzzuraAffiliate::issue((int)$id,true);return redirect('/admin/affiliate')->with('success','Link aktivasi / reset baru dibuat. Link lama tidak berlaku.')->with('activation_link',$link);
    })->whereNumber('id');
    Route::get('/leads',function(){return view('admin.panel',['page'=>'leads','rows'=>DB::table('consultation_leads')->leftJoin('affiliate_accounts','consultation_leads.affiliate_id','=','affiliate_accounts.id')->leftJoin('affiliate_applications','affiliate_accounts.application_id','=','affiliate_applications.id')->select('consultation_leads.*','affiliate_accounts.code as affiliate_code','affiliate_applications.name as affiliate_name')->orderByDesc('consultation_leads.id')->paginate(30)]);});
    Route::post('/leads/{id}',function(Request $r,$id){$v=$r->validate(['status'=>'required|in:'.implode(',',array_keys(AzzuraAffiliate::statuses()))]);DB::table('consultation_leads')->where('id',$id)->update(['status'=>$v['status'],'updated_at'=>now()]);return redirect('/admin/leads')->with('success','Status calon jamaah diperbarui.');})->whereNumber('id');
    Route::get('/transactions',function(){return view('admin.panel',['page'=>'transactions','transactions'=>DB::table('jamaah_transactions')->join('consultation_leads','consultation_leads.id','=','jamaah_transactions.lead_id')->leftJoin('affiliate_accounts','affiliate_accounts.id','=','jamaah_transactions.affiliate_id')->select('jamaah_transactions.*','consultation_leads.name as jamaah','affiliate_accounts.code')->orderByDesc('jamaah_transactions.id')->paginate(30),'availableLeads'=>DB::table('consultation_leads')->whereNotExists(function($q){$q->selectRaw('1')->from('jamaah_transactions')->whereColumn('jamaah_transactions.lead_id','consultation_leads.id');})->orderByDesc('id')->limit(200)->get(),'policy'=>AzzuraFinance::policy(),'policyPrograms'=>AzzuraPolicies::programs()]);});
    Route::post('/transactions',function(Request $r){AzzuraFinance::create($r);return redirect('/admin/transactions')->with('success','Transaksi dicatat. Komisi belum masuk saldo hingga pembayaran lunas diverifikasi.');});
    Route::post('/transactions/{id}',function(Request $r,$id){AzzuraFinance::settle($r,(int)$id);return redirect('/admin/transactions')->with('success','Status transaksi diperbarui.');})->whereNumber('id');
    Route::get('/commissions',function(){return view('admin.panel',['page'=>'commissions','policy'=>AzzuraFinance::policy(),'accounts'=>DB::table('affiliate_accounts')->join('affiliate_applications','affiliate_applications.id','=','affiliate_accounts.application_id')->select('affiliate_accounts.id','affiliate_accounts.code','affiliate_applications.name')->orderByDesc('affiliate_accounts.id')->paginate(30)]);});
    Route::post('/commissions/settings',function(Request $r){
     $v=$r->validate(['mode'=>'required|in:disabled,fixed,percent','value'=>'nullable|integer|min:0|max:2000000000']);
     $value=(int)($v['value']??0);if($v['mode']==='percent'&&($value<1||$value>10000))AzzuraFinance::fail('value','Persentase dalam basis point: 1–10000. 100 = 1%.');
     if($v['mode']==='fixed'&&$value<1)AzzuraFinance::fail('value','Nominal tetap harus lebih dari nol.');
     DB::table('commission_settings')->where('id',1)->update(['mode'=>$v['mode'],'value'=>$v['mode']==='disabled'?0:$value,'updated_at'=>now()]);
     return redirect('/admin/commissions')->with('success','Aturan komisi tersimpan untuk transaksi baru.');
    });
    Route::get('/withdrawals',function(){return view('admin.panel',['page'=>'withdrawals','withdrawals'=>DB::table('commission_withdrawals')->join('affiliate_accounts','affiliate_accounts.id','=','commission_withdrawals.affiliate_id')->join('affiliate_applications','affiliate_applications.id','=','affiliate_accounts.application_id')->select('commission_withdrawals.*','affiliate_applications.name','affiliate_applications.whatsapp','affiliate_accounts.code')->orderByDesc('commission_withdrawals.id')->paginate(30)]);});
    Route::post('/withdrawals/{id}',function(Request $r,$id){AzzuraFinance::updateWithdrawal($r,(int)$id);return redirect('/admin/withdrawals')->with('success','Status pencairan diperbarui.');})->whereNumber('id');
    Route::get('/policies',function(Request $r){
      $programs=AzzuraPolicies::programs();$selected=(int)$r->query('program',0);
      $program=$programs->firstWhere('id',$selected);
      return view('admin.panel',['page'=>'policies','programs'=>$programs,'program'=>$program,'rules'=>$program?AzzuraPolicies::get($selected):null]);
    });
    Route::post('/policies/{id}',function(Request $r,$id){AzzuraPolicies::save($r,(int)$id);return redirect('/admin/policies?program='.$id)->with('success','Ketentuan paket disimpan.');})->whereNumber('id');
    Route::post('/commissions/withdrawal-policy',function(Request $r){
      $v=$r->validate(['minimum_withdrawal'=>'nullable|integer|min:1|max:2000000000','terms'=>'nullable|string|max:10000','payout_schedule'=>'nullable|string|max:2000']);
      DB::table('commission_settings')->where('id',1)->update(['minimum_withdrawal'=>$v['minimum_withdrawal']??null,'terms'=>$v['terms']??null,'payout_schedule'=>$v['payout_schedule']??null,'updated_at'=>now()]);
      return redirect('/admin/commissions')->with('success','Ketentuan Duta dan pencairan disimpan.');
    });
    Route::get('/settings',fn()=>view('admin.panel',['page'=>'settings','site'=>AzzuraSite::all(),'groups'=>AzzuraSite::groups(),'imageFields'=>AzzuraSite::images()]));
    Route::post('/settings/text/{group}',function(Request $r,$group){AzzuraSite::save($r,$group);return redirect('/admin/settings#'.$group)->with('success','Pengaturan website tersimpan.');});
    Route::post('/settings/image/{key}',function(Request $r,$key){AzzuraSite::saveImage($r,$key);return redirect('/admin/settings#media')->with('success','Gambar website berhasil diperbarui.');});
    Route::post('/settings/image/{key}/reset',function($key){AzzuraSite::resetImage($key);return redirect('/admin/settings#media')->with('success','Gambar awal dipulihkan.');});
});

Route::get('/r/{code}',function(Request $r,$code){
 $a=DB::table('affiliate_accounts')->join('affiliate_applications','affiliate_applications.id','=','affiliate_accounts.application_id')->where('affiliate_accounts.code',$code)->where('affiliate_accounts.enabled',true)->whereNotNull('affiliate_accounts.password_hash')->where('affiliate_applications.status','approved')->select('affiliate_accounts.id','affiliate_accounts.code')->first();abort_unless($a,404);
 DB::table('affiliate_accounts')->where('id',$a->id)->increment('referral_opens');
 $res=redirect('/')->header('Cache-Control','no-store, private');
 if(!AzzuraAffiliate::referral($r))$res->cookie('azzura_ref',$a->code,43200,'/',null,true,true,false,'lax');
 return $res;
})->where('code','[a-z0-9-]{3,32}')->middleware('throttle:120,1');
Route::get('/konsultasi',function(Request $r){
 return response()->view('duta.consultation',['programs'=>AzzuraCms::published('program'),'referral'=>AzzuraAffiliate::referral($r),'selected'=>(string)$r->query('program','')])->header('Cache-Control','no-store, private');
});
Route::post('/konsultasi',function(Request $r){
 $v=$r->validate(['name'=>'required|string|max:100','whatsapp'=>'required|string|regex:/^[+0-9 ()-]{8,24}$/','program'=>'required|string|max:180','message'=>'nullable|string|max:2000','consent'=>'accepted']);
 $digits=preg_replace('/\D/','',$v['whatsapp']);if(strlen($digits)<8||strlen($digits)>15)throw \Illuminate\Validation\ValidationException::withMessages(['whatsapp'=>'Nomor WhatsApp tidak valid.']);
 $a=AzzuraAffiliate::referral($r);
 DB::table('consultation_leads')->insert(['affiliate_id'=>$a->id??null,'name'=>$v['name'],'whatsapp'=>$v['whatsapp'],'program'=>$v['program'],'message'=>$v['message']??null,'status'=>'new','consented_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
 return redirect('/konsultasi')->with('lead_success',true);
})->middleware('throttle:5,1');
Route::get('/duta/login',function(Request $r){if(AzzuraAffiliate::account($r))return redirect('/duta');return response()->view('duta.auth',['mode'=>'login'])->header('Cache-Control','no-store, private');});
Route::post('/duta/login',function(Request $r){
 $v=$r->validate(['email'=>'required|email|max:150','password'=>'required|string|max:200']);
 $a=DB::table('affiliate_accounts')->join('affiliate_applications','affiliate_applications.id','=','affiliate_accounts.application_id')->where('affiliate_accounts.email',strtolower(trim($v['email'])))->where('affiliate_accounts.enabled',true)->where('affiliate_applications.status','approved')->select('affiliate_accounts.*')->first();
 if(!$a||!$a->password_hash||!password_verify($v['password'],$a->password_hash))return back()->withErrors(['email'=>'Email atau password tidak valid.'])->withInput(['email'=>$v['email']]);
 $r->session()->regenerate();$r->session()->put(['duta_id'=>$a->id,'duta_version'=>$a->auth_version]);return redirect('/duta');
})->middleware('throttle:5,1');
Route::get('/duta/aktivasi',fn()=>response()->view('duta.auth',['mode'=>'activate'])->header('Cache-Control','no-store, private')->header('Referrer-Policy','no-referrer'));
Route::post('/duta/aktivasi',function(Request $r){
 $v=$r->validate(['token'=>'required|string|size:64','password'=>'required|string|min:12|max:72|confirmed']);
 if(strlen($v['password'])>72)throw \Illuminate\Validation\ValidationException::withMessages(['password'=>'Password maksimal 72 byte.']);
 DB::transaction(function()use($v){
  $a=DB::table('affiliate_accounts')->where('activation_hash',hash('sha256',$v['token']))->where('activation_expires_at','>',now())->where('enabled',true)->lockForUpdate()->first();
  if(!$a||!DB::table('affiliate_applications')->where('id',$a->application_id)->where('status','approved')->exists())throw \Illuminate\Validation\ValidationException::withMessages(['token'=>'Link aktivasi tidak valid atau sudah kedaluwarsa. Hubungi admin.']);
  DB::table('affiliate_accounts')->where('id',$a->id)->update(['password_hash'=>password_hash($v['password'],PASSWORD_DEFAULT),'activation_hash'=>null,'activation_expires_at'=>null,'auth_version'=>DB::raw('auth_version + 1'),'updated_at'=>now()]);
 });
 $r->session()->forget(['duta_id','duta_version']);$r->session()->regenerate();return redirect('/duta/login')->with('success','Password berhasil dibuat. Silakan masuk.');
})->middleware('throttle:5,1');
Route::prefix('duta')->middleware(AzzuraDutaGate::class)->group(function(){
 Route::get('/',function(Request $r){$a=AzzuraAffiliate::account($r);$base=DB::table('consultation_leads')->where('affiliate_id',$a->id);return view('duta.dashboard',['account'=>$a,'total'=>(clone $base)->count(),'leads'=>(clone $base)->select('id','program','status','created_at')->orderByDesc('id')->paginate(20),'balance'=>AzzuraFinance::balance((int)$a->id),'commissionPolicy'=>AzzuraFinance::policy(),'transactions'=>DB::table('jamaah_transactions')->where('affiliate_id',$a->id)->select('id','program','commission_amount','status','created_at')->orderByDesc('id')->limit(30)->get(),'withdrawals'=>DB::table('commission_withdrawals')->where('affiliate_id',$a->id)->orderByDesc('id')->limit(30)->get()]);});
 Route::post('/withdrawals',function(Request $r){$a=AzzuraAffiliate::account($r);AzzuraFinance::requestWithdrawal($r,(int)$a->id);return redirect('/duta#komisi')->with('success','Pengajuan pencairan diterima. Admin akan memverifikasi.');})->middleware('throttle:5,1');
 Route::post('/logout',function(Request $r){$r->session()->forget(['duta_id','duta_version']);$r->session()->regenerate();$r->session()->regenerateToken();return redirect('/duta/login');});
});
