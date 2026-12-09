const {chromium}=require('playwright');const assert=require('node:assert/strict');const {execFileSync}=require('node:child_process');
(async()=>{
 execFileSync('php',['tests/seed-audit-roles.php']);
 const b=await chromium.launch({channel:'chrome',headless:true,args:['--no-sandbox']});const base='http://127.0.0.1:8080';
 async function login(email,pw,landing='/admin'){
  const p=await b.newPage({viewport:{width:1280,height:900}});await p.goto(base+'/admin/login');
  await p.locator('#email').fill(email);await p.locator('#password').fill(pw);await p.locator('button[type=submit]').click();await p.waitForURL(base+landing);return p;
 }
 async function code(p,path){return (await p.goto(base+path)).status();}
 async function post(p,path,data){return p.evaluate(async ({path,data})=>{const t=document.querySelector('input[name=_token]').value;const res=await fetch(path,{method:'POST',headers:{Accept:'application/json','Content-Type':'application/json','X-CSRF-TOKEN':t},body:JSON.stringify(data),redirect:'manual'});return res.status;},{path,data});}
 const owner=await login('owner@example.invalid','Audit-owner-only-123');
 assert.equal(await code(owner,'/admin/admins'),200);assert.ok(await owner.getByText('Manajemen Admin',{exact:true}).isVisible());
 const legacy=await login(process.env.AZZURA_ADMIN_EMAIL,process.env.AZZURA_ADMIN_PASSWORD);assert.equal(await code(legacy,'/admin/admins'),200);
 const ordinary=await login('audit-a@example.invalid','Audit-only-pass-a123');
 assert.equal(await ordinary.locator('.side-nav a[href="/admin/admins"]').count(),0);assert.equal(await code(ordinary,'/admin/admins'),403);assert.equal(await code(ordinary,'/admin/content/article/new'),200);
 assert.equal(await post(ordinary,'/admin/admins',{name:'Unauthorized',email:'bad@example.invalid',role:'superadmin'}),403);
 const ownerRow=owner.locator('.admin-account-row').filter({hasText:'owner@example.invalid'});const ownerId=await ownerRow.getAttribute('data-admin-id');
 assert.equal(await post(owner,'/admin/admins/'+ownerId,{name:'Audit Owner',role:'admin',enabled:'0'}),422);
 assert.equal(await post(legacy,'/admin/admins/'+ownerId,{name:'Audit Owner',role:'admin',enabled:'0'}),422);
 async function create(role){
  await owner.goto(base+'/admin/admins');await owner.locator('#new-admin-name').fill('Audit '+role);await owner.locator('#new-admin-email').fill(role+'@example.invalid');await owner.locator('#new-admin-role').selectOption(role);
  await owner.getByRole('button',{name:'+ Buat Undangan Admin',exact:true}).click();await owner.waitForSelector('#admin-invitation-link');
  const link=await owner.locator('#admin-invitation-link').inputValue();const p=await b.newPage();await p.goto(link);await p.locator('#name').fill('Audit '+role);await p.locator('#email').fill('wrong@example.invalid');await p.locator('#password').fill('Audit-role-only-123');await p.locator('#password_confirmation').fill('Audit-role-only-123');await p.locator('input[name=confirmed]').check();await p.locator('#submit').click();await p.waitForFunction(()=>document.querySelector('#error').textContent.includes('email yang tercantum'));await p.locator('#email').fill(role+'@example.invalid');await p.locator('#submit').click();await p.waitForURL(base+({marketing:'/admin/analytics',finance:'/admin/jamaah'}[role]||'/admin'));return p;
 }
 const editor=await create('editor');assert.equal(await code(editor,'/admin/content/article/new'),200);assert.equal(await post(editor,'/admin/affiliate',{name:'no'}),403);assert.equal(await code(editor,'/admin/jamaah'),403);assert.equal(await code(editor,'/admin/analytics'),403);
 const marketing=await create('marketing');assert.equal(await marketing.locator('#tracking-settings').count(),0);assert.equal(await post(marketing,'/admin/analytics/settings',{enabled:'0',provider:'none'}),403);assert.equal(await code(marketing,'/admin/analytics/live'),200);assert.equal(await code(marketing,'/admin/content/article'),403);
 const finance=await create('finance');assert.equal(await code(finance,'/admin/checkout'),200);assert.equal(await code(finance,'/admin/affiliate/withdrawals'),200);assert.equal(await code(finance,'/admin/affiliate/commissions'),403);assert.equal(await code(finance,'/admin/admins'),403);
 await owner.goto(base+'/admin/admins');const row=owner.locator('.admin-account-row').filter({hasText:'editor@example.invalid'});await row.locator('summary').click();await row.locator('select[name=role]').selectOption('finance');await row.getByRole('button',{name:'Simpan Akses'}).click();await owner.waitForURL(base+'/admin/admins');
 await editor.goto(base+'/admin/content/article');assert.equal(new URL(editor.url()).pathname,'/admin/login');await editor.locator('#email').fill('editor@example.invalid');await editor.locator('#password').fill('Audit-role-only-123');await editor.locator('button[type=submit]').click();await editor.waitForURL(base+'/admin/jamaah');assert.equal(await code(editor,'/admin/content/article'),403);
 await owner.goto(base+'/admin/admins');const row2=owner.locator('.admin-account-row').filter({hasText:'editor@example.invalid'});await row2.locator('summary').click();await row2.locator('select[name=enabled]').selectOption('0');await row2.getByRole('button',{name:'Simpan Akses'}).click();await owner.waitForURL(base+'/admin/admins');await editor.goto(base+'/admin/jamaah');assert.equal(new URL(editor.url()).pathname,'/admin/login');
 await owner.setViewportSize({width:390,height:844});assert.ok(await owner.getByText('Manajemen Admin',{exact:true}).isVisible());assert.equal(await owner.evaluate(()=>document.documentElement.scrollWidth>innerWidth),false);
 console.log('PASS owner and legacy access, ordinary admin denied, role matrix, email-bound invitation, role session invalidation, disabled account, self and last superadmin guard, mobile');await b.close();
})().catch(e=>{console.error(e);process.exit(1)});
