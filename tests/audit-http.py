import urllib.request as u, urllib.parse as p, urllib.error, http.cookiejar, html.parser, os
assert os.environ.get('DB_DATABASE')=='azzura_audit'
BASE='http://127.0.0.1:8080'
class NoRedirect(u.HTTPRedirectHandler):
    def redirect_request(self,*args,**kwargs): return None
def client():
    return u.build_opener(u.HTTPCookieProcessor(http.cookiejar.CookieJar()),NoRedirect())
def call(c,path,data=None,headers=None):
    req=u.Request(BASE+path,p.urlencode(data).encode() if data is not None else None,headers or {})
    try: res=c.open(req,timeout=15)
    except urllib.error.HTTPError as e: res=e
    return res.code,res.headers,res.read().decode('utf-8','replace')
class Inputs(html.parser.HTMLParser):
    def __init__(self,body):
        super().__init__();self.fields={};self.feed(body)
    def handle_starttag(self,tag,attrs):
        if tag=='input':
            a=dict(attrs);self.fields[a.get('id') or a.get('name')]=a.get('value','')
def csrf(body): return Inputs(body).fields['_token']
passed=failed=0
def check(name,fn):
    global passed,failed
    try:
        assert fn(), 'Assertion false'
        print('PASS',name,flush=True);passed+=1
    except Exception as e:
        print('FAIL',name,type(e).__name__,str(e)[:180],flush=True);failed+=1
def pages(c,paths):
    ok=True
    for path in paths:
        code,_,body=call(c,path)
        print('HTTP',code,path,flush=True)
        if code!=200: ok=False
    return ok
anon=client();admin=client();duta=client();magic_token='';duta_csrf=''
check('public routes render',lambda:pages(anon,['/','/program','/program/nisfu-syaban','/tentang-kami','/kontak','/artikel','/daftar-affiliate','/admin/login','/duta/masuk']))
check('anonymous admin and affiliate access denied',lambda: all(call(anon,path)[0]==302 for path in ['/admin','/admin/affiliate','/admin/checkout','/admin/jamaah/1','/admin/affiliate/withdrawals/1','/duta']))
check('CSRF rejects anonymous write',lambda:call(anon,'/admin/login',{'email':'audit@example.invalid','password':'invalid'})[0]==419)
def login():
    code,_,body=call(admin,'/admin/login')
    assert code==200
    code,h,_=call(admin,'/admin/login',{'_token':csrf(body),'email':os.environ['AZZURA_ADMIN_EMAIL'],'password':os.environ['AZZURA_ADMIN_PASSWORD']})
    return code==302 and p.urlparse(h['Location']).path=='/admin'
check('admin login via actual HTTP session',login)
def guide_access():
    code,h,body=call(anon,'/panduan-admin')
    assert code==302 and p.urlparse(h['Location']).path=='/admin/login'
    assert 'noindex' in h.get('X-Robots-Tag','') and 'Checkout Manual' not in body
    code,h,body=call(admin,'/panduan-admin')
    assert code==200 and 'noindex' in h.get('X-Robots-Tag','') and 'no-store' in h.get('Cache-Control','')
    for name in ['Panduan Admin','Daftar Admin','Checkout Manual','Komisi &amp; Pencairan','Content SEO Score','guide-search']:
        assert name in body,name
    assert 'href="/panduan-admin"' in call(admin,'/admin/content/article')[2]
    return True
check('admin guide authenticated, noindex and linked from admin',guide_access)

check('admin root redirects to Artikel & Blog',lambda: (lambda r:r[0]==302 and p.urlparse(r[1]['Location']).path=='/admin/content/article')(call(admin,'/admin')))
check('admin screens render',lambda:pages(admin,['/admin/content/article/seo-dashboard','/admin/seo-integrations','/admin/analytics','/admin/content/article','/admin/content/article/new','/admin/affiliate','/admin/affiliate/new','/admin/affiliate/1','/admin/affiliate/commissions','/admin/affiliate/programs','/admin/affiliate/locks','/admin/jamaah','/admin/checkout','/admin/jamaah/1','/admin/affiliate/withdrawals','/admin/affiliate/withdrawals/1']))
def draft():
    import re
    global audit_article_id
    code,_,body=call(admin,'/admin/content/article/new')
    assert code==200,('new article',code)
    code,h,_=call(admin,'/admin/content/article',{'_token':csrf(body),'title':'Audit article private sentinel','body':'Isolated test body','category':'Audit','description':'Audit description'})
    assert code==302,('save draft',code)
    code,_,body=call(admin,'/admin/content/article')
    assert code==200,('article list',code)
    row=next(x for x in body.split('<tr>') if 'Audit article private sentinel' in x)
    audit_article_id=re.search(r'/admin/content/article/([0-9]+)/preview',row).group(1)
    code,_,body=call(admin,'/admin/content/article/'+audit_article_id+'/preview')
    assert code==200 and 'Audit article private sentinel' in body,('preview',code)
    return 'Audit article private sentinel' not in call(anon,'/artikel')[2]
check('draft article preview and public isolation',draft)
def publish():
    path='/admin/content/article/'+audit_article_id
    code,_,body=call(admin,path)
    assert code==200,('edit article',code)
    code,_,_=call(admin,path,{'_token':csrf(body),'title':'Audit article private sentinel','body':'Isolated test body','category':'Audit','description':'Audit description','published':1})
    assert code==302,('publish',code)
    code,_,body=call(anon,'/artikel?q=Audit&kategori=Audit')
    return code==200 and 'Audit article private sentinel' in body
check('publish and category search',publish)
def referral():
    code,h,_=call(anon,'/r/audit-a/nisfu-syaban')
    assert code==302 and p.urlparse(h['Location']).path=='/program/nisfu-syaban'
    cookie=next(x for x in h.get_all('Set-Cookie',[]) if x.startswith('azzura_ref_v2='))
    assert 'secure' in cookie.lower() and 'httponly' in cookie.lower()
    code,_,body=call(anon,'/program/nisfu-syaban',headers={'Cookie':cookie.split(';')[0]})
    return code==200 and 'audit-a' in body
check('encrypted referral cookie reaches WhatsApp link',referral)
class WhatsAppTargets(html.parser.HTMLParser):
    def __init__(self,body):
        super().__init__();self.targets=[];self.feed(body)
    def handle_starttag(self,tag,attrs):
        a=dict(attrs);url=p.urlparse(a.get('href','') if tag=='a' else a.get('action','') if tag=='form' else '')
        if url.hostname=='wa.me': self.targets.append(url.path.strip('/'))
def dynamic_whatsapp():
    pages_to_check=['/','/program','/program/nisfu-syaban','/tentang-kami','/kontak','/artikel']
    anonymous=WhatsAppTargets(call(client(),'/')[2]).targets
    assert anonymous and '6281234567891' not in anonymous and '6281234567892' not in anonymous
    for code,phone in [('audit-a','6281234567891'),('audit-b','6281234567892')]:
        status,h,_=call(client(),'/'+code)
        assert status==302
        cookie=next(x for x in h.get_all('Set-Cookie',[]) if x.startswith('azzura_ref_v2=')).split(';')[0]
        for path in pages_to_check:
            status,h,body=call(client(),path,headers={'Cookie':cookie})
            assert status==200 and 'no-store' in h.get('Cache-Control','')
            targets=WhatsAppTargets(body).targets
            assert targets and set(targets)=={phone},(path,targets)
        status,h,_=call(client(),'/konsultasi',headers={'Cookie':cookie})
        assert status==302 and p.urlparse(h['Location']).path=='/'+phone
    return set(WhatsAppTargets(call(client(),'/')[2]).targets)==set(anonymous)
check('personalized WhatsApp targets across public pages and anonymous isolation',dynamic_whatsapp)
def public_mobile_cta():
    status,_,body=call(client(),'/')
    assert status==200 and 'class="mobile-consult"' in body
    assert 'Video akan segera hadir' not in body and 'Galeri foto sedang disiapkan' not in body
    status,_,body=call(client(),'/program/nisfu-syaban')
    return status==200 and 'class="program-quick-consult"' in body
check('public mobile consultation CTA and gallery fallback',public_mobile_cta)

def magic():
    global magic_token,duta_csrf
    _,_,body=call(admin,'/admin/affiliate/1')
    code,h,_=call(admin,'/admin/affiliate/1/magic',{'_token':csrf(body)})
    assert code==302
    code,_,body=call(admin,'/admin/affiliate/1')
    magic_token=p.urlparse(Inputs(body).fields['magic-link']).fragment
    assert len(magic_token)==64
    _,_,body=call(duta,'/duta/masuk')
    code,h,_=call(duta,'/duta/masuk',{'_token':csrf(body),'token':magic_token})
    assert code==302 and p.urlparse(h['Location']).path=='/duta'
    code,_,body=call(duta,'/duta')
    assert code==200 and 'Audit A' in body and 'Audit B' not in body
    duta_csrf=csrf(body)
    return True
check('magic link via HTTP and dashboard isolation',magic)
def duta_lead_http():
    import re
    status,_,body=call(duta,'/duta')
    assert status==200
    select=re.search(r'<select id="lead-program".*?</select>',body,re.S)
    assert select
    program=re.search(r'<option value="([0-9]+)"',select.group(0)).group(1)
    data={'_token':csrf(body),'name':'HTTP Lead Sentinel','whatsapp':'081234567897','program_id':program,'consent':1,'affiliate_id':2}
    assert call(client(),'/duta/calon-jamaah',data)[0] in (302,419)
    status,_,_=call(duta,'/duta/calon-jamaah',data)
    assert status==302
    status,_,body=call(duta,'/duta')
    assert status==200 and 'HTTP Lead Sentinel' in body
    status,_,body=call(admin,'/admin/jamaah')
    assert status==200 and 'HTTP Lead Sentinel' in body and 'Audit A' in body
    claim=re.search(r'/admin/checkout\?calon=([0-9]+)',body)
    assert claim
    # Find this claim's row rather than assuming the first pending claim.
    row=next(x for x in body.split('<tr>') if 'HTTP Lead Sentinel' in x)
    claim=re.search(r'/admin/checkout\?calon=([0-9]+)',row).group(1)
    status,_,body=call(admin,'/admin/checkout?calon='+claim)
    assert status==200 and Inputs(body).fields['name']=='HTTP Lead Sentinel' and Inputs(body).fields['whatsapp']=='6281234567897'
    return call(admin,'/admin/jamaah/calon/'+claim+'/reject',{'_token':csrf(body),'reason':'Verified HTTP test rejection'})[0]==302
check('Duta lead form, server-side ownership, admin checkout prefill and rejection',duta_lead_http)
def performance_http():
    status,_,body=call(admin,'/admin/affiliate?sort=revenue')
    assert status==200 and 'Performa Affiliate' in body and 'Pembayaran Bersih' in body
    status,_,body=call(admin,'/admin/jamaah?affiliate=1')
    assert status==200 and 'Sumber order' in body and 'Audit Jamaah' in body and 'Audit Lock' not in body
    status,_,body=call(admin,'/admin/jamaah?affiliate=direct')
    assert status==200 and 'Audit Jamaah' not in body
    status,_,body=call(duta,'/duta')
    return status==200 and 'Performa Saya' in body and 'Audit B' not in body
check('affiliate performance and source filters use authorized account data',performance_http)
def crm_http():
    import re
    status,_,body=call(duta,'/duta/crm')
    assert status==200 and 'CRM Calon Jamaah' in body and 'Audit New Lead' in body
    assert 'Audit Rejected Lead' in body
    status,_,body=call(client(),'/duta/crm')
    assert status==302
    row=next(x for x in call(duta,'/duta/crm')[2].split('<tr>') if 'Audit New Lead' in x)
    lead=re.search(r'/duta/crm/([0-9]+)',row).group(1)
    status,_,body=call(duta,'/duta/crm/'+lead)
    assert status==200 and 'Riwayat Follow-up' in body
    status,_,_=call(duta,'/duta/crm/'+lead,{'_token':csrf(body),'note':'CRM HTTP sentinel'})
    assert status==302
    return 'CRM HTTP sentinel' in call(duta,'/duta/crm/'+lead)[2]
check('CRM authenticated list, detail and follow-up form',crm_http)
def crm_search_http():
    status,_,body=call(duta,'/duta/crm?q=Audit+New+Lead')
    assert status==200 and 'Audit New Lead' in body and 'Audit Rejected Lead' not in body
    status,_,body=call(duta,'/duta/crm?q=081234567895')
    assert status==200 and 'Audit New Lead' in body and 'Audit Rejected Lead' not in body
    status,_,body=call(duta,'/duta/crm?q=Audit+Agenda+New')
    assert status==200 and '<h3>Audit Agenda New</h3>' not in body and '0 hasil' in body
    status,_,body=call(duta,'/duta/crm?q=Audit+New+Lead&filter=rejected')
    assert status==200 and '0 hasil' in body
    assert call(client(),'/duta/crm?q=Audit+New+Lead')[0]==302
    return call(duta,'/duta/crm?q=%25')[0]==200
check('CRM search by name and normalized phone stays scoped to affiliate and filter',crm_search_http)

def notification_http():
    import re
    status,_,body=call(duta,'/duta/notifikasi?filter=unread')
    assert status==200 and 'Pusat Notifikasi' in body
    assert call(client(),'/duta/notifikasi')[0]==302
    key=re.search(r'name="key" value="([^"]+)"',body).group(1)
    assert call(duta,'/duta/notifikasi/baca',{'_token':csrf(body),'key':key})[0]==302
    assert ('name="key" value="'+key+'"') not in call(duta,'/duta/notifikasi?filter=unread')[2]
    return call(duta,'/duta/notifikasi/baca',{'_token':csrf(body),'key':'booking:999999999'})[0]==404
check('notification list and read action require account ownership',notification_http)
def agenda_http():
    status,_,body=call(duta,'/duta/agenda')
    assert status==200 and 'Agenda Duta Hari Ini' in body and 'Audit Agenda New' not in body
    assert call(client(),'/duta/agenda')[0]==302
    assert call(duta,'/duta/agenda?filter=overdue')[0]==200
    status,_,body=call(duta,'/duta')
    return status==200 and 'Agenda Duta Hari Ini' in body
check('daily agenda and dashboard respect authenticated affiliate',agenda_http)
def bank_http():
    status,_,body=call(admin,'/admin/affiliate/bank-konten')
    assert status==200 and 'Bank Konten Promosi' in body
    data={'_token':csrf(body),'title':'HTTP Bank Sentinel','channel':'wa_status','body':'Info [LINK]','published':1}
    assert call(admin,'/admin/affiliate/bank-konten',data)[0]==302
    status,_,body=call(duta,'/duta/bank-konten?channel=wa_status')
    assert status==200 and 'HTTP Bank Sentinel' in body and 'Salin Konten' in body and '/audit-a' in body and 'Audit Content Draft' not in body
    return call(client(),'/duta/bank-konten')[0]==302 and call(duta,'/admin/affiliate/bank-konten')[0]==302
check('admin publishes content and affiliate sees personalized material',bank_http)
def content_catalog_http():
    status,_,body=call(duta,'/duta/bank-konten?channel=threads')
    assert status==200 and 'Poster Paket Aktif' in body and 'Pertanyaan sebelum memilih paket' in body
    assert 'HTTP Bank Sentinel' not in body and 'Lihat teks lengkap' in body and '/audit-a' in body
    assert 'data-copy="personal-link"' in body and 'data-copy="copy-starter-0"' in body
    return call(client(),'/duta/bank-konten?channel=threads')[0]==302
check('content catalog keeps channel filtering, personalized link and private access',content_catalog_http)

def duta_guide():
    status,headers,body=call(duta,'/duta/panduan')
    assert status==200 and 'Akademi Duta Baitullah' in body and 'no-store' in headers.get('Cache-Control','')
    assert '/duta/bank-konten' in body and '/duta/crm' in body
    assert call(client(),'/duta/panduan')[0]==302
    assert call(client(),'/duta/panduan/gambar/duta-masuk-1.jpg')[0]==302
    return call(duta,'/duta/panduan/gambar/not-listed.jpg')[0]==404
check('Duta academy is private and guide image paths are restricted',duta_guide)







check('affiliate blocked from admin routes',lambda:call(duta,'/admin/affiliate')[0]==302)
check('Duta session cannot read internal admin guide',lambda:call(duta,'/panduan-admin')[0]==302)
def short_referral():
    for path,target in [('/audit-a','/'),('/audit-new','/'),('/r/audit-new','/'),('/audit-a/nisfu-syaban','/program/nisfu-syaban'),('/r/audit-new/nisfu-syaban','/program/nisfu-syaban')]:
        code,headers,_=call(client(),path)
        assert code==302 and (p.urlparse(headers['Location']).path or '/')==target,(path,code,headers.get('Location'))
        assert 'noindex' in headers.get('X-Robots-Tag','')
    return call(client(),'/program')[0]==200 and call(client(),'/no-such-affiliate')[0]==404
check('short and legacy routes resolve current and historical codes',short_referral)
def change_code():
    code,_,body=call(duta,'/duta')
    assert code==200 and Inputs(body).fields['referral'].endswith('/audit-a')
    assert call(client(),'/duta/kode-affiliate',{'_token':csrf(body),'code':'stolen'})[0] in (302,419)
    code,headers,_=call(duta,'/duta/kode-affiliate',{'_token':csrf(body),'code':'audit-short'})
    assert code==302
    code,_,body=call(duta,'/duta')
    assert code==200 and Inputs(body).fields['referral'].endswith('/audit-short')
    assert '/audit-a' in body and 'Kode affiliate berhasil disimpan' in body
    for path in ['/audit-a','/audit-short','/r/audit-a']:
        code,headers,_=call(client(),path)
        assert code==302
        cookie=next(x for x in headers.get_all('Set-Cookie',[]) if x.startswith('azzura_ref_v2='))
        code,_,body=call(client(),'/',headers={'Cookie':cookie.split(';')[0]})
        assert code==200 and 'audit-short' in body
    return True
check('Duta can change own code and old links keep current WhatsApp attribution',change_code)

def reused():
    other=client();_,_,body=call(other,'/duta/masuk')
    code,_,_=call(other,'/duta/masuk',{'_token':csrf(body),'token':magic_token})
    return code in (302,422) and call(other,'/duta')[0]==302
check('used magic link cannot create second session',reused)
check('affiliate logout redirects and blocks current session',lambda:call(duta,'/duta/logout',{'_token':duta_csrf})[0]==302 and call(duta,'/duta')[0]==302)
check('WhatsApp lookup requires POST',lambda:call(admin,'/admin/checkout/lock?whatsapp=081234567890')[0]==405)
def logout_replay():
    c=client();_,_,body=call(admin,'/admin/affiliate/1')
    call(admin,'/admin/affiliate/1/magic',{'_token':csrf(body)})
    token=p.urlparse(Inputs(call(admin,'/admin/affiliate/1')[2]).fields['magic-link']).fragment
    call(c,'/duta/masuk')
    _,_,body=call(c,'/duta/masuk')
    call(c,'/duta/masuk',{'_token':csrf(body),'token':token})
    _,_,body=call(c,'/duta')
    jar=next(x.cookiejar for x in c.handlers if isinstance(x,u.HTTPCookieProcessor))
    old='; '.join(x.name+'='+x.value for x in jar)
    call(c,'/duta/logout',{'_token':csrf(body)})
    return call(client(),'/duta',headers={'Cookie':old})[0]==302
check('replayed session cookie after logout denied',logout_replay)
def switch_account():
    c=client()
    for ident,name in [(1,'Audit A'),(2,'Audit B')]:
        _,_,body=call(admin,f'/admin/affiliate/{ident}')
        call(admin,f'/admin/affiliate/{ident}/magic',{'_token':csrf(body)})
        token=p.urlparse(Inputs(call(admin,f'/admin/affiliate/{ident}')[2]).fields['magic-link']).fragment
        code,_,body=call(c,'/duta/masuk')
        assert code==200
        call(c,'/duta/masuk',{'_token':csrf(body),'token':token})
        code,_,body=call(c,'/duta')
        assert code==200 and ('Assalamu’alaikum, '+name+'</h1>') in body
    return 'Assalamu’alaikum, Audit A</h1>' not in body and 'Assalamu’alaikum, Audit B</h1>' in body
check('magic link switches account with explicit confirmation',switch_account)
def preference():
    c=client()
    _,_,body=call(c,'/privasi-cookie')
    code,h,_=call(c,'/privasi-cookie',{'_token':csrf(body),'choice':'deny'})
    assert code==302
    cookie=next(x for x in h.get_all('Set-Cookie',[]) if x.startswith('azzura_ref_choice='))
    code,h,_=call(client(),'/r/audit-a',headers={'Cookie':cookie.split(';')[0]})
    assert code==302
    return not any(x.startswith('azzura_ref_v2=') and 'max-age=0' not in x.lower() for x in h.get_all('Set-Cookie',[]))
check('visitor can reject referral cookie',preference)
print(f'HTTP AUDIT: {passed} passed, {failed} failed')
raise SystemExit(1 if failed else 0)

