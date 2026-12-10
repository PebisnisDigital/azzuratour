import os, json, base64, io
from pathlib import Path
from playwright.sync_api import sync_playwright
from PIL import Image, ImageDraw
assert os.environ.get('DB_DATABASE')=='azzura_audit'
base='http://127.0.0.1:8080'
out=Path('audit-screenshots');out.mkdir(exist_ok=True)
pages=[('home','/'),('program','/program'),('detail','/program/nisfu-syaban'),('about','/tentang-kami'),('articles','/artikel'),('contact','/kontak'),('affiliate','/daftar-affiliate'),('cookie','/privasi-cookie'),('magic','/duta/masuk')]
admins=[('admin','/admin/content/article'),('admin-editor','/admin/content/article/new'),('admin-seo','/admin/content/article/seo-dashboard'),('admin-google','/admin/seo-integrations'),('admin-analytics','/admin/analytics'),('admin-article','/admin/content/article'),('admin-affiliate','/admin/affiliate'),('admin-commission','/admin/affiliate/commissions'),('admin-program','/admin/affiliate/programs'),('admin-lock','/admin/affiliate/locks'),('admin-checkout','/admin/checkout'),('admin-jamaah','/admin/jamaah'),('admin-withdrawals','/admin/affiliate/withdrawals')]
metrics=r"""() => {
 const vis=e=>{const s=getComputedStyle(e),r=e.getBoundingClientRect();return r.width>0&&r.height>0&&s.display!=='none'&&s.visibility!=='hidden'};
 const txt=e=>(e.innerText||e.getAttribute('aria-label')||e.getAttribute('title')||'').trim().replace(/\s+/g,' ').slice(0,80);
 const els=[...document.querySelectorAll('a[href],button,input:not([type=hidden]),select,textarea')].filter(vis);
 const narrow=els.filter(e=>{let r=e.getBoundingClientRect();return r.width<24||r.height<24}).map(e=>[e.tagName,txt(e),Math.round(e.getBoundingClientRect().width),Math.round(e.getBoundingClientRect().height)]);
 const tiny=els.filter(e=>parseFloat(getComputedStyle(e).fontSize)<12).map(e=>[e.tagName,txt(e),getComputedStyle(e).fontSize]);
 const overflow=[...document.querySelectorAll('main *, .hero *, .footer *, .sidebar *, .header *')].filter(vis).filter(e=>{let r=e.getBoundingClientRect();return r.width>0&&(r.right>innerWidth+2||r.left<-2)&&!e.closest('[aria-hidden=true]')&&getComputedStyle(e).position!=='absolute'}).slice(0,6).map(e=>[e.tagName,typeof e.className==='string'?e.className.slice(0,60):'',txt(e)]);
 const unnamed=els.filter(e=>e.matches('a,button')&&!txt(e)&&!e.querySelector('img[alt]:not([alt=""])')).map(e=>e.outerHTML.slice(0,120));
 const unlabeled=els.filter(e=>e.matches('input:not([type=submit]):not([type=button]),select,textarea')&&!e.labels?.length&&!e.getAttribute('aria-label')&&!e.getAttribute('aria-labelledby')).map(e=>[e.tagName,e.name,e.id]);
 const imgs=[...document.images].filter(vis);
 const hit=(e)=>{let r=e.getBoundingClientRect();if(r.top<0||r.bottom>innerHeight||r.left<0||r.right>innerWidth)return false;let h=document.elementFromPoint(r.left+r.width/2,r.top+r.height/2);return h&&!e.contains(h)&&!h.contains(e)};
 const obscured=els.filter(e=>e.matches('a,button')&&hit(e)).slice(0,6).map(e=>txt(e));
 return {width:innerWidth,scrollWidth:document.documentElement.scrollWidth,h1:[...document.querySelectorAll('h1')].map(txt),smallTargets:narrow.slice(0,12),smallCount:narrow.length,tinyText:tiny.slice(0,6),tinyCount:tiny.length,unnamed:unnamed.slice(0,8),unlabeled:unlabeled.slice(0,12),overflow,obscured,images:imgs.length,broken:imgs.filter(e=>e.complete&&e.naturalWidth===0).map(e=>e.getAttribute('src')?.slice(0,100)),missingAlt:imgs.filter(e=>!e.hasAttribute('alt')).length,navVisible:[...document.querySelectorAll('#navlinks a')].filter(vis).length,navCount:document.querySelectorAll('#navlinks a').length,viewportLinks:els.filter(e=>e.getBoundingClientRect().top<innerHeight&&e.matches('a,button')).map(txt).slice(0,24),resourceBytes:performance.getEntriesByType('resource').reduce((n,e)=>n+e.transferSize,0),bodyHeight:document.body.scrollHeight};
}"""
records=[]; captured=[]
def capture(page,name,route,width,height,selector=None):
    page.set_viewport_size({'width':width,'height':height})
    errors=[]
    listener=lambda e:errors.append(str(e)[:180])
    page.on('pageerror',listener)
    try:
        response=page.goto(base+route,wait_until='domcontentloaded',timeout=20000)
        if selector: page.locator(selector).scroll_into_view_if_needed(timeout=5000)
        page.wait_for_timeout(300)
        info=page.evaluate(metrics);info.update(name=name,route=route,status=response.status if response else 0,errors=errors)
        records.append(info)
        print('UI_METRIC '+json.dumps(info,ensure_ascii=True,separators=(',',':')),flush=True)
        path=out/f'{name}-{width}.jpg'
        if width in (390,1366):
            page.screenshot(path=str(path),type='jpeg',quality=75,animations='disabled',timeout=15000)
            captured.append((name,width,path))
    except Exception as e:
        print('UI_ERROR '+name+' '+str(width)+' '+str(e)[:250],flush=True)
    finally:
        page.remove_listener('pageerror',listener)
with sync_playwright() as p:
    browser=p.chromium.launch()
    public=browser.new_page()
    # All data is from fresh isolated seed; external media may be unavailable in CI.
    for name,route in pages:
        for w,h in [(360,800),(390,844),(768,1024),(1024,768),(1366,900)]:
            capture(public,name,route,w,h)
    for name,selector in [('halalove','#halalove'),('prive','#umroh-prive'),('gallery','#galeri')]:
        for w,h in [(390,844),(1366,900)]:
            capture(public,name,'/',w,h,selector)
    admin=browser.new_page(viewport={'width':1366,'height':900})
    admin.goto(base+'/admin/login')
    admin.locator('#email').fill(os.environ['AZZURA_ADMIN_EMAIL'])
    admin.locator('#password').fill(os.environ['AZZURA_ADMIN_PASSWORD'])
    admin.locator('button[type=submit]').click()
    for name,route in admins:
        for w,h in [(390,844),(768,1024),(1366,900)]:
            capture(admin,name,route,w,h)
    # Fit-safe header and keyboard drawer regression.
    for w in (1021,1150,1280,1350,1351,1366,1440,1500,1600,1920):
        public.set_viewport_size({'width':w,'height':900})
        public.goto(base+'/',wait_until='domcontentloaded')
        assert public.evaluate('document.documentElement.scrollWidth <= innerWidth+1'),f'header overflow {w}'
        assert public.locator('#navlinks a').count()==9
        assert public.locator('#navlinks').is_visible()
        if w>=1351:
            assert public.locator('.header .nav-cta').is_visible()
            assert public.locator('.header .nav-cta').evaluate('(e)=>e.getBoundingClientRect().right<=innerWidth'),w
    public.set_viewport_size({'width':390,'height':844})
    public.goto(base+'/daftar-affiliate')
    assert public.locator('.affiliate-wa').get_attribute('href').startswith('https://wa.me/628131502025?')
    assert public.locator('.affiliate-hero-wa').get_attribute('href')==public.locator('.affiliate-wa').get_attribute('href')
    assert public.locator('.affiliate-hero-wa').is_visible()
    assert public.locator('.affiliate-hero-wa').bounding_box()['y']+public.locator('.affiliate-hero-wa').bounding_box()['height']<=844
    public.goto(base+'/program/nisfu-syaban')
    assert public.locator('.price-wa').get_attribute('href')==public.locator('article.panel > a.btn').get_attribute('href')
    assert public.locator('.price-wa').get_attribute('href').startswith('https://wa.me/6281361377520?')
    assert public.locator('.price-wa').is_visible()
    public.goto(base+'/daftar-affiliate')
    print('CRO CHECKS PASS: hero affiliate CTA matches original dedicated number, package CTA matches existing referral-aware consultation',flush=True)
    assert public.locator('.footer-ppiu').inner_text().find('91204112005570002')>=0
    assert public.locator('.footer nav a').first.bounding_box()['height']>=44
    admin.set_viewport_size({'width':390,'height':844})
    admin.goto(base+'/admin')
    assert admin.locator('#admin-sidebar').evaluate('(e)=>e.inert && getComputedStyle(e).visibility==="hidden"')
    admin.locator('#sidebar-toggle').click()
    assert admin.locator('#admin-sidebar').evaluate('(e)=>!e.inert && e.contains(document.activeElement)')
    admin.keyboard.press('Escape')
    assert admin.locator('#sidebar-toggle').evaluate('(e)=>document.activeElement===e')
    assert admin.locator('#admin-sidebar').evaluate('(e)=>e.inert')
    admin.set_viewport_size({'width':1366,'height':900})
    admin.wait_for_function("!matchMedia('(max-width:850px)').matches && !document.getElementById('admin-sidebar').inert",timeout=5000)
    assert admin.locator('#admin-sidebar').is_visible()
    admin.set_viewport_size({'width':390,'height':844})
    admin.wait_for_function("matchMedia('(max-width:850px)').matches && document.getElementById('admin-sidebar').inert",timeout=5000)
    admin.set_viewport_size({'width':1366,'height':900})
    admin.wait_for_function("!document.getElementById('admin-sidebar').inert",timeout=5000)
    print('ADAPT CHECKS PASS: 10 desktop widths, registration target, legal number, tap area and drawer focus',flush=True)
    # Generate affiliate magic link in isolated database, not real customer data.
    admin.goto(base+'/admin/affiliate/1')
    admin.once('dialog',lambda dialog: dialog.accept())
    admin.locator('form[action$="/magic"] button').click()
    token=admin.locator('#magic-link').input_value(timeout=8000)
    duta=browser.new_page()
    duta.goto(token.replace('http://127.0.0.1:8080',base))
    duta.locator('#enter').click()
    duta.wait_for_url(base+'/duta',timeout=10000)
    for w,h in [(390,844),(768,1024),(1366,900)]:
        capture(duta,'duta','/duta',w,h)
    assert len(records)==93, len(records)
    assert all(r['status']==200 and r['scrollWidth']<=r['width']+1 and not r['errors'] for r in records), 'responsive audit regression'
    browser.close()
(out/'metrics.json').write_text(json.dumps(records,indent=2))
# Compact contact sheets from actual browser screenshots, emitted in chunks for review.
for group,subset in [('public-mobile',[(n,w,p) for n,w,p in captured if w==390 and not n.startswith('admin') and n!='duta']),('public-desktop',[(n,w,p) for n,w,p in captured if w==1366 and not n.startswith('admin') and n!='duta']),('admin-mobile',[(n,w,p) for n,w,p in captured if w==390 and (n.startswith('admin') or n=='duta')]),('admin-desktop',[(n,w,p) for n,w,p in captured if w==1366 and (n.startswith('admin') or n=='duta')])]:
    if not subset:continue
    mobile=group.endswith('mobile');tw=195 if mobile else 456;th=422 if mobile else 300;cols=4 if mobile else 3
    rows=(len(subset)+cols-1)//cols
    sheet=Image.new('RGB',(cols*tw,rows*(th+22)), '#ffffff');draw=ImageDraw.Draw(sheet)
    for i,(n,w,path) in enumerate(subset):
        im=Image.open(path);im.thumbnail((tw,th));x=(i%cols)*tw;y=(i//cols)*(th+22)
        draw.text((x+4,y+3),n,fill='#111111');sheet.paste(im,(x,y+22))
    sheet.save(out/f'{group}.jpg',quality=65)
    b=base64.b64encode((out/f'{group}.jpg').read_bytes()).decode()
    for i in range(0,len(b),12000):print('UI_SHEET '+group+' '+str(i)+' '+b[i:i+12000],flush=True)
print('UI_AUDIT_DONE '+str(len(records)),flush=True)
