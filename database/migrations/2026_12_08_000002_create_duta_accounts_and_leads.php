<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('affiliate_accounts',function(Blueprint $t){
   $t->id();$t->foreignId('application_id')->unique()->constrained('affiliate_applications')->restrictOnDelete();
   $t->string('email',150)->unique();$t->string('code',32)->unique();$t->string('password_hash')->nullable();
   $t->string('activation_hash',64)->nullable()->unique();$t->timestamp('activation_expires_at')->nullable();
   $t->boolean('enabled')->default(true);$t->unsignedInteger('auth_version')->default(1);$t->unsignedBigInteger('referral_opens')->default(0);$t->timestamps();
  });
  Schema::create('consultation_leads',function(Blueprint $t){
   $t->id();$t->foreignId('affiliate_id')->nullable()->constrained('affiliate_accounts')->restrictOnDelete();
   $t->string('name',100);$t->string('whatsapp',24);$t->string('program',180);$t->text('message')->nullable();
   $t->string('status',24)->default('new');$t->timestamp('consented_at');$t->timestamps();
  });
 }
 public function down(): void {Schema::dropIfExists('consultation_leads');Schema::dropIfExists('affiliate_accounts');}
};
