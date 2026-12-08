<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::table('jamaah_transactions',function(Blueprint $t){
   $t->foreignId('program_id')->nullable()->constrained('cms_items')->restrictOnDelete();
   $t->string('room',30)->nullable();$t->unsignedSmallInteger('quantity')->default(1);
   $t->unsignedBigInteger('unit_price')->nullable();$t->unsignedBigInteger('paid_amount')->default(0);
   $t->string('email',150)->nullable();$t->text('admin_note')->nullable();
   $t->string('checkout_key',36)->nullable()->unique();$t->text('cancellation_reason')->nullable();
  });
  Schema::create('jamaah_payment_entries',function(Blueprint $t){
   $t->id();$t->foreignId('transaction_id')->constrained('jamaah_transactions')->restrictOnDelete();
   $t->string('kind',12);$t->unsignedBigInteger('amount');$t->string('reference',150)->unique();$t->text('note')->nullable();$t->timestamp('created_at');
  });
 }
 public function down():void {
  Schema::dropIfExists('jamaah_payment_entries');
  Schema::table('jamaah_transactions',function(Blueprint $t){$t->dropConstrainedForeignId('program_id');$t->dropUnique(['checkout_key']);$t->dropColumn(['room','quantity','unit_price','paid_amount','email','admin_note','checkout_key','cancellation_reason']);});
 }
};