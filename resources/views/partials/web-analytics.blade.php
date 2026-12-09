@php $analytics=AzzuraWebAnalytics::config(request()); @endphp
@if(!AzzuraWebAnalytics::excluded(request()) && !request()->is('admin','admin/*','duta','duta/*','demo','demo/*'))
<style>
.azzura-consent{position:fixed;bottom:90px;left:16px;width:min(420px,calc(100% - 32px));z-index:40;padding:16px;border:1px solid #d4af3770;border-radius:12px;background:#fffdf8;color:#2e2a24;box-shadow:0 8px 30px #0003;font:14px/1.5 system-ui}.azzura-consent p{margin:6px 0 12px}.azzura-consent form{display:flex;gap:8px;flex-wrap:wrap}.azzura-consent button{padding:9px 14px;border:1px solid #b8860b;border-radius:6px;background:#d4af37;color:#2e2a24;font:600 13px system-ui;cursor:pointer}.azzura-consent button[value=deny]{background:#fffdf8}.azzura-consent a{text-decoration:underline;color:#6f4e37}@media(max-width:760px){.azzura-consent{bottom:100px}}
</style>
@if($analytics['enabled'] && !$analytics['choice'] && request()->header('Sec-GPC')!=='1')
<aside class="azzura-consent" aria-label="Pilihan analytics"><strong>Privasi pengunjung</strong><p>Izinkan pengukuran kunjungan dan interaksi website? Analytics bersifat opsional. Jika diaktifkan oleh Azzura, Google Analytics atau Tag Manager juga dapat digunakan. <a href="/privasi-cookie">Pelajari pilihan Anda</a>.</p><form method="POST" action="/analytics/consent">@csrf<input type="hidden" name="return_path" value="/{{ request()->path() === '/' ? '' : request()->path() }}"><input type="hidden" name="source" value="{{ $analytics['landingSource'] }}"><button name="choice" value="deny">Tolak</button><button name="choice" value="allow">Izinkan analytics</button></form></aside>
@endif
@if($analytics['enabled'] && $analytics['allowed'])
<script>
(function(){
 var cfg=@json($analytics);
 if(navigator.globalPrivacyControl===true)return;
 var path=location.pathname, page=path==='/'?'beranda':path==='/program'?'program':path.indexOf('/program/')===0?'detail_program':path==='/artikel'?'artikel':path.indexOf('/artikel/')===0?'detail_artikel':path==='/tentang-kami'?'tentang':path==='/kontak'?'kontak':path==='/daftar-affiliate'?'duta':path==='/privasi-cookie'?'privasi':null;
 if(!page)return;
 var section=page, source='langsung', params=new URLSearchParams(location.search), u=(params.get('utm_source')||'').toLowerCase(), host='';
 try{host=new URL(document.referrer).hostname.toLowerCase()}catch(e){}
 var names={google:'google',instagram:'instagram',ig:'instagram',facebook:'facebook',fb:'facebook',whatsapp:'whatsapp',wa:'whatsapp',tiktok:'tiktok',youtube:'youtube'};
 if(cfg.affiliate)source='affiliate';else if(Object.prototype.hasOwnProperty.call(names,u))source=names[u];else if(u)source='lainnya';else if(host&&host!==location.hostname){source=Object.keys(names).find(function(n){return n.length>2&&host.indexOf(n+'.')>=0;})||'lainnya';}
 if(source==='langsung'&&cfg.landingSource)source=cfg.landingSource;
 try{if(source==='langsung'&&sessionStorage.getItem('azzura_analytics_source'))source=sessionStorage.getItem('azzura_analytics_source');else sessionStorage.setItem('azzura_analytics_source',source);}catch(e){}
 function uuid(){if(window.crypto&&crypto.randomUUID)return crypto.randomUUID();return '10000000-1000-4000-8000-100000000000'.replace(/[018]/g,function(c){return (+c^crypto.getRandomValues(new Uint8Array(1))[0]&15>>+c/4).toString(16);});}
 function event(name,p){
  if(!p)p=section;
  fetch('/analytics/event',{method:'POST',credentials:'same-origin',keepalive:true,headers:{'Content-Type':'application/json','X-CSRF-TOKEN':cfg.csrf,'Accept':'application/json'},body:JSON.stringify({event:name,page:p,source:source,key:uuid()})}).catch(function(){});
  if(name!=='heartbeat'&&cfg.provider==='ga4'&&window.gtag){window.gtag('event',name,{page_location:location.origin+'/'+(page==='beranda'?'':page),page_title:page,page_referrer:''});}
  else if(name!=='heartbeat'&&cfg.provider==='gtm'){window.dataLayer.push({event:'azzura_'+name,azzura_page:p,azzura_source:source});}
 }
 if(cfg.provider==='ga4'&&cfg.tagId){window.dataLayer=window.dataLayer||[];window.gtag=function(){dataLayer.push(arguments)};gtag('js',new Date());gtag('config',cfg.tagId,{send_page_view:false,allow_google_signals:false,allow_ad_personalization_signals:false,page_location:location.origin+'/'+(page==='beranda'?'':page),page_referrer:''});var g=document.createElement('script');g.async=true;g.src='https://www.googletagmanager.com/gtag/js?id='+encodeURIComponent(cfg.tagId);document.head.appendChild(g);}
 else if(cfg.provider==='gtm'&&cfg.tagId){window.dataLayer=window.dataLayer||[];window.dataLayer.push({'gtm.start':Date.now(),event:'gtm.js'});var g=document.createElement('script');g.async=true;g.src='https://www.googletagmanager.com/gtm.js?id='+encodeURIComponent(cfg.tagId);document.head.appendChild(g);}
 event('page_view',page);
 var sections={'halalove':'halalove','umroh-prive':'umroh_prive','galeri':'galeri','program':'program','tentang':'tentang'},seen={};
 if(page==='beranda'&&'IntersectionObserver' in window){
  var observer=new IntersectionObserver(function(entries){entries.forEach(function(e){if(!e.isIntersecting)return;var p=sections[e.target.id];if(!p)return;section=p;if(!seen[p]){seen[p]=true;event('section_view',p);}});},{rootMargin:'-25% 0px -40% 0px'});
  Object.keys(sections).forEach(function(id){var el=document.getElementById(id);if(el)observer.observe(el);});
  var hero=document.getElementById('hero-stage');if(hero)new IntersectionObserver(function(es){if(es[0].isIntersecting)section='beranda';},{threshold:.3}).observe(hero);
 }
 document.addEventListener('click',function(e){var el=e.target.closest('a,button');if(!el)return;
  if(el.matches('[data-hala-photo],.hala-open-all'))event('gallery_open','halalove');
  else if(el.matches('.youtube-play'))event('video_play','galeri');
  else if(el.tagName==='A'){var href=el.getAttribute('href')||'';if(/^(https?:\/\/(wa\.me|api\.whatsapp\.com)\/|whatsapp:)/i.test(href)){event('whatsapp_click',page==='duta'?'duta':section);if(page==='duta')event('duta_click','duta');}else if(href.indexOf('/konsultasi')===0){event('consultation_click',section);event('whatsapp_click',section);}}
 });
 setInterval(function(){if(!document.hidden)event('heartbeat',section);},30000);
 document.addEventListener('visibilitychange',function(){if(!document.hidden)event('heartbeat',section);});
})();
</script>
@endif
@endif
