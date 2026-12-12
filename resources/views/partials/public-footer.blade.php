@php
$shellSite=$site??AzzuraSite::all();
$shellLogo=$shellSite['logo_image']?'/images/'.$shellSite['logo_image']:require resource_path('data/default-logo.php');
$shellHello=AzzuraReferral::wa('Assalamu’alaikum, saya ingin berkonsultasi mengenai program perjalanan Azzura Tour & Travel.');
@endphp
<footer class="footer"><div class="wrap"><div class="footer-grid"><div><img src="{{ $shellLogo }}" alt="Azzura Tour &amp; Travel" width="148" height="86" style="display:block;object-fit:contain;background:#FAF4E6;padding:6px;border-radius:6px;margin-bottom:12px"><h3>Azzura Tour & Travel</h3><p>{{ $shellSite['footer_tagline'] }}<br>Haji · Umrah · Wisata Religi</p><a class="footer-ppiu" href="/tentang-kami#legalitas"><svg class="ppiu-icon" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4.5 6v5.5c0 4.1 2.7 7.5 7.5 9.5 4.8-2 7.5-5.4 7.5-9.5V6L12 3Z"/><path d="M8 12h8M12 8v8"/></svg><span>PT Azzura Qiana Yumna<br><strong>No. PPIU 91204112005570002</strong></span></a></div><div><h3>Navigasi</h3><nav aria-label="Navigasi footer"><a href="/">Beranda</a><a href="/program">Program</a><a href="/#galeri">Galeri</a><a href="/tentang-kami">Tentang Kami</a><a href="/artikel">Artikel</a><a href="/kontak">Kontak</a><a href="{{ route('affiliate.register') }}">Duta Baitullah</a><a href="/privasi-cookie">Privasi &amp; Cookie</a><button type="button" class="logo-motion-preference" id="logo-motion-preference" aria-pressed="false" hidden>Animasi logo</button></nav></div><div><h3>Kantor & Kontak</h3><p>{{ $shellSite['office'] }}</p><a href="tel:+{{ $shellSite['whatsapp'] }}">{{ $shellSite['phone_display'] }}</a><br><a href="{{ $shellHello }}" target="_blank" rel="noopener">{{ AzzuraReferral::contact() ? 'WhatsApp Duta Baitullah' : 'WhatsApp Azzura' }} ↗</a></div></div><div class="credits">© {{ date('Y') }} Azzura Tour & Travel. Foto ilustrasi: <a href="https://commons.wikimedia.org/wiki/File:Kaaba,_Masjid_Al_Haram,_Mecca.jpg">Shahin Olakara, Makkah</a> (<a href="https://creativecommons.org/licenses/by/2.0/">CC BY 2.0</a>); <a href="https://commons.wikimedia.org/wiki/File:Masjid_al-Nabawi_2024_(4).jpg">Radosław Botev, Madinah</a> (<a href="https://creativecommons.org/licenses/by/3.0/pl/">CC BY 3.0 PL</a>). <a href="https://commons.wikimedia.org/wiki/File:Al-Kaaba_in_Mecca.jpg">Farazbinyusuf, Makkah</a> (<a href="https://creativecommons.org/publicdomain/zero/1.0/">CC0</a>). Hero: kolase visual dari aset yang dipilih untuk Azzura Tour. Gambar dipotong dan diberi gradasi untuk tata letak.</div></div></footer>
<aside class="contact-dock" aria-label="Kontak dan akses cepat Azzura">
<a class="dock-button dock-instagram" href="https://www.instagram.com/{{ $shellSite['instagram'] }}/" target="_blank" rel="noopener noreferrer" aria-label="Instagram Azzura Tour" title="Instagram Azzura"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><rect x="5" y="5" width="22" height="22" rx="6"/><circle cx="16" cy="16" r="5.3"/><circle cx="23" cy="9.4" r="1.3" fill="currentColor" stroke="none"/></svg><span class="dock-tooltip">Instagram</span></a>
<a class="dock-button dock-whatsapp" href="{{ $shellHello }}" target="_blank" rel="noopener noreferrer" aria-label="{{ AzzuraReferral::contact() ? 'WhatsApp Duta Baitullah' : 'WhatsApp Azzura Tour' }}" title="{{ AzzuraReferral::contact() ? 'WhatsApp Duta Baitullah' : 'WhatsApp Azzura' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 11.5a8.5 8.5 0 0 1-12.7 7.4L3.5 20l1.1-4.1a8.5 8.5 0 1 1 15.9-4.4Z"/><path d="M9 8.3c-.5-.7-1.3-.2-1.4.4-.4 2.5 3.5 6.4 5.9 6.4.8 0 1.4-.7 1.6-1.4l-2.2-1.3-.8.9c-1.2-.5-2.4-1.7-2.8-2.8l.8-.8L9 8.3Z"/></svg><span class="dock-tooltip">WhatsApp</span></a>
<a class="dock-button dock-kaaba" href="/#program" aria-label="Lihat program Umrah Azzura" title="Program Umrah"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M5 13 27 5l16 7v28L21 45 5 37Z" fill="#25221d"/><path d="M5 13l16 7 22-8L27 5Z" fill="#494038"/><path d="M21 20v25l22-5V12Z" fill="#121110"/><path d="M5 20l16 7 22-8v5l-22 8-16-7Z" fill="#D4AF37"/><path d="M5 32l16 7 22-8v9l-22 5L5 37Z" fill="#E6D5B8"/><path d="m28 28 8-3v12l-8 2Z" fill="#B8860B"/><path d="m30 29 4-1v8l-4 1Z" fill="#E6D5B8"/></svg><span class="dock-tooltip">Program Umrah</span></a>
@if(request()->is('/') && is_file(public_path('audio/allahu-yalamu.mp3')))
@include('partials.home-backsound')
@endif
</aside>
<script>
(function(){var m=document.getElementById('menu'),n=document.getElementById('navlinks');if(!m||!n)return;function setOpen(open){n.classList.toggle('open',open);m.setAttribute('aria-expanded',String(open));}m.addEventListener('click',function(){setOpen(!n.classList.contains('open'));});n.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){setOpen(false);});});document.addEventListener('keydown',function(e){if(e.key==='Escape'&&n.classList.contains('open')){setOpen(false);m.focus();}});document.addEventListener('click',function(e){if(!e.target.closest('.header'))setOpen(false);});var logo=document.querySelector('.header .logo'),fallback=document.querySelector('.header .brand-fallback');if(logo&&fallback){function unavailable(){logo.classList.add('image-unavailable');fallback.hidden=false;}logo.addEventListener('error',unavailable);if(logo.complete&&logo.naturalWidth===0)unavailable();}})();
(function(){
 var h=document.querySelector('.header');if(!h)return;
 var root=document.documentElement,logo=h.querySelector('.logo'),main=document.getElementById('main'),sections=[],all=main?main.querySelectorAll('section'):[],active=-1,compact=true,intro=true,queued=false,lastWidth=root.clientWidth;
 var motion=window.matchMedia?window.matchMedia('(prefers-reduced-motion: reduce)'):null;
 for(var i=0;i<all.length;i++){var parent=all[i].parentElement,nested=false;while(parent&&parent!==main){if(parent.tagName==='SECTION'){nested=true;break;}parent=parent.parentElement;}if(!nested)sections.push(all[i]);}
 if(!sections.length&&main)sections.push(main);
 function position(){return window.scrollY||window.pageYOffset||0;}
 function sync(){h.classList.toggle('is-scrolled',position()>28);}
 function current(){
  if(!sections.length)return -1;
  // Stable marker: Android browser chrome resizing the viewport cannot reset detection.
  var marker=h.getBoundingClientRect().bottom+48,index=0;
  for(var i=1;i<sections.length;i++){var r=sections[i].getBoundingClientRect();if(r.height>0&&r.top<=marker)index=i;}
  if(active>=0&&index!==active){var boundary=sections[Math.max(index,active)].getBoundingClientRect().top;if(Math.abs(boundary-marker)<12)return active;}
  return index;
 }
 function apply(){h.classList.toggle('logo-compact',compact);}
 function endIntro(){if(!intro)return;intro=false;h.classList.remove('logo-intro');if(logo)void logo.offsetWidth;apply();}
 function update(){queued=false;sync();var next=current();if(next<0)return;if(active<0){active=next;return;}if(next!==active){active=next;compact=!compact;if(!intro)apply();}}
 function onScroll(){if(queued)return;queued=true;if(window.requestAnimationFrame)window.requestAnimationFrame(update);else update();}
 if(logo){logo.addEventListener('animationend',function(e){if(e.animationName==='azzuraLogoIntro')endIntro();});logo.addEventListener('webkitAnimationEnd',endIntro);}
 setTimeout(endIntro,1000);
 window.addEventListener('scroll',onScroll,{passive:true});
 window.addEventListener('resize',function(){sync();var width=root.clientWidth;if(width!==lastWidth){lastWidth=width;active=-1;update();}});
 window.addEventListener('pageshow',function(e){if(e.persisted){active=-1;update();}else sync();});
 var pref=document.getElementById('logo-motion-preference');
 function enabled(){return !root.classList.contains('azzura-logo-motion-off')&&(root.classList.contains('azzura-logo-motion-on')||!(motion&&motion.matches));}
 function renderPref(){if(pref){pref.textContent=enabled()?'Nonaktifkan animasi logo':'Aktifkan animasi logo';pref.setAttribute('aria-pressed',String(enabled()));}}
 if(pref){pref.addEventListener('click',function(){var on=!enabled();root.classList.toggle('azzura-logo-motion-on',on);root.classList.toggle('azzura-logo-motion-off',!on);try{localStorage.setItem('azzura.logoMotion',on?'on':'off');}catch(e){}endIntro();apply();renderPref();});renderPref();pref.hidden=false;}
 if(motion){if(motion.addEventListener)motion.addEventListener('change',renderPref);else if(motion.addListener)motion.addListener(renderPref);}
 update();
})();
</script>
@include('partials.web-analytics')
