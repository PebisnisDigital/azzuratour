<style>
/* Shared public site chrome, derived from the homepage. */
:root{--gold:#D4AF37;--dark-gold:#B8860B;--brown:#6F4E37;--warm:#A67C52;--cream:#FAF4E6;--beige:#E6D5B8;--ink:#2E2A24;--white:#fffdf8;--deep:#3b2a1f;--line:#6f4e3726}
html{scroll-padding-top:90px}
.skip{position:absolute;left:-9999px}
.skip:focus{left:8px;top:8px;z-index:100;background:white;padding:10px}
.header{position:sticky;top:0;z-index:20;background:var(--cream);border-bottom:1px solid var(--line)}
.nav{min-height:84px;display:flex;align-items:center;justify-content:space-between;gap:24px}
.logo{display:block;width:148px;height:70px;object-fit:contain;mix-blend-mode:normal}
.logo.image-unavailable{display:none}
.brand-fallback{font:700 1.1rem Georgia,serif;color:var(--brown)}
.brand-fallback[hidden]{display:none}
.navlinks{display:flex;gap:32px;align-items:center;font-size:.91rem;font-weight:600}
.navlinks a:hover,.navlinks a[aria-current]{color:var(--brown)}
.navlinks a[aria-current]{border-bottom:2px solid var(--gold)}
.menu{display:none}
.footer{background:var(--ink);color:var(--cream);padding:42px 0 24px}
.footer-grid{display:grid;grid-template-columns:1.1fr .7fr 1.2fr;gap:30px}
.footer h3{font:600 1.24rem Georgia,serif;color:#e9cd83;margin-bottom:12px}
.footer p,.footer a{font-size:.86rem;color:var(--beige)}
.footer nav{display:grid;gap:6px}
.footer a:hover{text-decoration:underline}
.credits{border-top:1px solid #ffffff20;margin-top:24px;padding-top:15px;font-size:.66rem;color:#d7c9af}
.credits a{font-size:inherit}
@media(max-width:1020px){.navlinks{gap:18px}
.nav-cta{font-size:.79rem;padding:10px 14px}
}
@media(max-width:760px){.nav{min-height:70px}
.logo{width:120px;height:60px}
.nav-cta{display:none}
.menu{display:block;padding:8px 12px;border-radius:5px;border:1px solid var(--line);background:var(--white);color:var(--brown)}
.navlinks{display:none;position:absolute;top:100%;left:0;right:0;background:var(--cream);padding:15px 22px;box-shadow:0 9px 22px #38251915;flex-direction:column;align-items:stretch;gap:6px}
.navlinks.open{display:flex}
.navlinks a{padding:9px 0}
.footer-grid{grid-template-columns:1fr}
.footer{padding-bottom:84px}
}
@media(min-width:761px) and (max-width:1020px){.navlinks{gap:14px;font-size:.82rem}
.nav{gap:15px}
}
@media(min-width:761px) and (max-width:1150px){.navlinks{gap:12px;font-size:.78rem}
.nav{gap:12px}
.nav-cta{font-size:.76rem;padding:10px 12px}
}
@media(min-width:761px) and (max-width:1150px){.nav{gap:10px}
.navlinks{gap:10px;font-size:.76rem}
.nav-cta{display:none}
}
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
@media(max-width:760px){.contact-dock{right:max(12px,env(safe-area-inset-right));bottom:calc(16px + env(safe-area-inset-bottom,0px));gap:12px}
.dock-button{width:46px;height:46px}
.dock-button svg{width:25px;height:25px}
.dock-kaaba svg{width:30px;height:30px}
.dock-tooltip{display:none}
.footer{padding-bottom:180px}
}
@media(prefers-reduced-motion:reduce){.dock-button,.dock-tooltip{transition:none}
.dock-button:hover,.dock-button:focus-visible{transform:none}
}
@media(min-width:761px) and (max-width:1350px){.nav{gap:12px}
.navlinks{gap:clamp(9px,1vw,17px);font-size:.79rem}
.nav-cta{display:none}
}

.header,.footer,.contact-dock{font:16px/1.7 system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
.header{padding:0;color:var(--ink)}.header .wrap,.footer .wrap{width:min(1200px,calc(100% - 64px));margin:0 auto}
.header .wrap.nav{display:flex;align-items:center;justify-content:space-between;min-height:84px;flex-wrap:nowrap}
.header a,.footer a{text-decoration:none}.header .logo{display:block;width:148px;height:70px;object-fit:contain;border-radius:0}.header .logo.image-unavailable{display:none}
.header .navlinks{flex-wrap:nowrap;padding:0;white-space:nowrap}.header .navlinks a[aria-current=page]{border-bottom:2px solid var(--gold)}
.header .menu{width:auto;min-height:0;line-height:1.5;font:inherit;flex:none}
.header .nav-cta{align-items:center;justify-content:center;gap:12px;min-height:48px;padding:12px 22px;border-radius:7px;border:1px solid transparent;background:var(--gold);color:var(--ink);font-size:.88rem;font-weight:700;line-height:1.25;white-space:nowrap}
.footer{border:0}.footer .wrap{display:block}.footer h3,.footer p{margin:0}.footer h3{margin-bottom:12px}.footer a:hover{text-decoration:underline}.footer .credits{font-size:.66rem}
.header a:focus-visible,.header button:focus-visible,.footer a:focus-visible,.contact-dock a:focus-visible{outline:3px solid var(--dark-gold);outline-offset:3px}
@media(max-width:1350px){.header .nav-cta{display:none}}
@media(min-width:1351px){.header .nav-cta{display:inline-flex}}
@media(max-width:1020px){.header .wrap,.footer .wrap{width:calc(100% - 48px)}.header .wrap.nav{min-height:70px}.header .logo{width:120px;height:60px}.header .menu{display:block;padding:8px 12px;border-radius:5px;border:1px solid var(--line);background:var(--white);color:var(--brown)}.header .navlinks{display:none;position:absolute;top:100%;left:0;right:0;background:var(--cream);padding:15px 22px;box-shadow:0 9px 22px #38251915;flex-direction:column;align-items:stretch;gap:6px;white-space:normal;max-height:calc(100vh - 70px);overflow-y:auto}.header .navlinks.open{display:flex}.header .navlinks a{padding:9px 0}.header .navlinks a[aria-current=page]{border-bottom:0;color:var(--brown);font-weight:750}}
@media(max-width:760px){.header .wrap,.footer .wrap{width:calc(100% - 36px)}.footer{padding-bottom:180px}}
.hero-ppiu{display:inline-flex;align-items:center;justify-content:center;gap:9px;max-width:100%;margin-top:20px;padding:8px 14px;border:1px solid #e6d5b86b;border-radius:7px;background:#2e2a247d;color:#FAF4E6;font-size:.84rem;line-height:1.45;text-decoration:none;overflow-wrap:anywhere}.hero-ppiu .ppiu-icon,.footer-ppiu .ppiu-icon{color:#e9cd83;flex:none}.hero-ppiu strong{font-weight:700;letter-spacing:.025em}.hero-ppiu:hover{background:#2e2a24b3}.hero-ppiu:focus-visible{outline:3px solid #D4AF37;outline-offset:3px}
.ppiu-panel{margin-top:28px;display:flex;align-items:center;gap:24px;padding:28px;border:1px solid #D4AF37;scroll-margin-top:16px}.ppiu-emblem{width:76px;height:76px;display:grid;place-items:center;border-radius:50%;background:#FAF4E6;border:1px solid #E6D5B8;color:#B8860B;flex:none}.ppiu-emblem .ppiu-icon{width:42px;height:42px}.ppiu-panel .ppiu-eyebrow{font-size:.72rem;letter-spacing:.14em;font-weight:700;color:#6F4E37;margin:0 0 8px}.ppiu-panel h2{margin:0 0 5px}.ppiu-panel .ppiu-description{margin:0 0 14px}.ppiu-label{display:block;font-size:.78rem;color:#6F4E37}.ppiu-number{display:block;color:#6F4E37;font-size:clamp(1rem,3vw,1.5rem);letter-spacing:.035em;overflow-wrap:anywhere}.footer .footer-ppiu{display:flex;align-items:flex-start;gap:9px;margin-top:16px;color:#E6D5B8;line-height:1.6;font-size:.8rem}.footer-ppiu strong{color:#FAF4E6;font-weight:600;overflow-wrap:anywhere}
@media(max-width:600px){.hero-ppiu{font-size:.76rem;margin-top:15px;padding:7px 10px}.ppiu-panel{padding:20px;gap:14px;align-items:flex-start}.ppiu-emblem{width:46px;height:46px}.ppiu-emblem .ppiu-icon{width:27px;height:27px}.ppiu-panel h2{font-size:21px}.ppiu-panel>div:last-child{min-width:0}}
/* Adapt: keep all nine links, fit the desktop header, and improve touch comfort. */
@media(min-width:1021px){.header .wrap.nav{width:min(1440px,calc(100% - 48px));gap:12px}.header .wrap.nav>a:first-child{flex:none}.header .navlinks{min-width:0;flex:1;justify-content:center;gap:clamp(8px,1vw,15px);font-size:.8rem}.header .navlinks a{flex:none}.header .nav-cta{flex:none;font-size:.8rem;padding:12px 15px;gap:6px}}
@media(min-width:1500px){.header .navlinks{font-size:.88rem;gap:18px}.header .nav-cta{font-size:.88rem;padding:12px 20px}}
.footer .credits{font-size:.76rem;line-height:1.65}.footer nav{gap:4px}.footer nav a{display:flex;align-items:center;min-height:30px;width:fit-content;max-width:100%}.footer .footer-ppiu{min-height:44px;align-items:center}
@media(max-width:1020px){.header .menu{min-height:44px}.header .navlinks a{display:flex;align-items:center;min-height:44px;padding:8px 0}.footer nav a{min-height:44px;font-size:.94rem}.footer .credits{font-size:.8rem}.footer .footer-ppiu{font-size:.88rem}}
@media(max-width:760px){.contact-dock{flex-direction:row;gap:10px;right:max(12px,env(safe-area-inset-right));bottom:calc(12px + env(safe-area-inset-bottom,0px))}.footer{padding-bottom:100px}html{scroll-padding-bottom:76px}.hero-ppiu{font-size:.82rem;min-height:44px}.ppiu-panel .ppiu-eyebrow,.ppiu-label{font-size:.82rem}}

/* Shared polish tokens and browser surfaces. */
:root{--radius-panel:14px;--radius-control:7px;--focus-ring:#B8860B}
::selection{background:var(--beige);color:var(--ink)}.footer a:hover{text-underline-offset:3px}.footer .footer-ppiu{font-variant-numeric:tabular-nums}.ppiu-panel{border-radius:var(--radius-panel)}.header .nav-cta:hover{background:#E6C666}.header .nav-cta:active{background:#C9A331}
@media(max-width:760px){.contact-dock{padding:5px 7px;background:var(--cream);border:1px solid var(--beige);border-radius:32px;gap:8px}.dock-button{box-shadow:0 2px 8px #2e2a2426}.footer{padding-bottom:115px}html{scroll-padding-bottom:90px}}


/* Cinematic public navigation: overlay the hero, then switch to a readable dark glass surface. */
.header.header-over-hero{margin-bottom:-85px;background:transparent;border-bottom:1px solid rgba(255,255,255,.20);color:#fffdf8;transition:background-color .35s ease,border-color .35s ease,box-shadow .35s ease;-webkit-backdrop-filter:none;backdrop-filter:none}
.header.header-over-hero.is-scrolled{background:rgba(46,36,28,.52);border-bottom-color:rgba(212,175,55,.25);box-shadow:0 3px 12px rgba(30,21,15,.10);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px)}
.header.header-over-hero .navlinks a{color:#fffdf8;text-shadow:0 1px 3px #16100d,0 2px 9px #16100de6;font-weight:700}
.header.header-over-hero .navlinks a:hover,.header.header-over-hero .navlinks a[aria-current=page]{color:#f6dc94}
.header.header-over-hero .logo{background:rgba(250,244,230,.95);padding:3px 8px;border-radius:7px;width:138px;height:64px}
.header.header-over-hero .brand-fallback{color:#fffdf8}
.header.header-over-hero .nav-cta{text-shadow:none}
.header.header-over-hero .menu{color:#fffdf8;background:rgba(30,23,18,.45);border-color:rgba(230,213,184,.55)}
.header.header-over-hero a:focus-visible,.header.header-over-hero button:focus-visible{outline-color:#f6dc94}
@media(max-width:1020px){.header.header-over-hero{margin-bottom:-71px}.header.header-over-hero .logo{width:112px;height:57px}.header.header-over-hero .navlinks{background:#30241cf5;border-bottom:1px solid #d4af3744;box-shadow:0 10px 25px #0003}.header.header-over-hero .navlinks a{color:#fffdf8}.header.header-over-hero .navlinks a[aria-current=page]{color:#f6dc94}}
@media(prefers-reduced-motion:reduce){.header.header-over-hero{transition:none}}
/* One gentle size change per section, with a single opening motion. */
@-webkit-keyframes azzuraLogoIntro{from{-webkit-transform:scale(1);transform:scale(1)}to{-webkit-transform:scale(.64);transform:scale(.64)}}
@keyframes azzuraLogoIntro{from{-webkit-transform:scale(1);transform:scale(1)}to{-webkit-transform:scale(.64);transform:scale(.64)}}
.header .logo{-webkit-transform-origin:left center;transform-origin:left center;-webkit-transform:scale(1);transform:scale(1);-webkit-transition:-webkit-transform .8s ease-in-out;transition:transform .8s ease-in-out}
.header.logo-compact .logo{-webkit-transform:scale(.64);transform:scale(.64)}
.header.logo-intro .logo{-webkit-animation:azzuraLogoIntro .8s ease-in-out 1 both;animation:azzuraLogoIntro .8s ease-in-out 1 both;-webkit-transition:none;transition:none}
html.azzura-logo-motion-off .header .logo{-webkit-animation:none!important;animation:none!important;-webkit-transition:none!important;transition:none!important;-webkit-transform:none!important;transform:none!important}
@media(prefers-reduced-motion:reduce){html:not(.azzura-logo-motion-on) .header .logo{-webkit-animation:none!important;animation:none!important;-webkit-transition:none!important;transition:none!important;-webkit-transform:none!important;transform:none!important}}
.logo-motion-preference{display:inline-block;background:none;border:0;padding:6px 0;color:inherit;font:inherit;text-decoration:underline;cursor:pointer}
.logo-motion-preference[hidden]{display:none!important}

.header .mobile-consult{display:none}
@media(max-width:1020px){.header .wrap.nav{gap:8px}.header .mobile-consult{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:9px 12px;margin-left:auto;background:#D4AF37;color:#2E2A24;font-size:14px;font-weight:700;text-decoration:none;border-radius:7px;flex:none}.header .menu{flex:none;font-size:14px;padding:8px 10px}.header .wrap.nav>a:first-child{min-width:0}.header .navlinks{overscroll-behavior:contain}}
@media(max-width:360px){.header .wrap.nav{width:calc(100% - 20px);gap:5px}.header .logo,.header.header-over-hero .logo{width:88px;height:50px}.header .mobile-consult,.header .menu{padding:8px;font-size:13px}}
@media(min-width:1021px) and (max-width:1350px){.header .navlinks{gap:8px}.header .navlinks a{font-size:.76rem}}
.header.header-over-hero.is-scrolled{background:rgba(46,36,28,.86)}
</style>