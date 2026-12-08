<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::table('affiliate_accounts',function(Blueprint $t){
   $t->string('magic_hash',64)->nullable()->unique();
   $t->timestamp('magic_expires_at')->nullable();
   $t->text('admin_note')->nullable();
  });
 }
 public function down():void {
  Schema::table('affiliate_accounts',function(Blueprint $t){$t->dropUnique(['magic_hash']);$t->dropColumn(['magic_hash','magic_expires_at','admin_note']);});
 }
};