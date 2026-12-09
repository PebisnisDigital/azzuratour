<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void{
  Schema::table('portal_admin_accounts',fn(Blueprint $t)=>$t->string('role',24)->default('admin'));
  $owners=DB::table('portal_invitations')->where('role','admin')->whereIn('token_hash',['aaa82db2788f2ce5adced1986b475e52be421cc2ded839bc7098a8b7118e8ed1','2065ff7cae10240d988471836731ba9db72ac8d88047e26c5c1cd598e93e752f'])->whereNotNull('admin_id')->pluck('admin_id')->unique();
  DB::table('portal_admin_accounts')->whereIn('id',$owners)->update(['role'=>'superadmin']);
  echo 'AZZURA_SUPERADMIN_ASSIGNMENT '.json_encode(['matched'=>$owners->count(),'assigned'=>DB::table('portal_admin_accounts')->whereIn('id',$owners)->where('role','superadmin')->count(),'active'=>DB::table('portal_admin_accounts')->whereIn('id',$owners)->where('role','superadmin')->where('enabled',true)->count()]).PHP_EOL;
  Schema::create('portal_admin_audit',function(Blueprint $t){$t->id();$t->unsignedBigInteger('actor_id')->nullable();$t->unsignedBigInteger('target_id');$t->string('action',40);$t->text('detail');$t->timestamp('created_at');});
 }
 public function down():void{Schema::dropIfExists('portal_admin_audit');Schema::table('portal_admin_accounts',fn(Blueprint $t)=>$t->dropColumn('role'));}
};
