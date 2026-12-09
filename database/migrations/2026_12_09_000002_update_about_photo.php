<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void {
  DB::table('website_settings')->where('key','about_image')->update(['value'=>'azzura-about.webp','updated_at'=>now()]);
  DB::table('website_settings')->where('key','about_caption')->update(['value'=>'DOKUMENTASI AZZURA TOUR','updated_at'=>now()]);
 }
 public function down():void {
  DB::table('website_settings')->where('key','about_image')->where('value','azzura-about.webp')->update(['value'=>'hero-azzura.webp','updated_at'=>now()]);
  DB::table('website_settings')->where('key','about_caption')->where('value','DOKUMENTASI AZZURA TOUR')->update(['value'=>'MAKKAH · MADINAH','updated_at'=>now()]);
 }
};
