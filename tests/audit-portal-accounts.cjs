const {chromium}=require('playwright');const assert=require('node:assert/strict');
(async()=>{
 const b=await chromium.launch({channel:'chrome',headless:true,args:['--no-sandbox']});const base='http://127.0.0.1:8080';
 async function activate(role,letter){
  const p=await b.newPage({viewport:{width:390,height:844}});
  await p.goto(base+'/akses/aktivasi/'+role+'#'+letter.repeat(64));
  await p.locator('#name').fill('Audit '+letter);await p.locator('#email').fill('audit-'+letter+'@example.invalid');
  if(role==='admin'){await p.locator('#password').fill('Audit-only-pass-'+letter+'123');await p.locator('#password_confirmation').fill('Audit-only-pass-'+letter+'123');}
  else{await p.locator('#whatsapp').fill(letter==='c'?'081234567891':'081234567892');await p.locator('#code').fill('audit-'+letter+'-duta');}
  await p.locator('input[name=confirmed]').check();await p.locator('#submit').click();await p.waitForURL(base+(role==='admin'?'/admin/content/article':'/duta'));
  return p;
 }
 const a=await activate('admin','a'),b2=await activate('admin','b');
 await a.goto(base+'/admin/content/article/new');assert.ok(await a.locator('#title').isVisible());
 await b2.goto(base+'/admin/analytics');assert.equal(new URL(b2.url()).pathname,'/admin/analytics');
 const c=await activate('duta','c'),d=await activate('duta','d');
 assert.ok((await c.locator('body').textContent()).includes('audit-c-duta'));assert.ok((await d.locator('body').textContent()).includes('audit-d-duta'));
 await c.goto(base+'/admin');assert.equal(new URL(c.url()).pathname,'/admin/login');
 await a.context().clearCookies();await a.goto(base+'/admin/login');await a.locator('#email').fill('audit-a@example.invalid');await a.locator('#password').fill('Audit-only-pass-a123');await a.locator('button[type=submit]').click();await a.waitForURL(base+'/admin/content/article');
 const reuse=await b.newPage();await reuse.goto(base+'/akses/aktivasi/admin#'+'a'.repeat(64));await reuse.locator('#name').fill('Replay');await reuse.locator('#email').fill('replay@example.invalid');await reuse.locator('#password').fill('Replay-only-pass123');await reuse.locator('#password_confirmation').fill('Replay-only-pass123');await reuse.locator('input[name=confirmed]').check();await reuse.locator('#submit').click();await reuse.waitForFunction(()=>document.querySelector('#error').textContent.includes('sudah digunakan'));await reuse.goto(base+'/admin');assert.equal(new URL(reuse.url()).pathname,'/admin/login');
 const legacy=await b.newPage();await legacy.goto(base+'/admin/login');await legacy.locator('#email').fill(process.env.AZZURA_ADMIN_EMAIL);await legacy.locator('#password').fill(process.env.AZZURA_ADMIN_PASSWORD);await legacy.locator('button[type=submit]').click();await legacy.waitForURL(base+'/admin/content/article');
 console.log('PASS two independent admins, two independent Duta accounts, login, access isolation, replay rejection, legacy admin preserved');await b.close();
})().catch(e=>{console.error(e);process.exit(1)});
