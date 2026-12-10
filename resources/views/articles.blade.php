@extends('public.layout')
@php
    $seoTitle='Artikel & Blog Azzura | Azzura Tour & Travel';
    $seoDescription='Baca informasi, inspirasi, dan panduan perjalanan ibadah bersama Azzura Tour & Travel.';
    $seoType=$article?'article':'website';
    if($article){
        $articleMeta=AzzuraSeo::articleMetadata($article,$row->slug??'');
        $seoTitle=$articleMeta['title'];
        $seoDescription=$articleMeta['description'];
        $seoCanonical=$articleMeta['canonical'];
        if($articleMeta['custom_image']){$seoImage=$articleMeta['image'];$seoImageAlt=$articleMeta['image_alt'];}
        if(empty($preview)&&!empty($row)&&$row->published){
            $seoSchema=AzzuraSeo::articleSchema($article,$row,$articleMeta);
            $seoArticleModified=$seoSchema['dateModified']??null;
            $seoArticlePublished=$seoSchema['datePublished']??null;
        }
    }
    if(!$article){
        $seoNoindex=($q!==''||$category!=='')||$articles->currentPage()>$articles->lastPage();
        if(!$seoNoindex&&$articles->currentPage()>1){
            $seoCanonical=AzzuraSeo::origin().'/artikel?page='.$articles->currentPage();
            $seoTitle='Artikel & Blog Azzura — Halaman '.$articles->currentPage().' | Azzura Tour & Travel';
        }
    }
@endphp
@section('content')
<style>
.blog-crumb{display:flex;align-items:center;gap:9px;font-size:12px;color:#6F4E37;margin-bottom:24px}.blog-crumb a{text-decoration:underline;text-underline-offset:3px}.blog-hero{text-align:center;background:linear-gradient(125deg,#6F4E37,#2E2A24);color:#FAF4E6;padding:52px 20px;border-radius:14px;margin-bottom:30px}.blog-kicker{font-size:11px;font-weight:750;letter-spacing:.18em;color:#D4AF37;text-transform:uppercase}.blog-hero h1{color:#FAF4E6;font-size:clamp(2.2rem,5vw,3.7rem);margin:10px 0 12px}.blog-hero p{max-width:570px;margin:0 auto;color:#E6D5B8}.blog-filters{display:flex;gap:12px;flex-wrap:wrap;align-items:end;margin-bottom:22px}.blog-filters .field{flex:1;min-width:190px;display:grid;gap:5px}.blog-filters label{font-size:12px;font-weight:650;color:#6F4E37}.blog-filters input,.blog-filters select{font:inherit;background:#fffdf8;border:1px solid #E6D5B8;border-radius:7px;padding:10px 12px;width:100%;min-height:44px;color:#2E2A24}.blog-filters button{cursor:pointer;border:0;min-height:44px}.blog-card{display:flex;flex-direction:column;transition:transform .18s ease,box-shadow .18s ease}.blog-card:hover{transform:translateY(-3px);box-shadow:0 10px 25px #6f4e3715}.blog-image{display:block;aspect-ratio:16/10;overflow:hidden;background:#E6D5B8}.blog-image img{display:block;width:100%;height:100%;object-fit:cover}.blog-no-image{height:100%;display:grid;place-items:center;background:linear-gradient(140deg,#E6D5B8,#FAF4E6);color:#6F4E37;font:500 22px Georgia,serif}.blog-copy{padding:20px;display:flex;flex-direction:column;flex:1}.blog-meta{display:flex;align-items:center;gap:10px;flex-wrap:wrap;font-size:11px;color:#6F4E37;margin-bottom:12px}.blog-tag{background:#FAF4E6;border:1px solid #E6D5B8;border-radius:20px;padding:4px 10px;font-weight:650}.blog-copy h2{font-size:24px;line-height:1.28;overflow-wrap:anywhere;margin:0 0 12px}.blog-copy h2 a:hover,.read-more:hover{text-decoration:underline}.blog-excerpt{font-size:14px;color:#6F4E37;overflow-wrap:anywhere;margin:0 0 20px}.read-more{margin-top:auto;font-size:13px;font-weight:750;color:#6F4E37}.blog-empty{padding:40px 20px;text-align:center;background:#fffdf8;border:1px solid #E6D5B8;border-radius:12px}.blog-pagination{display:flex;justify-content:center;align-items:center;gap:15px;flex-wrap:wrap;margin-top:30px}.article-shell{max-width:850px;margin:auto}.article-title{font-size:clamp(2rem,4.8vw,3.5rem);overflow-wrap:anywhere;margin:12px 0 20px}.article-image{width:100%;height:auto;max-height:520px;object-fit:contain;border-radius:13px;background:#E6D5B8;display:block}.article-body{white-space:pre-wrap;overflow-wrap:anywhere;font-size:16px;line-height:1.9;margin-top:26px}.article-summary{font-size:18px;color:#6F4E37}.blog-preview{background:#E6D5B8;border-radius:8px;padding:12px;font-size:13px}.related-title{margin-top:44px}.links a[aria-current=page]{color:#B8860B;text-decoration:underline;text-underline-offset:5px}@media(max-width:600px){.blog-hero{padding:34px 15px}.blog-filters .field{flex-basis:100%}.blog-copy{padding:18px}.article-body{font-size:15px}}@media(prefers-reduced-motion:reduce){.blog-card{transition:none}.blog-card:hover{transform:none}}
.article-body.article-rich{white-space:normal}.article-rich p{margin:0 0 1.2em}.article-rich h2,.article-rich h3,.article-rich h4{margin:1.5em 0 .6em;line-height:1.3;color:#6F4E37}.article-rich h2{font-size:clamp(1.5rem,3vw,2rem)}.article-rich h3{font-size:1.35rem}.article-rich img{display:block;max-width:100%;height:auto;margin:22px auto;border-radius:8px}.article-rich a{color:#805a2b;text-decoration:underline;text-underline-offset:3px}.article-rich blockquote{border-left:3px solid #D4AF37;padding:8px 18px;margin:18px 0;background:#FAF4E6}.article-rich table{width:100%;table-layout:fixed;border-collapse:collapse;margin:20px 0}.article-rich td,.article-rich th{padding:8px;border:1px solid #E6D5B8;overflow-wrap:anywhere;vertical-align:top}.article-rich th{background:#FAF4E6}.article-rich pre{overflow:auto;white-space:pre-wrap}
</style>
<nav class="blog-crumb" aria-label="Breadcrumb"><a href="/">Beranda</a><span>›</span>@if($article)<a href="/artikel">Artikel</a><span>›</span><span>{{ $article['title'] }}</span>@else<span>Artikel</span>@endif</nav>
@if($article)
<div class="article-shell">
@if(!empty($preview))<p class="blog-preview">Preview admin · artikel tersimpan. <a href="/admin/content/article">Kembali ke admin</a></p>@endif
<article><div class="blog-meta">@if(!empty($article['category']))<span class="blog-tag">{{ $article['category'] }}</span>@endif @if(!empty($row))
@if(!empty($article['first_published_at']))<time datetime="{{ $article['first_published_at'] }}">Terbit {{ \Illuminate\Support\Carbon::parse($article['first_published_at'])->locale('id')->translatedFormat('d F Y') }}</time>@else<time datetime="{{ substr($row->created_at,0,10) }}">Dibuat {{ \Illuminate\Support\Carbon::parse($row->created_at)->locale('id')->translatedFormat('d F Y') }}</time>@endif
@endif</div>
<h1 class="article-title">{{ $article['title'] }}</h1>
@if(!empty($article['description']))<p class="article-summary">{{ $article['description'] }}</p>@endif
@if(!empty($article['poster']))<img class="article-image" src="/images/{{ $article['poster'] }}" alt="{{ ($article['poster_alt']??'')?:$article['title'] }}">@endif
<div class="article-body{{ !empty($article['body_html'])?' article-rich':'' }}">@if(!empty($article['body_html'])){!! AzzuraArticleHtml::clean($article['body_html']) !!}@else{{ $article['body'] }}@endif</div></article>
<p style="margin-top:30px"><a class="btn secondary" href="/artikel">← Semua Artikel</a></p>
</div>
@if(!empty($related)&&$related->count())<h2 class="related-title">Artikel Lainnya</h2><div class="grid">@foreach($related as $item)@include('partials.article-card',['item'=>$item])@endforeach</div>@endif
@else
<section class="blog-hero"><span class="blog-kicker">Azzura Journal</span><h1>Artikel &amp; Inspirasi</h1><p>Temukan informasi, panduan, dan inspirasi untuk perjalanan ibadah Anda bersama Azzura Tour &amp; Travel.</p></section>
<form class="blog-filters" method="GET" action="/artikel"><div class="field"><label for="q">Cari artikel</label><input id="q" name="q" type="search" value="{{ $q }}" maxlength="100" placeholder="Cari judul atau topik..."></div><div class="field"><label for="kategori">Kategori</label><select id="kategori" name="kategori"><option value="">Semua kategori</option>@foreach($categories as $c)<option value="{{ $c }}" @selected($category===$c)>{{ $c }}</option>@endforeach</select></div><button class="btn" type="submit">Cari Artikel</button>@if($q!==''||$category!=='')<a class="btn secondary" href="/artikel">Reset</a>@endif</form>
<p class="muted">{{ $articles->total() }} artikel{{ $q!==''?' · hasil pencarian':'' }}</p>
@if($articles->count())<div class="grid">@foreach($articles as $item)@include('partials.article-card',['item'=>$item])@endforeach</div>
@if($articles->hasPages())<nav class="blog-pagination" aria-label="Halaman artikel">@if($articles->previousPageUrl())<a class="btn secondary" href="{{ $articles->previousPageUrl() }}">← Sebelumnya</a>@endif<span class="muted">Halaman {{ $articles->currentPage() }} dari {{ $articles->lastPage() }}</span>@if($articles->nextPageUrl())<a class="btn secondary" href="{{ $articles->nextPageUrl() }}">Berikutnya →</a>@endif</nav>@endif
@else<div class="blog-empty"><h2>{{ $q!==''||$category!==''?'Artikel tidak ditemukan':'Artikel sedang disiapkan' }}</h2><p>{{ $q!==''||$category!==''?'Coba kata kunci atau kategori lainnya.':'Informasi terbaru Azzura akan ditampilkan di sini setelah dipublikasikan.' }}</p>@if($q!==''||$category!=='')<a class="btn" href="/artikel">Lihat Semua Artikel</a>@else<a class="btn" href="/">Kembali ke Beranda</a>@endif</div>@endif
@endif
@endsection