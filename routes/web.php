<?php
use Illuminate\Support\Facades\Route;
Route::view('/', 'home');
Route::get('/program/{slug}', function (string $slug) {
    $programs = require resource_path('data/programs.php');
    abort_unless(isset($programs[$slug]), 404);
    return view('program-detail', ['p'=>$programs[$slug]]);
})->where('slug','[a-z0-9-]+');

Route::view('/daftar-affilaite', 'affiliate-register')->name('affiliate.register');
Route::redirect('/daftar-affiliate', '/daftar-affilaite', 302);
