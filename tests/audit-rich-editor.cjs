const {chromium}=require('playwright');const assert=require('node:assert/strict');
// Temporary isolated audit only. Resolve the eight flagged public Composer packages
// in a scratch directory, leaving the running browser test app untouched.
{
  const fs = require('node:fs'), path = require('node:path'), {execFileSync}=require('node:child_process');
  assert.equal(process.env.APP_ENV,'testing');
  assert.equal(process.env.DB_DATABASE,'azzura_audit');
  const cwd=fs.mkdtempSync(path.join(require('node:os').tmpdir(),'azzura-audit-'));
  for(const name of ['composer.json','composer.lock']) fs.copyFileSync(name,path.join(cwd,name));
  const targets=["guzzlehttp/guzzle","league/commonmark","symfony/error-handler","symfony/http-foundation","symfony/http-kernel","symfony/mailer","symfony/mime","symfony/routing"];
  execFileSync('composer',['update', ...targets, '--with-dependencies','--minimal-changes','--no-install','--no-interaction','--no-scripts','--no-plugins','--no-progress'],{cwd,stdio:'inherit'});
  const packages=JSON.parse(fs.readFileSync(path.join(cwd,'composer.lock'),'utf8')).packages;
  const before=JSON.parse(fs.readFileSync('composer.lock','utf8')).packages;
  assert.deepEqual(packages.map(p=>p.name),before.map(p=>p.name));
  for(const pkg of packages.filter((p,i)=>p.version!==before[i].version)){
    assert.ok(pkg.source.url.startsWith('https://github.com/'));
    console.log('RESOLVED_PUBLIC_PACKAGE '+JSON.stringify(pkg));
  }
  execFileSync('composer',['audit','--locked','--no-dev'],{cwd,stdio:'inherit'});
}
(async()=>{const b=await chromium.launch({channel:'chrome',headless:true,args:['--no-sandbox']});const base='http://127.0.0.1:8080';const p=await b.newPage({viewport:{width:390,height:844}});
await p.goto(base+'/admin/content/article/new');await p.locator('#email').fill(process.env.AZZURA_ADMIN_EMAIL);await p.locator('#password').fill(process.env.AZZURA_ADMIN_PASSWORD);await p.locator('button[type=submit]').click();await p.waitForURL('**/admin/content/article');
assert.equal(await p.locator('[data-nav-label="Dashboard"]').count(),0);assert.equal(await p.locator('.article-create').count(),1);assert.equal(await p.locator('.kpi').count(),3);assert.equal(await p.locator('[data-nav-label="Artikel & Blog"]').evaluate(e=>e.classList.contains('active')),true);await p.goto(base+'/admin');await p.waitForURL(base+'/admin/content/article');await p.locator('.article-create').click();await p.waitForURL(base+'/admin/content/article/new');await p.locator('.tiptap').waitFor();await p.locator('#title').fill('Audit Rich Editor');await p.locator('#focus_keyword').fill('umroh pertama');assert.equal(await p.locator('#slug').inputValue(),'audit-rich-editor');const edit=p.locator('.tiptap');await edit.click();await edit.pressSequentially('Panduan Umroh');await p.locator('[data-rich=h2]').click();await edit.press('End');await edit.press('Enter');await edit.pressSequentially('Isi artikel dengan format.');await p.locator('[data-rich=table]').click();assert.ok(await edit.locator('table').isVisible());await p.locator('[data-rich=addRow]').click();assert.equal(await edit.locator('tr').count(),4);
await p.locator('[data-rich=image]').click();await p.locator('#rich-image-file').setInputFiles({name:'test.png',mimeType:'image/png',buffer:Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a1ZkAAAAASUVORK5CYII=','base64')});await p.locator('#rich-image-alt').fill('Foto uji');await p.locator('#rich-image-apply').click();await edit.locator('img').waitFor();assert.equal(await edit.locator('img').getAttribute('alt'),'Foto uji');
// Move the caret away from the selected PNG before inserting a second block.
await edit.press('Control+End');
await edit.press('Enter');
await edit.pressSequentially('Foto berikutnya');
await edit.press('Enter');
assert.equal(await edit.locator('img[alt="Foto uji"]').count(),1);
// Exercise the inline upload independently of the thumbnail, including guest access.
const avif=Buffer.from('AAAAIGZ0eXBhdmlmAAAAAGF2aWZtaWYxbWlhZk1BMUIAAAD5bWV0YQAAAAAAAAAvaGRscgAAAAAAAAAAcGljdAAAAAAAAAAAAAAAAFBpY3R1cmVIYW5kbGVyAAAAAA5waXRtAAAAAAABAAAAHmlsb2MAAAAARAAAAQABAAAAAQAAASEAAAAcAAAAKGlpbmYAAAAAAAEAAAAaaW5mZQIAAAAAAQAAYXYwMUNvbG9yAAAAAGppcHJwAAAAS2lwY28AAAAUaXNwZQAAAAAAAAAQAAAAEAAAABBwaXhpAAAAAAMICAgAAAAMYXYxQ4EADAAAAAATY29scm5jbHgAAgACAAIAAAAAF2lwbWEAAAAAAAAAAQABBAECgwQAAAAkbWRhdAoGGAz/2gCAMhIYAAAAUAAAAKmMwyOlEoC0UMA=','base64');
await p.locator('[data-rich=image]').click();
const picker=p.locator('#rich-image-file');
assert.ok((await picker.getAttribute('accept')).split(',').includes('.avif'));
await picker.setInputFiles({name:'foto.AVIF',mimeType:'application/octet-stream',buffer:avif});
await p.locator('#rich-image-alt').fill('Gambar AVIF');
const uploaded=p.waitForResponse(r=>r.url()===base+'/admin/content/article/image');
await p.locator('#rich-image-apply').click();
const responseAvif=await uploaded;
assert.equal(responseAvif.status(),200);
const {url}=await responseAvif.json();
assert.match(url,/^\/images\/cms-\w+\.avif$/);
const avifSelector='img[alt="Gambar AVIF"]';
await edit.locator(avifSelector).evaluate(e=>e.decode());
assert.equal(await edit.locator('img').count(),2);
assert.ok((await p.locator('#body_html').inputValue()).includes(url));
console.log('PASS editor displays both uploaded images');
const invalid=await p.request.post(base+'/admin/content/article/image',{
  headers:{Accept:'application/json'},
  multipart:{_token:await p.locator('[name=_token]').first().inputValue(),
    image:{name:'fake.avif',mimeType:'image/avif',buffer:Buffer.from('not an image')}}
});
assert.equal(invalid.status(),422);
await p.locator('input[name=published]').check();await p.getByRole('button',{name:'Simpan Artikel'}).click();await p.waitForURL('**/admin/content/article');assert.equal(await p.locator('.kpi strong').allTextContents().then(v=>v.join(',')),'1,1,0');const guest=await b.newPage();await guest.goto(base+'/artikel/audit-rich-editor');assert.equal(await guest.locator('.article-rich h2').first().textContent(),'Panduan Umroh');assert.ok(await guest.locator('.article-rich table').isVisible());await guest.locator('.article-rich img[alt="Foto uji"]').evaluate(e=>e.decode());
const photo=guest.locator('.article-rich '+avifSelector);
assert.equal(await photo.getAttribute('src'),url);
await photo.scrollIntoViewIfNeeded();
await photo.evaluate(e=>e.decode());
const media=await guest.request.get(base+url);
assert.equal(media.headers()['content-type'],'image/avif');
assert.deepEqual(await media.body(),avif);
await p.locator('tr').filter({hasText:'Audit Rich Editor'}).getByRole('link',{name:'Edit',exact:true}).click();await p.locator('.tiptap').waitFor();assert.equal(await p.locator('#focus_keyword').inputValue(),'umroh pertama');assert.ok(await p.locator('#slug').evaluate(e=>e.readOnly));assert.ok(await p.locator('.tiptap h2').isVisible());
assert.equal(await p.locator('.tiptap '+avifSelector).getAttribute('src'),url);
console.log('PASS inline AVIF upload, guest rendering, edit, original bytes and invalid file rejection');
const response=await p.request.post(base+'/admin/content/article',{form:{_token:await p.locator('[name=_token]').first().inputValue(),title:'Audit HTML Security',slug:'audit-html-security',body_html:'<p>Safe text</p><script>alert(1)</script><img src="https://evil.invalid/x" onerror="alert(1)"><a href="javascript:alert(1)" onclick="alert(1)">Unsafe link</a><svg onload="alert(1)"></svg>',published:'1'}});assert.ok(response.ok());await guest.goto(base+'/artikel/audit-html-security');const rich=guest.locator('.article-rich');assert.ok((await rich.textContent()).includes('Safe text'));assert.equal(await rich.locator('script,svg,img,[onclick],[onerror],[href^="javascript:"]').count(),0);
const legacy=await p.request.post(base+'/admin/content/article',{form:{_token:await p.locator('[name=_token]').first().inputValue(),title:'Legacy Plain',body:'Legacy plain line\nSecond line',published:'1'}});assert.ok(legacy.ok());await guest.goto(base+'/artikel/legacy-plain');assert.ok((await guest.locator('.article-body').textContent()).includes('Second line'));await p.goto(base+'/admin/content/article');await p.locator('tr').filter({hasText:'Legacy Plain'}).getByRole('link',{name:'Edit',exact:true}).click();await p.locator('.tiptap').waitFor();assert.ok((await p.locator('.tiptap').textContent()).includes('Second line'));await p.setViewportSize({width:1440,height:900});assert.ok(await p.locator('.rich-toolbar').isVisible());console.log('PASS single article menu, redirect, real totals, Tiptap headings, table, local image, alt, slug, keyword, publish, edit, legacy, XSS protection');await b.close()})().catch(e=>{console.error(e);process.exit(1)});
