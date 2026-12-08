<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('commission_settings',function(Blueprint $t){$t->id();$t->string('mode',16)->default('disabled');$t->unsignedBigInteger('value')->default(0);$t->timestamps();});
  \Illuminate\Support\Facades\DB::table('commission_settings')->insert(['id'=>1,'mode'=>'disabled','value'=>0,'created_at'=>now(),'updated_at'=>now()]);
  Schema::create('jamaah_transactions',function(Blueprint $t){
   $t->id();$t->foreignId('lead_id')->unique()->constrained('consultation_leads')->restrictOnDelete();
   $t->foreignId('affiliate_id')->nullable()->constrained('affiliate_accounts')->restrictOnDelete();
   $t->string('program',180);$t->unsignedBigInteger('total');$t->string('commission_mode',16);$t->unsignedBigInteger('commission_value');$t->unsignedBigInteger('commission_amount');
   $t->string('status',20)->default('pending');$t->string('payment_reference',150)->nullable()->unique();$t->timestamp('paid_at')->nullable();$t->timestamps();
  });
  Schema::create('commission_withdrawals',function(Blueprint $t){
   $t->id();$t->foreignId('affiliate_id')->constrained('affiliate_accounts')->restrictOnDelete();
   $t->unsignedBigInteger('amount');$t->string('status',20)->default('pending');$t->string('transfer_reference',150)->nullable()->unique();$t->string('admin_note',500)->nullable();$t->timestamp('paid_at')->nullable();$t->timestamps();
   $t->index(['affiliate_id','status']);
  });
 }
 public function down(): void {Schema::dropIfExists('commission_withdrawals');Schema::dropIfExists('jamaah_transactions');Schema::dropIfExists('commission_settings');}
};
