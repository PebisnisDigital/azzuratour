<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{
  Schema::create('article_technical_seo',function(Blueprint $t){$t->id();$t->foreignId('article_id')->constrained('cms_items')->cascadeOnDelete();$t->string('strategy',8);$t->text('url');$t->string('fingerprint',64);$t->longText('result');$t->timestamp('audited_at');$t->unique(['article_id','strategy']);});
 }
 public function down():void{Schema::dropIfExists('article_technical_seo');}
};
