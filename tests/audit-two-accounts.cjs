const {chromium}=require('playwright');const assert=require('node:assert/strict');
(async()=>{
 const b=await chromium.launch({channel:'chrome',headless:true,args:['--no-sandbox']});
 const base='http://127.0.0.1:8080';
 for(const [key,name,code,char] of [['VINI','Vini','vini-azzura','a'],['KLIEN','Klien Azzura','klien-azzura','b']]){
  const admin=await b.newPage(),duta=await b.newPage();
  await admin.goto(base+'/admin/login');await admin.locator('#email').fill(key.toLowerCase()+'.admin@azzuratour.test');await admin.locator('#password').fill('audit-'+key+'-password');await admin.locator('button[type=submit]').click();await admin.waitForURL('**/admin');assert.equal(await admin.locator('.admin-identity strong').textContent(),name);
  await admin.goto(base+'/admin/content/article/new');assert.ok(await admin.locator('#title').isVisible());
  await admin.goto(base+'/admin/affiliate');assert.ok((await admin.locator('body').textContent()).includes(code));
  await duta.goto(base+'/duta/masuk#'+char.repeat(64));await duta.locator('#enter').click();await duta.waitForURL('**/duta');const body=await duta.locator('body').textContent();assert.ok(body.includes(name)&&body.includes(code));assert.ok(!body.includes(key==='VINI'?'klien-azzura':'vini-azzura'));
  await duta.goto(base+'/admin');assert.equal(new URL(duta.url()).pathname,'/admin/login');
  await admin.goto(base+'/admin/password');await admin.locator('[name=current_password]').fill('audit-'+key+'-password');await admin.locator('[name=password]').fill('new-audit-'+key+'-password');await admin.locator('[name=password_confirmation]').fill('new-audit-'+key+'-password');await admin.getByRole('button',{name:'Simpan Password'}).click();await admin.getByRole('status').waitFor();
  await admin.goto(base+'/admin');assert.equal(await admin.locator('.admin-identity strong').textContent(),name);
  await admin.locator('form[action="/admin/logout"] button').click();await admin.waitForURL('**/admin/login');await admin.locator('#email').fill(key.toLowerCase()+'.admin@azzuratour.test');await admin.locator('#password').fill('new-audit-'+key+'-password');await admin.locator('button[type=submit]').click();await admin.waitForURL('**/admin');
  console.log(key+' PASS separate admin, Duta, protected roles and password rotation');await admin.close();await duta.close();
 }
 const p=await b.newPage();await p.goto(base+'/admin/login');await p.locator('#email').fill(process.env.AZZURA_ADMIN_EMAIL);await p.locator('#password').fill(process.env.AZZURA_ADMIN_PASSWORD);await p.locator('button[type=submit]').click();await p.waitForURL('**/admin');console.log('PASS legacy admin unchanged');await b.close();
})().catch(e=>{console.error(e);process.exit(1)});
