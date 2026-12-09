<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
class AzzuraSite {
 public static function groups():array {return require resource_path('data/site-settings.php');}
 public static function images():array {return ['logo_image'=>'Logo website','hero_image'=>'Banner utama','about_image'=>'Foto Tentang Kami','prive_image'=>'Foto UMROH PRIVÉ'];}
 public static function defaults():array {
  $d=[];foreach(self::groups() as $g)foreach($g['fields'] as $k=>$field)$d[$k]=$field[1];
  return $d+['logo_image'=>'','hero_image'=>'hero-azzura.webp','about_image'=>'hero-azzura.webp','prive_image'=>'hero-azzura.webp'];
 }
 public static function all():array {
  $d=self::defaults();
  try {return array_replace($d,array_intersect_key(DB::table('website_settings')->pluck('value','key')->all(),$d));}
  catch(\Throwable $e){report($e);return $d;}
 }
 public static function whatsapp():string {return self::all()['whatsapp'];}
 // Approved shared brand asset; retain legacy CMS setting for rollback.
 public static function logo():string {return require resource_path('data/default-logo.php');}
 public static function save(Request $r,string $group):void {
  $groups=self::groups();abort_unless(isset($groups[$group]),404);$rules=[];
  foreach($groups[$group]['fields'] as $key=>$field)$rules[$key]=['required','string','max:'.$field[2]];
  if($group==='general'){$rules['whatsapp'][]='regex:/^62[1-9][0-9]{7,12}$/';$rules['instagram'][]='regex:/^[A-Za-z0-9._]{1,30}$/';}
  $v=$r->validate($rules);
  DB::transaction(function()use($v){foreach($v as $k=>$value)DB::table('website_settings')->upsert([['key'=>$k,'value'=>trim($value),'created_at'=>now(),'updated_at'=>now()]],['key'],['value','updated_at']);});
 }
 public static function saveImage(Request $r,string $key):void {
  abort_unless(isset(self::images()[$key]),404);
  $r->validate(['image'=>'required|image|mimes:jpg,jpeg,png,webp|max:3072|dimensions:max_width=6000,max_height=6000']);
  DB::transaction(function()use($r,$key){$file=AzzuraCms::saveImage($r);DB::table('website_settings')->upsert([['key'=>$key,'value'=>$file,'created_at'=>now(),'updated_at'=>now()]],['key'],['value','updated_at']);});
 }
 public static function resetImage(string $key):void {abort_unless(isset(self::images()[$key]),404);DB::table('website_settings')->where('key',$key)->delete();}
 public static function publicImage(string $file):bool {return DB::table('website_settings')->whereIn('key',array_keys(self::images()))->where('value',$file)->exists();}
}
