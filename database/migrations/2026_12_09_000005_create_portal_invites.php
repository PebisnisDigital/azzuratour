<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void{
  Schema::create('portal_admin_accounts',function(Blueprint $t){$t->id();$t->string('name',100);$t->string('email',150)->nullable()->unique();$t->string('password_hash')->nullable();$t->boolean('enabled')->default(false);$t->unsignedInteger('auth_version')->default(1);$t->timestamps();});
  Schema::create('portal_invitations',function(Blueprint $t){$t->id();$t->string('role',16);$t->string('label',100);$t->string('token_hash',64)->unique();$t->unsignedBigInteger('admin_id')->nullable();$t->unsignedBigInteger('affiliate_id')->nullable();$t->timestamp('expires_at');$t->timestamp('used_at')->nullable();$t->timestamps();});
  foreach([
   ['admin','Teh Vini','aaa82db2788f2ce5adced1986b475e52be421cc2ded839bc7098a8b7118e8ed1'],
   ['admin','Admin Klien Azzura','2065ff7cae10240d988471836731ba9db72ac8d88047e26c5c1cd598e93e752f'],
   ['duta','Teh Vini','d954096eb5234b074bb64a4f4422c0f25ce80590a12746552a53bc4356ac294c'],
   ['duta','Klien Azzura','07b412732116d8afdebce5e16ea311594f0a2ea41b8a51253133faef3bf30216']
  ] as [$role,$label,$hash]){
   $id=$role==='admin'?DB::table('portal_admin_accounts')->insertGetId(['name'=>$label,'created_at'=>now(),'updated_at'=>now()]):null;
   DB::table('portal_invitations')->insert(['role'=>$role,'label'=>$label,'token_hash'=>$hash,'admin_id'=>$id,'expires_at'=>now()->addDays(7),'created_at'=>now(),'updated_at'=>now()]);
  }
 }
 public function down():void{Schema::dropIfExists('portal_invitations');Schema::dropIfExists('portal_admin_accounts');}
};
