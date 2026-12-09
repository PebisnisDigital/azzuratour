"""Public staging smoke test; GET only, never follow external links or submit forms."""
import urllib.request as u, urllib.error, urllib.parse as p, json, html.parser
BASE="https://azzuratour.up.railway.app"
class NoRedirect(u.HTTPRedirectHandler):
    def redirect_request(self,*args,**kw): return None
client=u.build_opener(NoRedirect())
class Page(html.parser.HTMLParser):
    def __init__(self,s):
        super().__init__();self.links=[];self.meta={};self.ids=set();self.feed(s)
    def handle_starttag(self,t,attrs):
        a=dict(attrs)
        if t=="a" and "href" in a:self.links.append(a["href"])
        if t=="meta" and "name" in a:self.meta[a["name"]]=a.get("content","")
        if "id" in a:self.ids.add(a["id"])
def get(path):
    assert path.startswith("/") and not path.startswith("//")
    try:r=client.open(u.Request(BASE+path,headers={"User-Agent":"Azzura-UAT-Smoke/1.0"}),timeout=20)
    except urllib.error.HTTPError as e:r=e
    return r.status,r.headers,r.read()
def check_page(path):
    status,h,b=get(path);assert status==200,(path,status)
    page=Page(b.decode("utf-8","replace"))
    assert "noindex" in h.get("X-Robots-Tag","").lower() or "noindex" in page.meta.get("robots","").lower(),path
    print("UAT_HTTP_PASS",path,flush=True)
    return page,b
home,b=check_page("/")
assert {"halalove","umroh-prive","galeri"}.issubset(home.ids)
assert any(p.urlparse(x).netloc=="wa.me" and p.urlparse(x).path=="/6281361377520" for x in home.links)
assert b"91204112005570002" in b
for path in ["/program","/program?status=archive","/program/nisfu-syaban","/program/itikaf-tanah-suci","/tentang-kami","/kontak","/artikel","/privasi-cookie","/admin/login","/duta/masuk"]:
    check_page(path)
affiliate,_=check_page("/daftar-affiliate")
assert sum(p.urlparse(x).netloc=="wa.me" and p.urlparse(x).path=="/628131502025" for x in affiliate.links)>=2
for path in ["/admin","/duta"]:
    status,h,_=get(path);assert status in (301,302,303,307,308),(path,status)
    assert p.urlparse(h["Location"]).path in ("/admin/login","/duta/masuk")
    print("UAT_ACCESS_PASS",path,flush=True)
status,_,body=get("/robots.txt");assert status==200 and b"Disallow: /\n" in body
assert get("/sitemap.xml")[0]==404
for name in ["hero-azzura.webp","nisfu-syaban.webp","itikaf-tanah-suci.webp","nisfu-syaban-640.webp","itikaf-tanah-suci-640.webp","garuda-november-640.webp"]:
    status,h,b=get("/images/"+name);assert status==200 and b[:4]==b"RIFF" and b[8:12]==b"WEBP",name
    print("UAT_IMAGE_PASS",name,len(b),flush=True)
assert Page(get("/")[2].decode()).meta.get("robots")=="noindex,nofollow"
assert b'href="https://azzuratour.up.railway.app/"' in get("/")[2]
print("UAT_PUBLIC_SMOKE_PASS",flush=True)
