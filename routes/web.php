<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
require_once base_path('app/Support/AzzuraCms.php');
Route::view('/', 'home');
Route::get('/program/{slug}', function (string $slug) {
    $programs = AzzuraCms::published('program');
    abort_unless(isset($programs[$slug]), 404);
    return view('program-detail', ['p'=>$programs[$slug]]);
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
    Route::get('/',function(){
        $counts=[]; $ready=true;try{foreach(AzzuraCms::kinds() as $key=>$label)$counts[$key]=DB::table('cms_items')->where('kind',$key)->count();$counts['affiliate']=DB::table('affiliate_applications')->count();}catch(\Throwable $e){report($e);$ready=false;}
        return view('admin.panel',['page'=>'dashboard','counts'=>$counts,'ready'=>$ready]);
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
    Route::get('/affiliate',fn()=>view('admin.panel',['page'=>'affiliate','rows'=>DB::table('affiliate_applications')->orderByDesc('id')->paginate(30)]));
    Route::post('/affiliate/{id}',function(Request $r,$id){$v=$r->validate(['status'=>'required|in:pending,contacted,approved,rejected']);DB::table('affiliate_applications')->where('id',$id)->update(['status'=>$v['status'],'updated_at'=>now()]);return redirect('/admin/affiliate')->with('success','Status pengajuan diperbarui.');})->whereNumber('id');
    Route::get('/settings',fn()=>view('admin.panel',['page'=>'settings']));
});
