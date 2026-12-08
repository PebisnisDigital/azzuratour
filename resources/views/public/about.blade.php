@extends('public.layout')
@php $site=AzzuraSite::all();$seoTitle='Tentang Kami | Azzura Tour & Travel';$seoDescription=$site['about_description']; @endphp
@section('content')
<div class="split"><img src="/images/{{ $site['about_image'] }}" alt="{{ $site['about_caption'] }}"><div><p class="muted">TENTANG KAMI</p><h1>Azzura Tour &amp; Travel</h1><p>{{ $site['about_description'] }}</p><div class="panel"><small>Direktur Utama</small><p><strong>{{ $site['director'] }}</strong></p><small>Kantor Azzura</small><p>{{ $site['office'] }}</p><a class="btn" href="/kontak">Hubungi Azzura</a></div></div></div>
@endsection