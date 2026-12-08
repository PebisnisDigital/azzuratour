<?php
class AzzuraSeo {
 public static function enabled():bool {return filter_var(env('AZZURA_INDEX_PUBLIC',false),FILTER_VALIDATE_BOOLEAN);}
 public static function origin():string {return rtrim((string)config('app.url'),'/');}
 public static function image():string {return self::origin().'/images/'.AzzuraSite::all()['hero_image'];}
 public static function urls():array {
  $urls=['/','/program','/tentang-kami','/kontak','/artikel','/daftar-affiliate'];
  foreach(AzzuraCms::published('program') as $slug=>$p)if(($p['departure']??'')>=(new \DateTimeImmutable('today',new \DateTimeZone('Asia/Jakarta')))->format('Y-m-d'))$urls[]='/program/'.$slug;
  foreach(AzzuraCms::published('article') as $slug=>$p)$urls[]='/artikel/'.$slug;
  return $urls;
 }
}
