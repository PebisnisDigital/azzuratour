<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::create('duta_notification_reads',function(Blueprint $t){
   $t->unsignedBigInteger('affiliate_id');$t->string('event_key',100);$t->timestamp('read_at');
   $t->primary(['affiliate_id','event_key']);
  });
 }
 public function down():void {Schema::dropIfExists('duta_notification_reads');}
};
