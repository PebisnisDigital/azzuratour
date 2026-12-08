<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::table('commission_withdrawals',function(Blueprint $t){$t->uuid('request_key')->nullable()->unique();});
  Schema::create('commission_withdrawal_events',function(Blueprint $t){$t->id();$t->foreignId('withdrawal_id')->constrained('commission_withdrawals')->restrictOnDelete();$t->string('action',20);$t->string('actor',20);$t->text('note')->nullable();$t->timestamp('created_at');});
 }
 public function down():void {Schema::dropIfExists('commission_withdrawal_events');Schema::table('commission_withdrawals',function(Blueprint $t){$t->dropUnique(['request_key']);$t->dropColumn('request_key');});}
};