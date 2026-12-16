<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
require_once base_path('app/Support/AzzuraCms.php');
require_once base_path('app/Support/AzzuraArticleHtml.php');
require_once base_path('app/Support/AzzuraContentSeo.php');
require_once base_path('app/Support/AzzuraFinance.php');
require_once base_path('app/Support/AzzuraSite.php');
require_once base_path('app/Support/AzzuraSeo.php');
require_once base_path('app/Support/AzzuraGoogleSeo.php');
require_once base_path('app/Support/AzzuraTechnicalSeo.php');
require_once base_path('app/Support/AzzuraSeoDashboard.php');
require_once base_path('app/Support/AzzuraPolicies.php');
require_once base_path('app/Support/AzzuraDutaManual.php');
require_once base_path('app/Support/AzzuraAffiliateCodes.php');
require_once base_path('app/Support/AzzuraCommissionAdmin.php');
require_once base_path('app/Support/AzzuraAffiliatePrograms.php');
require_once base_path('app/Support/AzzuraReferral.php');
require_once base_path('app/Support/AzzuraDutaLeads.php');
require_once base_path('app/Support/AzzuraDutaCrm.php');
require_once base_path('app/Support/AzzuraDutaAgenda.php');
require_once base_path('app/Support/AzzuraDutaContent.php');
require_once base_path('app/Support/AzzuraDutaNotifications.php');
require_once base_path('app/Support/AzzuraAffiliatePerformance.php');
require_once base_path('app/Support/AzzuraCheckout.php');
require_once base_path('app/Support/AzzuraWebAnalytics.php');
require_once base_path('app/Support/AzzuraPortalAccounts.php');
require_once base_path('app/Support/AzzuraAdminRoles.php');
require base_path('routes/demo.php');
Route::post('/analytics/consent',[AzzuraWebAnalytics::class,'consent'])->middleware('throttle:30,1,analytics-consent');
Route::post('/analytics/event',[AzzuraWebAnalytics::class,'collect'])->middleware('throttle:120,1,analytics-events');
Route::redirect('/admin/masuk','/admin/login');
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
Route::get('/privasi-cookie',fn()=>view('public.cookies',['settings'=>AzzuraReferral::settings()]));
Route::post('/privasi-cookie',function(Request $r){$r->validate(['choice'=>'required|in:allow,deny']);return AzzuraReferral::preference($r);});
Route::get('/robots.txt',function(){return response(AzzuraSeo::enabled()?"User-agent: *\nDisallow: /admin\nDisallow: /duta\nDisallow: /r/\nDisallow: /konsultasi\nSitemap: ".AzzuraSeo::origin()."/sitemap.xml\n":"User-agent: WhatsApp\nAllow: /$\nAllow: /images/azzura-share-v1.jpg\nDisallow: /\n\nUser-agent: facebookexternalhit\nAllow: /$\nAllow: /images/azzura-share-v1.jpg\nDisallow: /\n\nUser-agent: Facebot\nAllow: /$\nAllow: /images/azzura-share-v1.jpg\nDisallow: /\n\nUser-agent: *\nDisallow: /\n",200,['Content-Type'=>'text/plain; charset=UTF-8']);});
Route::get('/sitemap.xml',function(){abort_unless(AzzuraSeo::enabled(),404);$xml='<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';foreach(AzzuraSeo::urls() as $path)$xml.='<url><loc>'.htmlspecialchars(AzzuraSeo::origin().$path,ENT_XML1|ENT_QUOTES,'UTF-8').'</loc></url>';return response($xml.'</urlset>',200,['Content-Type'=>'application/xml; charset=UTF-8']);});

Route::get('/program/{slug}', function (string $slug) {
    $programs = AzzuraCms::published('program');
    abort_unless(isset($programs[$slug]), 404);
    return view('program-detail', ['p'=>$programs[$slug],'slug'=>$slug]);
})->where('slug','[a-z0-9-]+');

Route::view('/daftar-affiliate', 'affiliate-register')->name('affiliate.register');
Route::redirect('/daftar-affilaite', '/daftar-affiliate', 301);

Route::get('/images/{file}',[AzzuraCms::class,'media'])->where('file','[A-Za-z0-9_-]+\.(webp|jpg|jpeg|png|avif)');
Route::get('/artikel',function(Request $r){
    $category=is_string($r->query('kategori'))?mb_substr(trim($r->query('kategori')),0,100):'';
    $q=is_string($r->query('q'))?mb_substr(trim($r->query('q')),0,100):'';
    $base=DB::table('cms_items')->where('kind','article')->where('published',true);
    $categories=(clone $base)->pluck('payload')->map(fn($json)=>trim((string)(json_decode($json,true)['category']??'')))->filter()->unique()->sort()->values();
    if($category!=='')$base->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(payload,'$.category')) = ?",[$category]);
    if($q!=='')$base->where(function($query)use($q){
        foreach(['title','description','category'] as $key)$query->orWhereRaw("LOCATE(LOWER(?), LOWER(COALESCE(JSON_UNQUOTE(JSON_EXTRACT(payload,'$.".$key."')),''))) > 0",[$q]);
    });
    $articles=$base->orderByDesc('created_at')->orderByDesc('id')->paginate(9)->withQueryString();
    return view('articles',['articles'=>$articles,'article'=>null,'categories'=>$categories,'category'=>$category,'q'=>$q]);
})->name('articles.index');
Route::get('/artikel/{slug}',function($slug){
    $row=DB::table('cms_items')->where('kind','article')->where('published',true)->where('slug',$slug)->first();abort_unless($row,404);
    $article=json_decode($row->payload,true);abort_unless(is_array($article),404);
    $related=DB::table('cms_items')->where('kind','article')->where('published',true)->where('id','!=',$row->id)->orderByDesc('created_at')->limit(3)->get();
    return view('articles',['articles'=>[],'article'=>$article,'row'=>$row,'related'=>$related]);
})->where('slug','[a-z0-9-]+')->name('articles.show');
Route::get('/akses/aktivasi/{role}',fn(string $role)=>response()->view('portal.activate',['role'=>$role])->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow')->header('Referrer-Policy','no-referrer'))->where('role','admin|duta');
Route::post('/akses/aktivasi/{role}',[AzzuraPortalAccounts::class,'activate'])->where('role','admin|duta')->middleware('throttle:10,1,portal-activation');
Route::get('/akses/pemulihan-admin',fn()=>response()->view('portal.reset-admin')->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow')->header('Referrer-Policy','no-referrer'));
Route::post('/akses/pemulihan-admin',[AzzuraPortalAccounts::class,'resetPassword'])->middleware('throttle:5,1,portal-reset');
Route::get('/admin/login',function(Request $r){if(AzzuraPortalAccounts::validSession($r))return redirect('/admin');return response()->view('admin.login',['configured'=>AzzuraPortalAccounts::configured()])->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow');});
Route::post('/admin/login',[AzzuraPortalAccounts::class,'login'])->middleware('throttle:5,1,admin-login');
// Internal guide, outside the /admin prefix so the requested URL remains stable.
Route::get('/panduan-admin',function(Request $r){
    $guideRole=AzzuraAdminRoles::role($r);
    if(!isset(AzzuraAdminRoles::ROLES[$guideRole])){
        // Preserve any historical referral using this slug; new registrations reserve it.
        if(AzzuraAffiliateCodes::account('panduan-admin'))return AzzuraAffiliateCodes::visit($r,'panduan-admin');
        return redirect('/admin/login')->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow');
    }
    $guides=array_values(array_filter(require resource_path('admin-guide.php'),fn($g)=>in_array($g['id'],['mulai','website'],true)||AzzuraAdminRoles::allows($guideRole,$g['permission']??parse_url($g['url'],PHP_URL_PATH),$g['method']??'GET')));
    $groups=collect($guides)->groupBy('group');
    $manifest=resource_path('admin-guide-images/manifest.json');
    $guideImages=is_file($manifest)?(json_decode(file_get_contents($manifest),true)??[]):[];
    return response()->view('admin.guide',compact('guideRole','guides','groups','guideImages'))->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow')->header('Referrer-Policy','same-origin');
});
// Screenshots are generated from the isolated test database, and served only to permitted roles.
Route::get('/panduan-admin/gambar/{file}',function(Request $r,string $file){
    $role=AzzuraAdminRoles::role($r);
    abort_unless(isset(AzzuraAdminRoles::ROLES[$role]),403);
    abort_unless(preg_match('/^([a-z-]+)-([1-9][0-9]*)-([1-9][0-9]*)\.jpg$/D',$file,$m),404);
    $g=collect(require resource_path('admin-guide.php'))->firstWhere('id',$m[1]);
    abort_unless($g&&(in_array($g['id'],['mulai','website'],true)||AzzuraAdminRoles::allows($role,$g['permission']??parse_url($g['url'],PHP_URL_PATH),$g['method']??'GET')),403);
    $path=resource_path('admin-guide-images/'.$file);
    abort_unless(is_file($path)&&!is_link($path),404);
    return response()->file($path,['Content-Type'=>'image/jpeg','Cache-Control'=>'private, no-store','X-Robots-Tag'=>'noindex, nofollow','X-Content-Type-Options'=>'nosniff']);
});
Route::prefix('admin')->middleware(AzzuraAdminGate::class)->group(function(){
    Route::get('/admins',fn()=>view('admin.panel',['page'=>'admins','adminRows'=>AzzuraAdminRoles::rows(),'adminAudit'=>AzzuraAdminRoles::audit()]));
    Route::post('/admins',fn(Request $r)=>redirect('/admin/admins')->with('admin_invite',AzzuraAdminRoles::create($r))->with('success','Undangan admin berhasil dibuat.'));
    Route::post('/admins/{id}',function(Request $r,$id){AzzuraAdminRoles::update($r,(int)$id);return redirect('/admin/admins')->with('success','Hak akses tersimpan. Sesi akun yang berubah telah dibatalkan.');})->whereNumber('id');
    Route::post('/admins/{id}/delete',function(Request $r,$id){AzzuraAdminRoles::delete($r,(int)$id);return redirect('/admin/admins')->with('success','Admin dihapus permanen. Email dapat didaftarkan ulang.');})->whereNumber('id');
    Route::post('/admins/{id}/invite',fn(Request $r,$id)=>redirect('/admin/admins')->with('admin_invite',AzzuraAdminRoles::reissue($r,(int)$id))->with('success','Undangan baru dibuat.'))->whereNumber('id');
    Route::post('/admins/{id}/cancel',function(Request $r,$id){AzzuraAdminRoles::cancel($r,(int)$id);return redirect('/admin/admins')->with('success','Undangan lama dibatalkan.');})->whereNumber('id');
    Route::get('/seo-integrations',fn()=>view('admin.panel',['page'=>'seo-integrations','googleSeo'=>AzzuraGoogleSeo::state()]));
    Route::post('/seo-integrations/psi',[AzzuraGoogleSeo::class,'savePsi']);
    Route::post('/seo-integrations/psi/remove',[AzzuraGoogleSeo::class,'removePsi']);
    Route::post('/seo-integrations/psi/test',[AzzuraGoogleSeo::class,'testPsi'])->middleware('throttle:3,1,seo-psi-test');
    Route::post('/seo-integrations/gsc',[AzzuraGoogleSeo::class,'saveGsc']);
    Route::post('/seo-integrations/connect',[AzzuraGoogleSeo::class,'connect'])->middleware('throttle:6,1,seo-gsc-connect');
    Route::get('/seo-integrations/callback',[AzzuraGoogleSeo::class,'callback'])->middleware('throttle:10,1,seo-gsc-callback');
    Route::post('/seo-integrations/gsc/test',[AzzuraGoogleSeo::class,'testGsc'])->middleware('throttle:6,1,seo-gsc-test');
    Route::post('/seo-integrations/disconnect',[AzzuraGoogleSeo::class,'disconnect']);
    Route::post('/seo-integrations/gsc/remove',[AzzuraGoogleSeo::class,'removeGsc']);
    Route::get('/analytics',fn()=>view('admin.panel',['page'=>'analytics','analyticsSettings'=>AzzuraWebAnalytics::settings()]));
    Route::get('/analytics/live',fn(Request $r)=>response()->json(AzzuraWebAnalytics::data((int)$r->query('days',7)))->header('Cache-Control','no-store, private'))->middleware('throttle:60,1,analytics-dashboard');
    Route::post('/analytics/settings',function(Request $r){AzzuraWebAnalytics::save($r);return redirect('/admin/analytics#tracking-settings')->with('success','Pengaturan analytics tersimpan.');});
    Route::get('/',fn()=>redirect('/admin/content/article'));
    Route::post('/logout',function(Request $r){$r->session()->invalidate();$r->session()->regenerateToken();return redirect('/admin/login');});
    Route::get('/affiliate',function(Request $r){
        $financial=in_array(AzzuraAdminRoles::role($r),['superadmin','admin'],true);
        $sort=$r->query('sort','orders');if(!is_string($sort)||!in_array($sort,$financial?['orders','paid','leads','clicks','revenue','received']:['orders','paid','leads','clicks'],true))$sort='orders';
        return view('admin.panel',['page'=>'affiliate','accounts'=>AzzuraAffiliatePerformance::ranking($sort)->paginate(30)->withQueryString(),'performance'=>AzzuraAffiliatePerformance::totals(),'sort'=>$sort,'financial'=>$financial]);
    });
    Route::get('/affiliate/bank-konten',function(Request $r){$edit=$r->query('edit');$material=null;if(is_string($edit)&&ctype_digit($edit)){$material=AzzuraDutaContent::query()->where('id',(int)$edit)->first();abort_unless($material,404);}return view('admin.panel',['page'=>'affiliate-content','materials'=>AzzuraDutaContent::query()->orderByDesc('id')->paginate(20),'material'=>$material,'contentPrograms'=>AzzuraAffiliatePrograms::active()]);});
    Route::post('/affiliate/bank-konten/{id?}',function(Request $r,$id=null){AzzuraDutaContent::save($r,$id===null?null:(int)$id);return redirect('/admin/affiliate/bank-konten')->with('success','Materi promosi tersimpan.');})->whereNumber('id');
    Route::get('/affiliate/commissions',fn()=>view('admin.panel',['page'=>'affiliate-commissions','policy'=>AzzuraFinance::policy(),'programs'=>AzzuraCommissionAdmin::programs()]));
    Route::post('/affiliate/commissions',function(Request $r){AzzuraCommissionAdmin::saveGlobal($r);return redirect('/admin/affiliate/commissions')->with('success','Aturan komisi umum dan pencairan tersimpan. Berlaku untuk transaksi baru.');});
    Route::post('/affiliate/commissions/{id}',function(Request $r,$id){AzzuraCommissionAdmin::saveProgram($r,(int)$id);return redirect('/admin/affiliate/commissions#program-'.$id)->with('success','Komisi paket tersimpan untuk transaksi baru.');})->whereNumber('id');
    Route::get('/affiliate/programs',fn()=>view('admin.panel',['page'=>'affiliate-programs','programs'=>AzzuraAffiliatePrograms::all()]));
    Route::post('/affiliate/programs/{id}',function(Request $r,$id){AzzuraAffiliatePrograms::save($r,(int)$id);return redirect('/admin/affiliate/programs')->with('success','Status program affiliate tersimpan.');})->whereNumber('id');
    Route::get('/affiliate/locks',fn()=>view('admin.panel',['page'=>'affiliate-locks','settings'=>AzzuraReferral::settings(),'locks'=>AzzuraReferral::locks(),'audit'=>AzzuraReferral::audit(),'accounts'=>AzzuraDutaManual::query()->where('a.enabled',true)->where('p.status','approved')->orderBy('p.name')->get()]));
    Route::post('/affiliate/locks/settings',function(Request $r){AzzuraReferral::save($r);return redirect('/admin/affiliate/locks')->with('success','Pengaturan cookie dan lock tersimpan.');});
    Route::post('/affiliate/locks/change',function(Request $r){AzzuraReferral::changeLock($r);return redirect('/admin/affiliate/locks')->with('success','Perubahan lock tercatat di riwayat audit.');});
    Route::get('/affiliate/new',fn()=>view('admin.panel',['page'=>'affiliate-edit','account'=>null]));
    Route::get('/affiliate/{id}',function($id){$account=AzzuraDutaManual::query()->where('a.id',$id)->first();abort_unless($account,404);return view('admin.panel',['page'=>'affiliate-edit','account'=>$account]);})->whereNumber('id');
    Route::post('/affiliate/{id?}',function(Request $r,$id=null){
        $new=$id===null;
        [$saved,$link]=DB::transaction(function()use($r,$id,$new){
            $saved=AzzuraDutaManual::save($r,$id?(int)$id:null);
            $link=$new&&$r->boolean('enabled')?AzzuraDutaManual::issue($saved):null;
            return [$saved,$link];
        });
        $response=redirect('/admin/affiliate/'.$saved)->with('success',$link?'Affiliate berhasil didaftarkan. Magic link siap dikirim.':($new?'Affiliate berhasil didaftarkan. Aktifkan akun untuk membuat magic link.':'Akun affiliate berhasil disimpan.'));
        if($link)$response->with('magic_link',$link)->with('magic_account_id',$saved);
        return $response;
    })->where('id','[0-9]+');
    Route::post('/affiliate/{id}/magic',function($id){$link=AzzuraDutaManual::issue((int)$id);return redirect('/admin/affiliate/'.$id)->with('magic_link',$link)->with('magic_account_id',(int)$id)->with('success','Magic link baru dibuat. Salin atau kirim sekarang. Link lama dan sesi lama tidak berlaku.');})->whereNumber('id')->middleware('throttle:15,1');
    Route::get('/affiliate/withdrawals',function(Request $r){$status=$r->query('status','all');if(!in_array($status,['all','pending','approved','rejected','paid'],true))$status='all';$query=AzzuraFinance::withdrawalQuery();if($status!=='all')$query->where('w.status',$status);$totals=DB::table('commission_withdrawals')->selectRaw('status, SUM(amount) as total, COUNT(*) as count')->groupBy('status')->get()->keyBy('status');return view('admin.panel',['page'=>'withdrawals','withdrawals'=>$query->orderByDesc('w.id')->paginate(25)->withQueryString(),'status'=>$status,'totals'=>$totals]);});
    Route::get('/affiliate/withdrawals/{id}',function($id){$withdrawal=AzzuraFinance::withdrawalQuery()->where('w.id',$id)->first();abort_unless($withdrawal,404);return view('admin.panel',['page'=>'withdrawal-detail','withdrawal'=>$withdrawal,'balance'=>AzzuraFinance::balance((int)$withdrawal->affiliate_id),'events'=>DB::table('commission_withdrawal_events')->where('withdrawal_id',$id)->orderBy('id')->get()]);})->whereNumber('id');
    Route::post('/affiliate/withdrawals/{id}',function(Request $r,$id){AzzuraFinance::updateWithdrawal($r,(int)$id);return redirect('/admin/affiliate/withdrawals/'.$id)->with('success','Status pencairan berhasil diperbarui.');})->whereNumber('id');
    Route::get('/jamaah',function(Request $r){
        $filter=$r->query('affiliate','all');if(!is_string($filter)||($filter!=='all'&&$filter!=='direct'&&!ctype_digit($filter)))$filter='all';
        $claims=AzzuraDutaLeads::query()->where('c.status','pending');$tx=AzzuraCheckout::query();
        if($filter==='direct'){$claims->whereRaw('1=0');$tx->whereNull('t.affiliate_id');}
        elseif($filter!=='all'){$claims->where('c.affiliate_id',(int)$filter);$tx->where('t.affiliate_id',(int)$filter);}
        return view('admin.panel',['page'=>'jamaah','claims'=>$claims->orderBy('c.id')->paginate(20,['*'],'calon')->withQueryString(),'transactions'=>$tx->orderByDesc('t.id')->paginate(30)->withQueryString(),'affiliateFilter'=>$filter,'affiliateOptions'=>AzzuraDutaManual::query()->orderBy('p.name')->get()]);
    });
    Route::post('/jamaah/calon/{id}/reject',function(Request $r,$id){AzzuraDutaLeads::reject($r,(int)$id);return redirect('/admin/jamaah')->with('success','Pendaftaran calon jamaah ditolak; alasan tersimpan.');})->whereNumber('id');
    Route::get('/checkout',fn(Request $r)=>view('admin.panel',['page'=>'checkout','claim'=>$r->filled('calon')?AzzuraDutaLeads::query()->where('c.status','pending')->where('c.id',(int)$r->query('calon'))->first():null,'programs'=>AzzuraCheckout::programs(),'accounts'=>AzzuraDutaManual::query()->where('a.enabled',true)->where('p.status','approved')->orderBy('p.name')->get()]));
    Route::post('/checkout/lock',fn(Request $r)=>response()->json(AzzuraCheckout::lookup($r))->header('Cache-Control','no-store, private'))->middleware('throttle:60,1');
    Route::post('/checkout',function(Request $r){$id=AzzuraCheckout::create($r);return redirect('/admin/jamaah/'.$id)->with('success','Checkout manual berhasil disimpan.');});
    Route::get('/jamaah/{id}',function($id){$tx=AzzuraCheckout::query()->where('t.id',$id)->first();abort_unless($tx,404);return view('admin.panel',['page'=>'jamaah-detail','tx'=>$tx,'entries'=>DB::table('jamaah_payment_entries')->where('transaction_id',$id)->orderByDesc('id')->get()]);})->whereNumber('id');
    Route::post('/jamaah/{id}/payment',function(Request $r,$id){AzzuraCheckout::update($r,(int)$id);return redirect('/admin/jamaah/'.$id)->with('success','Riwayat pembayaran berhasil diperbarui.');})->whereNumber('id');
    Route::get('/content/article/seo-dashboard',fn(Request $r)=>view('admin.panel',['page'=>'seo-dashboard','seoDashboard'=>AzzuraSeoDashboard::page($r)]));
    Route::post('/content/article/seo-dashboard/performance',[AzzuraSeoDashboard::class,'performance'])->middleware('throttle:6,1,seo-dashboard-performance');
    Route::post('/content/article/seo-dashboard/inspect/{id}',fn(Request $r,$id)=>AzzuraSeoDashboard::inspect($r,(int)$id))->whereNumber('id')->middleware('throttle:15,1,seo-dashboard-inspect');
    Route::get('/content/article',function(){
        $base=DB::table('cms_items')->where('kind','article');
        return view('admin.panel',['page'=>'list','total'=>(clone $base)->count(),'published'=>(clone $base)->where('published',true)->count(),'draft'=>(clone $base)->where('published',false)->count(),'rows'=>(clone $base)->orderByDesc('updated_at')->paginate(30)]);
    });
    Route::post('/content/article/seo-score',function(Request $r){
        $v=$r->validate(['title'=>'nullable|string|max:180','seo_title'=>'nullable|string|max:180','description'=>'nullable|string|max:300','focus_keyword'=>'nullable|string|max:120','slug'=>'nullable|string|max:150','body'=>'nullable|string|max:30000','body_html'=>'nullable|string|max:120000','poster_alt'=>'nullable|string|max:200','has_poster'=>'nullable|boolean']);
        $slug=(string)($v['slug']??'');
        $result=AzzuraContentSeo::analyze($v,$slug,$r->boolean('has_poster'));
        $v['body']=!empty($v['body_html'])?AzzuraArticleHtml::plain(AzzuraArticleHtml::clean($v['body_html'])):($v['body']??'');
        $result['preview']=AzzuraSeo::articleMetadata($v,$slug);
        return response()->json($result);
    })->middleware('throttle:120,1,article-seo-score');
    Route::post('/content/article/{id}/technical-seo',fn(Request $r,$id)=>AzzuraTechnicalSeo::run($r,(int)$id))->whereNumber('id')->middleware('throttle:6,1,technical-seo');
    Route::post('/content/article/image',function(Request $r){
        $r->validate(['image'=>'required|image|mimes:jpg,jpeg,png,webp|max:3072']);
        return response()->json(['url'=>'/images/'.AzzuraCms::saveImage($r)]);
    })->middleware('throttle:20,1,article-image');
    Route::get('/content/article/new',fn()=>view('admin.panel',['page'=>'edit','row'=>null,'p'=>[]]));
    Route::get('/content/article/{id}',function($id){$row=DB::table('cms_items')->where('kind','article')->where('id',$id)->first();abort_unless($row,404);return view('admin.panel',['page'=>'edit','row'=>$row,'p'=>json_decode($row->payload,true)??[]]);})->whereNumber('id');
    Route::get('/content/article/{id}/preview',function($id){$row=DB::table('cms_items')->where('kind','article')->where('id',$id)->first();abort_unless($row,404);return view('articles',['articles'=>[],'article'=>json_decode($row->payload,true),'row'=>$row,'preview'=>true]);})->whereNumber('id');
    Route::post('/content/article/{id?}',function(Request $r,$id=null){
        $row=$id?DB::table('cms_items')->where('kind','article')->where('id',$id)->first():null;abort_if($id&&!$row,404);
        DB::transaction(function()use($r,$id,$row){
            $p=AzzuraCms::data($r,'article',$row?json_decode($row->payload,true):[]);
            $old=$row?(json_decode($row->payload,true)??[]):[];
            if(!empty($old['first_published_at']))$p['first_published_at']=$old['first_published_at'];
            elseif($r->boolean('published')&&(!$row||!$row->published))$p['first_published_at']=now()->toIso8601String();
            $slug=$row?$row->slug:AzzuraCms::articleSlug($r,$p['title']);
            $result=AzzuraContentSeo::analyze($p,$slug);
            $p['content_seo']=['score'=>$result['score'],'version'=>$result['version']];
            $data=['payload'=>json_encode($p,JSON_UNESCAPED_UNICODE),'published'=>$r->boolean('published'),'updated_at'=>now()];
            if($id)DB::table('cms_items')->where('kind','article')->where('id',$id)->update($data);
            else DB::table('cms_items')->insert($data+['kind'=>'article','slug'=>$slug,'created_at'=>now()]);
        });
        return redirect('/admin/content/article')->with('success','Artikel berhasil disimpan.');
    })->whereNumber('id');
    Route::post('/content/article/{id}/delete',function($id){DB::table('cms_items')->where('kind','article')->where('id',$id)->delete();return redirect('/admin/content/article')->with('success','Artikel dihapus.');})->whereNumber('id');
});
Route::get('/konsultasi',function(Request $r){
 $programs=AzzuraCms::published('program');$slug=$r->query('program');$p=is_string($slug)?($programs[$slug]??null):null;
 $message=$p?'Assalamu’alaikum, saya ingin mengetahui informasi pendaftaran dan jadwal terbaru program '.$p['name'].' Azzura Tour & Travel.':'Assalamu’alaikum, saya ingin berkonsultasi mengenai program perjalanan Azzura Tour & Travel.';
 return redirect()->away(AzzuraReferral::wa($message,$p?$slug:null))->header('Cache-Control','no-store, private');
});
Route::get('/duta/masuk',function(Request $r){return response()->view('duta.magic',['signedIn'=>(bool)AzzuraDutaManual::account($r)])->header('Cache-Control','no-store, private')->header('Referrer-Policy','no-referrer');});
Route::post('/duta/masuk',function(Request $r){try{AzzuraDutaManual::redeem($r);}catch(\Illuminate\Validation\ValidationException $e){return redirect('/duta/masuk')->withErrors($e->errors());}return redirect('/duta');})->middleware('throttle:10,1');
Route::redirect('/duta/login','/duta/masuk');
Route::redirect('/duta/aktivasi','/duta/masuk');
Route::prefix('duta')->middleware(AzzuraManualDutaGate::class)->group(function(){
 Route::get('/',function(Request $r){$account=AzzuraDutaManual::account($r);return view('duta.manual-dashboard',['account'=>$account,'agendaCounts'=>AzzuraDutaAgenda::counts((int)$account->id),'unreadNotifications'=>AzzuraDutaNotifications::unread((int)$account->id),'performance'=>AzzuraAffiliatePerformance::query()->where('a.id',$account->id)->first(),'claims'=>DB::table('duta_jamaah_claims')->where('affiliate_id',$account->id)->orderByDesc('id')->paginate(15,['*'],'calon'),'balance'=>AzzuraFinance::balance((int)$account->id),'commissionPolicy'=>AzzuraFinance::policy(),'affiliatePrograms'=>AzzuraAffiliatePrograms::active(),'referralSettings'=>AzzuraReferral::settings(),'transactions'=>AzzuraCheckout::query()->where('t.affiliate_id',$account->id)->orderByDesc('t.id')->paginate(20,['*'],'transaksi'),'withdrawals'=>DB::table('commission_withdrawals')->where('affiliate_id',$account->id)->orderByDesc('id')->paginate(20,['*'],'pencairan')]);});
 Route::get('/panduan',function(){ $lessons=require resource_path('duta-guide.php');$manifest=resource_path('admin-guide-images/duta-manifest.json');$images=is_file($manifest)?(json_decode(file_get_contents($manifest),true)??[]):[];return view('duta.guide',compact('lessons','images'));});
 Route::get('/panduan/gambar/{file}',function(string $file){abort_unless(preg_match('/^duta-[a-z]+-[1-9][0-9]*\\.jpg$/D',$file),404);$manifest=resource_path('admin-guide-images/duta-manifest.json');abort_unless(is_file($manifest),404);$images=json_decode(file_get_contents($manifest),true)??[];abort_unless(collect($images)->flatten(1)->contains('file',$file),404);$path=resource_path('admin-guide-images/'.$file);abort_unless(is_file($path)&&!is_link($path),404);return response()->file($path,['Content-Type'=>'image/jpeg','X-Content-Type-Options'=>'nosniff']);});
 Route::get('/notifikasi',function(Request $r){$a=AzzuraDutaManual::account($r);abort_unless($a,403);$id=(int)$a->id;$q=AzzuraDutaNotifications::query($id);if($r->query('filter')==='unread')$q->whereNull('r.read_at');return view('duta.notifications',['rows'=>$q->orderByDesc('n.event_time')->orderByDesc('n.event_key')->paginate(20)->withQueryString(),'unread'=>AzzuraDutaNotifications::unread($id)]);});
 Route::post('/notifikasi/baca',function(Request $r){$a=AzzuraDutaManual::account($r);abort_unless($a,403);$v=$r->validate(['key'=>'required|string|max:100']);AzzuraDutaNotifications::mark((int)$a->id,$v['key']);return back();})->middleware('throttle:60,1,duta-notification');
 Route::post('/notifikasi/baca-halaman',function(Request $r){$a=AzzuraDutaManual::account($r);abort_unless($a,403);$v=$r->validate(['keys'=>'required|array|max:20','keys.*'=>'required|string|max:100']);AzzuraDutaNotifications::markVisible((int)$a->id,$v['keys']);return back();})->middleware('throttle:30,1,duta-notification-page');
 Route::get('/bank-konten',function(Request $r){$a=AzzuraDutaManual::account($r);abort_unless($a,403);$program=$r->query('program');if($program!==null&&$program!==''&&(!is_string($program)||!ctype_digit($program)||(int)$program<1))abort(404);$channel=$r->query('channel','all');if(!is_string($channel)||!isset(AzzuraDutaContent::CHANNELS[$channel]))$channel='all';return view('duta.content-bank',AzzuraDutaContent::available($a,$program?(int)$program:null,$channel));});
 Route::get('/agenda',function(Request $r){$a=AzzuraDutaManual::account($r);abort_unless($a,403);$id=(int)$a->id;$filter=$r->query('filter','all');if(!is_string($filter)||!isset(AzzuraDutaAgenda::LABELS[$filter]))$filter='all';return view('duta.agenda',['filter'=>$filter,'counts'=>AzzuraDutaAgenda::counts($id),'rows'=>AzzuraDutaAgenda::rows($id,$filter)->paginate(20)->withQueryString()]);});
 Route::get('/crm',function(Request $r){$a=AzzuraDutaManual::account($r);abort_unless($a,403);$id=(int)$a->id;$filter=$r->query('filter','all');if(!is_string($filter)||(!in_array($filter,['all','due'],true)&&!isset(AzzuraDutaCrm::LABELS[$filter])))$filter='all';$raw=$r->query('q','');$search=is_string($raw)?mb_substr(trim($raw),0,80):'';return view('duta.crm',['filter'=>$filter,'search'=>$search,'rows'=>AzzuraDutaCrm::filtered($id,$filter,$search)->paginate(20)->appends(['filter'=>$filter,'q'=>$search]),'counts'=>AzzuraDutaCrm::counts($id),'due'=>AzzuraDutaCrm::filtered($id,'due')->count()]);});
 Route::get('/crm/{id}',function(Request $r,$id){$a=AzzuraDutaManual::account($r);abort_unless($a,403);return view('duta.crm',['lead'=>AzzuraDutaCrm::owned((int)$a->id,(int)$id),'history'=>AzzuraDutaCrm::history((int)$a->id,(int)$id)]);})->whereNumber('id');
 Route::post('/crm/{id}',function(Request $r,$id){$a=AzzuraDutaManual::account($r);abort_unless($a,403);AzzuraDutaCrm::save($r,(int)$a->id,(int)$id);return redirect('/duta/crm/'.$id)->with('crm_success','Follow-up berhasil disimpan.');})->whereNumber('id')->middleware('throttle:30,1,duta-crm');
 Route::post('/calon-jamaah',function(Request $r){$a=AzzuraDutaManual::account($r);abort_unless($a,403);AzzuraDutaLeads::create($r,(int)$a->id);return redirect('/duta#calon-jamaah')->with('lead_success','Calon jamaah tercatat. Admin akan memverifikasi sebelum checkout.');})->middleware('throttle:10,1,duta-lead');
 Route::post('/kode-affiliate',function(Request $r){$a=AzzuraDutaManual::account($r);abort_unless($a,403);AzzuraAffiliateCodes::change($r,(int)$a->id);return redirect('/duta#link-promosi')->with('code_success','Kode affiliate berhasil disimpan. Semua link lama tetap berlaku.');})->middleware('throttle:5,1,duta-code');
 Route::post('/withdrawals',function(Request $r){$a=AzzuraDutaManual::account($r);abort_unless($a,403);AzzuraFinance::requestWithdrawal($r,(int)$a->id);return redirect('/duta#pencairan')->with('success','Pengajuan pencairan tercatat. Admin akan memverifikasi.');})->middleware('throttle:10,1');
 Route::post('/logout',function(Request $r){$r->session()->invalidate();$r->session()->regenerateToken();return redirect('/duta/masuk');});
});
// Keep legacy links and place short referral routes after every named public route.
Route::get('/r/{code}',fn(Request $r,$code)=>AzzuraAffiliateCodes::visit($r,$code))->where('code','[a-z0-9-]{3,32}')->middleware('throttle:120,1,referral-open');
Route::get('/r/{code}/{slug}',fn(Request $r,$code,$slug)=>AzzuraAffiliateCodes::visit($r,$code,$slug))->where(['code'=>'[a-z0-9-]{3,32}','slug'=>'[a-z0-9-]+'])->middleware('throttle:120,1,referral-open');
Route::get('/{affiliateCode}',function(Request $r,$affiliateCode){abort_unless(AzzuraAffiliateCodes::valid($affiliateCode),404);return AzzuraAffiliateCodes::visit($r,$affiliateCode);})->where('affiliateCode','[a-z0-9][a-z0-9-]{2,31}')->middleware('throttle:120,1,referral-open');
Route::get('/{affiliateCode}/{affiliateProgram}',function(Request $r,$affiliateCode,$affiliateProgram){abort_unless(AzzuraAffiliateCodes::valid($affiliateCode),404);return AzzuraAffiliateCodes::visit($r,$affiliateCode,$affiliateProgram);})->where(['affiliateCode'=>'[a-z0-9][a-z0-9-]{2,31}','affiliateProgram'=>'[a-z0-9-]+'])->middleware('throttle:120,1,referral-open');
