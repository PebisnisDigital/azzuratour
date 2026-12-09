<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void{
  $original=DB::table('portal_invitations')->where('token_hash','aaa82db2788f2ce5adced1986b475e52be421cc2ded839bc7098a8b7118e8ed1')->where('role','admin')->first();
  $a=$original?DB::table('portal_admin_accounts')->where('id',$original->admin_id)->first():null;
  $email='cuanify25@gmail.com';
  $conflict=DB::table('portal_admin_accounts')->where('email',$email)->when($a,fn($q)=>$q->where('id','!=',$a->id))->exists()||strtolower(trim((string)env('AZZURA_ADMIN_EMAIL')))===$email;
  $ready=$a&&$a->enabled&&$original->used_at&&!$conflict;
  if($ready)DB::table('portal_invitations')->insert(['role'=>'reset-admin','label'=>'Pemulihan Admin Teh Vini','token_hash'=>'ab270f60b7559163008520a05e98bc6002a8bdf678d2181b67f8f0bc5bd347a7','admin_id'=>$a->id,'expires_at'=>now()->addDay(),'created_at'=>now(),'updated_at'=>now()]);
  echo 'AZZURA_LOGIN_AUDIT '.json_encode(['original_invitation_found'=>(bool)$original,'activated'=>(bool)($original->used_at??null),'account_enabled'=>(bool)($a->enabled??false),'email_matches'=>($a->email??null)===$email,'password_hash_present'=>!empty($a->password_hash),'email_conflict'=>$conflict,'reset_ready'=>(bool)$ready]).PHP_EOL;
 }
 public function down():void{DB::table('portal_invitations')->where('token_hash','ab270f60b7559163008520a05e98bc6002a8bdf678d2181b67f8f0bc5bd347a7')->whereNull('used_at')->delete();}
};
