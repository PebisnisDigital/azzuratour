<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void {
  Schema::create('affiliate_referral_settings',function(Blueprint $t){$t->unsignedTinyInteger('id')->primary();$t->boolean('cookie_enabled')->default(false);$t->unsignedSmallInteger('cookie_days')->default(30);$t->string('attribution',12)->default('first');$t->unsignedInteger('cookie_version')->default(1);$t->boolean('lock_enabled')->default(false);$t->string('lock_mode',16)->default('permanent');$t->unsignedSmallInteger('lock_days')->default(30);$t->timestamps();});
  DB::table('affiliate_referral_settings')->insert(['id'=>1,'created_at'=>now(),'updated_at'=>now()]);
  Schema::create('jamaah_affiliate_locks',function(Blueprint $t){$t->string('whatsapp',15)->primary();$t->foreignId('affiliate_id')->constrained('affiliate_accounts')->restrictOnDelete();$t->string('mode',16);$t->timestamp('locked_until')->nullable();$t->foreignId('transaction_id')->nullable()->constrained('jamaah_transactions')->restrictOnDelete();$t->timestamp('released_at')->nullable();$t->timestamps();});
  Schema::create('affiliate_lock_audit',function(Blueprint $t){$t->id();$t->string('whatsapp',15)->index();$t->unsignedBigInteger('previous_affiliate_id')->nullable();$t->unsignedBigInteger('affiliate_id')->nullable();$t->string('action',30);$t->text('reason');$t->timestamp('created_at');});
 }
 public function down():void {Schema::dropIfExists('affiliate_lock_audit');Schema::dropIfExists('jamaah_affiliate_locks');Schema::dropIfExists('affiliate_referral_settings');}
};