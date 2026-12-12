@php
 $dutaPage=request()->path();
 $dutaNav=[
 ['url'=>'/duta','label'=>'Beranda','icon'=>'home','active'=>$dutaPage==='duta'],
 ['url'=>'/duta/crm','label'=>'Jamaah','icon'=>'users','active'=>str_starts_with($dutaPage,'duta/crm')],
 ['url'=>'/duta/agenda','label'=>'Agenda','icon'=>'calendar','active'=>$dutaPage==='duta/agenda'],
 ['url'=>'/duta/bank-konten','label'=>'Konten','icon'=>'content','active'=>$dutaPage==='duta/bank-konten'],
 ['url'=>'/duta#pencairan','label'=>'Komisi','icon'=>'wallet','active'=>false],
 ];
@endphp
<nav class="duta-navigation" aria-label="Menu utama Duta">@foreach($dutaNav as $item)<a href="{{ $item['url'] }}" @if($item['active']) aria-current="page" @endif><svg aria-hidden="true" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">@switch($item['icon']) @case('home')<path d="m3 10 9-7 9 7v10H4V10m5 10v-7h6v7"/>@break @case('users')<circle cx="9" cy="7" r="3"/><path d="M2 20v-2a7 7 0 0 1 14 0v2M17 4a3 3 0 0 1 0 6m1 4a6 6 0 0 1 4 6"/>@break @case('calendar')<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-13 5 2 2 5-5"/>@break @case('content')<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8m-8 4h8m-8 4h5"/>@break @default<rect x="3" y="5" width="18" height="15" rx="2"/><path d="M3 9V6l15-3v2m3 7h-6v5h6m-4-2h.1"/>@endswitch</svg><span>{{ $item['label'] }}</span></a>@endforeach</nav>
<style>
.duta-navigation{display:flex;justify-content:center;gap:8px;padding:8px 16px;background:#fffdf8;border-bottom:1px solid #E6D5B8;color:#6F4E37}
.duta-navigation a{display:flex;align-items:center;justify-content:center;gap:8px;padding:10px 16px;min-height:48px;text-decoration:none;color:#6F4E37;font-size:14px;font-weight:650;border-radius:10px}
.duta-navigation a[aria-current=page]{background:#E6D5B8;color:#2E2A24}
.duta-navigation a:focus-visible{outline:3px solid #B8860B;outline-offset:2px}
@media(max-width:760px){body{padding-bottom:calc(86px + env(safe-area-inset-bottom,0px))}.duta-navigation{position:fixed;z-index:100;bottom:0;left:0;right:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:2px;padding:6px 4px calc(6px + env(safe-area-inset-bottom,0px));border-top:1px solid #E6D5B8;border-bottom:0;box-shadow:0 -4px 18px #2e2a2412}.duta-navigation a{flex-direction:column;gap:3px;padding:5px 1px;min-height:58px;font-size:12px;line-height:1.2}.duta-navigation svg{width:22px;height:22px}html{scroll-padding-bottom:100px}main [id]{scroll-margin-top:16px}}
</style>