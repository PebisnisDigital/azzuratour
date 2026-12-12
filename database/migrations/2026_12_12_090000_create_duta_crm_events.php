<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::create('duta_crm_events',function(Blueprint $t){
   $t->id();$t->unsignedBigInteger('claim_id');$t->unsignedBigInteger('affiliate_id');
   $t->string('stage',24);$t->text('note');$t->date('next_contact')->nullable();
   $t->timestamp('created_at');$t->index(['claim_id','id']);$t->index(['affiliate_id','next_contact']);
  });
 }
 public function down():void {Schema::dropIfExists('duta_crm_events');}
};
