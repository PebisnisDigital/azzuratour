<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Isolated, read-only client review. Never grants operational admin or Duta access.
$demoAllowed=static function(Request $r):void {
 abort_unless(!AzzuraSeo::enabled() && $r->getHost()==='azzuratour.up.railway.app',404);
};
$demoView=static function(string $view,array $data=[]){
 return response()->view($view,$data)->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow')->header('Referrer-Policy','no-referrer');
};
Route::prefix('demo')->group(function()use($demoAllowed,$demoView){
 Route::get('/',function(Request $r)use($demoAllowed){$demoAllowed($r);return redirect('/demo/masuk');});
 Route::get('/masuk',function(Request $r)use($demoAllowed,$demoView){
  $demoAllowed($r);
  if(in_array($r->session()->get('azzura_review_role'),['admin','duta'],true))return redirect('/demo/'.$r->session()->get('azzura_review_role'));
  return $demoView('demo.login');
 });
 Route::post('/masuk',function(Request $r)use($demoAllowed){
  $demoAllowed($r);
  $v=$r->validate(['email'=>'required|email|max:150','password'=>'required|string|max:128']);
  $accounts=[
   'admin.demo@azzuratour.test'=>['admin','$2y$12$XW9t9vn1xWxOPkVy1KYvOeSCeYLg0.gmRFwlSf/oU1aB7dnYzS3mW'],
   'duta.demo@azzuratour.test'=>['duta','$2y$12$bXZeZsqCNIaoNK.E33A6suO.jDjAtRqwRNOFLoMNm1WbT1q88UVvy'],
  ];
  $account=$accounts[strtolower($v['email'])]??null;
  if(!$account||!password_verify($v['password'],$account[1]))return back()->withErrors(['email'=>'Email atau password demo tidak sesuai.'])->withInput(['email'=>$v['email']]);
  $r->session()->regenerate();$r->session()->put('azzura_review_role',$account[0]);
  return redirect('/demo/'.$account[0]);
 })->middleware('throttle:5,1');
 Route::get('/{role}',function(Request $r,string $role)use($demoAllowed,$demoView){
  $demoAllowed($r);
  if($r->session()->get('azzura_review_role')!==$role)return redirect('/demo/masuk');
  return $demoView('demo.dashboard',['role'=>$role]);
 })->where('role','admin|duta');
 Route::post('/keluar',function(Request $r)use($demoAllowed){
  $demoAllowed($r);$r->session()->forget('azzura_review_role');$r->session()->regenerateToken();return redirect('/demo/masuk');
 });
});
