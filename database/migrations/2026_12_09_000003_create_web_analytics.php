<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void{
  Schema::create('web_analytics_settings',function(Blueprint $t){$t->id();$t->boolean('enabled')->default(true);$t->string('provider',8)->default('none');$t->string('tag_id',32)->nullable();$t->timestamps();});
  DB::table('web_analytics_settings')->insert(['id'=>1,'enabled'=>true,'provider'=>'none','created_at'=>now(),'updated_at'=>now()]);
  Schema::create('web_analytics_visitors',function(Blueprint $t){$t->string('visitor',64)->primary();$t->string('page',64);$t->string('source',32);$t->timestamp('seen_at')->index();$t->timestamp('revoked_at')->nullable();});
  Schema::create('web_analytics_events',function(Blueprint $t){$t->id();$t->string('visitor',64);$t->uuid('event_key')->unique();$t->string('event',32);$t->string('page',64);$t->string('source',32);$t->timestamp('created_at')->index();$t->index(['event','created_at']);});
 }
 public function down():void{Schema::dropIfExists('web_analytics_events');Schema::dropIfExists('web_analytics_visitors');Schema::dropIfExists('web_analytics_settings');}
};
