<?php
// Client review: synthetic read-only preview. Never grants operational roles.
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
$demoEnabled=static function(): bool {
    $until=strtotime((string)env('AZZURA_DEMO_UNTIL',''));
    return filter_var(env('AZZURA_DEMO_ENABLED',false),FILTER_VALIDATE_BOOLEAN)
        && !filter_var(env('AZZURA_INDEX_PUBLIC',false),FILTER_VALIDATE_BOOLEAN)
        && $until!==false && time()<$until;
};
$demoResponse=static function($view,$data=[]){
    return response()->view($view,$data)->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow')->header('Referrer-Policy','no-referrer');
};
Route::get('/demo/masuk',function(Request $r)use($demoEnabled,$demoResponse){
    abort_unless($demoEnabled(),404);
    return $demoResponse('demo.login');
});
Route::post('/demo/masuk',function(Request $r)use($demoEnabled){
    abort_unless($demoEnabled(),404);
    $v=$r->validate(['email'=>'required|email|max:150','password'=>'required|string|max:200']);
    $role=null;
    foreach(['admin','duta'] as $candidate){
        $email=(string)env('AZZURA_DEMO_'.strtoupper($candidate).'_EMAIL','');
        $hash=(string)env('AZZURA_DEMO_'.strtoupper($candidate).'_HASH','');
        if($email!==''&&$hash!==''&&hash_equals(strtolower($email),strtolower($v['email']))&&password_verify($v['password'],$hash))$role=$candidate;
    }
    if(!$role)return back()->withErrors(['email'=>'Email atau password demo tidak sesuai.'])->withInput(['email'=>$v['email']]);
    $r->session()->regenerate();
    $r->session()->put('azzura_preview_role',$role);
    return redirect('/demo/'.$role);
})->middleware('throttle:5,1');
Route::get('/demo/{role}',function(Request $r,$role)use($demoEnabled,$demoResponse){
    abort_unless($demoEnabled(),404);
    if(!$r->session()->get('azzura_preview_role'))return redirect('/demo/masuk');
    abort_unless($r->session()->get('azzura_preview_role')===$role,403);
    return $demoResponse('demo.dashboard',['role'=>$role]);
})->where('role','admin|duta');
Route::post('/demo/keluar',function(Request $r){
    $r->session()->forget('azzura_preview_role');$r->session()->regenerate();
    return redirect('/demo/masuk');
});
