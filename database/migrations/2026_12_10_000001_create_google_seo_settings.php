<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void{
  Schema::create('google_seo_settings',function(Blueprint $t){$t->id();$t->text('psi_key')->nullable();$t->timestamp('psi_checked_at')->nullable();$t->string('client_id',255)->nullable();$t->text('client_secret')->nullable();$t->string('property',255)->nullable();$t->text('refresh_token')->nullable();$t->timestamp('gsc_checked_at')->nullable();$t->unsignedBigInteger('revision')->default(1);$t->timestamps();});
  DB::table('google_seo_settings')->insert(['id'=>1,'created_at'=>now(),'updated_at'=>now()]);
 }
 public function down():void{Schema::dropIfExists('google_seo_settings');}
};
