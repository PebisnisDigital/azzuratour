<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void {
  Schema::create('affiliate_code_aliases',function(Blueprint $t){$t->string('code',32)->primary();$t->foreignId('affiliate_id')->constrained('affiliate_accounts')->restrictOnDelete();$t->timestamp('created_at');});
  DB::table('affiliate_accounts')->select('id','code')->orderBy('id')->chunkById(500,function($rows){foreach($rows as $a)DB::table('affiliate_code_aliases')->insert(['code'=>$a->code,'affiliate_id'=>$a->id,'created_at'=>now()]);});
 }
 public function down():void{Schema::dropIfExists('affiliate_code_aliases');}
};
