<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::table('commission_settings',function(Blueprint $t){$t->unsignedBigInteger('minimum_withdrawal')->nullable();$t->text('terms')->nullable();$t->text('payout_schedule')->nullable();});
  Schema::create('program_policies',function(Blueprint $t){
   $t->foreignId('program_id')->primary()->constrained('cms_items')->cascadeOnDelete();
   $t->string('commission_mode',16)->default('inherit');$t->unsignedBigInteger('commission_value')->nullable();
   $t->string('dp_mode',16)->default('unset');$t->unsignedBigInteger('dp_value')->nullable();
   $t->unsignedSmallInteger('installments')->nullable();$t->unsignedSmallInteger('settlement_days')->nullable();
   $t->text('payment_terms')->nullable();$t->text('cancellation_terms')->nullable();$t->text('refund_terms')->nullable();
   $t->boolean('publish_terms')->default(false);$t->timestamps();
  });
 }
 public function down():void {
  Schema::dropIfExists('program_policies');
  Schema::table('commission_settings',function(Blueprint $t){$t->dropColumn(['minimum_withdrawal','terms','payout_schedule']);});
 }
};
