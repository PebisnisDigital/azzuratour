"""Demo must never grant operational privileges; synthetic account only."""
import os,re,urllib.request as u,urllib.parse as p,urllib.error,http.cookiejar
assert os.environ['DB_DATABASE']=='azzura_audit'
base='http://127.0.0.1:8080'
class NoRedirect(u.HTTPRedirectHandler):
    def redirect_request(self,*a,**kw):return None
def client():return u.build_opener(u.HTTPCookieProcessor(http.cookiejar.CookieJar()),NoRedirect())
def req(c,path,data=None):
    try:r=c.open(u.Request(base+path,p.urlencode(data).encode() if data is not None else None),timeout=15)
    except urllib.error.HTTPError as e:r=e
    return r.code,r.headers,r.read().decode()
for role in ['admin','duta']:
    c=client()
    assert req(c,'/demo/'+role)[0]==302
    status,h,body=req(c,'/demo/masuk')
    assert status==200 and 'noindex' in h.get('X-Robots-Tag','')
    csrf=re.search(r'name="_token" value="([^"]+)"',body).group(1)
    code,h,_=req(c,'/demo/masuk',{'_token':csrf,'email':role+'@example.invalid','password':'Audit-demo-only-2026!'})
    assert code==302 and p.urlparse(h['Location']).path=='/demo/'+role,(role,code,h.get('Location'))
    code,h,body=req(c,'/demo/'+role)
    assert code==200 and 'DATA DUMMY' in body and 'no-store' in h.get('Cache-Control','')
    assert req(c,'/demo/'+('duta' if role=='admin' else 'admin'))[0]==403
    assert req(c,'/admin')[0]==302 and req(c,'/duta')[0]==302
    assert 'Audit A' not in body and 'Audit Jamaah' not in body
    csrf=re.search(r'name="_token" value="([^"]+)"',body).group(1)
    assert req(c,'/demo/keluar',{'_token':csrf})[0]==302
    assert req(c,'/demo/'+role)[0]==302
print('DEMO_AUTH_PASS separate role sessions, synthetic preview, operational access denied',flush=True)
