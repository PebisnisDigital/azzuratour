<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::create('duta_jamaah_claims',function(Blueprint $t){
   $t->id();$t->unsignedBigInteger('affiliate_id')->index();$t->string('name',100);$t->string('whatsapp',24)->index();
   $t->string('active_phone',24)->nullable()->unique();$t->unsignedBigInteger('program_id');$t->string('program',180);
   $t->string('status',20)->default('pending')->index();$t->unsignedBigInteger('transaction_id')->nullable()->unique();
   $t->string('review_reason',1000)->nullable();$t->unsignedBigInteger('reviewed_by')->nullable();$t->timestamp('consented_at');$t->timestamps();
  });
 }
 public function down():void {Schema::dropIfExists('duta_jamaah_claims');}
};
