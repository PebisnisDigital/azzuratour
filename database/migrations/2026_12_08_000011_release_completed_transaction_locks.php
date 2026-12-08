<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void {
  DB::transaction(function(){
   $rows=DB::table('jamaah_affiliate_locks as l')->join('jamaah_transactions as t','t.id','=','l.transaction_id')->where('l.mode','transaction')->whereNull('l.released_at')->whereIn('t.status',['paid','cancelled'])->select('l.*')->get();
   foreach($rows as $l){
    DB::table('jamaah_affiliate_locks')->where('whatsapp',$l->whatsapp)->update(['released_at'=>now(),'updated_at'=>now()]);
    DB::table('affiliate_lock_audit')->insert(['whatsapp'=>$l->whatsapp,'previous_affiliate_id'=>$l->affiliate_id,'affiliate_id'=>null,'action'=>'release','reason'=>'Rekonsiliasi lock transaksi yang telah selesai #'.$l->transaction_id,'created_at'=>now()]);
   }
  });
 }
 public function down():void { /* Preserve audit history; never reopen historical locks automatically. */ }
};