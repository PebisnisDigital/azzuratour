<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
class AzzuraCms {
    public const ARTICLE_IMAGE_RULES = 'file|mimetypes:image/jpeg,image/png,image/webp,image/avif|max:3072';
    public static function kinds(): array { return ['program'=>'Program Perjalanan','video'=>'Video YouTube','photo'=>'Foto Instagram','article'=>'Artikel']; }
    public static function published(string $kind): array {
        if (!env('DB_HOST')) {
            $files=['program'=>'programs.php','video'=>'videos.php','photo'=>'instagram.php'];
            return isset($files[$kind]) ? require resource_path('data/'.$files[$kind]) : [];
        }
        try {
            $items=[];
            foreach(DB::table('cms_items')->where('kind',$kind)->where('published',true)->orderBy('id')->get() as $row) {
                $p=json_decode($row->payload,true); if(!is_array($p)) continue;
                // Client-approved I'tikaf poster revision; use a fresh URL to bypass stale browser assets.
                // Preserve any later CMS media upload rather than pinning the program permanently.
                if ($kind==='program' && $row->slug==='itikaf-tanah-suci' && is_file(public_path('images/itikaf-tanah-suci-2027.webp'))) {
                    $oldPoster=$p['poster']??null;
                    $legacy=$oldPoster==='itikaf-tanah-suci.webp' || $oldPoster==='itikaf-tanah-suci-640.webp' || !$oldPoster;
                    if (!$legacy && is_string($oldPoster) && str_starts_with($oldPoster,'cms-')) {
                        $uploaded=DB::table('cms_media')->where('filename',$oldPoster)->value('created_at');
                        $legacy=$uploaded && (string)$uploaded < '2026-12-13 04:17:03';
                    }
                    if ($legacy) $p['poster']='itikaf-tanah-suci-2027.webp';
                }
                // Correct the obsolete brochure duration for this specific departure only.
                if ($kind==='program' && $row->slug==='itikaf-tanah-suci' && ($p['departure']??null)==='2027-02-21') {
                    if (in_array($p['duration']??null,['14 hari (brosur)','14 hari'],true)) $p['duration']='16 hari';
                    if (($p['note']??null)==='Brosur mencantumkan durasi 14 hari, tetapi rentang tanggalnya adalah 21 Februari–8 Maret 2027. Mohon konfirmasi durasi dan jadwal kepada Azzura.') $p['note']=null;
                }
                $p['published']=true; $items[$row->slug]=$p;
            }
            return $items;
        } catch(\Throwable $e) { report($e); return []; }
    }
    public static function imageExists(?string $file): bool {
        if(!$file || !preg_match('~^[A-Za-z0-9_-]+\.(webp|jpg|jpeg|png|avif)$~i',$file)) return false;
        if(is_file(public_path('images/'.$file))) return true;
        try { return DB::table('cms_media')->where('filename',$file)->exists(); } catch(\Throwable $e) { return false; }
    }
    public static function media(Request $request, string $file) {
        abort_unless(preg_match('~^[A-Za-z0-9_-]+\.(webp|jpg|jpeg|png|avif)$~i',$file),404);
        $media=DB::table('cms_media')->where('filename',$file)->first(); abort_unless($media,404);
        $public=AzzuraSite::publicImage($file);
        foreach(DB::table('cms_items')->where('published',true)->whereIn('kind',['program','photo','article'])->pluck('payload') as $json) {
            $p=json_decode($json,true);
            if(($p['poster']??null)===$file || ($p['file']??null)===$file || in_array($file,AzzuraArticleHtml::files($p['body_html']??''),true)){$public=true;break;}
        }
        abort_unless($public||AzzuraAdminRoles::allows(AzzuraAdminRoles::role($request),'admin/content/article'),404);
        return response(base64_decode($media->data),200,['Content-Type'=>$media->mime,'X-Content-Type-Options'=>'nosniff','Cache-Control'=>$public?'public,max-age=300':'private,no-store']);
    }
    public static function saveImage(Request $r,bool $allowAvif=false): ?string {
        if(!$r->hasFile('image')) return null;
        $f=$r->file('image'); $mime=$f->getMimeType();
        $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
        if($allowAvif && $mime==='image/avif'){
            $info=@getimagesize($f->getRealPath());
            if(($info['mime']??null)!=='image/avif') throw \Illuminate\Validation\ValidationException::withMessages(['image'=>'File AVIF tidak valid.']);
            $ext='avif';
        }
        abort_unless($ext,422);
        $name='cms-'.Str::random(32).'.'.$ext;
        DB::table('cms_media')->insert(['filename'=>$name,'mime'=>$mime,'data'=>base64_encode(file_get_contents($f->getRealPath())),'created_at'=>now()]);
        return $name;
    }
    public static function articleSlug(Request $r,string $title):string {
        $custom=trim((string)$r->input('slug',''));
        $slug=substr(Str::slug($custom?:$title),0,150)?:'artikel';
        if(DB::table('cms_items')->where('kind','article')->where('slug',$slug)->exists()){
            if($custom!=='')throw \Illuminate\Validation\ValidationException::withMessages(['slug'=>'URL artikel sudah digunakan. Pilih slug lain.']);
            $slug=substr($slug,0,142).'-'.Str::lower(Str::random(6));
        }
        return $slug;
    }
    public static function data(Request $r,string $kind,array $old): array {
        if($kind==='program'){
            $v=$r->validate(['name'=>'required|string|max:150','dates'=>'required|string|max:120','departure'=>'required|date_format:Y-m-d','duration'=>'required|string|max:60','origin'=>'nullable|string|max:100','airline'=>'required|string|max:100','hotel_class'=>'nullable|string|max:100','quad'=>'required|integer|min:0|max:2000000000','triple'=>'nullable|integer|min:0|max:2000000000','double'=>'nullable|integer|min:0|max:2000000000','makkah'=>'nullable|string|max:300','madinah'=>'nullable|string|max:300','facilities'=>'nullable|string|max:5000','note'=>'nullable|string|max:2000','itinerary'=>'nullable|string|max:10000','terms'=>'nullable|string|max:10000','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:3072']);
            $p=array_intersect_key($v,array_flip(['name','dates','departure','duration','origin','airline','hotel_class','note','itinerary','terms']));
            $p['prices']=['Quad'=>(int)$v['quad']]; foreach(['triple'=>'Triple','double'=>'Double'] as $key=>$label) if(isset($v[$key]))$p['prices'][$label]=(int)$v[$key];
            $p['hotels']=array_filter(['Makkah'=>$v['makkah']??null,'Madinah'=>$v['madinah']??null]);
            $p['facilities']=array_values(array_filter(array_map('trim',preg_split('/\R/',$v['facilities']??''))));
            $p['poster']=self::saveImage($r)??($old['poster']??null);
            if(!$p['poster']) throw \Illuminate\Validation\ValidationException::withMessages(['image'=>'Unggah poster program.']);
            return $p;
        }
        if($kind==='video'){
            $v=$r->validate(['title'=>'required|string|max:180','youtube_id'=>'required|string|regex:/^[A-Za-z0-9_-]{11}$/','description'=>'nullable|string|max:2000']); return $v;
        }
        if($kind==='photo'){
            $v=$r->validate(['alt'=>'required|string|max:200','post_url'=>['nullable','string','regex:~^https://www\.instagram\.com/(p|reel)/[A-Za-z0-9_-]+/?$~'],'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:3072']);
            $file=self::saveImage($r)??($old['file']??null); if(!$file)throw \Illuminate\Validation\ValidationException::withMessages(['image'=>'Unggah foto Instagram yang diizinkan.']);
            return ['alt'=>$v['alt'],'post_url'=>$v['post_url']??null,'file'=>$file];
        }
        $v=$r->validate(['title'=>'required|string|max:180','description'=>'nullable|string|max:300','body'=>'required_without:body_html|nullable|string|max:30000','body_html'=>'nullable|string|max:120000','category'=>'nullable|string|max:100','seo_title'=>'nullable|string|max:180','focus_keyword'=>'nullable|string|max:120','poster_alt'=>'nullable|string|max:200','slug'=>'nullable|string|max:150','image'=>'nullable|'.self::ARTICLE_IMAGE_RULES]);
        if(!empty($v['body_html'])){
            $v['body_html']=AzzuraArticleHtml::clean($v['body_html']);
            $v['body']=AzzuraArticleHtml::plain($v['body_html']);
            if($v['body']===''||mb_strlen($v['body'])>30000)throw \Illuminate\Validation\ValidationException::withMessages(['body'=>'Isi artikel wajib diisi dan maksimal 30.000 karakter teks.']);
        }else unset($v['body_html']);
        unset($v['image'],$v['slug']);$v['poster']=self::saveImage($r,true)??($old['poster']??null);return $v;
    }
}
class AzzuraAdminGate {
    public function handle(Request $r, \Closure $next) {
        if(!AzzuraPortalAccounts::validSession($r)) return redirect('/admin/login');
        $role=AzzuraAdminRoles::role($r);
        abort_unless(AzzuraAdminRoles::allows($role,$r->path(),$r->method()),403);
        if($r->is('admin')&&$r->isMethod('GET')&&AzzuraAdminRoles::landing($role)!=='/admin')return redirect(AzzuraAdminRoles::landing($role));
        return $next($r)->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow');
    }
}
