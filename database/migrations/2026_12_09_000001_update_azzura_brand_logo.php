<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void { DB::table('website_settings')->where('key','logo_image')->update(['value'=>'azzura-logo-web.webp','updated_at'=>now()]); }
 public function down():void { DB::table('website_settings')->where('key','logo_image')->where('value','azzura-logo-web.webp')->update(['value'=>'','updated_at'=>now()]); }
};
