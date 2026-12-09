"""Isolated SEO checks: staging disabled and simulated production enabled."""
import os,sys,json,urllib.request as u,urllib.error
from urllib.parse import urlparse
from xml.etree import ElementTree as ET
from playwright.sync_api import sync_playwright
assert os.environ.get('DB_DATABASE')=='azzura_audit'
base='http://127.0.0.1:8080'
enabled=sys.argv[1]=='production'
origin='https://azzuratour.com' if enabled else base
def request(path):
    try: r=u.urlopen(base+path,timeout=15)
    except urllib.error.HTTPError as e: r=e
    return r.status,r.headers,r.read().decode()
status,headers,robots=request('/robots.txt')
assert status==200
assert ('Sitemap: '+origin+'/sitemap.xml' in robots) if enabled else ('Disallow: /\n' in robots)
status,_,xml=request('/sitemap.xml')
paths=['/','/program','/tentang-kami','/kontak','/artikel','/daftar-affiliate','/program/nisfu-syaban']
if enabled:
    assert status==200
    locs=[e.text for e in ET.fromstring(xml).findall('{*}url/{*}loc')]
    assert len(locs)==len(set(locs)) and len(locs)>=7
    assert all(x.startswith(origin+'/') for x in locs)
    assert not any('/admin' in x or '/duta' in x or '/privasi-cookie' in x or 'garuda-november' in x for x in locs)
    paths=[urlparse(x).path for x in locs]
else: assert status==404
with sync_playwright() as p:
    browser=p.chromium.launch()
    page=browser.new_page()
    titles=[]
    for path in paths:
        response=page.goto(base+path)
        assert response.status==200,path
        assert page.locator('h1').count()==1,path
        assert page.locator('link[rel=canonical]').count()==1,path
        assert page.locator('link[rel=canonical]').get_attribute('href')==origin+path,path
        assert page.locator('meta[name=robots]').get_attribute('content')==('index,follow' if enabled else 'noindex,nofollow'),path
        assert page.locator('meta[name=description]').get_attribute('content').strip(),path
        assert page.locator('meta[property="og:title"]').get_attribute('content')==page.title(),path
        assert page.locator('meta[property="og:url"]').get_attribute('content')==origin+path,path
        if not enabled: assert 'noindex' in response.headers.get('x-robots-tag',''),path
        titles.append(page.title())
    assert len(titles)==len(set(titles)),titles
    page.goto(base+'/')
    org=json.loads(page.locator('script[type="application/ld+json"]').inner_text())
    assert org['@type']=='Organization' and org['url']==origin+'/' and org['telephone']=='+6281361377520'
    for path in ['/program?status=archive','/program?status=all','/program/garuda-november','/artikel?q=Audit','/artikel?kategori=Audit','/artikel?page=999','/privasi-cookie']:
        response=page.goto(base+path)
        assert response.status==200,path
        assert page.locator('meta[name=robots]').get_attribute('content')=='noindex,nofollow',path
    response=page.goto(base+'/duta/masuk')
    assert 'noindex' in response.headers.get('x-robots-tag','')
    browser.close()
print('SEO CHECKS PASS '+sys.argv[1]+' '+str(len(paths))+' canonical pages, exclusions and Organization schema',flush=True)
