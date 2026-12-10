<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
class AzzuraGoogleSeo {
 const SCOPE='https://www.googleapis.com/auth/webmasters.readonly';
 const TOKEN='https://oauth2.googleapis.com/token';
 const SITES='https://www.googleapis.com/webmasters/v3/sites';
 const PSI='https://www.googleapis.com/pagespeedonline/v5/runPagespeed';
 const PATH='/admin/seo-integrations';
 private static function row(){return DB::table('google_seo_settings')->where('id',1)->first();}
 private static function secret($v):?string{if(!$v)return null;try{return Crypt::decryptString($v);}catch(\Throwable){return null;}}
 private static function write(array $v,?int $revision=null):bool{
  $q=DB::table('google_seo_settings')->where('id',1);if($revision!==null)$q->where('revision',$revision);
  return $q->update($v+['revision'=>DB::raw('revision + 1'),'updated_at'=>now()])===1;
 }
 public static function callbackUrl():string{return AzzuraSeo::origin().self::PATH.'/callback';}
 public static function state():array{
  $s=self::row();return ['psi_saved'=>self::secret($s->psi_key)!==null,'psi_checked'=>$s->psi_checked_at,'client_id'=>$s->client_id,'secret_saved'=>self::secret($s->client_secret)!==null,'property'=>$s->property,'connected'=>self::secret($s->refresh_token)!==null,'gsc_checked'=>$s->gsc_checked_at,'callback'=>self::callbackUrl()];
 }
 private static function msg(string $text,bool $ok=true){return redirect(self::PATH)->with($ok?'success':'google_error',$text);}
 private static function guard(Request $r):void{abort_unless(AzzuraAdminRoles::role($r)==='superadmin',403);}
 private static function http(){return Http::acceptJson()->connectTimeout(8)->timeout(45)->withOptions(['allow_redirects'=>false]);}
 public static function savePsi(Request $r){
  self::guard($r);$key=$r->input('api_key');if(!is_string($key)||!preg_match('/^[A-Za-z0-9_-]{20,200}$/D',trim($key)))return self::msg('API key tidak valid. Salin key dari Google Cloud.',false);
  self::write(['psi_key'=>Crypt::encryptString(trim($key)),'psi_checked_at'=>null]);return self::msg('API key PageSpeed tersimpan. Jalankan tes koneksi.');
 }
 public static function removePsi(Request $r){self::guard($r);self::write(['psi_key'=>null,'psi_checked_at'=>null]);return self::msg('API key PageSpeed dihapus.');}
 public static function testPsi(Request $r){
  self::guard($r);$s=self::row();$key=self::secret($s->psi_key);if(!$key)return self::msg('Simpan API key terlebih dahulu.',false);
  try{$res=self::http()->get(self::PSI,['url'=>AzzuraSeo::origin().'/','strategy'=>'mobile','category'=>'seo','key'=>$key]);$value=$res->json('lighthouseResult.categories.seo.score');
   if(!$res->successful()||!is_numeric($value)||$value<0||$value>1)return self::msg('Tes PageSpeed gagal. Periksa API aktif, pembatasan key, kuota, dan akses publik website.',false);
   if(!self::write(['psi_checked_at'=>now()],(int)$s->revision))return self::msg('Pengaturan berubah. Ulangi tes.',false);
   return self::msg('Koneksi PageSpeed berhasil. Google mengembalikan hasil audit SEO.');
  }catch(\Throwable){return self::msg('PageSpeed tidak merespons. Ulangi tes atau periksa konfigurasi Google.',false);}
 }
 public static function auditArticle(string $url,string $strategy):array {
  $key=self::secret(self::row()->psi_key);if(!$key)throw new \RuntimeException('PageSpeed not configured');
  // URL is assembled from the saved article and configured application origin, never a request parameter.
  $res=self::http()->timeout(75)->get(self::PSI,['url'=>$url,'strategy'=>$strategy,'category'=>'seo','locale'=>'id','key'=>$key]);
  $l=$res->json('lighthouseResult');if(!$res->successful()||!is_array($l))throw new \RuntimeException('PageSpeed unavailable');
  return $l;
 }
 public static function validProperty(string $p):bool{
  if(preg_match('/^sc-domain:[a-z0-9](?:[a-z0-9.-]*[a-z0-9])?\.[a-z]{2,63}$/iD',$p))return true;
  if(!preg_match('~^https?://[A-Za-z0-9.-]+(?::[0-9]{1,5})?/(?:[A-Za-z0-9._%/-]*)$~D',str_replace('~','%7E',$p)))return false;
  return filter_var($p,FILTER_VALIDATE_URL)!==false;
 }
 public static function saveGsc(Request $r){
  self::guard($r);$s=self::row();$id=$r->input('client_id');$secret=$r->input('client_secret');$property=$r->input('property');
  if(!is_string($id)||strlen($id)>255||!preg_match('/^[A-Za-z0-9_-]+\.apps\.googleusercontent\.com$/D',trim($id))||!is_string($property)||strlen($property)>255||!self::validProperty(trim($property)))return self::msg('Client ID atau properti Search Console tidak valid.',false);
  $id=trim($id);$property=trim($property);$oldSecret=self::secret($s->client_secret);
  if($secret!==null&&(!is_string($secret)||!preg_match('/^[A-Za-z0-9_-]{8,255}$/D',trim($secret))))return self::msg('Client Secret tidak valid.',false);
  $newSecret=is_string($secret)&&trim($secret)!==''?trim($secret):$oldSecret;
  if(!$newSecret||($id!==$s->client_id&&($secret===null||$secret==='')))return self::msg('Isi Client Secret untuk Client ID ini.',false);
  if($id===$s->client_id&&$property===$s->property&&$newSecret===$oldSecret)return self::msg('Pengaturan tidak berubah.');
  if(!self::write(['client_id'=>$id,'client_secret'=>Crypt::encryptString($newSecret),'property'=>$property,'refresh_token'=>null,'gsc_checked_at'=>null],(int)$s->revision))return self::msg('Pengaturan berubah. Ulangi penyimpanan.',false);
  $r->session()->forget('google_seo_oauth');return self::msg('Kredensial tersimpan. Hubungkan akun Google untuk mengotorisasi akses baca saja.');
 }
 private static function b64(string $s):string{return rtrim(strtr(base64_encode($s),'+/','-_'),'=');}
 public static function connect(Request $r){
  self::guard($r);$s=self::row();if(!$s->client_id||!self::secret($s->client_secret)||!$s->property)return self::msg('Isi konfigurasi OAuth terlebih dahulu.',false);
  $state=bin2hex(random_bytes(32));$verifier=self::b64(random_bytes(48));$r->session()->put('google_seo_oauth',['state'=>$state,'verifier'=>$verifier,'revision'=>(int)$s->revision,'expires'=>time()+600,'actor'=>(string)$r->session()->get('azzura_admin_id','legacy')]);
  return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query(['client_id'=>$s->client_id,'redirect_uri'=>self::callbackUrl(),'response_type'=>'code','scope'=>self::SCOPE,'access_type'=>'offline','prompt'=>'consent','state'=>$state,'code_challenge'=>self::b64(hash('sha256',$verifier,true)),'code_challenge_method'=>'S256'],'','&',PHP_QUERY_RFC3986));
 }
 private static function permitted(string $access,string $property):bool{
  $res=self::http()->withToken($access)->get(self::SITES);
  if(!$res->successful())return false;
  foreach((array)$res->json('siteEntry',[]) as $site)if(($site['siteUrl']??'')===$property&&in_array($site['permissionLevel']??'',['siteOwner','siteFullUser','siteRestrictedUser'],true))return true;
  return false;
 }
 public static function callback(Request $r){
  self::guard($r);$pending=$r->session()->pull('google_seo_oauth');$state=$r->query('state');$code=$r->query('code');$s=self::row();
  if(!is_array($pending)||!is_string($state)||!hash_equals($pending['state'],$state)||$pending['expires']<time()||$pending['revision']!==(int)$s->revision||$pending['actor']!==(string)$r->session()->get('azzura_admin_id','legacy')||!is_string($code)||strlen($code)>4096||$r->has('error'))return self::msg('Otorisasi dibatalkan atau tidak valid. Hubungkan kembali akun Google.',false);
  try{$res=self::http()->asForm()->post(self::TOKEN,['code'=>$code,'client_id'=>$s->client_id,'client_secret'=>self::secret($s->client_secret),'redirect_uri'=>self::callbackUrl(),'grant_type'=>'authorization_code','code_verifier'=>$pending['verifier']]);
   $access=$res->json('access_token');$refresh=$res->json('refresh_token');
   if(!$res->successful()||!is_string($access)||!is_string($refresh)||$refresh===''||!self::permitted($access,$s->property))return self::msg('Google belum memberikan akses baca ke properti yang dipilih. Periksa izin dan nama properti.',false);
   if(!self::write(['refresh_token'=>Crypt::encryptString($refresh),'gsc_checked_at'=>now()],(int)$s->revision))return self::msg('Pengaturan berubah. Hubungkan ulang.',false);
   return self::msg('Search Console terhubung. Akses baca properti telah diverifikasi.');
  }catch(\Throwable){return self::msg('Koneksi Search Console gagal. Periksa pengaturan OAuth dan akses Google.',false);}
 }
 public static function testGsc(Request $r){
  self::guard($r);$s=self::row();$refresh=self::secret($s->refresh_token);if(!$refresh)return self::msg('Hubungkan akun Google terlebih dahulu.',false);
  try{$res=self::http()->asForm()->post(self::TOKEN,['refresh_token'=>$refresh,'client_id'=>$s->client_id,'client_secret'=>self::secret($s->client_secret),'grant_type'=>'refresh_token']);$access=$res->json('access_token');
   if(!$res->successful()||!is_string($access)||!self::permitted($access,$s->property)){self::write(['gsc_checked_at'=>null],(int)$s->revision);return self::msg('Akses Search Console belum valid. Periksa izin atau hubungkan kembali.',false);}
   if(!self::write(['gsc_checked_at'=>now()],(int)$s->revision))return self::msg('Pengaturan berubah. Ulangi tes.',false);return self::msg('Tes Search Console berhasil.');
  }catch(\Throwable){return self::msg('Google tidak merespons. Coba kembali.',false);}
 }
 public static function searchScope():?array {
  $s=self::row();if(!self::secret($s->refresh_token)||!self::secret($s->client_secret)||!$s->client_id||!$s->property)return null;
  $origin=AzzuraSeo::origin();$host=strtolower((string)parse_url($origin,PHP_URL_HOST));$property=$s->property;
  $matches=str_starts_with($property,'sc-domain:')?($host===strtolower(substr($property,10))||str_ends_with($host,'.'.strtolower(substr($property,10)))):str_starts_with($origin.'/artikel/',$property);
  return ['property'=>$property,'matches'=>$matches,'key'=>hash('sha256',$property.'|'.$origin.'|'.$s->refresh_token)];
 }
 public static function searchRead(string $kind,array $params):array {
  $s=self::row();$scope=self::searchScope();
  if(!$scope||!$scope['matches'])throw new \RuntimeException('Search Console not connected to current website');
  $res=self::http()->asForm()->post(self::TOKEN,['refresh_token'=>self::secret($s->refresh_token),'client_id'=>$s->client_id,'client_secret'=>self::secret($s->client_secret),'grant_type'=>'refresh_token']);
  $access=$res->json('access_token');if(!$res->successful()||!is_string($access)||$access==='')throw new \RuntimeException('Google authorization unavailable');
  if($kind==='performance')$url=self::SITES.'/'.rawurlencode($s->property).'/searchAnalytics/query';
  elseif($kind==='inspection'){$url='https://searchconsole.googleapis.com/v1/urlInspection/index:inspect';$params['siteUrl']=$s->property;}
  else throw new \RuntimeException('Invalid search read');
  $res=self::http()->withToken($access)->post($url,$params);$data=$res->json();
  if(!$res->successful()||!is_array($data)||self::searchScope()['key']!==$scope['key'])throw new \RuntimeException('Google data unavailable');
  return $data;
 }
 public static function disconnect(Request $r){self::guard($r);self::write(['refresh_token'=>null,'gsc_checked_at'=>null]);$r->session()->forget('google_seo_oauth');return self::msg('Koneksi lokal diputus. Cabut izin aplikasi dari akun Google jika ingin mencabut akses di sisi Google juga.');}
 public static function removeGsc(Request $r){self::guard($r);self::write(['client_id'=>null,'client_secret'=>null,'property'=>null,'refresh_token'=>null,'gsc_checked_at'=>null]);$r->session()->forget('google_seo_oauth');return self::msg('Konfigurasi OAuth dan token lokal dihapus.');}
}
