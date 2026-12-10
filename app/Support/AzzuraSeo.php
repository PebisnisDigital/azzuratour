<?php
class AzzuraSeo {
 public static function enabled():bool {return filter_var(env('AZZURA_INDEX_PUBLIC',false),FILTER_VALIDATE_BOOLEAN);}
 public static function origin():string {return rtrim((string)config('app.url'),'/');}
 public static function image():string {return self::origin().'/images/azzura-share-v1.jpg';}
 public static function articleTitle(array $p):string {
  $title=trim((string)($p['seo_title']??''))?:trim((string)($p['title']??''));
  $title=$title?:'Artikel & Blog Azzura';
  $brand=' | Azzura Tour & Travel';
  return str_ends_with(mb_strtolower($title),mb_strtolower($brand))?$title:$title.$brand;
 }
 public static function articleMetadata(array $p,string $slug):array {
  $description=trim((string)($p['description']??''));
  $generated=false;
  if($description===''){
   $text=trim((string)($p['body']??''));
   $text=trim(preg_replace('/\s+/u',' ',$text)??'');
   $description=$text!==''?\Illuminate\Support\Str::limit($text,155,'…'):'Baca informasi, inspirasi, dan panduan perjalanan ibadah bersama Azzura Tour & Travel.';
   $generated=true;
  }
  $slug=\Illuminate\Support\Str::slug($slug);
  $poster=trim((string)($p['poster']??''));
  $hasPoster=$poster!==''&&preg_match('~^[A-Za-z0-9_-]+\.(webp|jpg|jpeg|png)$~iD',$poster);
  $url=self::origin().'/artikel'.($slug!==''?'/'.$slug:'');
  return ['title'=>self::articleTitle($p),'description'=>$description,'description_generated'=>$generated,'canonical'=>$url,'image'=>$hasPoster?self::origin().'/images/'.$poster:self::image(),'image_alt'=>$hasPoster?(trim((string)($p['poster_alt']??''))?:trim((string)($p['title']??''))):'Azzura Tour & Travel — Perjalanan Ibadah Lebih Bermakna','custom_image'=>(bool)$hasPoster];
 }
 public static function articleSchema(array $p,object $row,array $m):array {
  $org=['@type'=>'Organization','name'=>'Azzura Tour & Travel','url'=>self::origin().'/'];
  $schema=['@context'=>'https://schema.org','@type'=>'BlogPosting','@id'=>$m['canonical'].'#article','mainEntityOfPage'=>['@type'=>'WebPage','@id'=>$m['canonical']],'url'=>$m['canonical'],'headline'=>$p['title'],'description'=>$m['description'],'inLanguage'=>'id','publisher'=>$org];
  if($m['custom_image'])$schema['image']=[$m['image']];
  if(!empty($p['first_published_at']))$schema['datePublished']=$p['first_published_at'];
  if(!empty($row->updated_at))$schema['dateModified']=\Illuminate\Support\Carbon::parse($row->updated_at)->toIso8601String();
  if(!empty($p['category']))$schema['articleSection']=$p['category'];
  return $schema;
 }
 public static function urls():array {
  $urls=['/','/program','/tentang-kami','/kontak','/artikel','/daftar-affiliate'];
  foreach(AzzuraCms::published('program') as $slug=>$p)if(($p['departure']??'')>=(new \DateTimeImmutable('today',new \DateTimeZone('Asia/Jakarta')))->format('Y-m-d'))$urls[]='/program/'.$slug;
  foreach(AzzuraCms::published('article') as $slug=>$p)$urls[]='/artikel/'.$slug;
  return $urls;
 }
}
