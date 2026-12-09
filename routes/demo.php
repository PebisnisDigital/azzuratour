<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Legacy review URLs now lead to the real portals; never upgrade a demo session.
Route::prefix('demo')->group(function(){
 Route::get('/',function(Request $r){$r->session()->forget('azzura_review_role');return redirect('/demo/masuk');});
 Route::get('/masuk',function(Request $r){$r->session()->forget('azzura_review_role');return response()->view('demo.login')->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow')->header('Referrer-Policy','no-referrer');});
 Route::get('/admin',function(Request $r){$r->session()->forget('azzura_review_role');return redirect('/admin');});
 Route::get('/duta',function(Request $r){$r->session()->forget('azzura_review_role');return redirect('/duta');});
 Route::post('/masuk',function(Request $r){$r->session()->forget('azzura_review_role');return redirect('/demo/masuk',303);});
 Route::post('/keluar',function(Request $r){$r->session()->forget('azzura_review_role');return redirect('/demo/masuk',303);});
});
