<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class AzzuraDutaContent {
 const KIND='duta_content';
 const CHANNELS=['wa_status'=>'Status WhatsApp','wa_group'=>'Grup WhatsApp','threads'=>'Threads','instagram'=>'Caption Instagram','followup'=>'Follow-up','closing'=>'Closing'];
 public static function query(){return DB::table('cms_items')->where('kind',self::KIND);}
 public static function payload($row):array{return json_decode($row->payload,true)??[];}
 public static function save(Request $r,?int $id=null):int{
  $v=$r->validate(['title'=>'required|string|max:150','channel'=>'required|in:'.implode(',',array_keys(self::CHANNELS)),'body'=>'required|string|max:4000','program_id'=>'nullable|integer|min:1','published'=>'required|in:0,1']);
  if(!empty($v['program_id'])&&!AzzuraAffiliatePrograms::active()->contains('id',(int)$v['program_id']))AzzuraFinance::fail('program_id','Pilih paket affiliate yang aktif.');
  $payload=json_encode(['title'=>trim($v['title']),'channel'=>$v['channel'],'body'=>trim($v['body']),'program_id'=>empty($v['program_id'])?null:(int)$v['program_id']],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
  return DB::transaction(function()use($id,$v,$payload){
   $fields=['payload'=>$payload,'published'=>(bool)$v['published'],'updated_at'=>now()];
   if($id!==null){$row=self::query()->where('id',$id)->lockForUpdate()->first();abort_unless($row,404);self::query()->where('id',$id)->update($fields);return $id;}
   return DB::table('cms_items')->insertGetId($fields+['kind'=>self::KIND,'slug'=>(string)Str::uuid(),'created_at'=>now()]);
  },3);
 }
 public static function render(string $body,string $link,string $program):string{
  $has=str_contains($body,'[LINK]');
  $body=str_replace(['[PROGRAM]','[LINK]'],[$program,$link],$body);
  return trim($body).($has?'':"\n\n".$link);
 }
 public static function starter():array{return [
  ['title'=>'Niat yang mulai direncanakan','channel'=>'wa_status','body'=>"Mungkin sudah lama ingin ke Tanah Suci, tapi belum tahu harus mulai dari mana. Yuk, kenali pilihan perjalanan [PROGRAM].\n[LINK]"],
  ['title'=>'Kenali pilihan perjalanan','channel'=>'wa_group','body'=>"Assalamu’alaikum. Bagi yang sedang merencanakan umroh, silakan lihat informasi [PROGRAM] dan konsultasikan pilihan yang sesuai kebutuhan.\n[LINK]"],
  ['title'=>'Pertanyaan sebelum memilih paket','channel'=>'threads','body'=>"Sebelum memilih paket umroh, cek jadwal, fasilitas, hotel, dan biaya yang termasuk. Jangan malu bertanya. Informasi [PROGRAM] bisa dilihat di sini:\n[LINK]"],
  ['title'=>'Rencanakan perjalanan ibadah','channel'=>'instagram','body'=>"Perjalanan ibadah dimulai dengan niat dan persiapan. Kenali pilihan [PROGRAM], tanyakan detail perjalanan, dan sesuaikan dengan kebutuhan keluarga.\n[LINK]"],
  ['title'=>'Follow-up konsultasi','channel'=>'followup','body'=>"Assalamu’alaikum, izin menanyakan kembali. Apakah masih ada informasi [PROGRAM] yang ingin ditanyakan? Saya siap membantu mengecek detailnya.\n[LINK]"],
  ['title'=>'Ajakan konfirmasi pilihan','channel'=>'closing','body'=>"Assalamu’alaikum. Jika sudah cocok dengan pilihan [PROGRAM], kita bisa konfirmasi jadwal, ketersediaan dan prosedur pendaftaran dengan admin Azzura Tour.\n[LINK]"]
 ];}
 public static function available($account,?int $programId,string $channel):array{
  $programs=AzzuraAffiliatePrograms::active();$program=$programId?$programs->firstWhere('id',$programId):null;
  if($programId)abort_unless($program,404);
  $link=AzzuraAffiliateCodes::link($account->code,$program->slug??null);
  $name=$program->name??'umroh Azzura Tour';
  $q=self::query()->where('published',true)->where(function($q)use($programId){$q->whereNull('payload->program_id')->orWhere('payload->program_id','null');if($programId)$q->orWhere('payload->program_id',$programId);});
  if(isset(self::CHANNELS[$channel]))$q->where('payload->channel',$channel);
  $rows=$q->orderByDesc('id')->paginate(20)->withQueryString();
  $starter=array_values(array_filter(self::starter(),fn($x)=>$channel==='all'||$x['channel']===$channel));
  return ['programs'=>$programs,'program'=>$program,'channel'=>$channel,'link'=>$link,'programName'=>$name,'rows'=>$rows,'starter'=>$starter];
 }
}
