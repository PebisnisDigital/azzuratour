@php $analytics=AzzuraWebAnalytics::config(request()); @endphp
@if(!AzzuraWebAnalytics::excluded(request()) && !request()->is('admin','admin/*','duta','duta/*','demo','demo/*'))
<style>
/* Small, non-modal privacy bar; dock stays above it while visible. */
.azzura-consent{position:fixed;bottom:calc(8px + env(safe-area-inset-bottom,0px));left:12px;width:min(440px,calc(100% - 24px));z-index:40;padding:10px 12px;border:1px solid #d4af3770;border-radius:10px;background:#fffdf8;color:#2e2a24;box-shadow:0 4px 20px #0002;font:13px/1.35 system-ui;box-sizing:border-box;transition:opacity .24s ease,transform .24s ease}
.azzura-consent[hidden]{display:none!important}
.azzura-consent.privacy-enter{opacity:0;transform:translateY(8px);pointer-events:none}
.azzura-consent p{margin:0 0 8px;font:inherit;color:inherit}
.azzura-consent form{display:flex;gap:8px;margin:0}
.azzura-consent button{flex:1;min-height:44px;padding:6px 10px;border:1px solid #b8860b;border-radius:6px;background:#fffdf8;color:#2e2a24;font:600 13px/1.2 system-ui;cursor:pointer}
.azzura-consent button:disabled{opacity:.65;cursor:wait}
.azzura-consent button:focus-visible{outline:2px solid #6f4e37;outline-offset:2px}
.azzura-consent a{text-decoration:underline;color:#6f4e37}
.azzura-consent .privacy-error{font-size:12px;color:#763b2d;margin:7px 0 0}
html.azzura-consent-visible .contact-dock{bottom:calc(var(--azzura-consent-offset,0px) + 16px + env(safe-area-inset-bottom,0px))}
@media(max-width:760px){.azzura-consent{left:8px;width:calc(100% - 16px);padding:9px 11px;font-size:12px}}
@media(prefers-reduced-motion:reduce){.azzura-consent{transition:none}}
</style>
@if($analytics['enabled'] && !$analytics['choice'] && request()->header('Sec-GPC')!=='1' && !request()->is('privasi-cookie'))
<aside class="azzura-consent" aria-label="Pilihan analytics"><p>Izinkan analytics untuk membantu kami meningkatkan layanan? <a href="/privasi-cookie">Privasi</a>.</p><form method="POST" action="/analytics/consent">@csrf<input type="hidden" name="return_path" value="/{{ request()->path() === '/' ? '' : request()->path() }}"><input type="hidden" name="source" value="{{ $analytics['landingSource'] }}"><button type="submit" name="choice" value="deny">Tolak</button><button type="submit" name="choice" value="allow">Izinkan</button></form><p class="privacy-error" role="status" hidden></p></aside>
@endif
@if($analytics['enabled'])
<script>
(function(){
 var cfg=@json($analytics);
 if(navigator.globalPrivacyControl===true){var hiddenBar=document.querySelector('.azzura-consent');if(hiddenBar)hiddenBar.hidden=true;return;}
 var started=false;
 function startTracking(){
 if(started)return;started=true;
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
 }
 if(cfg.allowed)startTracking();
 var bar=document.querySelector('.azzura-consent');
 if(!bar)return;
 var root=document.documentElement,form=bar.querySelector('form'),buttons=Array.from(form.querySelectorAll('button[name=choice]')),error=bar.querySelector('.privacy-error'),pending=false,selected=null,delay,resizeObserver;
 function adjustDock(){if(!bar.hidden&&!bar.classList.contains('privacy-enter')){root.style.setProperty('--azzura-consent-offset',(Math.ceil(bar.getBoundingClientRect().height)+8)+'px');root.classList.add('azzura-consent-visible');}}
 function showBar(){bar.hidden=false;bar.classList.add('privacy-enter');void bar.offsetWidth;bar.classList.remove('privacy-enter');adjustDock();}
 function hideBar(){
  clearTimeout(delay);root.classList.remove('azzura-consent-visible');root.style.removeProperty('--azzura-consent-offset');window.removeEventListener('resize',adjustDock);if(resizeObserver)resizeObserver.disconnect();
  bar.classList.add('privacy-enter');setTimeout(function(){bar.hidden=true;},250);
 }
 bar.hidden=true;delay=setTimeout(showBar,5000);
 window.addEventListener('resize',adjustDock,{passive:true});
 if('ResizeObserver' in window){resizeObserver=new ResizeObserver(adjustDock);resizeObserver.observe(bar);}
 if(!window.fetch)return; // Standard form remains the fallback without fetch.
 buttons.forEach(function(button){button.addEventListener('click',function(){selected=button.value;});});
 form.addEventListener('submit',function(e){
  e.preventDefault();if(pending)return;
  var choice=e.submitter?e.submitter.value:selected;
  if(choice!=='allow'&&choice!=='deny')return;
  pending=true;buttons.forEach(function(button){button.disabled=true;});error.hidden=true;
  var payload=new FormData(form);payload.set('choice',choice);
  fetch(form.action,{method:'POST',credentials:'same-origin',headers:{Accept:'application/json'},body:payload,redirect:'error',cache:'no-store'}).then(function(response){
   if(!response.ok)throw Error('Consent request failed');return response.json();
  }).then(function(data){
   if(data.choice!=='allow'&&data.choice!=='deny')throw Error('Invalid response');
   hideBar();if(data.allowed&&data.choice==='allow')startTracking();
  }).catch(function(){
   error.textContent='Pilihan belum tersimpan. Coba lagi.';error.hidden=false;adjustDock();
  }).finally(function(){pending=false;buttons.forEach(function(button){button.disabled=false;});});
 });
})();
</script>
@endif
@endif
