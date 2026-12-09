<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void{
  Schema::table('portal_admin_accounts',fn(Blueprint $t)=>$t->string('role',24)->default('admin'));
  $owner=DB::table('portal_invitations')->where('role','admin')->where('label','Teh Vini')->where('token_hash','aaa82db2788f2ce5adced1986b475e52be421cc2ded839bc7098a8b7118e8ed1')->value('admin_id');
  if($owner)DB::table('portal_admin_accounts')->where('id',$owner)->update(['role'=>'superadmin']);
  Schema::create('portal_admin_audit',function(Blueprint $t){$t->id();$t->unsignedBigInteger('actor_id')->nullable();$t->unsignedBigInteger('target_id');$t->string('action',40);$t->text('detail');$t->timestamp('created_at');});
 }
 public function down():void{Schema::dropIfExists('portal_admin_audit');Schema::table('portal_admin_accounts',fn(Blueprint $t)=>$t->dropColumn('role'));}
};
