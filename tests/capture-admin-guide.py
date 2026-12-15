"""Capture actual admin pages in the isolated CI database, never production."""
import os, json, re
from pathlib import Path
from urllib.parse import urlparse
from playwright.sync_api import sync_playwright, expect

assert os.environ.get("APP_ENV")=="testing" and os.environ.get("DB_DATABASE")=="azzura_audit" and os.environ.get("DB_HOST")=="127.0.0.1"
BASE="http://127.0.0.1:8080"
OUT=Path("resources/admin-guide-images")
OUT.mkdir(parents=True, exist_ok=True)
manifest={}
fixture=json.loads(Path('/tmp/azzura-guide-fixtures.json').read_text())
article=int(fixture['article']); affiliate=int(fixture['affiliate']); transaction=int(fixture['transaction']); withdrawal=int(fixture['withdrawal'])
assert all(x>0 for x in (article,affiliate,transaction,withdrawal))
with sync_playwright() as p:
    browser=p.chromium.launch(headless=True)
    ctx=browser.new_context(viewport={"width":1440,"height":1000},device_scale_factor=1,locale="id-ID",reduced_motion="reduce",service_workers="block")
    ctx.route("**/*",lambda route: route.continue_() if urlparse(route.request.url).netloc=="127.0.0.1:8080" or route.request.url.startswith(("data:","blob:")) else route.abort())
    page=ctx.new_page()
    page.set_default_timeout(10000)
    page.on('dialog',lambda d:d.accept())
    def go(path):
        r=page.goto(BASE+path,wait_until="domcontentloaded")
        assert r and r.status==200,(path,r.status if r else None)
        assert urlparse(page.url).netloc=="127.0.0.1:8080"
        page.wait_for_timeout(250)
    def target(selector):
        x=page.locator(selector).first
        expect(x).to_be_visible()
        return x
    def capture(topic,step,caption,selector=None,mask=False):
        item=target(selector) if selector else None
        if item:
            item.scroll_into_view_if_needed()
            item.evaluate("(e)=>{e.dataset.guideOldOutline=e.style.outline;e.dataset.guideOldOffset=e.style.outlineOffset;e.style.outline='3px solid #d52222';e.style.outlineOffset='4px'}")
        page.evaluate("document.activeElement?.blur()")
        page.wait_for_timeout(180)
        n=len(manifest.get(topic,{}).get(str(step),[]))+1
        name=f"{topic}-{step}-{n}.jpg"
        # Never show invitation or magic tokens, even on the synthetic test site.
        masks=[page.locator("input:not([type=hidden]), textarea")] if mask else [page.locator("input[type=password],#magic-link,#admin-invite")]
        page.screenshot(path=str(OUT/name),type="jpeg",quality=83,animations="disabled",mask=masks,mask_color="#ebe3d6")
        if item:
            item.evaluate("(e)=>{e.style.outline=e.dataset.guideOldOutline||'';e.style.outlineOffset=e.dataset.guideOldOffset||'';delete e.dataset.guideOldOutline;delete e.dataset.guideOldOffset}")
        manifest.setdefault(topic,{}).setdefault(str(step),[]).append({"file":name,"caption":caption})
        print("CAPTURE",name,flush=True)
    def click(selector):
        target(selector).click()
        page.wait_for_load_state("domcontentloaded")
        page.wait_for_timeout(250)
    def nav(topic,step,path,caption):
        go("/admin/content/article")
        capture(topic,step,caption,f'.side-nav a[href="{path}"]')
        click(f'.side-nav a[href="{path}"]')
        assert urlparse(page.url).path==path
    go("/admin/login")
    capture("mulai",1,"Isi email dan password, lalu klik Masuk.","form[action='/admin/login']")
    page.locator("#email").fill(os.environ["AZZURA_ADMIN_EMAIL"])
    page.locator("#password").fill(os.environ["AZZURA_ADMIN_PASSWORD"])
    click("form[action='/admin/login'] button")
    expect(page.locator(".side-nav")).to_be_visible()
    capture("mulai",2,"Setelah login, menu admin muncul di sidebar.",".side-nav")
    capture("mulai",4,"Klik Keluar jika sudah selesai.","form[action='/admin/logout'] button")
    # Responsive and keyboard checks in the isolated application.
    for width in (320,390,768,1440):
        page.set_viewport_size({"width":width,"height":900})
        for path in ("/admin/content/article","/admin/admins","/admin/affiliate","/admin/jamaah","/admin/checkout","/admin/affiliate/bank-konten","/admin/affiliate/withdrawals"):
            go(path)
            assert page.evaluate("document.documentElement.scrollWidth <= innerWidth + 1"),(width,path,"horizontal overflow")
            assert page.locator("main h1").is_visible()
            for region in page.locator("main .table-wrap[role=region]").all():
                assert region.get_attribute("tabindex")=="0"
        if width<=850:
            go("/admin/content/article")
            page.locator("#sidebar-toggle").click()
            expect(page.locator("#sidebar-toggle")).to_have_attribute("aria-expanded","true")
            expect(page.locator(".side-nav")).to_be_visible()
            page.keyboard.press("Escape")
            expect(page.locator("#sidebar-toggle")).to_have_attribute("aria-expanded","false")
            expect(page.locator("#sidebar-toggle")).to_be_focused()
            if width==390:
                page.locator("#sidebar-toggle").click()
                capture("mulai",2,"Tampilan HP: menu admin dapat dibuka dari tombol menu.",".side-nav")
                page.keyboard.press("Escape")
    page.set_viewport_size({"width":1440,"height":1000})
    print("PASS: admin responsive viewport and keyboard navigation checks",flush=True)


    nav("artikel",1,"/admin/content/article","Klik Artikel & Blog pada sidebar.")
    capture("artikel",1,"Di daftar artikel, klik + Buat Artikel.","a.article-create")
    click("a.article-create")
    capture("artikel",2,"Form artikel baru: isi judul dan metadata.","#title")
    # Editor is built from the same source as the production release.
    editor=page.locator(".rich-editor-shell").first
    if editor.is_visible():
        capture("artikel",3,"Toolbar editor untuk mengatur isi artikel.",".rich-toolbar")
    else:
        capture("artikel",3,"Kolom isi artikel.","#body")
    capture("artikel",4,"Pilih thumbnail dan isi alt text.","#image")
    capture("artikel",5,"Untuk draft, biarkan Publikasikan tidak tercentang, lalu simpan.","form button:has-text('Simpan Artikel')")
    go(f"/admin/content/article/{article}")
    capture("artikel",6,"Contoh artikel yang sudah disimpan dalam pengujian.",f"a[href='/admin/content/article/{article}/preview']")
    capture("content-seo",2,"Tentukan focus keyword pada artikel.","#focus_keyword")
    capture("content-seo",3,"Lihat skor dan pemeriksaan konten.","#content-seo-panel")
    capture("technical",3,"Panel audit Mobile dan Desktop. Tombol nonaktif bila API belum terhubung.","#technical-seo-panel")
    nav("seo",1,"/admin/content/article/seo-dashboard","Klik SEO Dashboard.")
    capture("seo",2,"Pilih periode, lalu Ambil Data Google jika sudah terhubung.","#gsc-days")
    capture("seo",4,"Cek Indeks pada baris artikel. Koneksi Google diperlukan.","button[data-inspect]")
    nav("google",1,"/admin/seo-integrations","Buka SEO & Integrasi Google.")
    capture("google",3,"Masukkan API Key, simpan, dan tes koneksi.","form[action='/admin/seo-integrations/psi']")
    capture("google",6,"Form konfigurasi OAuth Search Console.","form[action='/admin/seo-integrations/gsc']")
    capture("google",7,"Hubungkan Akun Google setelah konfigurasi disimpan.","form[action='/admin/seo-integrations/connect'] button")
    nav("analytics",1,"/admin/analytics","Klik Live Analytics.")
    capture("analytics",1,"Contoh kartu statistik dari database pengujian.",".traffic-grid")
    capture("analytics",2,"Pilih periode riwayat traffic.","#tr-days")
    capture("tracking",1,"Gulir ke Pengaturan Tracking & Analytics.","#tracking-settings")
    capture("tracking",4,"Isi ID tracking dan simpan pengaturan.","#tracking-settings button")

    nav("admin",1,"/admin/admins","Klik Daftar Admin.")
    capture("admin",2,"Form Tambah Admin: nama, email, dan role.","form[action='/admin/admins']")
    page.locator("#admin-name").fill("Staf Contoh")
    page.locator("#admin-email").fill("staf-contoh@example.invalid")
    page.locator("#admin-role").select_option("editor")
    click("form[action='/admin/admins'] button")
    capture("admin",3,"Undangan dibuat. Salin dan kirim pribadi (token disamarkan).","#admin-invite",mask=True)
    account=page.locator(".admin-account-row").filter(has_text="staf-contoh@example.invalid")
    for width in (320,390,768,1440):
        page.set_viewport_size({"width":width,"height":900})
        assert page.evaluate("document.documentElement.scrollWidth <= innerWidth + 1"),(width,"admin accounts overflow")
        trigger=account.locator("summary")
        expect(trigger).to_be_visible()
        assert trigger.bounding_box()["height"]>=43
        trigger.click()
        for btn in account.locator(".admin-menu-items button").all():
            expect(btn).to_be_visible()
            rect=btn.bounding_box()
            assert rect and rect["height"]>=43 and rect["x"]>=0 and rect["x"]+rect["width"]<=width+1,(width,btn.inner_text(),rect)
        account.locator(".admin-edit-open").click()
        expect(account.locator("dialog")).to_be_visible()
        assert account.locator("dialog").bounding_box()["width"]<=width
        account.locator(".admin-edit-close").click()
        expect(account.locator("dialog")).not_to_be_visible()
    page.set_viewport_size({"width":1440,"height":1000})
    for selector in (".admin-role-text",".admin-status",".admin-account-menu"):
        positions=[item.bounding_box()["x"] for item in page.locator(".admin-account-row "+selector).all()]
        assert max(positions)-min(positions)<=1,(selector,positions)
    capture("admin",4,"Daftar admin dengan kolom tetap.",".admin-list")
    account.locator("summary").click()
    capture("admin",4,"Buka Kelola untuk memilih tindakan.",".admin-account-row:has-text('staf-contoh@example.invalid') .admin-menu-items")
    account.locator(".admin-edit-open").click()
    capture("admin",4,"Ubah role atau status di jendela edit.",".admin-account-row:has-text('staf-contoh@example.invalid') dialog")
    account.locator(".admin-edit-close").click()
    page.set_viewport_size({"width":390,"height":844})
    capture("admin",4,"Tampilan HP: daftar ringkas tanpa geser horizontal.",".admin-account-row:has-text('staf-contoh@example.invalid')")
    page.set_viewport_size({"width":1440,"height":1000})
    print("PASS: admin account actions desktop and mobile",flush=True)


    nav("affiliate",1,"/admin/affiliate","Klik Affiliate.")
    capture("affiliate",1,"Klik tambah affiliate.","a.btn[href='/admin/affiliate/new']")
    click("a.btn[href='/admin/affiliate/new']")
    capture("affiliate",2,"Form data affiliate baru.","#name")
    capture("affiliate",3,"Periksa status dan persetujuan, lalu Simpan Affiliate.","button:has-text('Simpan Affiliate')")
    go(f"/admin/affiliate/{affiliate}")
    capture("affiliate",4,"Contoh detail affiliate tersimpan.","#name")
    capture("magic",2,"Klik Buat Magic Link pada akun yang aktif.","button:has-text('Buat Magic Link')")
    click("button:has-text('Buat Magic Link')")
    # Popup is populated from a real one-time test token; all fields are masked.
    expect(page.locator("#magic-popup")).to_be_visible()
    capture("magic",2,"Popup salin link pribadi dan teks chat (token disamarkan).","#magic-popup",mask=True)
    click("#magic-close")
    capture("magic",4,"Salin Link Promosi untuk dibagikan ke calon jamaah.","button:has-text('Salin Link Promosi')")

    nav("komisi",1,"/admin/affiliate/commissions","Klik Pengaturan Komisi.")
    capture("komisi",2,"Pilih jenis dan besaran komisi umum.","#global-mode")
    capture("komisi",3,"Simpan Komisi Umum setelah diverifikasi.","button:has-text('Simpan Komisi Umum')")
    capture("komisi",4,"Atur komisi khusus paket dan simpan.","button:has-text('Simpan Komisi Paket')")
    nav("program",1,"/admin/affiliate/programs","Klik Program Affiliate.")
    capture("program",2,"Tombol status promosi berada pada daftar paket.","main form[action^='/admin/affiliate/programs/'] button")
    nav("bank-konten",1,"/admin/affiliate/bank-konten","Buka Bank Konten Promosi.")
    capture("bank-konten",2,"Isi judul, kanal dan materi.", "form[action='/admin/affiliate/bank-konten']")
    nav("lock",1,"/admin/affiliate/locks","Klik Lock & Cookie.")
    capture("lock",1,"Atur durasi dan metode cookie referral.","#attribution")
    capture("lock",2,"Pilih jenis lock sesuai kebijakan.","#lock-mode")
    capture("lock",5,"Simpan perubahan lock setelah verifikasi.","button:has-text('Simpan Perubahan Lock')")

    nav("checkout",1,"/admin/checkout","Klik Checkout Manual.")
    capture("checkout",2,"Isi identitas jamaah dan pilih paket.","#program-id")
    capture("checkout",3,"Klik Cek Lock Affiliate setelah mengisi WhatsApp.","#check-lock")
    capture("checkout",4,"Isi pembayaran yang sudah diterima beserta referensinya.","#initial-payment")
    capture("checkout",5,"Konfirmasi data dan klik Simpan Checkout.","button:has-text('Simpan Checkout')")
    go(f"/admin/jamaah/{transaction}")
    capture("checkout",6,"Contoh hasil transaksi dari pengujian, bukan transaksi klien.","main .box")
    nav("jamaah",1,"/admin/jamaah","Klik Data Jamaah.")
    capture("jamaah",1,"Buka detail salah satu pemesanan.",f"main a[href='/admin/jamaah/{transaction}']")
    click(f"main a[href='/admin/jamaah/{transaction}']")
    capture("jamaah",2,"Contoh total, pembayaran, sisa, dan status komisi.","main .box")
    capture("jamaah",3,"Pilih tindakan pembayaran, refund, atau pembatalan.","#action")
    capture("jamaah",6,"Simpan Catatan hanya setelah tindakan diverifikasi.","button:has-text('Simpan Catatan')")
    nav("pencairan",1,"/admin/affiliate/withdrawals","Klik Komisi & Pencairan.")
    selector=f"main a[href='/admin/affiliate/withdrawals/{withdrawal}']"
    capture("pencairan",1,"Buka detail pengajuan contoh.",selector)
    click(selector)
    capture("pencairan",2,"Periksa pengajuan, pilih Setujui, dan konfirmasi.","#withdraw-action")
    page.locator("#withdraw-action").select_option("approved")
    page.locator("input[name=confirmed]").check()
    click("button:has-text('Simpan Status')")
    capture("pencairan",4,"Setelah persetujuan, tersedia Catat transfer berhasil. Ini hanya data latihan.","#withdraw-action")
    page.locator("#withdraw-action").select_option("paid")
    page.locator("#transfer-reference").fill("CONTOH-TRANSFER-LATIHAN")
    capture("pencairan",4,"Isi referensi transfer yang telah diverifikasi.","#transfer-reference")
    page.locator("input[name=confirmed]").check()
    click("button:has-text('Simpan Status')")
    capture("pencairan",4,"Contoh hasil setelah pencairan dicatat; tidak ada transfer uang sungguhan.","main .box")
    go("/admin/content/article")
    capture("website",1,"Klik Lihat Website untuk membuka halaman publik.",'.side-nav a[href="/"]')
    go("/")
    capture("website",2,"Tampilan homepage dari aplikasi yang sedang diuji.")
    for width in (320,390,768,1440):
        page.set_viewport_size({"width":width,"height":900})
        for path in ("/","/program","/program/nisfu-syaban","/tentang-kami","/artikel","/kontak"):
            go(path)
            assert page.evaluate("document.documentElement.scrollWidth <= innerWidth + 1"),(width,path,"horizontal overflow")
            if width<=1020:
                expect(page.locator(".mobile-consult")).to_be_visible()
                assert page.locator(".mobile-consult").get_attribute("href").startswith("https://wa.me/")
        if width==390:
            go("/")
            expect(page.locator(".hero-intro .actions")).to_be_visible()
            capture("website",2,"Tampilan HP: tombol konsultasi di header dan hero.",".hero-intro .actions")
            page.locator("#menu").click()
            expect(page.locator("#menu")).to_have_attribute("aria-expanded","true")
            expect(page.locator("#navlinks")).to_be_visible()
            page.keyboard.press("Escape")
            expect(page.locator("#menu")).to_have_attribute("aria-expanded","false")
    page.set_viewport_size({"width":1440,"height":1000})
    print("PASS: public mobile CTA, menu and responsive viewport checks",flush=True)
    # Asset and animation checks use real local fixtures, not a simulated speed score.
    page.set_viewport_size({"width":390,"height":900})
    page.emulate_media(reduced_motion="no-preference")
    go("/")
    hero=page.locator(".hero-slide-first")
    if hero.count():
        expect(hero).to_have_attribute("fetchpriority","high")
        expect(page.locator(".hero-slide-second")).to_have_attribute("fetchpriority","low")
        page.wait_for_function("document.querySelector('.hero-slide-first').naturalWidth > 0")
        page.locator("#galeri").scroll_into_view_if_needed()
        expect(page.locator("#hero-stage")).to_have_class(re.compile("hero-motion-paused"))
        assert page.locator(".hero-slide-second").evaluate("(e)=>getComputedStyle(e).animationPlayState")=="paused"
        page.evaluate("window.scrollTo({top:0,behavior:'instant'})")
        expect(page.locator("#hero-stage")).not_to_have_class(re.compile("hero-motion-paused"))
    go("/program/nisfu-syaban")
    expect(page.locator(".program-poster-full")).to_be_visible()
    poster=page.locator(".program-poster-full img")
    page.wait_for_function("document.querySelector('.program-poster-full img').naturalWidth > 0")
    if poster.get_attribute("srcset"):
        assert "-640.webp" in poster.evaluate("(e)=>e.currentSrc")
        full=page.locator(".program-poster-full").get_attribute("href")
        reduced=poster.evaluate("(e)=>new URL(e.currentSrc).pathname")
        full_bytes=len(page.request.get(BASE+full).body())
        small_bytes=len(page.request.get(BASE+reduced).body())
        assert 0<small_bytes<full_bytes,(small_bytes,full_bytes)
        print("PERF: mobile poster bytes",small_bytes,"original bytes",full_bytes,flush=True)
    page.emulate_media(reduced_motion="reduce")
    page.set_viewport_size({"width":1440,"height":1000})
    print("PASS: local image loading, responsive poster and offscreen hero animation",flush=True)
    (OUT/"manifest.json").write_text(json.dumps(manifest,ensure_ascii=False,indent=2),encoding="utf-8")
    go("/panduan-admin")
    page.locator("#mulai .tutorial-steps summary").click()
    first=page.locator("#mulai .guide-zoom").first
    expect(first).to_be_visible()
    first.locator("img").scroll_into_view_if_needed()
    expect(first.locator("img")).to_have_js_property("complete",True)
    assert first.locator("img").evaluate("(e)=>e.naturalWidth")>0
    first.click()
    expect(page.locator("#guide-dialog")).to_be_visible()
    page.locator("#guide-dialog-close").click()
    expect(page.locator("#guide-dialog")).not_to_be_visible()
    anon=browser.new_context()
    try:
        denied=anon.request.get(BASE+"/panduan-admin/gambar/mulai-1-1.jpg")
        assert denied.status==403,denied.status
    finally:
        anon.close()
    print("PASS: private screenshots render, enlarge and reject anonymous access",flush=True)
    ctx.close()
    browser.close()
expected={"mulai","admin","analytics","tracking","artikel","content-seo","technical","seo","google","affiliate","magic","komisi","program","lock","checkout","jamaah","pencairan","website","bank-konten"}
assert set(manifest)==expected
(OUT/"manifest.json").write_text(json.dumps(manifest,ensure_ascii=False,indent=2),encoding="utf-8")
print("PASS: captured",sum(len(v) for t in manifest.values() for v in t.values()),"real screenshots across",len(manifest),"topics",flush=True)
