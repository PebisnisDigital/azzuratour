<?php
use Illuminate\Support\Str;
class AzzuraContentSeo {
 const VERSION=1;
 private static function norm(string $s):string {
  return trim(preg_replace('/[^\p{L}\p{N}]+/u',' ',mb_strtolower($s))??'');
 }
 private static function words(string $s):int {
  $s=self::norm($s);return $s===''?0:count(explode(' ',$s));
 }
 private static function has(string $s,string $k):bool {
  return $k!==''&&str_contains(' '.self::norm($s).' ',' '.$k.' ');
 }
 public static function analyze(array $p,string $slug,bool $hasPoster=false):array {
  $title=trim((string)($p['title']??''));$seoTitle=trim((string)($p['seo_title']??''))?:$title;
  $description=trim((string)($p['description']??''));$keyword=self::norm((string)($p['focus_keyword']??''));
  $html=(string)($p['body_html']??'');$text=trim((string)($p['body']??''));$paragraphs=[];$headings=[];$links=[];$images=[];
  if($html!==''){
   $doc=new DOMDocument('1.0','UTF-8');$doc->loadHTML('<?xml encoding="UTF-8"><html><body>'.$html.'</body></html>',LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING);
   $xpath=new DOMXPath($doc);
   foreach($xpath->query('//script|//style|//iframe|//object|//embed|//svg|//math|//template|//form|//noscript') as $node)$node->parentNode?->removeChild($node);
   $body=$doc->getElementsByTagName('body')->item(0);
   $text=$body?AzzuraArticleHtml::plain($doc->saveHTML($body)):'';
   foreach($xpath->query('//body//p|//body//blockquote[not(p)]|//body//li[not(p)]') as $node){$v=trim($node->textContent);if($v!=='')$paragraphs[]=$v;}
   foreach($xpath->query('//body//h2|//body//h3|//body//h4') as $node){$v=trim($node->textContent);if($v!=='')$headings[]=['level'=>(int)substr($node->tagName,1),'text'=>$v];}
   foreach($xpath->query('//body//a[@href]') as $node){
    $href=trim($node->getAttribute('href'));if(preg_match('/[\x00-\x20\x7f\\\\]/',$href))continue;
    if(!preg_match('~^/(?!/)~',$href)&&!preg_match('~^https?://[^/]+~i',$href))continue;
    $host=parse_url($href,PHP_URL_HOST);$site=parse_url(config('app.url'),PHP_URL_HOST);
    $internal=($host===null||strtolower((string)$host)===strtolower((string)$site));
    $links[]=['internal'=>$internal,'label'=>trim($node->textContent)];
   }
   foreach($xpath->query('//body//img[@src]') as $node){if(preg_match('~^/images/[A-Za-z0-9_-]+\.(?:webp|jpg|jpeg|png)$~D',$node->getAttribute('src')))$images[]=trim($node->getAttribute('alt'));}
  }else $paragraphs=array_values(array_filter(array_map('trim',preg_split('/\R+/',$text))));
  $words=self::words($text);$intro=$paragraphs[0]??$text;$long=count(array_filter($paragraphs,fn($v)=>self::words($v)>120));$internal=count(array_filter($links,fn($l)=>$l['internal']));$external=count($links)-$internal;
  $labeled=count(array_filter($links,fn($l)=>self::words($l['label'])>0&&!in_array(self::norm($l['label']),['klik di sini','di sini','klik','here','click here','link'],true)&&!preg_match('~^https?://~i',$l['label'])));
  $hasH2=count(array_filter($headings,fn($h)=>$h['level']===2))>0;$ordered=true;$previous=1;foreach($headings as $h){if($h['level']>$previous+1)$ordered=false;$previous=$h['level'];}
  $poster=$hasPoster||!empty($p['poster']);if($poster)$images[]=trim((string)($p['poster_alt']??''));
  $missingAlt=count(array_filter($images,fn($a)=>$a===''));$items=[];
  $add=function($group,$label,$max,$earned,$tip)use(&$items){$items[]=['group'=>$group,'label'=>$label,'max'=>$max,'earned'=>$earned,'tip'=>$tip];};
  $add('Kata kunci','Focus keyword',4,$keyword!==''?4:0,'Isi satu frasa utama sesuai kebutuhan pembaca.');
  $add('Kata kunci','Keyword pada judul',6,self::has($title,$keyword)?6:0,'Masukkan kata kunci utama jika sesuai secara alami.');
  $add('Kata kunci','Keyword pada pembuka',5,self::has($intro,$keyword)?5:0,'Jelaskan topik sejak paragraf pembuka.');
  $add('Kata kunci','Keyword dalam isi',5,self::has($text,$keyword)?5:0,'Bahas topik secara alami; tidak perlu mengulang keyword.');
  $add('SEO title','Judul pencarian tersedia',5,$seoTitle!==''?5:0,'Isi judul artikel atau SEO title yang jelas.');
  $len=mb_strlen($seoTitle.' | Azzura Tour & Travel');
  $add('SEO title','Judul pencarian ringkas',5,$seoTitle===''?0:($len>=25&&$len<=70?5:3),'Usahakan judul ringkas dan jelas. Panjang ini hanya pedoman editorial.');
  $add('Meta description','Deskripsi tersedia',5,$description!==''?5:0,'Isi ringkasan unik yang menjelaskan manfaat artikel.');
  $dlen=mb_strlen($description);
  $add('Meta description','Deskripsi ringkas',5,$dlen===0?0:($dlen>=70&&$dlen<=165?5:3),'Gunakan ringkasan yang informatif; 70–165 karakter hanya panduan.');
  $add('URL artikel','Slug deskriptif',5,$slug!==''&&preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug)&&strlen($slug)<=100?5:($slug!==''?3:0),'Buat alamat pendek yang menjelaskan topik; jangan ubah URL lama hanya demi skor.');
  $add('URL artikel','Keyword pada slug',5,self::has($slug,$keyword)?5:0,'Jika artikel baru, gunakan frasa yang relevan pada slug. URL lama tetap aman.');
  $add('Struktur','Subjudul H2',8,$hasH2?8:($words>0&&$words<=120?4:0),'Gunakan H2 untuk membagi artikel panjang; artikel singkat bisa tanpa subjudul.');
  $add('Struktur','Urutan heading',7,$words>0&&$ordered?7:0,'Gunakan H2 sebelum H3/H4 untuk navigasi pembaca.');
  $add('Keterbacaan','Isi artikel tersedia',5,$words>0?5:0,'Tulis jawaban yang membantu pembaca; tidak ada jumlah kata minimum Google.');
  $add('Keterbacaan','Paragraf terstruktur',5,$words===0?0:($words<=120||count($paragraphs)>=2?5:2),'Pecah tulisan panjang menjadi beberapa paragraf.');
  $add('Keterbacaan','Paragraf mudah dipindai',5,$words===0?0:($long===0?5:($long<count($paragraphs)?3:0)),'Pertimbangkan memecah paragraf di atas 120 kata. Ini heuristik keterbacaan.');
  $add('Tautan','Tautan internal relevan',5,$internal>0?5:0,'Jika relevan, tautkan artikel atau program Azzura lainnya.');
  $add('Tautan','Teks tautan deskriptif',5,count($links)>0?(int)round(5*$labeled/count($links)):0,'Gunakan teks tautan yang menjelaskan tujuan; tautan eksternal opsional.');
  $add('Gambar','Media pendukung',4,count($images)>0?4:0,'Tambahkan foto pendukung jika memang bermanfaat bagi pembaca.');
  $add('Gambar','Alt text gambar',6,count($images)>0?(int)round(6*(count($images)-$missingAlt)/count($images)):0,'Isi deskripsi foto informatif, bukan sekadar tumpukan keyword.');
  $score=array_sum(array_column($items,'earned'));$started=$title!==''||$words>0||$keyword!=='';
  return ['version'=>self::VERSION,'score'=>$started?$score:null,'label'=>!$started?'Mulai menulis':($score>=80?'Teroptimasi secara internal':($score>=50?'Cukup baik':'Perlu diperbaiki')),'checks'=>$items,'stats'=>['words'=>$words,'headings'=>count($headings),'internal_links'=>$internal,'external_links'=>$external,'images'=>count($images),'missing_alt'=>$missingAlt]];
 }
}
