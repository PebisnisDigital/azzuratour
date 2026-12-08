<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        Schema::create('cms_items',function(Blueprint $t){$t->id();$t->string('kind',24);$t->string('slug',180);$t->longText('payload');$t->boolean('published')->default(false);$t->timestamps();$t->unique(['kind','slug']);});
        Schema::create('cms_media',function(Blueprint $t){$t->id();$t->string('filename')->unique();$t->string('mime',50);$t->longText('data');$t->timestamp('created_at');});
        Schema::create('affiliate_applications',function(Blueprint $t){$t->id();$t->string('name',100);$t->string('nickname',60);$t->string('whatsapp',24);$t->string('email',150);$t->string('city',100);$t->string('social',180)->nullable();$t->text('channels')->nullable();$t->string('source',100);$t->string('status',24)->default('pending');$t->timestamp('consented_at');$t->timestamps();});
        foreach(require resource_path('data/programs.php') as $slug=>$p) DB::table('cms_items')->insert(['kind'=>'program','slug'=>$slug,'payload'=>json_encode($p,JSON_UNESCAPED_UNICODE),'published'=>true,'created_at'=>now(),'updated_at'=>now()]);
    }
    public function down(): void {Schema::dropIfExists('affiliate_applications');Schema::dropIfExists('cms_media');Schema::dropIfExists('cms_items');}
};
