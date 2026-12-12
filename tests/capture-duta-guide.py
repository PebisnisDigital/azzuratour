"""Generate Duta tutorial images only from isolated CI; never production."""
import os,json,re
from pathlib import Path
from urllib.parse import urlparse
from playwright.sync_api import sync_playwright,expect
assert os.environ.get("APP_ENV")=="testing" and os.environ.get("DB_DATABASE")=="azzura_audit" and os.environ.get("DB_HOST")=="127.0.0.1"
BASE="http://127.0.0.1:8080"
OUT=Path("resources/admin-guide-images")
fixture=json.loads(Path("/tmp/azzura-guide-fixtures.json").read_text())
manifest={}
with sync_playwright() as p:
    browser=p.chromium.launch(headless=True)
    def context():
        ctx=browser.new_context(viewport={"width":1440,"height":1000},locale="id-ID",reduced_motion="reduce",service_workers="block")
        ctx.route("**/*",lambda r:r.continue_() if urlparse(r.request.url).netloc=="127.0.0.1:8080" or r.request.url.startswith(("data:","blob:")) else r.abort())
        return ctx
    admin=context(); ap=admin.new_page(); ap.on("dialog",lambda d:d.accept())
    ap.goto(BASE+"/admin/login")
    ap.locator("#email").fill(os.environ["AZZURA_ADMIN_EMAIL"])
    ap.locator("#password").fill(os.environ["AZZURA_ADMIN_PASSWORD"])
    ap.locator("form[action='/admin/login'] button").click()
    expect(ap.locator(".side-nav")).to_be_visible()
    ap.goto(BASE+"/admin/affiliate/"+str(fixture["affiliate_b"]))
    ap.get_by_role("button",name="Buat Magic Link").click()
    token=urlparse(ap.locator("#magic-link").input_value()).fragment
    assert re.fullmatch(r"[a-f0-9]{64}",token)
    ctx=context();page=ctx.new_page()
    def go(path):
        response=page.goto(BASE+path,wait_until="domcontentloaded")
        assert response and response.status==200,(path,response.status if response else None)
        assert urlparse(page.url).path==urlparse(path).path,(path,page.url)
    def shot(topic,selector,caption):
        el=page.locator(selector).first
        expect(el).to_be_visible()
        el.scroll_into_view_if_needed()
        filename=f"duta-{topic}-{len(manifest.get(topic,[]))+1}.jpg"
        # All visible fields are synthetic. Mask any secret-bearing inputs regardless.
        page.screenshot(path=str(OUT/filename),type="jpeg",quality=82,animations="disabled",mask=[page.locator("input[type=password],#magic-link,#token")],mask_color="#ebe3d6")
        manifest.setdefault(topic,[]).append({"file":filename,"caption":caption})
        print("CAPTURE",filename,flush=True)
    go("/duta/masuk#"+token)
    expect(page.locator("#enter")).to_be_enabled()
    shot("masuk","#enter","Tekan Masuk Dashboard pada magic link pribadi.")
    page.locator("#enter").click()
    expect(page.locator("h1")).to_contain_text("Audit B")
    go("/duta")
    shot("promosi","#link-promosi","Salin link referral pribadi.")
    shot("jamaah","#lead-name","Isi data calon jamaah yang sudah memberi izin.")
    shot("order","#order-referral","Periksa transaksi referral dan status komisi.")
    shot("cair","#pencairan","Periksa saldo dan persyaratan pencairan.")
    # Check responsive layout on real authenticated pages without touching production.
    for width in (320,390,768,1440):
        page.set_viewport_size({"width":width,"height":900})
        for path in ("/duta","/duta/crm","/duta/agenda","/duta/notifikasi","/duta/bank-konten","/duta/panduan"):
            go(path)
            expect(page.locator(".duta-navigation")).to_be_visible()
            assert page.evaluate("document.documentElement.scrollWidth <= innerWidth + 1"),(width,path,"horizontal overflow")
            assert page.locator(".duta-navigation a").count()==5
            if width<=760:
                assert page.locator(".duta-navigation").evaluate("(e)=>getComputedStyle(e).position")=="fixed"
        if width==390:
            go("/duta")
            shot("promosi",".quick-menu","Tampilan HP: menu utama dan navigasi bawah.")
            go("/duta/crm")
            expect(page.locator(".crm-mobile")).to_be_visible()
            expect(page.locator(".crm-desktop")).to_be_hidden()
            shot("crm",".crm-mobile","Tampilan HP: kartu jamaah dan tombol follow-up.")
            page.locator("#crm-search").fill("TidakAdaNamaXYZ")
            page.get_by_role("button",name="Cari Jamaah").click()
            expect(page.locator(".crm-mobile")).to_contain_text("Tidak ada calon jamaah")
    page.set_viewport_size({"width":1440,"height":1000})
    print("PASS: Duta navigation and viewport checks at 320, 390, 768 and 1440 pixels",flush=True)
    go("/duta/crm")
    shot("crm","h1","Pilih tahap calon jamaah pada CRM.")
    go("/duta/crm/"+str(fixture["crm_lead"]))
    shot("crm","#note","Catat hasil komunikasi dan jadwal berikutnya.")
    go("/duta/agenda")
    shot("agenda","h1","Periksa daftar prioritas harian.")
    go("/duta/notifikasi")
    shot("notifikasi","h1","Lihat pembaruan order dan follow-up.")
    go("/duta/bank-konten?program="+str(fixture["program"])+"&channel=wa_status")
    shot("konten","#program","Pilih program dan kanal.")
    page.locator(".material-card details summary").first.click()
    expect(page.locator(".material-card textarea").first).to_be_visible()
    shot("konten","textarea","Buka teks lengkap dan salin materi dengan link pribadi otomatis.")
    page.set_viewport_size({"width":390,"height":900})
    go("/duta/bank-konten")
    expect(page.locator(".poster-grid")).to_be_visible()
    expect(page.locator(".catalog-grid").last).to_be_visible()
    shot("konten",".poster-grid","Tampilan HP: katalog poster paket aktif.")
    page.locator(".chips a").filter(has_text="Threads").click()
    expect(page.locator(".material-label").last).to_have_text("Threads")
    page.locator(".material-card details summary").first.click()
    expect(page.locator(".material-card textarea").first).to_be_visible()
    assert "/audit-b" in page.locator(".material-card textarea").first.input_value()
    page.set_viewport_size({"width":1440,"height":1000})
    assert set(manifest)=={"masuk","promosi","jamaah","order","cair","crm","agenda","notifikasi","konten"}
    (OUT/"duta-manifest.json").write_text(json.dumps(manifest,ensure_ascii=False,indent=2),encoding="utf-8")
    go("/duta/panduan")
    expect(page.locator("h1")).to_contain_text("Akademi Duta Baitullah")
    first=page.locator("#masuk .zoom").first
    expect(first).to_be_visible()
    first.locator("img").scroll_into_view_if_needed()
    expect(first.locator("img")).to_have_js_property("complete",True)
    assert first.locator("img").evaluate("(e)=>e.naturalWidth")>0
    first.click()
    expect(page.locator("#zoom-dialog")).to_be_visible()
    page.locator("#zoom-dialog button").click()
    expect(page.locator("#zoom-dialog")).not_to_be_visible()
    anonymous=context()
    denied=anonymous.request.get(BASE+"/duta/panduan/gambar/duta-masuk-1.jpg",max_redirects=0)
    assert denied.status==302
    anonymous.close();ctx.close();admin.close();browser.close()
print("PASS: authenticated Duta guide, real screenshots, image zoom and anonymous isolation",flush=True)
