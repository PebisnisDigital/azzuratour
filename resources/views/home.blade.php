<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">@php
$seoTitle='Azzura Tour & Travel | Perjalanan Ibadah Lebih Bermakna';
$seoDescription='Azzura Tour & Travel, informasi program Haji, Umrah dan wisata religi. Konsultasikan perjalanan ibadah Anda dengan tim Azzura.';
$seoOrganization=['@context'=>'https://schema.org','@type'=>'Organization','@id'=>AzzuraSeo::origin().'/#organization','name'=>'Azzura Tour & Travel','url'=>AzzuraSeo::origin().'/','telephone'=>'+'.AzzuraSite::whatsapp()];
@endphp
@include('partials.public-meta')<meta name="description" content="{{ $seoDescription }}"><title>{{ $seoTitle }}</title><script type="application/ld+json">{!! json_encode($seoOrganization,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
<style>
:root{--gold:#D4AF37;--dark-gold:#B8860B;--brown:#6F4E37;--warm:#A67C52;--cream:#FAF4E6;--beige:#E6D5B8;--ink:#2E2A24;--white:#fffdf8;--deep:#3b2a1f;--line:#6f4e3726}
*{box-sizing:border-box}html{scroll-behavior:smooth;scroll-padding-top:90px}body{margin:0;color:var(--ink);background:var(--cream);font:16px/1.7 system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}h1,h2,h3,p{margin:0}h1,h2{font-family:Georgia,"Times New Roman",serif;font-weight:500;letter-spacing:-.04em;line-height:1.15}h2{font-size:clamp(2rem,3.5vw,3.25rem)}a{text-decoration:none;color:inherit}button,input,select{font:inherit}button{cursor:pointer}a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible{outline:3px solid var(--dark-gold);outline-offset:3px}.wrap{width:min(1200px,calc(100% - 64px));margin:0 auto}.skip{position:absolute;left:-9999px}.skip:focus{left:8px;top:8px;z-index:100;background:white;padding:10px}.header{position:sticky;top:0;z-index:20;background:var(--cream);border-bottom:1px solid var(--line)}.nav{min-height:84px;display:flex;align-items:center;justify-content:space-between;gap:24px}.logo{display:block;width:148px;height:70px;object-fit:contain;mix-blend-mode:normal}.logo.image-unavailable{display:none}.brand-fallback{font:700 1.1rem Georgia,serif;color:var(--brown)}.brand-fallback[hidden]{display:none}.navlinks{display:flex;gap:32px;align-items:center;font-size:.91rem;font-weight:600}.navlinks a:hover,.navlinks a[aria-current]{color:var(--brown)}.navlinks a[aria-current]{border-bottom:2px solid var(--gold)}.menu{display:none}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:12px;min-height:48px;padding:12px 22px;border-radius:7px;border:1px solid transparent;font-size:.88rem;font-weight:700;line-height:1.25;transition:background .18s,transform .18s}.btn:hover{transform:translateY(-2px)}.primary{background:var(--gold);color:var(--ink)}.primary:hover{background:#e5c76a}.brown{background:var(--brown);color:white}.brown:hover{background:var(--deep)}.outline{background:#2e2a2440;border-color:#faf4e699;color:var(--white)}.outline:hover{background:var(--brown)}
.hero{color:var(--white);background:var(--deep)}.hero-stage{position:relative;isolation:isolate;display:flex;justify-content:center;align-items:flex-start;min-height:100vh;min-height:100svh;padding:clamp(66px,11vh,116px) 0 80px;overflow:hidden}.hero-landscape{position:absolute;inset:0;z-index:-1;overflow:hidden;background:var(--deep)}.hero-panorama{position:absolute;top:-7%;left:0;width:100%;height:114%;object-fit:cover;object-position:center 67%;transform:translate3d(0,var(--hero-shift,0px),0);filter:brightness(.97) saturate(.96)}.hero-panorama.image-unavailable{visibility:hidden}.is-parallax .hero-panorama{will-change:transform}.hero-landscape:after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,#20170fbc 0%,#20170fa8 25%,#20170f70 43%,#20170f15 67%,#20170f12 86%,#20170f35 100%)}.hero-intro{text-align:center;max-width:850px;margin:0 auto}.hero-kicker{display:inline-flex;gap:10px;align-items:center;color:#FAF4E6;font-size:.74rem;letter-spacing:.17em;font-weight:700;border:1px solid #e6d5b866;border-radius:30px;padding:7px 15px;background:#2e2a2440;margin-bottom:24px}.hero-kicker span{color:#e8c66b}.hero h1{font-size:clamp(3.2rem,6.2vw,6rem);line-height:1.07;text-shadow:0 2px 18px #1e160ea0}.hero h1 em{font-style:normal;color:#f0d27b}.hero-intro p{font-size:clamp(.98rem,1.35vw,1.15rem);color:#fffaf0;text-shadow:0 2px 8px #1e160ee0;margin:20px auto 26px;max-width:650px}.actions{display:flex;justify-content:center;gap:12px;flex-wrap:wrap}.scroll-cue{position:absolute;bottom:22px;left:50%;transform:translateX(-50%);display:grid;place-items:center;width:42px;height:42px;border:1px solid #fff8;border-radius:50%;background:#2e2a2455;color:white;font-size:1.25rem}.hero-caption,.image-note{position:absolute;bottom:14px;right:18px;color:white;background:#2e2a2466;font-size:.65rem;padding:4px 8px;border-radius:3px}.hero-caption[hidden],.image-note[hidden]{display:none}
.section{padding:82px 0}.programs{background:var(--cream)}.section-heading{text-align:center;max-width:740px;margin:0 auto 35px}.eyebrow{display:block;font-size:.72rem;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:var(--brown);margin-bottom:12px}.section-heading p{margin:12px auto 0;color:var(--brown);font-size:.98rem}.program-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}.program-card{background:var(--white);border:1px solid var(--line);border-radius:12px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 25px #3825190b}.program-media{position:relative;aspect-ratio:16/10;background:var(--beige);overflow:hidden}.program-photo{display:block;width:100%;height:100%;object-fit:cover;transition:transform .35s}.program-photo.image-unavailable{object-fit:contain;color:var(--brown);padding:20px}.program-card:hover .program-photo{transform:scale(1.035)}.program-tag{position:absolute;left:14px;top:14px;border-radius:5px;background:var(--cream);color:var(--brown);font-size:.73rem;padding:5px 11px;font-weight:700}.program-content{display:flex;flex-direction:column;flex:1;padding:23px}.program-content h3,.service h3{font:600 1.6rem/1.25 Georgia,serif}.program-content p{margin:11px 0 20px;color:var(--brown);font-size:.91rem;flex:1}.program-meta{display:grid;grid-template-columns:1fr auto;gap:6px 12px;border-top:1px solid var(--line);border-bottom:1px solid var(--line);padding:12px 0;font-size:.76rem;color:var(--brown)}.program-meta strong{font-weight:650;color:var(--ink);text-align:right}.program-link{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:17px 0 0;color:var(--brown);font-size:.87rem;font-weight:750}.program-link:hover{text-decoration:underline}.program-link span{display:grid;place-items:center;width:33px;height:33px;border-radius:50%;background:var(--beige)}.section-note{text-align:center;color:var(--brown);font-size:.76rem;margin-top:20px}
.services{background:var(--white);border-block:1px solid var(--line)}.services-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:25px}.service{text-align:center;border:1px solid var(--line);border-radius:10px;padding:32px 25px;background:var(--cream)}.service-icon{display:grid;place-items:center;width:54px;height:54px;border:1px solid #B8860B70;border-radius:50%;color:var(--brown);margin:0 auto 18px;background:var(--beige)}.service-icon svg{width:26px;height:26px;stroke-linecap:round;stroke-linejoin:round}.service h3{font-size:1.35rem}.service p{font-size:.9rem;color:var(--brown);margin-top:10px}
.about{background:var(--cream)}.about-grid{display:grid;grid-template-columns:1.1fr 1fr;align-items:center;gap:60px}.about-media{position:relative;border-radius:10px;overflow:hidden;background:var(--beige);box-shadow:0 12px 40px #38251915}.about-media img{width:100%;display:block;aspect-ratio:4/3;object-fit:cover}.about-media span{position:absolute;bottom:0;right:0;background:var(--brown);color:white;padding:9px 17px;font-size:.67rem;letter-spacing:.12em}.about-copy>p{margin:16px 0;color:var(--brown)}.director,.office{padding:15px 0;border-top:1px solid var(--line);font-size:.9rem}.director span,.office span{display:block;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.09em;color:var(--brown)}.director strong{display:block;font-weight:700;margin-top:5px}.office p{margin-top:5px}.about-copy>.btn{margin-top:7px}
.contact{background:var(--deep);color:var(--cream)}.contact-inner{display:grid;grid-template-columns:1fr 1.15fr;align-items:center;gap:55px}.contact-copy .eyebrow{color:#e6c66d}.contact-copy p{color:var(--beige);margin:16px 0 24px}.phone{display:block;color:var(--beige);font-size:.95rem;margin-top:14px}.hero-planner-wrap{width:100%;margin:0}.hero-planner{background:var(--white);color:var(--ink);border-radius:12px;padding:25px}.planner-heading{margin-bottom:16px}.planner-heading h2{font:600 1.4rem/1.25 Georgia,serif;letter-spacing:-.02em}.planner-heading p{color:var(--brown);font-size:.8rem;margin-top:5px}.planner-note{display:none}.planner-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.planner-fields label{display:grid;gap:5px;font-weight:700;font-size:.72rem;color:var(--brown);min-width:0}.planner-fields input,.planner-fields select{width:100%;min-width:0;height:45px;border:1px solid var(--line);border-radius:5px;background:var(--cream);padding:7px 9px;color:var(--ink);font-size:.83rem}.planner-submit{grid-column:1/-1}.planner-disclaimer{display:block;margin-top:10px;color:var(--brown);font-size:.67rem}
.footer{background:var(--ink);color:var(--cream);padding:42px 0 24px}.footer-grid{display:grid;grid-template-columns:1.1fr .7fr 1.2fr;gap:30px}.footer h3{font:600 1.24rem Georgia,serif;color:#e9cd83;margin-bottom:12px}.footer p,.footer a{font-size:.86rem;color:var(--beige)}.footer nav{display:grid;gap:6px}.footer a:hover{text-decoration:underline}.credits{border-top:1px solid #ffffff20;margin-top:24px;padding-top:15px;font-size:.66rem;color:#d7c9af}.credits a{font-size:inherit}.floating{position:fixed;right:18px;bottom:18px;z-index:22;display:flex;align-items:center;gap:8px;padding:13px 17px;min-height:48px;background:var(--gold);color:var(--ink);border-radius:99px;box-shadow:0 6px 25px #2e2a2435;font-weight:750;font-size:.83rem}.floating svg{width:19px;height:19px}
@media(max-width:1020px){.wrap{width:calc(100% - 48px)}.navlinks{gap:18px}.nav-cta{font-size:.79rem;padding:10px 14px}.program-grid,.services-grid{gap:15px}.program-content{padding:18px}.program-meta{grid-template-columns:1fr}.program-meta strong{text-align:left}.about-grid,.contact-inner{gap:32px}}
@media(max-width:760px){.wrap{width:calc(100% - 36px)}.nav{min-height:70px}.logo{width:120px;height:60px}.nav-cta{display:none}.menu{display:block;padding:8px 12px;border-radius:5px;border:1px solid var(--line);background:var(--white);color:var(--brown)}.navlinks{display:none;position:absolute;top:100%;left:0;right:0;background:var(--cream);padding:15px 22px;box-shadow:0 9px 22px #38251915;flex-direction:column;align-items:stretch;gap:6px}.navlinks.open{display:flex}.navlinks a{padding:9px 0}.hero-stage{min-height:max(100svh,640px);padding:55px 0 75px}.hero h1{font-size:clamp(2.7rem,9.7vw,4rem)}.hero-kicker{font-size:.63rem;gap:7px;letter-spacing:.12em;margin-bottom:20px}.hero-intro p{font-size:.94rem;margin:18px 0 22px}.hero-panorama{object-position:center 67%}.hero-landscape:after{background:linear-gradient(180deg,#20170fc9,#20170fa0 32%,#20170f40 58%,#20170f15 82%,#20170f35)}.actions .btn{font-size:.8rem;padding:12px 15px}.hero-caption{font-size:.56rem;max-width:40%;right:9px}.section{padding:54px 0}.section-heading{margin-bottom:25px}.program-grid,.services-grid,.about-grid,.contact-inner,.footer-grid{grid-template-columns:1fr}.program-meta{grid-template-columns:1fr auto}.program-meta strong{text-align:right}.program-content{padding:23px}.service{padding:24px 20px}.about-grid,.contact-inner{gap:28px}.about-media img{aspect-ratio:16/10}.hero-planner{padding:19px 16px}.footer{padding-bottom:84px}.floating{right:12px;bottom:12px}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}.hero-panorama{transform:none!important;will-change:auto!important}.btn,.program-photo{transition:none}.btn:hover,.program-card:hover .program-photo{transform:none}}
/* Original brochure cards, kept uncropped for readable package information. */
.programs .program-media{display:block;aspect-ratio:4/5;height:auto;background:var(--beige)}
.programs .program-photo{object-fit:contain;width:100%;height:100%}
.programs .program-card:hover .program-photo{transform:none}
.programs .program-content{gap:10px}
.package-status{align-self:flex-start;font-size:.7rem;color:var(--brown);font-weight:700;padding:4px 8px;background:var(--cream);border-radius:5px}
.package-status.is-past{background:#e7e3dc;color:#51483c}
.programs .program-content h3{font-size:1.5rem;line-height:1.25}
.package-date{font-size:.83rem;color:var(--brown);font-weight:600}
.package-date span{color:var(--dark-gold)}
.package-price{margin-top:auto;padding:4px 0}
.package-price small{display:block;color:var(--brown);font-size:.73rem}
.package-price strong{display:block;color:var(--brown);font-size:clamp(1.3rem,2vw,1.75rem);line-height:1.35}
.package-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.package-actions .btn{font-size:.77rem;padding:10px 8px;min-height:44px;text-align:center}
.package-note{font-size:.72rem;color:var(--brown)}
@media(min-width:761px) and (max-width:1020px){.program-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:360px){.package-actions{grid-template-columns:1fr}}

/* HALALOVE: an exclusive editorial feature within the official Azzura palette. */
.halalove{background:linear-gradient(120deg,var(--white),var(--cream));border-top:1px solid var(--line)}
.halalove-grid{display:grid;grid-template-columns:1fr 1fr;gap:clamp(32px,6vw,84px);align-items:center}
.halalove-art{position:relative;isolation:isolate;overflow:hidden;min-height:420px;padding:65px 20px;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;border-radius:12px;background:radial-gradient(ellipse at 50% 36%,#fffdf8 0%,#FAF4E6 48%,#E6D5B8 100%);border:1px solid #B8860B45;color:var(--brown)}
.halalove-arch{position:absolute;z-index:-1;inset:24px 9%;border:1px solid #B8860B66;border-radius:48% 48% 6px 6px}
.halalove-arch:after{content:'';position:absolute;inset:8px;border:1px solid #B8860B33;border-radius:inherit}
.halalove-mark{color:#B8860B;width:100px;height:78px;margin:0 auto 12px}
.halalove-mark svg{width:100%;height:100%}
.halalove-wordmark{font:500 clamp(2.2rem,4.1vw,4rem)/1.15 Georgia,serif;letter-spacing:.035em;white-space:nowrap;color:var(--brown)}
.halalove-wordmark span{color:#9a6a20}
.halalove-by{font-size:.9rem;letter-spacing:.16em;margin-top:5px;color:var(--brown)}
.halalove-divider{display:flex;align-items:center;justify-content:center;gap:12px;margin:24px auto 17px;color:#B8860B;width:160px}
.halalove-divider:before,.halalove-divider:after{content:'';height:1px;flex:1;background:currentColor}
.halalove-motto{font:italic 1.25rem Georgia,serif}
.halalove-copy h2{font-size:clamp(2.6rem,4.6vw,4.6rem);line-height:1.05;color:var(--brown)}
.halalove-copy h2 span{display:block;font:500 1.1rem/1.4 Georgia,serif;letter-spacing:.02em;margin:7px 0 0}
.halalove-tagline{font:italic clamp(1.5rem,2.3vw,2.2rem)/1.3 Georgia,serif;color:#8a6221;margin:20px 0}
.halalove-description{max-width:520px;font-size:1rem;color:var(--ink);line-height:1.85}
.halalove-actions{margin-top:25px}
.halalove-note{font-size:.78rem;color:var(--brown);margin-top:14px;max-width:500px}
@media(min-width:761px) and (max-width:1020px){.navlinks{gap:14px;font-size:.82rem}.nav{gap:15px}.halalove-art{min-height:350px}}
@media(max-width:760px){.halalove-grid{grid-template-columns:1fr;gap:26px}.halalove-art{min-height:320px;padding:45px 15px}.halalove-wordmark{font-size:clamp(2rem,10vw,3rem)}.halalove-copy h2{font-size:2.75rem}.halalove-tagline{margin:14px 0}.halalove-description{font-size:.95rem}}

/* UMROH PRIVÉ — exclusive Azzura feature, warm dark palette. */
.prive{background:var(--deep);color:var(--cream);border-top:1px solid #D4AF3733}
.prive-grid{display:grid;grid-template-columns:1fr 1fr;gap:clamp(32px,5vw,72px);align-items:center}
.prive-copy .eyebrow{color:#E6C66D}
.prive-copy h2{font-size:clamp(2.45rem,4.5vw,4.35rem);color:var(--white);line-height:1.07}
.prive-copy h2 span{display:block;font:500 1.12rem/1.5 Georgia,serif;color:var(--beige);letter-spacing:.03em;margin-top:8px}
.prive-description{margin:22px 0 18px;color:var(--cream);line-height:1.85;font-size:1rem}
.prive-tagline{font:italic clamp(1.5rem,2.5vw,2.15rem)/1.3 Georgia,serif;color:#EBD18A;margin-bottom:22px}
.prive-features{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:24px}
.prive-features span{display:inline-flex;align-items:center;gap:6px;border:1px solid #E6D5B84D;border-radius:5px;padding:6px 10px;color:var(--beige);font-size:.75rem}
.prive-features span:before{content:'✓';color:#E6C66D}
.prive-inquiry{border-top:1px solid #D4AF3740;padding-top:20px}
.prive-inquiry h3{font:600 1.25rem/1.4 Georgia,serif;color:var(--white)}
.prive-inquiry p{color:var(--beige);font-size:.9rem;margin:9px 0 18px}
.prive-art{position:relative;isolation:isolate;overflow:hidden;border:1px solid #D4AF3766;border-radius:12px;min-height:450px;display:grid;place-items:center;background:var(--brown);text-align:center;padding:35px 16px}
.prive-art img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;z-index:-2}
.prive-art img.image-unavailable{visibility:hidden}
.prive-art-shade{position:absolute;inset:0;background:linear-gradient(180deg,#20170f80,#382519b8 46%,#20170f87);z-index:-1}
.prive-art-copy{border:1px solid #D4AF3790;border-radius:120px 120px 8px 8px;padding:32px 23px;background:#2E2A2440;color:#FAF4E6;max-width:100%;text-shadow:0 2px 15px #20170f}
.prive-art-copy svg{color:#EBD18A;margin-bottom:14px}
.prive-wordmark{font:500 clamp(1.8rem,3.1vw,3.1rem)/1.1 Georgia,serif;letter-spacing:.02em}
.prive-wordmark span{color:#EBD18A}
.prive-by{font-size:.82rem;letter-spacing:.15em;margin-top:9px}
.prive-art-motto{font:italic 1.1rem Georgia,serif;color:#F3D684;border-top:1px solid #D4AF3760;margin-top:23px;padding-top:18px}
.prive-caption{position:absolute;right:10px;bottom:10px;padding:3px 7px;font-size:.62rem;color:var(--cream);background:#2e2a2477}
@media(min-width:761px) and (max-width:1150px){.navlinks{gap:12px;font-size:.78rem}.nav{gap:12px}.nav-cta{font-size:.76rem;padding:10px 12px}.prive-art{min-height:400px}}
@media(max-width:760px){.prive-grid{grid-template-columns:1fr;gap:28px}.prive-art{grid-row:1;min-height:330px}.prive-wordmark{font-size:clamp(1.8rem,8vw,3rem)}.prive-copy h2{font-size:2.65rem}.prive-description{font-size:.95rem}.prive-inquiry h3{font-size:1.15rem}}

/* Video-first gallery: approved footage only; lazy media loading. */
.video-gallery{background:var(--cream);border-block:1px solid var(--line)}
.video-gallery-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px;align-items:start}
.video-card{border:1px solid var(--line);border-radius:12px;overflow:hidden;background:var(--white);box-shadow:0 8px 26px #3825190c}
.video-frame{aspect-ratio:16/9;display:flex;align-items:center;justify-content:center;overflow:hidden;background:var(--deep)}
.video-frame.video-vertical{aspect-ratio:9/16;max-height:520px}
.video-frame video{width:100%;height:100%;display:block;object-fit:contain;background:var(--deep)}
.video-copy{padding:19px 21px}.video-copy h3{font:600 1.3rem/1.35 Georgia,serif;color:var(--brown)}.video-copy p{margin:8px 0 0;color:var(--brown);font-size:.88rem}
.video-empty{min-height:240px;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;gap:12px;padding:36px 24px;border:1px solid #B8860B55;border-radius:12px;background:linear-gradient(140deg,var(--white),var(--beige));color:var(--brown)}
.video-empty-icon{width:64px;height:64px;border:1px solid #B8860B77;border-radius:50%;display:grid;place-items:center;color:var(--brown)}.video-empty-icon svg{width:35px;height:35px}
.video-empty h3{font:500 1.5rem Georgia,serif}.video-empty p{font-size:.9rem;max-width:500px}
@media(max-width:1020px){.video-gallery-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(min-width:761px) and (max-width:1150px){.nav{gap:10px}.navlinks{gap:10px;font-size:.76rem}.nav-cta{display:none}}
@media(max-width:760px){.video-gallery-grid{grid-template-columns:1fr;gap:16px}.video-empty{min-height:200px;padding:28px 18px}.video-empty h3{font-size:1.3rem}}

/* Compact floating contact dock, inspired by the supplied reference. */
.contact-dock{position:fixed;right:max(18px,env(safe-area-inset-right));bottom:calc(22px + env(safe-area-inset-bottom,0px));z-index:30;display:flex;flex-direction:column;gap:16px;align-items:center}
.dock-button{position:relative;width:58px;height:58px;border-radius:50%;display:grid;place-items:center;color:#182019;box-shadow:0 6px 22px #2e2a2426;transition:transform .2s ease,box-shadow .2s ease;isolation:isolate}
.dock-button svg{display:block;width:31px;height:31px}
.dock-instagram{background:radial-gradient(circle at 26% 100%,#ffcf64 0%,#f77737 23%,#e1306c 50%,#a72ac1 78%,#6047d8 100%);color:#201323;border:2px solid #ffffff66;box-shadow:0 0 0 6px #e1306c1c,0 6px 24px #e1306c22}
.dock-whatsapp{background:#25D366;color:#073f27;border:2px solid #d6ffdfaa;box-shadow:0 0 0 5px #25d36626,0 6px 22px #25d36633}
.dock-kaaba{background:var(--cream);border:1px solid #D4AF3766}
.dock-kaaba svg{width:38px;height:38px}
.dock-button:hover,.dock-button:focus-visible{transform:translateY(-2px) scale(1.05)}
.dock-tooltip{position:absolute;right:calc(100% + 13px);top:50%;transform:translateY(-50%);background:var(--ink);color:var(--cream);font-size:.73rem;line-height:1.25;font-weight:700;white-space:nowrap;padding:9px 12px;border-radius:6px;opacity:0;visibility:hidden;pointer-events:none;transition:opacity .15s}
.dock-tooltip:after{content:'';position:absolute;right:-6px;top:calc(50% - 6px);border-left:6px solid var(--ink);border-block:6px solid transparent}
.dock-button:hover .dock-tooltip,.dock-button:focus-visible .dock-tooltip{opacity:1;visibility:visible}
@media(max-width:760px){.contact-dock{right:max(12px,env(safe-area-inset-right));bottom:calc(16px + env(safe-area-inset-bottom,0px));gap:12px}.dock-button{width:46px;height:46px}.dock-button svg{width:25px;height:25px}.dock-kaaba svg{width:30px;height:30px}.dock-tooltip{display:none}.footer{padding-bottom:180px}}
@media(prefers-reduced-motion:reduce){.dock-button,.dock-tooltip{transition:none}.dock-button:hover,.dock-button:focus-visible{transform:none}}

/* Social media gallery — public YouTube embeds and approved Instagram photography. */
.media-heading{display:flex;align-items:center;justify-content:space-between;gap:16px;margin:28px 0 18px}
.media-label{display:flex;align-items:center;gap:14px}.media-label h3{font:600 1.6rem Georgia,serif;color:var(--brown)}.media-label p{color:var(--brown);font-size:.83rem;margin-top:4px}
.media-platform{width:44px;height:44px;display:grid;place-items:center;border-radius:12px;flex:none}.media-platform svg{width:25px;height:25px}.youtube-mark{color:#c92a26;background:#f7e7df}.instagram-mark{color:#9b5d3d;background:var(--beige)}
.instagram-heading{padding-top:30px;margin-top:34px;border-top:1px solid var(--line)}
.media-empty{display:flex;align-items:center;gap:20px;min-height:125px;padding:22px 28px;background:var(--white);border:1px solid var(--line);border-radius:12px;color:var(--brown)}
.media-empty-symbol{flex:none;width:54px;height:54px;display:grid;place-items:center;border:1px solid #B8860B55;border-radius:50%;font-size:1.7rem;color:var(--brown);background:var(--cream)}
.media-empty h4,.video-copy h4{font:600 1.25rem Georgia,serif;margin:0 0 6px}.media-empty p{font-size:.86rem}
.youtube-play{position:relative;display:grid;place-items:center;width:100%;height:100%;border:0;padding:0;overflow:hidden;background:var(--deep);color:white}.youtube-play img{width:100%;height:100%;object-fit:cover;display:block;position:absolute;inset:0;opacity:.85}.youtube-play-icon{position:relative;z-index:1;display:grid;place-items:center;border-radius:50%;width:58px;height:58px;background:var(--gold);color:var(--ink);font-size:1.35rem;box-shadow:0 3px 16px #0005}.youtube-play-label{position:absolute;bottom:12px;padding:4px 9px;background:#2e2a24bb;border-radius:4px;font-size:.75rem}.youtube-play:hover .youtube-play-icon{background:#f2d681}
.video-frame iframe{width:100%;height:100%;border:0;display:block}.media-external{display:inline-block;font-size:.8rem;font-weight:700;color:var(--brown);margin-top:12px}.media-external:hover{text-decoration:underline}
.instagram-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}.instagram-photo{position:relative;aspect-ratio:1;overflow:hidden;background:var(--beige);border:1px solid var(--line);border-radius:9px}.instagram-photo img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .25s}.instagram-photo:hover img{transform:scale(1.035)}.instagram-photo span{position:absolute;right:9px;bottom:9px;background:var(--cream);border-radius:50%;padding:4px 10px;color:var(--brown);font-weight:700}
@media(max-width:760px){.media-heading{flex-wrap:wrap}.media-label h3{font-size:1.4rem}.media-empty{padding:18px 15px;gap:12px}.media-empty-symbol{width:43px;height:43px}.instagram-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}}
@media(prefers-reduced-motion:reduce){.instagram-photo img{transition:none}.instagram-photo:hover img{transform:none}}
@media(min-width:761px) and (max-width:1350px){.nav{gap:12px}.navlinks{gap:clamp(9px,1vw,17px);font-size:.79rem}.nav-cta{display:none}}
/* Polish: maintain photographic hero, improve text separation. */
.hero-landscape:after{background:linear-gradient(180deg,#20170fd9 0%,#20170fc4 30%,#20170f8c 49%,#20170f21 73%,#20170f24 100%)}
.hero-intro p{max-width:62ch;line-height:1.65;font-weight:500}
.programs .program-meta{font-size:.86rem;line-height:1.6}.programs .program-content{gap:12px}.programs .program-card{box-shadow:none}.programs .package-price strong{font-variant-numeric:tabular-nums}.section-heading p,.halalove-description,.prive-description{max-width:65ch;line-height:1.75}
@media(max-width:760px){.hero-landscape:after{background:linear-gradient(180deg,#20170fe0,#20170fc2 38%,#20170f80 60%,#20170f20 82%,#20170f35)}.hero-intro p{font-size:1rem}.hero-caption{font-size:.68rem}.actions .btn{min-height:44px}.programs .program-meta{font-size:.9rem}}

/* Two original photographs, with a stationary foreground and shared parallax. */
.hero-slide{object-position:center 78%}
.hero-slide-first{opacity:1}
/* The first photograph stays opaque underneath the second, preventing any dark frame.
   A 1.8-second dissolve in both directions, with a new transition every 3 seconds. */
.hero-slide-second{opacity:0;animation:azzuraHeroCrossfade 6s cubic-bezier(.42,0,.58,1) 3s infinite;will-change:opacity}
@keyframes azzuraHeroCrossfade{0%{opacity:0}30%,50%{opacity:1}80%,100%{opacity:0}}
.hero-slide-first.image-unavailable + .hero-slide-second{opacity:1;animation:none}
.hero-slide-second.image-unavailable{animation:none;opacity:0}
@media(max-width:760px){.hero-slide{object-position:center 77%}}
/* Keep a gentle opacity-only dissolve even with reduced motion; no spatial movement. */
@media(prefers-reduced-motion:reduce){.hero-slide-second{will-change:auto}}

/* HALALOVE photo editorial: portrait + two landscape photos, natural proportions. */
.halalove-gallery-block{min-width:0;padding:9px;background:var(--white);border:1px solid #b8860b40;border-radius:15px;box-shadow:0 12px 32px #3b2a1f0c}
.halalove-gallery{display:grid;grid-template-columns:minmax(0,8fr) minmax(0,7fr);grid-template-rows:repeat(2,minmax(0,1fr));gap:8px;aspect-ratio:1.40}
.halalove-photo{display:block;position:relative;min-width:0;min-height:0;overflow:hidden;border-radius:7px;background:var(--beige)}
.halalove-photo-main{grid-row:span 2}
.halalove-photo img{display:block;width:100%;height:100%;object-fit:cover;object-position:center;transition:transform .45s ease}
.halalove-photo:hover img{transform:scale(1.035)}
.halalove-photo:focus-visible{outline:3px solid var(--dark-gold);outline-offset:2px}
.halalove-gallery-caption{text-align:center;color:var(--brown);font-size:.76rem;letter-spacing:.05em;padding:12px 4px 4px}
.halalove-gallery-caption span{color:var(--dark-gold);margin-right:5px}
@media(max-width:760px){.halalove-gallery-block{padding:6px;border-radius:12px}.halalove-gallery{gap:6px}.halalove-photo{border-radius:5px}.halalove-gallery-caption{font-size:.7rem}}
@media(prefers-reduced-motion:reduce){.halalove-photo img{transition:none}.halalove-photo:hover img{transform:none}}
/* Reserve room for the overlaid sticky header without separating the hero photograph. */
.header-over-hero + main .hero-stage{padding-top:calc(85px + clamp(48px,8vh,85px))}
@media(max-width:1020px){.header-over-hero + main .hero-stage{padding-top:calc(71px + 42px)}}
/* Let the photograph remain visible through the clear header. Darken only behind the hero copy. */
.hero-landscape:after{background:linear-gradient(180deg,rgba(24,18,14,.30) 0,rgba(24,18,14,.38) 85px,rgba(24,18,14,.70) 25%,rgba(24,18,14,.66) 44%,rgba(24,18,14,.13) 73%,rgba(24,18,14,.14) 100%)}
@media(max-width:1020px){.hero-landscape:after{background:linear-gradient(180deg,rgba(24,18,14,.30) 0,rgba(24,18,14,.36) 71px,rgba(24,18,14,.74) 25%,rgba(24,18,14,.67) 48%,rgba(24,18,14,.14) 78%,rgba(24,18,14,.20) 100%)}}

.about-media:has(.about-portrait){width:min(100%,400px);margin-inline:auto}.about-media img.about-portrait{aspect-ratio:3/4;object-fit:contain;height:auto}

/* HalaLove cinematic album: full resolution is loaded only when requested. */
.halalove-gallery-extra{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin-top:8px}
.halalove-gallery-extra .halalove-photo{aspect-ratio:4/3}
.hala-expand{position:absolute;right:7px;bottom:7px;background:#2e2a247d;color:#fffdf8;display:grid;place-items:center;width:26px;height:26px;border-radius:50%;font-size:15px;line-height:1}
.halalove-gallery-caption{display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:6px}
.hala-open-all{font:700 .75rem system-ui;color:var(--brown);background:var(--cream);border:1px solid #b8860b66;border-radius:6px;padding:8px 11px;cursor:pointer}
.hala-open-all[hidden]{display:none}
.hala-lightbox:not([open]){display:none}
.hala-lightbox{position:fixed;inset:0;width:100%;height:100%;height:100dvh;max-width:none;max-height:none;margin:0;padding:0;border:0;background:#16110ff5;color:#fffdf8;overflow:auto;z-index:100}
.hala-lightbox::backdrop{background:rgba(15,12,10,.88)}
.hala-lightbox[open]{animation:halaModalIn .35s ease both}
@keyframes halaModalIn{from{opacity:0}to{opacity:1}}
.hala-lightbox-shell{height:100%;min-height:0;display:grid;grid-template-rows:auto minmax(0,1fr) auto;gap:12px;padding:clamp(12px,2.5vw,30px);max-width:1600px;margin:auto}
.hala-lightbox-head{display:flex;align-items:center;justify-content:space-between;gap:12px}
.hala-lightbox-head strong{display:block;font:500 clamp(1.5rem,3vw,2.3rem) Georgia,serif;color:#f0d27b}
.hala-lightbox-head small{display:block;font-size:.72rem;letter-spacing:.12em;color:#e6d5b8}
.hala-counter{font:600 .85rem system-ui;color:#e6d5b8;font-variant-numeric:tabular-nums}
.hala-lightbox button:not(.hala-open-all){cursor:pointer;color:#fffdf8;border:1px solid #d4af3759;background:#ffffff10;border-radius:50%;min-width:44px;min-height:44px;font:400 30px/1 system-ui}
.hala-lightbox button:hover{background:#d4af3733}
.hala-lightbox button:focus-visible{outline:2px solid #f0d27b;outline-offset:3px}
.hala-lightbox-stage{min-height:0;display:grid;grid-template-columns:44px minmax(0,1fr) 44px;gap:12px;align-items:center}
.hala-lightbox-frame{height:100%;min-height:0;display:grid;place-items:center;overflow:hidden;touch-action:pan-y}
.hala-lightbox-frame img{display:block;max-width:100%;max-height:100%;width:100%;height:100%;object-fit:contain}
.hala-lightbox-frame img.hala-fade{animation:halaPhotoIn .48s ease both}
@keyframes halaPhotoIn{from{opacity:.25;transform:scale(.985)}to{opacity:1;transform:scale(1)}}
.hala-lightbox-foot{text-align:center;min-width:0}
.hala-image-caption{font:400 .85rem/1.5 system-ui;color:#e6d5b8;margin:0 0 10px}
.hala-thumbs{display:flex;justify-content:center;gap:7px;overflow-x:auto;padding:4px}
.hala-lightbox .hala-thumbs button{border-radius:5px;width:clamp(38px,7vw,76px);height:clamp(40px,5vw,56px);min-width:0;min-height:0;padding:2px;flex:0 0 auto;opacity:.65}
.hala-thumbs button[aria-current=true]{opacity:1;border:2px solid #f0d27b}
.hala-thumbs img{display:block;width:100%;height:100%;object-fit:cover;border-radius:3px}
@media(max-width:760px){.halalove-gallery-extra{gap:6px;margin-top:6px}.hala-lightbox-stage{gap:5px;grid-template-columns:44px minmax(0,1fr) 44px}.hala-lightbox-shell{gap:8px;padding:12px}.hala-image-caption{font-size:.76rem}}
@media(prefers-reduced-motion:reduce){.hala-lightbox[open],.hala-lightbox-frame img.hala-fade{animation:none}}

/* Seven photos: balanced additional row, with uncropped full images in the popup. */
.halalove-gallery-extra{grid-template-columns:repeat(4,minmax(0,1fr))}.halalove-gallery-extra [data-hala-photo="6"] img{object-position:center 60%}
@media(max-width:760px){.halalove-gallery-extra{grid-template-columns:repeat(2,minmax(0,1fr))}.hala-thumbs{justify-content:flex-start}.hala-lightbox .hala-thumbs button{width:clamp(36px,12vw,52px)}}

/* Fit each original photo inside the full available viewport; no intrinsic grid sizing or clipping. */
.hala-lightbox{width:100%;height:100%;height:100dvh;max-width:none;max-height:none;overflow:hidden;background:#100d0c}
.hala-lightbox-shell{width:100%;max-width:none;height:100%;min-height:0;min-width:0;padding:12px 16px;gap:8px;grid-template-columns:minmax(0,1fr);grid-template-rows:auto minmax(0,1fr) auto}
.hala-lightbox-head{min-width:0}
.hala-lightbox-controls{display:flex;flex:none;align-items:center;gap:8px}
.hala-lightbox-stage{position:relative;display:block;min-width:0;min-height:0;width:100%;height:100%;overflow:visible}
.hala-lightbox-frame{position:absolute;inset:0;display:block;width:100%;height:100%;min-width:0;min-height:0;overflow:visible}
.hala-lightbox-frame img{position:absolute;inset:0;width:100%;height:100%;max-width:100%;max-height:100%;min-width:0;min-height:0;object-fit:contain;object-position:center;transform:none}
@keyframes halaPhotoIn{from{opacity:.35}to{opacity:1}}
.hala-lightbox-foot{min-height:0}
.hala-lightbox .hala-thumbs button{width:clamp(36px,7vw,70px);height:clamp(32px,5vw,50px)}
@media(max-width:760px){.hala-lightbox-shell{padding:6px 4px 8px;gap:6px}.hala-lightbox-head{padding:0 5px;gap:5px}.hala-lightbox-head strong{font-size:1.3rem}.hala-lightbox-head small{font-size:.58rem}.hala-lightbox-controls{gap:4px}.hala-lightbox button:not(.hala-open-all):not([data-hala-thumb]){min-width:40px;min-height:40px}.hala-counter{font-size:.75rem;white-space:nowrap}.hala-image-caption{margin:0 8px 4px;font-size:.72rem}.hala-lightbox .hala-thumbs button{width:clamp(34px,12vw,48px);height:34px}.hala-thumbs{gap:4px;justify-content:center;padding:2px}}
@media(max-height:440px){.hala-lightbox-shell{padding:4px;gap:4px}.hala-lightbox-head small,.hala-image-caption{display:none}.hala-lightbox .hala-thumbs button{height:25px}.hala-lightbox-head strong{font-size:1.15rem}}

/* Cinematic two-layer dissolve: preserve the full photo bounds while fading. */
.hala-lightbox-frame #hala-previous-photo{opacity:0;pointer-events:none;z-index:0}
.hala-lightbox-frame #hala-full-photo{opacity:1;z-index:1}
.hala-lightbox-frame #hala-full-photo.hala-fade{animation:halaDissolveIn 1.25s cubic-bezier(.42,0,.58,1) both;will-change:opacity}
.hala-lightbox-frame #hala-previous-photo.hala-fade-out{animation:halaDissolveOut 1.25s cubic-bezier(.42,0,.58,1) both;will-change:opacity}
@keyframes halaDissolveIn{from{opacity:0}to{opacity:1}}
@keyframes halaDissolveOut{from{opacity:1}to{opacity:0}}
/* A gentle opacity-only transition also works with reduced-motion preferences. */
@media(prefers-reduced-motion:reduce){.hala-lightbox-frame #hala-full-photo.hala-fade,.hala-lightbox-frame #hala-previous-photo.hala-fade-out{animation-duration:.85s;will-change:auto}}

/* HalaLove: editorial introduction, gallery, then consultation. */
.halalove-grid{grid-template-columns:minmax(0,1fr);gap:clamp(20px,3vw,36px);align-items:start;max-width:980px}
.halalove-copy{min-width:0;text-align:center;max-width:780px;margin:0 auto}
.halalove-copy .halalove-description{max-width:720px;margin-left:auto;margin-right:auto}
.halalove-cta-block{text-align:center;min-width:0}
.halalove-cta-block .halalove-actions{justify-content:center;margin-top:0}
.halalove-cta-block .halalove-note{max-width:720px;margin-left:auto;margin-right:auto}
@media(max-width:760px){.halalove-grid{gap:22px}.halalove-copy{text-align:left;margin:0;max-width:100%}.halalove-copy .halalove-description{margin-bottom:0}.halalove-cta-block{text-align:left}.halalove-cta-block .halalove-actions{width:100%;display:flex}.halalove-cta-block .halalove-actions .btn{width:100%;justify-content:center;text-align:center;display:flex;align-items:center;gap:8px}}
/* Mobile portrait: intrinsic 4:3 photograph, flexible copy, no crop or overlap. */
@media(max-width:760px) and (orientation:portrait){
 .header-over-hero + main .hero-stage.hero-group-photo{display:flex;flex-direction:column;align-items:stretch;justify-content:flex-start;min-height:100vh;min-height:100svh;padding:84px 0 64px;gap:0;background:linear-gradient(180deg,#211810 0%,#36271d 55%,#3b2a1f 100%)}
 .hero-group-photo .hero-inner{order:0;flex:1 0 auto;display:flex;align-items:center;justify-content:center;padding:12px 0 20px;min-width:0;width:calc(100% - 32px)}
 .hero-group-photo .hero-landscape{order:1;position:relative;inset:auto;z-index:0;flex:0 0 auto;width:100%;height:75vw;aspect-ratio:4/3;overflow:visible;background:#3b2a1f;pointer-events:none}
 .hero-group-photo .hero-slide{top:0;bottom:auto;left:0;width:100%;height:100%;object-fit:contain;object-position:center;filter:brightness(.98) saturate(.96)}
 .hero-group-photo .hero-landscape:after{inset:0;height:100%;background:linear-gradient(180deg,#3b2a1f80 0%,#3b2a1f00 8%);pointer-events:none;transform:translate3d(0,var(--hero-shift,0px),0)}
 .hero-group-photo .hero-kicker{margin-bottom:12px}
 .hero-group-photo h1{font-size:clamp(1.9rem,8.1vw,3.2rem);line-height:1.1}
 .hero-group-photo .hero-intro p{font-size:clamp(.88rem,3.5vw,1rem);line-height:1.5;margin:12px auto 15px}
 .hero-group-photo .actions{gap:8px}
 .hero-group-photo .actions .btn{padding:10px 12px;min-height:44px}
 .hero-group-photo .scroll-cue{bottom:9px}
 .hero-group-photo .hero-caption{left:12px;right:auto;bottom:12px;max-width:36%;padding:0;background:transparent;font-size:.62rem;line-height:1.4}
}
@media(max-width:360px) and (orientation:portrait){
 .hero-group-photo .hero-inner{width:calc(100% - 24px);padding:8px 0 16px}
 .hero-group-photo .hero-kicker{letter-spacing:.08em;padding:6px 10px}
 .hero-group-photo .actions .btn{font-size:.75rem;padding:9px 10px}
}
@media(max-width:760px) and (orientation:portrait) and (prefers-reduced-motion:reduce){
 .hero-group-photo .hero-landscape:after{transform:none}
}

/* Umroh Privé mirrors the HalaLove gallery layout while keeping its original dark branding. */
#umroh-prive .prive-grid{grid-template-columns:minmax(0,1fr);gap:clamp(20px,3vw,36px);align-items:start;max-width:980px}
#umroh-prive .prive-copy{min-width:0;text-align:center;max-width:780px;margin:0 auto}
#umroh-prive .prive-description{margin-left:auto;margin-right:auto}
#umroh-prive .prive-features{justify-content:center;margin-bottom:0}
#umroh-prive .prive-inquiry{text-align:center;min-width:0;padding-top:0;border:0}
#umroh-prive .prive-inquiry h3{margin-bottom:14px}
#umroh-prive .halalove-photo img.image-unavailable{object-fit:contain;color:var(--brown);padding:12px}
@media(max-width:760px){#umroh-prive .prive-grid{gap:22px}#umroh-prive .prive-copy{margin:0;max-width:100%;text-align:left}#umroh-prive .prive-features{justify-content:flex-start}#umroh-prive .prive-inquiry{text-align:left}#umroh-prive .prive-inquiry .btn{width:100%;display:flex;align-items:center;justify-content:center;text-align:center;min-height:44px}}
.hala-lightbox-frame #prive-previous-photo{opacity:0;pointer-events:none;z-index:0}
.hala-lightbox-frame #prive-full-photo{opacity:1;z-index:1}
.hala-lightbox-frame #prive-full-photo.hala-fade{animation:halaDissolveIn 1.25s cubic-bezier(.42,0,.58,1) both;will-change:opacity}
.hala-lightbox-frame #prive-previous-photo.hala-fade-out{animation:halaDissolveOut 1.25s cubic-bezier(.42,0,.58,1) both;will-change:opacity}
@media(prefers-reduced-motion:reduce){.hala-lightbox-frame #prive-full-photo.hala-fade,.hala-lightbox-frame #prive-previous-photo.hala-fade-out{animation-duration:.85s;will-change:auto}}
@media(max-width:760px){#prive-lightbox .hala-lightbox-head strong{font-size:clamp(1rem,4.4vw,1.3rem)}#prive-lightbox button[data-prive-thumb]{min-width:0;min-height:0}}

/* Public conversion polish: preserve existing photography and referral destinations. */
.gallery-fallback{min-height:0;display:block}.gallery-fallback h4{font-size:1.25rem}.gallery-fallback p{font-size:1rem}.gallery-fallback-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:12px}.gallery-fallback-actions .btn{min-height:44px}
.program-card{border-radius:16px}.program-content{min-width:0}.program-media{aspect-ratio:4/5;background:#f1e6d2}.program-media .program-photo{object-fit:contain}.program-card:hover .program-photo{transform:none}.program-content h3{overflow-wrap:anywhere}.program-content .package-actions .btn{min-height:46px;text-align:center;justify-content:center}.package-price strong{font-variant-numeric:tabular-nums;overflow-wrap:anywhere}.hala-open-all{min-height:44px;font-size:.9rem}.planner-fields label{font-size:.88rem}.planner-fields input,.planner-fields select{font-size:16px;min-height:46px}.planner-submit{min-height:48px}
@media(max-width:760px){.header-over-hero + main .hero-stage{padding-top:calc(71px + 28px)}.hero-intro .actions{display:grid;grid-template-columns:minmax(0,1fr);max-width:340px;margin:0 auto;gap:9px}.hero-intro .actions .btn,.hero-group-photo .actions .btn{min-height:48px;font-size:15px;padding:12px;justify-content:center;white-space:normal}.hero-intro p,.hero-group-photo .hero-intro p{font-size:1rem;line-height:1.6}.hero-group-photo .hero-caption{font-size:.73rem;max-width:44%}.section{padding:50px 0}.program-content .package-actions{grid-template-columns:minmax(0,1fr);gap:8px}.program-content .package-actions .btn{font-size:15px;width:100%}.program-content .package-price strong{font-size:clamp(22px,6vw,30px)}.gallery-fallback-actions .btn{flex:1 1 130px}.planner-fields{grid-template-columns:minmax(0,1fr)}.planner-submit{width:100%}}
@media(prefers-reduced-motion:reduce){.hero-slide-second{animation:none;opacity:0;will-change:auto}.hero-slide-first.image-unavailable + .hero-slide-second{opacity:1}.hero-slide-second.image-unavailable{opacity:0}.hala-lightbox-frame #prive-full-photo.hala-fade,.hala-lightbox-frame #prive-previous-photo.hala-fade-out{animation:none}}

/* Stop compositor work when the hero is not on screen. Keep the original dissolve and parallax when visible. */
.hero-stage.hero-motion-paused .hero-slide-second{animation-play-state:paused;will-change:auto}
</style>@include('partials.public-shell-styles')</head><body>
@php
$site=AzzuraSite::all();
$referralContact=AzzuraReferral::contact();
$hello=AzzuraReferral::wa('Assalamu’alaikum, saya ingin berkonsultasi mengenai program perjalanan Azzura Tour & Travel.');
$kaaba='https://upload.wikimedia.org/wikipedia/commons/4/42/Kaaba%2C_Masjid_Al_Haram%2C_Mecca.jpg';
$medina='https://upload.wikimedia.org/wikipedia/commons/thumb/0/05/Masjid_al-Nabawi_2024_%284%29.jpg/1280px-Masjid_al-Nabawi_2024_%284%29.jpg';
$logo=$site['logo_image']?'/images/'.$site['logo_image']:require resource_path('data/default-logo.php');
$haji='https://upload.wikimedia.org/wikipedia/commons/1/10/Al-Kaaba_in_Mecca.jpg';
$hasJamaahHero=is_file(public_path('images/makkah.webp')) && is_file(public_path('images/madinah.webp'));
$programs=AzzuraCms::published('program');
$today=(new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
@endphp
@include('partials.public-header')
<main id="main">
<section class="hero" aria-labelledby="hero-title"><div class="hero-stage{{ $hasJamaahHero ? ' hero-group-photo' : '' }}" id="hero-stage"><div class="hero-landscape" aria-hidden="true">@if($hasJamaahHero)<img class="hero-panorama hero-slide hero-slide-first" src="/images/madinah.webp" srcset="/images/madinah-960.webp 960w, /images/madinah.webp 1920w" sizes="100vw" alt="" width="1920" height="1440" fetchpriority="high"><img class="hero-panorama hero-slide hero-slide-second" src="/images/makkah.webp" srcset="/images/makkah-960.webp 960w, /images/makkah.webp 1920w" sizes="100vw" alt="" width="1920" height="1440" fetchpriority="low" decoding="async">@else<img class="hero-panorama" src="/images/{{ $site['hero_image'] }}" alt="" width="1672" height="941" fetchpriority="high">@endif</div><div class="wrap hero-inner"><div class="hero-intro"><div class="hero-kicker">{{ $site['hero_kicker'] }}</div><h1 id="hero-title">{{ $site['hero_title'] }}<br><em>{{ $site['hero_accent'] }}</em></h1><p>{{ $site['hero_lead'] }}<br>{{ $site['hero_description'] }}</p><div class="actions"><a class="btn primary" href="#program">{{ $site['hero_cta'] }} <span aria-hidden="true">→</span></a><a class="btn outline" href="{{ $hello }}" target="_blank" rel="noopener">Konsultasi WhatsApp <span aria-hidden="true">↗</span></a></div>@if($referralContact)<div style="display:inline-flex;flex-wrap:wrap;align-items:center;gap:8px;padding:10px 14px;margin:12px 0;background:rgba(35,25,17,.78);border:1px solid #d7bd8d;border-radius:10px;color:#fff"><span style="font-size:12px;color:#f1d9ac">DUTA BAITULLAH</span><strong>{{ $referralContact->name }}</strong><a href="{{ $hello }}" style="color:#fff;text-decoration:underline" target="_blank" rel="noopener noreferrer">Hubungi Duta ↗</a></div>@endif<a class="hero-ppiu" href="/tentang-kami#legalitas" aria-label="Informasi legalitas PPIU 91204112005570002"><svg class="ppiu-icon" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4.5 6v5.5c0 4.1 2.7 7.5 7.5 9.5 4.8-2 7.5-5.4 7.5-9.5V6L12 3Z"/><path d="M8 12h8M12 8v8"/></svg><span>No. PPIU <strong>91204112005570002</strong></span></a></div></div><a class="scroll-cue" href="#program" aria-label="Lihat program perjalanan">↓</a><span class="hero-caption">{{ $hasJamaahHero?'Dokumentasi jamaah Azzura · Makkah & Madinah':$site['hero_caption'] }}</span><span class="image-note" hidden>Dokumentasi foto tidak tersedia saat ini.</span></div></section>
<section class="section programs" id="program"><div class="wrap"><div class="section-heading"><span class="eyebrow">Program perjalanan</span><h2>{{ $site['program_title'] }}</h2><p>{{ $site['program_description'] }}</p></div><div class="program-grid">
@forelse($programs as $slug=>$p)
@php $past=$p['departure'] < $today; $price=min($p['prices']); @endphp
<article class="program-card">
<a class="program-media" href="{{ url('/program/'.$slug) }}" aria-label="Lihat detail {{ $p['name'] }}"><img class="program-photo" src="/images/{{ $p['poster'] }}" @if(in_array($p['poster'],['nisfu-syaban.webp','itikaf-tanah-suci.webp','garuda-november.webp'],true)&&is_file(public_path('images/'.str_replace('.webp','-640.webp',$p['poster'])))) srcset="/images/{{ str_replace('.webp','-640.webp',$p['poster']) }} 640w, /images/{{ $p['poster'] }} {{ getimagesize(public_path('images/'.$p['poster']))[0] }}w" sizes="(max-width: 760px) calc(100vw - 36px), (max-width: 1020px) 46vw, 380px" @endif alt="Brosur {{ $p['name'] }}" loading="lazy" decoding="async" width="1101" height="1376"></a>
<div class="program-content"><span class="package-status{{ $past ? ' is-past' : '' }}">{{ $past ? 'Jadwal telah berlalu' : 'Jadwal sesuai brosur' }}</span><h3>{{ $p['name'] }}</h3><div class="package-date">{{ $p['dates'] }} <span>·</span> {{ $p['duration'] }}</div><div class="program-meta"><span>Maskapai</span><strong>{{ $p['airline'] }}</strong>@if(!empty($p['origin']))<span>Keberangkatan</span><strong>{{ $p['origin'] }}</strong>@endif<span>Hotel</span><strong>{{ $p['hotel_class'] ?? (in_array($slug,['nisfu-syaban','itikaf-tanah-suci','garuda-november']) ? 'Bintang 3' : 'Konsultasikan') }}</strong></div><div class="package-price"><small>{{ $past ? 'Harga pada brosur lama' : 'Mulai dari' }}</small><strong>Rp {{ number_format($price,0,',','.') }}</strong></div><div class="package-actions"><a class="btn brown" href="{{ url('/program/'.$slug) }}">Lihat Detail →</a><a class="btn primary" href="{{ AzzuraReferral::wa($past ? 'Assalamu’alaikum, mohon informasi jadwal terbaru '.$p['name'].' Azzura Tour.' : 'Assalamu’alaikum, saya tertarik dengan '.$p['name'].'. Mohon informasi jadwal dan ketersediaannya.',$slug) }}" target="_blank" rel="noopener">{{ $past ? 'Tanya Jadwal Baru' : 'WhatsApp' }}</a></div>@if(!empty($p['note']))<small class="package-note">Informasi tambahan tersedia di detail program.</small>@endif</div></article>
@empty<p>Program sedang diperbarui. Silakan konsultasikan jadwal kepada Azzura.</p>@endforelse
</div><div style="text-align:center;margin:25px 0"><a class="btn brown" href="/program">Lihat Semua Program →</a></div><p class="section-note">Harga dan jadwal mengacu pada brosur. Konfirmasikan ketersediaan, durasi, dan ketentuan kepada tim Azzura.</p></div></section>
<section class="section halalove" id="halalove" aria-labelledby="halalove-title">
<div class="wrap halalove-grid">
<div class="halalove-copy">
<span class="eyebrow">Program spesial Azzura</span>
<h2 id="halalove-title">HALALOVE <span>by AzzuraTour</span></h2>
<p class="halalove-tagline" lang="en">{{ $site['halalove_tagline'] }}</p>
<p class="halalove-description">{{ $site['halalove_description'] }}</p>
</div>
<div class="halalove-gallery-block">
<div class="halalove-gallery" aria-label="Galeri dokumentasi HalaLove di Makkah"><a class="halalove-photo halalove-photo-main" href="/images/halalove-2.webp" target="_blank" rel="noopener" data-hala-photo="0" aria-label="Lihat foto HalaLove 1 dari 7"><img src="/images/halalove-2-800.webp" srcset="/images/halalove-2-800.webp 600w, /images/halalove-2.webp 960w" sizes="(max-width: 760px) 45vw, 26vw" width="600" height="800" loading="lazy" decoding="async" alt="Pasangan dan keluarga berfoto di depan Ka'bah"><span class="hala-expand" aria-hidden="true">↗</span></a>
<a class="halalove-photo" href="/images/halalove-1.webp" target="_blank" rel="noopener" data-hala-photo="1" aria-label="Lihat foto HalaLove 2 dari 7"><img src="/images/halalove-1-800.webp" srcset="/images/halalove-1-800.webp 800w, /images/halalove-1.webp 1280w" sizes="(max-width: 760px) 45vw, 26vw" width="800" height="600" loading="lazy" decoding="async" alt="Foto pasangan dengan keluarga di Masjidil Haram"><span class="hala-expand" aria-hidden="true">↗</span></a>
<a class="halalove-photo" href="/images/halalove-3.webp" target="_blank" rel="noopener" data-hala-photo="2" aria-label="Lihat foto HalaLove 3 dari 7"><img src="/images/halalove-3-800.webp" srcset="/images/halalove-3-800.webp 800w, /images/halalove-3.webp 1280w" sizes="(max-width: 760px) 45vw, 26vw" width="800" height="600" loading="lazy" decoding="async" alt="Dokumentasi pasangan dan rombongan keluarga di depan Ka'bah"><span class="hala-expand" aria-hidden="true">↗</span></a></div>
<div class="halalove-gallery-extra"><a class="halalove-photo" href="/images/halalove-4.webp" target="_blank" rel="noopener" data-hala-photo="3" aria-label="Lihat foto HalaLove 4 dari 7"><img src="/images/halalove-4-800.webp" srcset="/images/halalove-4-800.webp 800w, /images/halalove-4.webp 1600w" sizes="(max-width: 760px) 45vw, 26vw" width="800" height="600" loading="lazy" decoding="async" alt="Pasangan membawa hiasan pernikahan di depan Ka'bah bersama rombongan"><span class="hala-expand" aria-hidden="true">↗</span></a>
<a class="halalove-photo" href="/images/halalove-5.webp" target="_blank" rel="noopener" data-hala-photo="4" aria-label="Lihat foto HalaLove 5 dari 7"><img src="/images/halalove-5-800.webp" srcset="/images/halalove-5-800.webp 800w, /images/halalove-5.webp 1600w" sizes="(max-width: 760px) 45vw, 26vw" width="800" height="600" loading="lazy" decoding="async" alt="Pasangan dengan hiasan bunga berfoto di Masjidil Haram"><span class="hala-expand" aria-hidden="true">↗</span></a>
<a class="halalove-photo" href="/images/halalove-6.webp" target="_blank" rel="noopener" data-hala-photo="5" aria-label="Lihat foto HalaLove 6 dari 7"><img src="/images/halalove-6-800.webp" srcset="/images/halalove-6-800.webp 800w, /images/halalove-6.webp 1280w" sizes="(max-width: 760px) 45vw, 26vw" width="800" height="450" loading="lazy" decoding="async" alt="Foto pasangan dan rombongan di depan Ka'bah"><span class="hala-expand" aria-hidden="true">↗</span></a>
<a class="halalove-photo" href="/images/halalove-7.webp" target="_blank" rel="noopener" data-hala-photo="6" aria-label="Lihat foto HalaLove 7 dari 7"><img src="/images/halalove-7-800.webp" srcset="/images/halalove-7-800.webp 600w, /images/halalove-7.webp 960w" sizes="(max-width: 760px) 45vw, 13vw" width="600" height="800" loading="lazy" decoding="async" alt="Pasangan dan keluarga memperlihatkan cincin di depan Ka'bah"><span class="hala-expand" aria-hidden="true">↗</span></a></div>
<div class="halalove-gallery-caption"><span>✦</span> Dokumentasi HalaLove di Makkah <button type="button" class="hala-open-all" hidden>Lihat 7 Foto ↗</button></div>
</div>
<dialog class="hala-lightbox" id="hala-lightbox" aria-label="Galeri foto HalaLove" aria-modal="true">
<div class="hala-lightbox-shell"><div class="hala-lightbox-head"><div><strong>HalaLove</strong><small>by AzzuraTour</small></div><div class="hala-lightbox-controls"><button type="button" class="hala-prev" aria-label="Foto sebelumnya">‹</button><span class="hala-counter" aria-live="polite">1 / 7</span><button type="button" class="hala-next" aria-label="Foto berikutnya">›</button><button class="hala-close" type="button" aria-label="Tutup galeri">×</button></div></div>
<div class="hala-lightbox-stage"><div class="hala-lightbox-frame"><img id="hala-previous-photo" alt="" aria-hidden="true"><img id="hala-full-photo" alt=""></div></div>
<div class="hala-lightbox-foot"><p class="hala-image-caption"></p><div class="hala-thumbs" aria-label="Pilih foto"><button type="button" data-hala-thumb="0" aria-label="Foto 1 dari 7"><img src="/images/halalove-2-800.webp" alt="" loading="lazy"></button><button type="button" data-hala-thumb="1" aria-label="Foto 2 dari 7"><img src="/images/halalove-1-800.webp" alt="" loading="lazy"></button><button type="button" data-hala-thumb="2" aria-label="Foto 3 dari 7"><img src="/images/halalove-3-800.webp" alt="" loading="lazy"></button><button type="button" data-hala-thumb="3" aria-label="Foto 4 dari 7"><img src="/images/halalove-4-800.webp" alt="" loading="lazy"></button><button type="button" data-hala-thumb="4" aria-label="Foto 5 dari 7"><img src="/images/halalove-5-800.webp" alt="" loading="lazy"></button><button type="button" data-hala-thumb="5" aria-label="Foto 6 dari 7"><img src="/images/halalove-6-800.webp" alt="" loading="lazy"></button><button type="button" data-hala-thumb="6" aria-label="Foto 7 dari 7"><img src="/images/halalove-7-800.webp" alt="" loading="lazy"></button></div></div></div>
</dialog>
<div class="halalove-cta-block">
<div class="halalove-actions"><a class="btn brown" href="{{ AzzuraReferral::wa('Assalamu’alaikum, saya tertarik dengan program HALALOVE by AzzuraTour. Mohon informasi konsep perjalanan pernikahan Islami di Makkah, persyaratan, jadwal dan biaya.') }}" target="_blank" rel="noopener">{{ $site['halalove_cta'] }} <span aria-hidden="true">↗</span></a></div>
<p class="halalove-note">{{ $site['halalove_note'] }}</p>
</div>
</div></section>
<section class="section prive" id="umroh-prive" aria-labelledby="prive-title">
<div class="wrap prive-grid">
<div class="prive-copy">
<span class="eyebrow">Program eksklusif Azzura</span>
<h2 id="prive-title">UMROH PRIVÉ <span>by AzzuraTour</span></h2>
<p class="prive-description">{{ $site['prive_description'] }}</p>
<p class="prive-tagline" lang="en">{{ $site['prive_tagline'] }}</p>
<div class="prive-features"><span>{{ $site['prive_feature1'] }}</span><span>{{ $site['prive_feature2'] }}</span><span>{{ $site['prive_feature3'] }}</span></div>
</div>
<div class="halalove-gallery-block"><div class="halalove-gallery" aria-label="Galeri dokumentasi Umroh Privé"><a class="halalove-photo halalove-photo-main" href="https://www.dropbox.com/scl/fi/lu76g6nlxco9hx4o9lzsh/WhatsApp-Image-2026-12-09-at-17.50.59.jpeg?rlkey=hsojvdet3s6ht6745hyuf07xw&amp;raw=1" target="_blank" rel="noopener noreferrer" data-prive-photo="0" aria-label="Lihat foto Umroh Privé 1 dari 7"><img src="https://www.dropbox.com/scl/fi/lu76g6nlxco9hx4o9lzsh/WhatsApp-Image-2026-12-09-at-17.50.59.jpeg?rlkey=hsojvdet3s6ht6745hyuf07xw&amp;raw=1" loading="lazy" decoding="async" referrerpolicy="no-referrer" alt="Dokumentasi Umroh Privé Azzura, foto 1"><span class="hala-expand" aria-hidden="true">↗</span></a>
<a class="halalove-photo" href="https://www.dropbox.com/scl/fi/8ynymv5rwvngxynwbmeg8/WhatsApp-Image-2026-12-09-at-17.50.28.jpeg?rlkey=xm42mwmcpb1bjj363y7owrw80&amp;raw=1" target="_blank" rel="noopener noreferrer" data-prive-photo="1" aria-label="Lihat foto Umroh Privé 2 dari 7"><img src="https://www.dropbox.com/scl/fi/8ynymv5rwvngxynwbmeg8/WhatsApp-Image-2026-12-09-at-17.50.28.jpeg?rlkey=xm42mwmcpb1bjj363y7owrw80&amp;raw=1" loading="lazy" decoding="async" referrerpolicy="no-referrer" alt="Dokumentasi Umroh Privé Azzura, foto 2"><span class="hala-expand" aria-hidden="true">↗</span></a>
<a class="halalove-photo" href="https://www.dropbox.com/scl/fi/6p543mnxzgropgtt3o3l8/WhatsApp-Image-2026-12-09-at-17.49.34.jpeg?rlkey=ptsoohv50zr8wzc5lxuetcfmz&amp;raw=1" target="_blank" rel="noopener noreferrer" data-prive-photo="2" aria-label="Lihat foto Umroh Privé 3 dari 7"><img src="https://www.dropbox.com/scl/fi/6p543mnxzgropgtt3o3l8/WhatsApp-Image-2026-12-09-at-17.49.34.jpeg?rlkey=ptsoohv50zr8wzc5lxuetcfmz&amp;raw=1" loading="lazy" decoding="async" referrerpolicy="no-referrer" alt="Dokumentasi Umroh Privé Azzura, foto 3"><span class="hala-expand" aria-hidden="true">↗</span></a></div>
<div class="halalove-gallery-extra"><a class="halalove-photo" href="https://www.dropbox.com/scl/fi/jedxwsyfo5xm3spknsirn/WhatsApp-Image-2026-12-09-at-17.49.13.jpeg?rlkey=ofe7i9ybofuams00rw5kc1dq7&amp;raw=1" target="_blank" rel="noopener noreferrer" data-prive-photo="3" aria-label="Lihat foto Umroh Privé 4 dari 7"><img src="https://www.dropbox.com/scl/fi/jedxwsyfo5xm3spknsirn/WhatsApp-Image-2026-12-09-at-17.49.13.jpeg?rlkey=ofe7i9ybofuams00rw5kc1dq7&amp;raw=1" loading="lazy" decoding="async" referrerpolicy="no-referrer" alt="Dokumentasi Umroh Privé Azzura, foto 4"><span class="hala-expand" aria-hidden="true">↗</span></a>
<a class="halalove-photo" href="https://www.dropbox.com/scl/fi/uivqrcr645285x684rm27/WhatsApp-Image-2026-12-09-at-17.48.03.jpeg?rlkey=9ch9xdaetx64avrhxupibd2mn&amp;raw=1" target="_blank" rel="noopener noreferrer" data-prive-photo="4" aria-label="Lihat foto Umroh Privé 5 dari 7"><img src="https://www.dropbox.com/scl/fi/uivqrcr645285x684rm27/WhatsApp-Image-2026-12-09-at-17.48.03.jpeg?rlkey=9ch9xdaetx64avrhxupibd2mn&amp;raw=1" loading="lazy" decoding="async" referrerpolicy="no-referrer" alt="Dokumentasi Umroh Privé Azzura, foto 5"><span class="hala-expand" aria-hidden="true">↗</span></a>
<a class="halalove-photo" href="https://www.dropbox.com/scl/fi/jz5rwzo8y4b2bkl2dgeru/WhatsApp-Image-2026-12-09-at-17.47.45.jpeg?rlkey=zswzy3a14hgrkl8m01l81gf97&amp;raw=1" target="_blank" rel="noopener noreferrer" data-prive-photo="5" aria-label="Lihat foto Umroh Privé 6 dari 7"><img src="https://www.dropbox.com/scl/fi/jz5rwzo8y4b2bkl2dgeru/WhatsApp-Image-2026-12-09-at-17.47.45.jpeg?rlkey=zswzy3a14hgrkl8m01l81gf97&amp;raw=1" loading="lazy" decoding="async" referrerpolicy="no-referrer" alt="Dokumentasi Umroh Privé Azzura, foto 6"><span class="hala-expand" aria-hidden="true">↗</span></a>
<a class="halalove-photo" href="https://www.dropbox.com/scl/fi/xkxxi8l3yllt1b5x3dws4/WhatsApp-Image-2026-12-09-at-17.47.13.jpeg?rlkey=ro33o4j0pa4fal5x8mcn9gcpo&amp;raw=1" target="_blank" rel="noopener noreferrer" data-prive-photo="6" aria-label="Lihat foto Umroh Privé 7 dari 7"><img src="https://www.dropbox.com/scl/fi/xkxxi8l3yllt1b5x3dws4/WhatsApp-Image-2026-12-09-at-17.47.13.jpeg?rlkey=ro33o4j0pa4fal5x8mcn9gcpo&amp;raw=1" loading="lazy" decoding="async" referrerpolicy="no-referrer" alt="Dokumentasi Umroh Privé Azzura, foto 7"><span class="hala-expand" aria-hidden="true">↗</span></a></div>
<div class="halalove-gallery-caption"><span>✦</span> Dokumentasi Umroh Privé <button type="button" class="hala-open-all" hidden>Lihat 7 Foto ↗</button></div></div>
<dialog class="hala-lightbox" id="prive-lightbox" aria-label="Galeri foto Umroh Privé" aria-modal="true">
<div class="hala-lightbox-shell"><div class="hala-lightbox-head"><div><strong>Umroh Privé</strong><small>by AzzuraTour</small></div><div class="hala-lightbox-controls"><button type="button" class="hala-prev" aria-label="Foto sebelumnya">‹</button><span class="hala-counter" aria-live="polite">1 / 7</span><button type="button" class="hala-next" aria-label="Foto berikutnya">›</button><button class="hala-close" type="button" aria-label="Tutup galeri">×</button></div></div>
<div class="hala-lightbox-stage"><div class="hala-lightbox-frame"><img id="prive-previous-photo" referrerpolicy="no-referrer" alt="" aria-hidden="true"><img id="prive-full-photo" referrerpolicy="no-referrer" alt=""></div></div>
<div class="hala-lightbox-foot"><p class="hala-image-caption"></p><div class="hala-thumbs" aria-label="Pilih foto"><button type="button" data-prive-thumb="0" aria-label="Foto 1 dari 7"><img src="https://www.dropbox.com/scl/fi/lu76g6nlxco9hx4o9lzsh/WhatsApp-Image-2026-12-09-at-17.50.59.jpeg?rlkey=hsojvdet3s6ht6745hyuf07xw&amp;raw=1" referrerpolicy="no-referrer" alt="" loading="lazy"></button><button type="button" data-prive-thumb="1" aria-label="Foto 2 dari 7"><img src="https://www.dropbox.com/scl/fi/8ynymv5rwvngxynwbmeg8/WhatsApp-Image-2026-12-09-at-17.50.28.jpeg?rlkey=xm42mwmcpb1bjj363y7owrw80&amp;raw=1" referrerpolicy="no-referrer" alt="" loading="lazy"></button><button type="button" data-prive-thumb="2" aria-label="Foto 3 dari 7"><img src="https://www.dropbox.com/scl/fi/6p543mnxzgropgtt3o3l8/WhatsApp-Image-2026-12-09-at-17.49.34.jpeg?rlkey=ptsoohv50zr8wzc5lxuetcfmz&amp;raw=1" referrerpolicy="no-referrer" alt="" loading="lazy"></button><button type="button" data-prive-thumb="3" aria-label="Foto 4 dari 7"><img src="https://www.dropbox.com/scl/fi/jedxwsyfo5xm3spknsirn/WhatsApp-Image-2026-12-09-at-17.49.13.jpeg?rlkey=ofe7i9ybofuams00rw5kc1dq7&amp;raw=1" referrerpolicy="no-referrer" alt="" loading="lazy"></button><button type="button" data-prive-thumb="4" aria-label="Foto 5 dari 7"><img src="https://www.dropbox.com/scl/fi/uivqrcr645285x684rm27/WhatsApp-Image-2026-12-09-at-17.48.03.jpeg?rlkey=9ch9xdaetx64avrhxupibd2mn&amp;raw=1" referrerpolicy="no-referrer" alt="" loading="lazy"></button><button type="button" data-prive-thumb="5" aria-label="Foto 6 dari 7"><img src="https://www.dropbox.com/scl/fi/jz5rwzo8y4b2bkl2dgeru/WhatsApp-Image-2026-12-09-at-17.47.45.jpeg?rlkey=zswzy3a14hgrkl8m01l81gf97&amp;raw=1" referrerpolicy="no-referrer" alt="" loading="lazy"></button><button type="button" data-prive-thumb="6" aria-label="Foto 7 dari 7"><img src="https://www.dropbox.com/scl/fi/xkxxi8l3yllt1b5x3dws4/WhatsApp-Image-2026-12-09-at-17.47.13.jpeg?rlkey=ro33o4j0pa4fal5x8mcn9gcpo&amp;raw=1" referrerpolicy="no-referrer" alt="" loading="lazy"></button></div></div></div>
</dialog>
<div class="prive-inquiry"><h3>{{ $site['prive_headline'] }}</h3><a class="btn primary" href="{{ AzzuraReferral::wa('Assalamu’alaikum, saya tertarik dengan UMROH PRIVÉ by AzzuraTour. Saya ingin berkonsultasi mengenai jadwal, akomodasi dan layanan perjalanan umroh yang personal.') }}" target="_blank" rel="noopener">{{ $site['prive_cta'] }} <span aria-hidden="true">↗</span></a></div>
</div></section>
<section class="section video-gallery" id="galeri" aria-labelledby="gallery-title">
<div class="wrap">
<div class="section-heading"><span class="eyebrow">Galeri Azzura</span><h2 id="gallery-title">{{ $site['gallery_title'] }}</h2><p>{{ $site['gallery_description'] }}</p></div>
@php
$galleryVideos = AzzuraCms::published('video');
$youtubeVideos = array_values(array_filter($galleryVideos, function($v) {
    return !empty($v['published']) && !empty($v['title']) && preg_match('~^[A-Za-z0-9_-]{11}$~', $v['youtube_id'] ?? '');
}));
$instagramPhotos = AzzuraCms::published('photo');
$instagramPhotos = array_values(array_filter($instagramPhotos, function($p) {
    return !empty($p['published']) && !empty($p['alt']) && preg_match('~^[A-Za-z0-9_-]+\.(webp|jpg|jpeg|png)$~i', $p['file'] ?? '') && AzzuraCms::imageExists($p['file']);
}));
@endphp
@if(count($youtubeVideos))
<div class="media-heading"><div class="media-label"><span class="media-platform youtube-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><rect x="1" y="4" width="22" height="16" rx="5"/><path d="M10 8l6 4-6 4z" fill="#fff"/></svg></span><div><h3>Video YouTube</h3><p>Dokumentasi perjalanan Azzura dalam video.</p></div></div></div>
<div class="video-gallery-grid">
@foreach($youtubeVideos as $video)
<article class="video-card"><div class="video-frame">
<button type="button" class="youtube-play" data-youtube-id="{{ $video['youtube_id'] }}" aria-label="Putar {{ $video['title'] }}"><img src="https://i.ytimg.com/vi/{{ $video['youtube_id'] }}/hqdefault.jpg" loading="lazy" decoding="async" fetchpriority="low" alt="" width="480" height="360"><span class="youtube-play-icon" aria-hidden="true">▶</span><span class="youtube-play-label">Putar video</span></button>
<noscript><a href="https://www.youtube.com/watch?v={{ $video['youtube_id'] }}" target="_blank" rel="noopener noreferrer">Tonton di YouTube</a></noscript>
</div><div class="video-copy"><h4>{{ $video['title'] }}</h4>@if(!empty($video['description']))<p>{{ $video['description'] }}</p>@endif<a class="media-external" href="https://www.youtube.com/watch?v={{ $video['youtube_id'] }}" target="_blank" rel="noopener noreferrer">Tonton di YouTube ↗</a></div></article>
@endforeach
</div>
@endif
<div class="media-heading instagram-heading"><div class="media-label"><span class="media-platform instagram-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/></svg></span><div><h3>Galeri Instagram</h3><p>{{ '@'.$site['instagram'] }}</p></div></div><a class="btn brown" href="https://www.instagram.com/{{ $site['instagram'] }}/" target="_blank" rel="noopener noreferrer">Lihat Instagram ↗</a></div>
@if(count($instagramPhotos))
<div class="instagram-grid">
@foreach($instagramPhotos as $photo)
@php $postUrl = preg_match('~^https://www\.instagram\.com/(?:p|reel)/[A-Za-z0-9_-]+/?$~', $photo['post_url'] ?? '') ? $photo['post_url'] : 'https://www.instagram.com/'.$site['instagram'].'/'; @endphp
<a class="instagram-photo" href="{{ $postUrl }}" target="_blank" rel="noopener noreferrer"><img src="/images/{{ $photo['file'] }}" alt="{{ $photo['alt'] }}" loading="lazy" decoding="async"><span aria-hidden="true">↗</span></a>
@endforeach
</div>
@else
<div class="media-empty gallery-fallback"><div><h4>Dokumentasi perjalanan Azzura</h4><p>Lihat galeri program di website atau kunjungi akun Instagram resmi.</p><div class="gallery-fallback-actions"><a class="btn brown" href="#halalove">Galeri HalaLove</a><a class="btn brown" href="#umroh-prive">Galeri Umroh Privé</a></div></div></div>
@endif
</div></section>
<section class="section services" id="layanan"><div class="wrap"><div class="section-heading"><span class="eyebrow">Layanan Azzura</span><h2>{{ $site['services_title'] }}</h2><p>{{ $site['services_description'] }}</p></div><div class="services-grid"><article class="service"><span class="service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 8l9-5 9 5v8l-9 5-9-5zM3 8l9 5 9-5M12 13v8"/></svg></span><h3>{{ $site['service1_title'] }}</h3><p>{{ $site['service1_text'] }}</p></article><article class="service"><span class="service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-14 5h4m2 0h4"/></svg></span><h3>{{ $site['service2_title'] }}</h3><p>{{ $site['service2_text'] }}</p></article><article class="service"><span class="service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 11a8 8 0 0 1-8 8H4l2-5a8 8 0 1 1 14-3zM8 10h8m-8 4h5"/></svg></span><h3>{{ $site['service3_title'] }}</h3><p>{{ $site['service3_text'] }}</p></article></div></div></section>

<section class="section about" id="tentang"><div class="wrap about-grid"><div class="about-media"><img src="/images/{{ $site['about_image'] }}" loading="lazy" alt="{{ $site['about_caption'] }}" @if($site['about_image']==='azzura-about.webp') class="about-portrait" width="960" height="1280" @endif><span>{{ $site['about_caption'] }}</span></div><div class="about-copy"><span class="eyebrow">Tentang kami</span><h2>Azzura Tour &amp; Travel</h2><p>{{ $site['about_description'] }}</p><div class="director"><span>Direktur Utama</span><strong>{{ $site['director'] }}</strong></div><div class="office"><span>Kantor Azzura</span><p>{{ $site['office'] }}</p></div><a class="btn brown" href="{{ $hello }}" target="_blank" rel="noopener">Hubungi Azzura <span aria-hidden="true">↗</span></a></div></div></section>
<section class="section contact" id="kontak"><div class="wrap contact-inner"><div class="contact-copy"><span class="eyebrow">Konsultasi perjalanan</span><h2>{{ $site['contact_title'] }}</h2><p>{{ $site['contact_description'] }}</p><a class="btn primary" href="{{ $hello }}" target="_blank" rel="noopener">Konsultasi WhatsApp ↗</a><a class="phone" href="tel:+{{ $site['whatsapp'] }}">{{ $site['phone_display'] }}</a></div><div class="wrap hero-planner-wrap">
<form class="hero-planner" id="journey-planner" action="https://wa.me/{{ AzzuraReferral::whatsapp() }}" method="get" target="_blank" rel="noopener">
<div class="planner-heading"><div><h2>Rencanakan perjalanan Anda</h2><p>Mulai dengan konsultasi program bersama tim Azzura.</p></div><span class="planner-note">{{ $site['service3_title'] }}</span></div>
<input type="hidden" name="text" id="journey-message" value="{{ AzzuraReferral::message('Assalamu’alaikum, saya ingin berkonsultasi mengenai program perjalanan Azzura Tour & Travel.') }}">
<div class="planner-fields">
<label for="journey-month">Keberangkatan<input type="month" id="journey-month" aria-label="Bulan keberangkatan yang diinginkan"></label>
<label for="journey-duration">Durasi<select id="journey-duration"><option value="">Fleksibel</option><option>7–10 hari</option><option>11–14 hari</option><option>Lebih dari 14 hari</option></select></label>
<label for="journey-type">Program<select id="journey-type"><option value="">Semua program</option><option>Umrah</option><option>Haji</option><option>Wisata Religi</option><option>HALALOVE</option><option>UMROH PRIVÉ</option></select></label>
<label for="journey-budget">Anggaran<select id="journey-budget"><option value="">Diskusikan dulu</option><option>Di bawah Rp 30 juta</option><option>Rp 30–50 juta</option><option>Di atas Rp 50 juta</option></select></label>
<button class="btn primary planner-submit" type="submit">Tanya Program <span aria-hidden="true">→</span></button>
</div><small class="planner-disclaimer">Pilihan ini adalah preferensi konsultasi, bukan jadwal, harga atau ketersediaan paket.</small>
</form>
<div style="margin:18px 0;text-align:center"><a class="btn brown" href="{{ $hello }}" target="_blank" rel="noopener noreferrer">Konsultasi WhatsApp ↗</a></div>
</div></div></section></main>
@include('partials.public-footer')<script>document.querySelectorAll('img').forEach(img=>{const unavailable=()=>{if(!img.getAttribute("src")&&!img.getAttribute("srcset"))return;img.classList.add('image-unavailable');if(img.classList.contains('hero-photo')||img.closest('.hero-jamaah-media')||(img.closest('.hero-landscape')&&!Array.from(img.closest('.hero-landscape').querySelectorAll('img')).some(photo=>photo!==img&&(!photo.complete||photo.naturalWidth>0)))){document.querySelector('.hero-caption').hidden=true;document.querySelector('.image-note').hidden=false;}};img.addEventListener('error',unavailable);if(img.complete&&img.naturalWidth===0&&(img.getAttribute("src")||img.getAttribute("srcset")))unavailable();});const planner=document.getElementById('journey-planner');planner.addEventListener('submit',()=>{const fields=[['Program','journey-type'],['Rencana keberangkatan','journey-month'],['Durasi','journey-duration'],['Anggaran','journey-budget']];const details=fields.map(([label,id])=>{const value=document.getElementById(id).value;return value?label+': '+value:''}).filter(Boolean);document.getElementById('journey-message').value=['Assalamu’alaikum, saya ingin berkonsultasi mengenai program Azzura Tour & Travel.',...details,'Mohon informasi pilihan program yang tersedia.'].join('\n')+@json(AzzuraReferral::suffix());});
(function(){
 const stage=document.getElementById('hero-stage');
 if(!stage)return;
 const photo=stage.querySelector('.hero-panorama');
 if(!photo)return;
 const reduced=window.matchMedia('(prefers-reduced-motion: reduce)');
 let ticking=false,visible=true;
 function syncMotion(){stage.classList.toggle("hero-motion-paused",!visible||document.hidden);}
 document.addEventListener("visibilitychange",()=>{syncMotion();if(!document.hidden)schedule();});
 function render(){
   ticking=false;
   if(reduced.matches){stage.style.removeProperty('--hero-shift');stage.classList.remove('is-parallax');return;}
   const rect=stage.getBoundingClientRect();
   if(rect.bottom<=0||rect.top>=window.innerHeight)return;
   const portraitGroup=stage.classList.contains('hero-group-photo')&&window.matchMedia('(max-width:760px) and (orientation:portrait)').matches;
   const maxShift=portraitGroup?12:rect.height*.055;
   const shift=Math.min(maxShift,Math.max(0,-rect.top*.20));
   stage.style.setProperty('--hero-shift',shift.toFixed(2)+'px');
   stage.classList.add('is-parallax');
 }
 function schedule(){if(!visible||document.hidden||ticking)return;ticking=true;window.requestAnimationFrame(render);}
 window.addEventListener('scroll',schedule,{passive:true});
 window.addEventListener('resize',schedule,{passive:true});
 if('IntersectionObserver' in window){const observer=new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;syncMotion();if(visible)schedule();else stage.classList.remove('is-parallax');});observer.observe(stage);}
 if(reduced.addEventListener)reduced.addEventListener('change',()=>{render();});
 else if(reduced.addListener)reduced.addListener(()=>{render();});
 schedule();
})();

document.querySelectorAll('.youtube-play').forEach(button=>button.addEventListener('click',function(){const id=button.getAttribute('data-youtube-id');if(!/^[A-Za-z0-9_-]{11}$/.test(id))return;const iframe=document.createElement('iframe');iframe.src='https://www.youtube-nocookie.com/embed/'+id+'?autoplay=1&rel=0';iframe.title=button.getAttribute('aria-label')||'Video YouTube';iframe.allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';iframe.referrerPolicy='strict-origin-when-cross-origin';iframe.allowFullscreen=true;button.parentNode.replaceChild(iframe,button);iframe.focus();}));
</script><script>
(function(){
 var box=document.getElementById('hala-lightbox'),links=Array.from(document.querySelectorAll('[data-hala-photo]')),openAll=document.querySelector('.hala-open-all');
 if(!box||typeof box.showModal!=='function'||!links.length)return;
 var pic=box.querySelector('#hala-full-photo'),previous=box.querySelector('#hala-previous-photo'),counter=box.querySelector('.hala-counter'),caption=box.querySelector('.hala-image-caption'),thumbs=Array.from(box.querySelectorAll('[data-hala-thumb]')),close=box.querySelector('.hala-close'),active=0,opener=null,oldOverflow='',request=0,touchX=0,touchY=0;
 function resetFade(){
  pic.classList.remove('hala-fade');previous.classList.remove('hala-fade-out');previous.removeAttribute('src');
 }
 function show(i,initial){
  active=(i+links.length)%links.length;
  var current=++request,link=links[active],alt=link.querySelector('img').alt;
  counter.textContent=(active+1)+' / '+links.length;caption.textContent=alt;
  thumbs.forEach(function(t,j){t.setAttribute('aria-current',String(j===active));});
  function apply(src){
   if(current!==request||!box.open)return;
   var old=pic.currentSrc||pic.getAttribute('src');
   resetFade();
   if(!initial&&old&&old!==src){
    previous.src=old;pic.src=src;pic.alt=alt;
    void previous.offsetWidth;void pic.offsetWidth;
    previous.classList.add('hala-fade-out');pic.classList.add('hala-fade');
   }else{pic.src=src;pic.alt=alt;}
  }
  var next=new Image();next.onload=function(){
   if(typeof next.decode==='function'){next.decode().then(function(){apply(next.src);},function(){apply(next.src);});}
   else apply(next.src);
  };
  next.onerror=function(){apply(link.querySelector('img').currentSrc||link.querySelector('img').src);};next.src=link.href;
 }
 function launch(i,trigger){
  opener=trigger;oldOverflow=document.body.style.overflow;resetFade();box.showModal();document.body.style.overflow='hidden';pic.src=links[i].querySelector('img').src;pic.alt=links[i].querySelector('img').alt;show(i,true);close.focus();
 }
 previous.addEventListener('animationend',function(e){if(e.animationName==='halaDissolveOut'){previous.classList.remove('hala-fade-out');previous.removeAttribute('src');}});
 links.forEach(function(link,i){link.addEventListener('click',function(e){if(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;e.preventDefault();launch(i,link);});});
 if(openAll){openAll.hidden=false;openAll.addEventListener('click',function(){launch(0,openAll);});}
 close.addEventListener('click',function(){box.close();});
 box.querySelector('.hala-prev').addEventListener('click',function(){show(active-1);});
 box.querySelector('.hala-next').addEventListener('click',function(){show(active+1);});
 thumbs.forEach(function(t,i){t.addEventListener('click',function(){show(i);});});
 box.addEventListener('keydown',function(e){if(e.key==='ArrowLeft'){e.preventDefault();show(active-1);}else if(e.key==='ArrowRight'){e.preventDefault();show(active+1);}});
 box.addEventListener('close',function(){request++;resetFade();document.body.style.overflow=oldOverflow;if(opener)opener.focus();});
 var frame=box.querySelector('.hala-lightbox-frame');
 frame.addEventListener('touchstart',function(e){touchX=e.changedTouches[0].clientX;touchY=e.changedTouches[0].clientY;},{passive:true});
 frame.addEventListener('touchend',function(e){var dx=e.changedTouches[0].clientX-touchX,dy=e.changedTouches[0].clientY-touchY;if(Math.abs(dx)>45&&Math.abs(dx)>Math.abs(dy))show(active+(dx<0?1:-1));},{passive:true});
})();
(function(){
 var section=document.getElementById('umroh-prive');if(!section)return;
 var box=document.getElementById('prive-lightbox'),links=Array.from(section.querySelectorAll('[data-prive-photo]')),openAll=section.querySelector('.hala-open-all');
 if(!box||typeof box.showModal!=='function'||!links.length)return;
 var pic=box.querySelector('#prive-full-photo'),previous=box.querySelector('#prive-previous-photo'),counter=box.querySelector('.hala-counter'),caption=box.querySelector('.hala-image-caption'),thumbs=Array.from(box.querySelectorAll('[data-prive-thumb]')),close=box.querySelector('.hala-close'),active=0,opener=null,oldOverflow='',request=0,touchX=0,touchY=0;
 function resetFade(){
  pic.classList.remove('hala-fade');previous.classList.remove('hala-fade-out');previous.removeAttribute('src');
 }
 function show(i,initial){
  active=(i+links.length)%links.length;
  var current=++request,link=links[active],alt=link.querySelector('img').alt;
  counter.textContent=(active+1)+' / '+links.length;caption.textContent=alt;
  thumbs.forEach(function(t,j){t.setAttribute('aria-current',String(j===active));});
  function apply(src){
   if(current!==request||!box.open)return;
   var old=pic.currentSrc||pic.getAttribute('src');
   resetFade();
   if(!initial&&old&&old!==src){
    previous.src=old;pic.src=src;pic.alt=alt;
    void previous.offsetWidth;void pic.offsetWidth;
    previous.classList.add('hala-fade-out');pic.classList.add('hala-fade');
   }else{pic.src=src;pic.alt=alt;}
  }
  var next=new Image();next.referrerPolicy="no-referrer";next.onload=function(){
   if(typeof next.decode==='function'){next.decode().then(function(){apply(next.src);},function(){apply(next.src);});}
   else apply(next.src);
  };
  next.onerror=function(){apply(link.querySelector('img').currentSrc||link.querySelector('img').src);};next.src=link.href;
 }
 function launch(i,trigger){
  opener=trigger;oldOverflow=document.body.style.overflow;resetFade();box.showModal();document.body.style.overflow='hidden';pic.src=links[i].querySelector('img').src;pic.alt=links[i].querySelector('img').alt;show(i,true);close.focus();
 }
 previous.addEventListener('animationend',function(e){if(e.animationName==='halaDissolveOut'){previous.classList.remove('hala-fade-out');previous.removeAttribute('src');}});
 links.forEach(function(link,i){link.addEventListener('click',function(e){if(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;e.preventDefault();launch(i,link);});});
 if(openAll){openAll.hidden=false;openAll.addEventListener('click',function(){launch(0,openAll);});}
 close.addEventListener('click',function(){box.close();});
 box.querySelector('.hala-prev').addEventListener('click',function(){show(active-1);});
 box.querySelector('.hala-next').addEventListener('click',function(){show(active+1);});
 thumbs.forEach(function(t,i){t.addEventListener('click',function(){show(i);});});
 box.addEventListener('keydown',function(e){if(e.key==='ArrowLeft'){e.preventDefault();show(active-1);}else if(e.key==='ArrowRight'){e.preventDefault();show(active+1);}});
 box.addEventListener('close',function(){request++;resetFade();document.body.style.overflow=oldOverflow;if(opener)opener.focus();});
 var frame=box.querySelector('.hala-lightbox-frame');
 frame.addEventListener('touchstart',function(e){touchX=e.changedTouches[0].clientX;touchY=e.changedTouches[0].clientY;},{passive:true});
 frame.addEventListener('touchend',function(e){var dx=e.changedTouches[0].clientX-touchX,dy=e.changedTouches[0].clientY-touchY;if(Math.abs(dx)>45&&Math.abs(dx)>Math.abs(dy))show(active+(dx<0?1:-1));},{passive:true});
})();
</script></body></html>
