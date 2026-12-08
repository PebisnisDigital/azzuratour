"""Cold-context browser checks for responsive poster transfer, isolated DB only."""
import os,json
from playwright.sync_api import sync_playwright
assert os.environ["DB_DATABASE"]=="azzura_audit"
base="http://127.0.0.1:8080"
with sync_playwright() as p:
    browser=p.chromium.launch()
    def measure(path,width,dpr,original=False):
        ctx=browser.new_context(viewport={"width":width,"height":844},device_scale_factor=dpr)
        page=ctx.new_page()
        if original:
            def restore(route):
                url=route.request.url
                if url.endswith("-640.webp"):
                    route.continue_(url=url.replace("-640.webp",".webp"))
                else: route.continue_()
            page.route("**/*",restore)
        page.goto(base+path,wait_until="load")
        for img in page.locator("img.poster, img.program-photo").all():
            img.scroll_into_view_if_needed()
            img.evaluate("(e)=>e.decode()")
        page.wait_for_timeout(200)
        result=page.evaluate("""() => ({posters:[...document.querySelectorAll('img.poster,img.program-photo')].map(e=>({src:e.currentSrc,ok:e.naturalWidth>0})),bytes:performance.getEntriesByType('resource').filter(e=>/nisfu-syaban|itikaf-tanah-suci|garuda-november/.test(e.name)).reduce((a,e)=>a+e.encodedBodySize,0)})""")
        ctx.close()
        return result
    baseline=measure("/program",390,1,True)
    mobile=measure("/program",390,1)
    high=measure("/program",390,3)
    assert len(mobile["posters"])>=2 and all(x["ok"] and "-640.webp" in x["src"] for x in mobile["posters"]),mobile
    assert all(x["ok"] and "-640.webp" not in x["src"] for x in high["posters"]),high
    assert 0<mobile["bytes"]<baseline["bytes"],(baseline,mobile)
    detail=browser.new_page(viewport={"width":390,"height":844})
    detail.goto(base+"/program/nisfu-syaban")
    image=detail.locator("main .grid > img")
    assert image.get_attribute("src").endswith("nisfu-syaban.webp")
    assert image.evaluate("(e)=>e.decode().then(()=>e.naturalWidth)")>=1000
    print("OPTIMIZE_BROWSER "+json.dumps({"baseline":baseline,"mobile":mobile,"highDpr":high}),flush=True)
    browser.close()
