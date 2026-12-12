<button type="button" class="dock-button home-music" id="home-music-toggle" aria-label="Putar backsound Allahu Ya'lamu" aria-pressed="false" title="Putar musik"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18V5l11-2v13"/><ellipse cx="6" cy="18" rx="3" ry="2"/><ellipse cx="17" cy="16" rx="3" ry="2"/></svg><span class="dock-tooltip">Musik</span></button>
<audio id="home-backsound" preload="none" loop playsinline src="/audio/allahu-yalamu.mp3"></audio>
<style>
.home-music{border:1px solid #b8860b;background:#faf4e6;color:#6f4e37;flex-shrink:0;cursor:pointer}.home-music[aria-pressed=true]{background:#6f4e37;color:#fffdf8}.home-music:focus-visible{outline:3px solid #b8860b;outline-offset:2px}
#home-backsound{display:none}
@media(max-width:360px){.contact-dock:has(.home-music){gap:6px}}
</style>
<script>
(function(){
 var audio=document.getElementById('home-backsound'),button=document.getElementById('home-music-toggle');if(!audio||!button)return;
 var timer=0,fade=0,version=0,stopped=false,requested=false,volume=.25;
 try{stopped=sessionStorage.getItem('azzura.homeMusicOff')==='1';}catch(e){}
 function store(off){try{sessionStorage.setItem('azzura.homeMusicOff',off?'1':'0');}catch(e){}}
 function render(){var playing=!audio.paused&&!audio.ended;button.setAttribute('aria-pressed',String(playing));button.setAttribute('aria-label',playing?'Matikan backsound':'Putar backsound Allahu Ya\'lamu');button.title=playing?'Matikan musik':'Putar musik';}
 function clearFade(){if(fade)clearInterval(fade);fade=0;}
 function pause(){version++;requested=false;clearTimeout(timer);clearFade();audio.pause();render();}
 function play(){if(stopped||document.hidden||requested||!audio.paused)return;requested=true;clearFade();var id=++version;try{audio.volume=0;var promise=audio.play();if(promise&&promise.then)promise.then(function(){if(id!==version)return;requested=false;render();var step=0;fade=setInterval(function(){if(id!==version||audio.paused){clearFade();return;}step++;audio.volume=Math.min(volume,volume*step/15);if(step>=15)clearFade();},100);},function(){if(id!==version)return;requested=false;render();});else{requested=false;audio.volume=volume;render();}}catch(e){requested=false;render();}}
 button.addEventListener('click',function(){if(!audio.paused||requested){stopped=true;store(true);pause();}else{stopped=false;store(false);clearTimeout(timer);play();}});
 audio.addEventListener('play',render);audio.addEventListener('pause',render);audio.addEventListener('error',function(){requested=false;clearFade();render();button.title='Musik tidak tersedia';});
 window.addEventListener('pagehide',pause);
 document.addEventListener('visibilitychange',function(){if(document.hidden)pause();});
 document.addEventListener('play',function(e){if(e.target!==audio&&e.target.tagName==='VIDEO')pause();},true);
 // Respect reduced-data mode; manual play remains available.
 var connection=navigator.connection||navigator.mozConnection||navigator.webkitConnection;
 var conserveData=(connection&&connection.saveData)|| (window.matchMedia&&window.matchMedia('(prefers-reduced-data: reduce)').matches);
 if(!stopped&&!conserveData)timer=setTimeout(play,4000);
 render();
})();
</script>