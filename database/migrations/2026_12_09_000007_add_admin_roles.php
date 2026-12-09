<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void{
  Schema::table('portal_admin_accounts',function(Blueprint $t){$t->string('role',24)->default('admin');});
  $id=DB::table('portal_invitations')->where('role','admin')->where('token_hash','aaa82db2788f2ce5adced1986b475e52be421cc2ded839bc7098a8b7118e8ed1')->value('admin_id');
  if($id)DB::table('portal_admin_accounts')->where('id',$id)->update(['role'=>'superadmin']);
  Schema::create('portal_admin_audit',function(Blueprint $t){$t->id();$t->unsignedBigInteger('actor_id')->nullable();$t->string('actor_name',100);$t->unsignedBigInteger('target_id');$t->string('action',32);$t->string('detail',255);$t->timestamp('created_at');});
  echo 'AZZURA_ROLE_SETUP '.json_encode(['owner_assigned'=>(bool)$id,'superadmins'=>DB::table('portal_admin_accounts')->where('role','superadmin')->where('enabled',true)->count(),'other_admins'=>DB::table('portal_admin_accounts')->where('role','admin')->count()]).PHP_EOL;
 }
 public function down():void{Schema::dropIfExists('portal_admin_audit');Schema::table('portal_admin_accounts',fn(Blueprint $t)=>$t->dropColumn('role'));}
};
