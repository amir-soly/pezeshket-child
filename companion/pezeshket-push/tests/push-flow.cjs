const {chromium} = require('playwright');
const http = require('http');
const fs = require('fs');
const path = require('path');
const script = fs.readFileSync(path.join(__dirname, '../assets/push.js'), 'utf8');
const css = fs.readFileSync(path.join(__dirname, '../assets/push.css'), 'utf8');
const svg = fs.readFileSync(path.join(__dirname, '../assets/permission-guide.svg'));
const assert = (value, message) => { if (!value) throw Error(message); };
function html(repeat, installed) { return `<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><style>${css}</style></head><body>
<button data-pz-push-open hidden>تنظیمات</button>
<aside class="pz-push-invite" data-pz-push-invite hidden><button data-pz-push-later>×</button><strong>خبرهای سلامت</strong><p>مقاله‌های تازه را دریافت کنید.</p><div class="pz-push-invite-actions"><button data-pz-push-accept>دریافت</button><button data-pz-push-later>بعداً</button></div><p class="pz-push-invite-status" data-pz-push-invite-status></p></aside>
<div class="pz-push-permission-coach" data-pz-permission-coach hidden></div>
<dialog id="pz-push-dialog"><p class="pz-push-status"></p><input type="checkbox" value="article" checked><input type="checkbox" value="promo"><input type="checkbox" value="consultation"><p data-pz-push-code hidden></p><button data-pz-push-save>فعال</button><button data-pz-push-off hidden>خاموش</button></dialog>
<script>
${installed ? "window.matchMedia=()=>({matches:true});" : ''}
window.pzPush={key:'AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA',endpoint:'/wp-json/pezeshket-push/v1/subscription',nonce:'test',promptDelay:30,repeat:'${repeat}'};
window.calls=[];window.permissionResult='default';window.requestResult='granted';window.permissionCalls=0;
Object.defineProperty(window,'Notification',{value:{get permission(){return window.permissionResult},requestPermission:async()=>{permissionCalls++;permissionResult=requestResult;return requestResult}}});
Object.defineProperty(window,'PushManager',{value:function(){}});
let sub=localStorage.getItem('testSub')?makeSub():null;
function makeSub(){return {endpoint:'https://fcm.googleapis.com/fcm/send/test',toJSON(){return {endpoint:this.endpoint,keys:{p256dh:'A'.repeat(80),auth:'B'.repeat(20)}}},async unsubscribe(){sub=null;localStorage.removeItem('testSub')}}}
Object.defineProperty(navigator,'serviceWorker',{value:{ready:Promise.resolve({active:{scriptURL:location.origin+'/?pezeshket_app=worker'},pushManager:{getSubscription:async()=>sub,subscribe:async()=>{sub=makeSub();localStorage.setItem('testSub','1');return sub}}})}});
window.fetch=async(url,options)=>{calls.push({method:options.method,body:JSON.parse(options.body)});return {ok:true,json:async()=>({ok:true,code:'test-recipient-code'})}};
</script><script>${script}</script></body></html>`; }
(async()=>{
 const server=http.createServer((req,res)=>{
  if(req.url.startsWith('/permission-guide.svg')){res.setHeader('Content-Type','image/svg+xml');res.end(svg);return}
  const url=new URL(req.url,'http://localhost');res.setHeader('Content-Type','text/html; charset=utf-8');res.end(html(url.searchParams.get('repeat')||'day',url.searchParams.has('installed')));
 }).listen(0,'127.0.0.1');
 await new Promise(resolve=>server.on('listening',resolve));
 const base=`http://127.0.0.1:${server.address().port}`;
 const browser=await chromium.launch({executablePath:'/usr/bin/chromium',args:['--no-sandbox']});
 try{
  const context=await browser.newContext();const page=await context.newPage();await page.goto(base+'/?repeat=day');
  await page.locator('[data-pz-push-invite]').waitFor({state:'visible'});
  const box=await page.locator('[data-pz-push-invite]').boundingBox();assert(box.x<30&&box.y<30,'invitation is not top-left');
  assert(await page.locator('[data-pz-push-open]').isHidden(),'settings visible outside installed app');
  await page.locator('[data-pz-push-accept]').click();
  await page.waitForFunction(()=>calls.length===1);
  const result=await page.evaluate(()=>({calls,decision:JSON.parse(localStorage.getItem('pzPushDecision')),code:localStorage.getItem('pzPushCode'),permissionCalls}));
  assert(result.calls[0].method==='POST'&&result.calls[0].body.topics.join(',')==='article,promo'&&result.decision.value==='accepted'&&result.code==='test-recipient-code'&&result.permissionCalls===1,'accept flow failed');
  await page.reload();await page.waitForTimeout(100);
  assert(await page.locator('[data-pz-push-invite]').isHidden(),'accepted visitor was invited again');
  await page.goto(base+'/?installed=1');assert(await page.locator('[data-pz-push-open]').isVisible(),'installed app settings hidden');
  await page.locator('[data-pz-push-open]').click();await page.locator('[data-pz-push-off]').click();await page.waitForFunction(()=>calls.length===1);
  assert(await page.evaluate(()=>calls[0].method)==='DELETE','unsubscribe failed');
  const day=await browser.newContext();const later=await day.newPage();await later.goto(base+'/?repeat=day');
  await later.locator('[data-pz-push-invite]').waitFor({state:'visible'});await later.locator('[data-pz-push-later]').last().click();
  await later.reload();await later.waitForTimeout(100);assert(await later.locator('[data-pz-push-invite]').isHidden(),'24-hour choice ignored');
  await later.evaluate(()=>localStorage.setItem('pzPushDecision',JSON.stringify({value:'later',at:Date.now()-86400001})));
  await later.reload();await later.locator('[data-pz-push-invite]').waitFor({state:'visible'});
  const visitContext=await browser.newContext();const first=await visitContext.newPage();await first.goto(base+'/?repeat=visit');
  await first.locator('[data-pz-push-invite]').waitFor({state:'visible'});await first.locator('[data-pz-push-later]').last().click();
  await first.reload();await first.waitForTimeout(100);assert(await first.locator('[data-pz-push-invite]').isHidden(),'visit choice repeated within same visit');
  const second=await visitContext.newPage();await second.goto(base+'/?repeat=visit');await second.locator('[data-pz-push-invite]').waitFor({state:'visible'});
  const desktopGuide=await browser.newContext({viewport:{width:1440,height:900}});const guided=await desktopGuide.newPage();await guided.goto(base);
  await guided.locator('[data-pz-push-invite]').waitFor({state:'visible'});
  await guided.evaluate(()=>{Notification.requestPermission=()=>new Promise(resolve=>{window.finishPermission=resolve})});
  await guided.locator('[data-pz-push-accept]').click();
  const halo=await guided.locator('[data-pz-permission-coach]').boundingBox();
  const guide = await guided.locator('[data-pz-push-invite]').boundingBox();
  assert(halo.y<=0 && halo.x<=110 && halo.x+halo.width>=470 && halo.y+halo.height>=180, 'desktop halo does not cover the reference area');
  assert(guide.x>halo.x+halo.width, 'desktop guide overlaps the halo');
  await guided.setViewportSize({width:800,height:900});
  const narrowGuide = await guided.locator('[data-pz-push-invite]').boundingBox();
  assert(narrowGuide.y>halo.y+halo.height && narrowGuide.x+narrowGuide.width<=800, 'narrow desktop guide overlaps the halo or overflows');
  await guided.evaluate(()=>window.finishPermission('granted'));await guided.waitForFunction(()=>calls.length===1);
  const mobileContext=await browser.newContext({viewport:{width:390,height:844},isMobile:true,hasTouch:true});
  const mobile=await mobileContext.newPage();await mobile.goto(base);await mobile.locator('[data-pz-push-invite]').waitFor({state:'visible'});
  await mobile.evaluate(()=>{Notification.requestPermission=()=>new Promise(resolve=>{window.finishPermission=resolve})});
  await mobile.locator('[data-pz-push-accept]').click();
  assert(await mobile.locator('[data-pz-permission-coach]').isHidden(),'desktop halo shown on mobile');
  const mobileBox=await mobile.locator('[data-pz-push-invite]').boundingBox();
  assert(mobileBox.y>500,'mobile instruction is not clear of the browser prompt: '+JSON.stringify(mobileBox));
  assert((await mobile.locator('[data-pz-push-invite-status]').textContent()).includes('مرورگر'),'mobile browser instruction missing');
  await mobile.evaluate(()=>window.finishPermission('granted'));await mobile.waitForFunction(()=>calls.length===1);
  const deniedContext=await browser.newContext();const denied=await deniedContext.newPage();await denied.goto(base);
  await denied.locator('[data-pz-push-invite]').waitFor({state:'visible'});await denied.evaluate(()=>window.requestResult='denied');await denied.locator('[data-pz-push-accept]').click();
  const deniedState=await denied.evaluate(()=>({calls:calls.length,decision:JSON.parse(localStorage.getItem('pzPushDecision')).value}));
  assert(deniedState.calls===0&&deniedState.decision==='denied','denied permission subscribed');
  console.log('PASS: one-click invitation, browser permission, permanent accept, repeat modes, app-only settings, and denial.');
 }finally{await browser.close();server.close()}
})().catch(error=>{console.error(error);process.exitCode=1});
