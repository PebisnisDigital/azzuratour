import os
from pathlib import Path
from playwright.sync_api import sync_playwright, expect
assert os.environ.get('DB_DATABASE')=='azzura_audit'
base='http://127.0.0.1:8080'
Path('audit-screenshots').mkdir(exist_ok=True)
with sync_playwright() as p:
    browser=p.chromium.launch()
    page=browser.new_page(viewport={'width':1366,'height':900})
    errors=[]
    page.on('pageerror',lambda e: errors.append(str(e)))
    page.goto(base+'/',wait_until='domcontentloaded')
    nav=page.locator('#navlinks a').all_text_contents()
    assert len(nav)==9,nav
    page.screenshot(path='audit-screenshots/home-desktop.png',timeout=15000)
    for route in ['/program','/artikel','/kontak','/privasi-cookie']:
        page.goto(base+route,wait_until='domcontentloaded')
        assert page.locator('#navlinks a').all_text_contents()==nav,route
    print('PASS desktop shared public navigation',flush=True)
    page.set_viewport_size({'width':390,'height':844})
    page.goto(base+'/artikel',wait_until='domcontentloaded')
    expect(page.locator('#menu')).to_be_visible()
    page.locator('#menu').click()
    expect(page.locator('#menu')).to_have_attribute('aria-expanded','true')
    page.locator('#navlinks a[href="/program"]').click()
    expect(page).to_have_url(base+'/program')
    expect(page.locator('#menu')).to_have_attribute('aria-expanded','false')
    page.screenshot(path='audit-screenshots/program-mobile.png',timeout=15000)
    print('PASS mobile navigation opens, routes and closes',flush=True)
    page.set_viewport_size({'width':1366,'height':900})
    page.goto(base+'/admin/login')
    page.locator('#email').fill(os.environ['AZZURA_ADMIN_EMAIL'])
    page.locator('#password').fill(os.environ['AZZURA_ADMIN_PASSWORD'])
    page.locator('button[type=submit]').click()
    expect(page).to_have_url(base+'/admin')
    page.goto(base+'/admin/checkout')
    page.locator('#program-id').select_option(value=page.locator('#program-id option').filter(has_text='Nisfu').get_attribute('value'))
    page.locator('#room').select_option('Quad')
    page.locator('#quantity').fill('2')
    total=page.locator('#total-preview').inner_text()
    assert ''.join(x for x in total if x.isdigit())=='69900000',total
    page.locator('#initial-payment').fill('1000000')
    remaining=page.locator('#remaining-preview').inner_text()
    assert ''.join(x for x in remaining if x.isdigit())=='68900000',remaining
    page.locator('#whatsapp').fill('081234567890')
    page.locator('#check-lock').click()
    expect(page.locator('#lock-result')).to_contain_text('audit-a')
    page.screenshot(path='audit-screenshots/checkout-desktop.png',timeout=15000)
    print('PASS checkout JS price, remaining balance and private lock lookup',flush=True)
    page.set_viewport_size({'width':390,'height':844})
    expect(page.locator('#checkout-form')).to_be_visible()
    page.screenshot(path='audit-screenshots/checkout-mobile.png',timeout=15000)
    print('PASS checkout form visible at 390px',flush=True)
    assert not errors, errors
    print('BROWSER AUDIT: 4 passed, 0 failed',flush=True)
    browser.close()
