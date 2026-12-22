const {chromium} = require('playwright');
const http = require('http');
const fs = require('fs');
const path = require('path');
const script = fs.readFileSync(path.join(__dirname, '../assets/push.js'), 'utf8');
const html = `<!doctype html><html><body>
<aside data-pz-push-invite hidden><button data-pz-push-later>×</button><button data-pz-push-accept>فعال</button><button data-pz-push-preferences>انتخاب</button><p data-pz-push-invite-status></p></aside>
<dialog id="pz-push-dialog"><p class="pz-push-status"></p><input type="checkbox" value="article" checked><input type="checkbox" value="promo"><input type="checkbox" value="consultation"><p data-pz-push-code hidden></p><button data-pz-push-save>فعال</button><button data-pz-push-off hidden>خاموش</button></dialog><button data-pz-push-open>اعلان</button>
<script>
window.pzPush={key:'AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA',endpoint:'/wp-json/pezeshket-push/v1/subscription',nonce:'test',promptDelay:30};
let sub=null;window.calls=[];window.permissionResult='granted';
Object.defineProperty(window,'Notification',{value:{permission:'default',requestPermission:async()=>window.permissionResult}});
Object.defineProperty(window,'PushManager',{value:function(){}});
Object.defineProperty(navigator,'serviceWorker',{value:{ready:Promise.resolve({active:{scriptURL:location.origin+'/?pezeshket_app=worker'},pushManager:{getSubscription:async()=>sub,subscribe:async()=>{sub={endpoint:'https://fcm.googleapis.com/fcm/send/test',toJSON:()=>({endpoint:sub.endpoint,keys:{p256dh:'A'.repeat(80),auth:'B'.repeat(20)}}),unsubscribe:async()=>{sub=null}};return sub}}})}});
window.fetch=async(url,options)=>{calls.push({method:options.method,body:JSON.parse(options.body)});return {ok:true,json:async()=>({ok:true,code:'test-recipient-code'})}};
</script><script>${script}</script></body></html>`;
(async()=>{
 const server=http.createServer((req,res)=>{res.setHeader('Content-Type','text/html; charset=utf-8');res.end(html)}).listen(0,'127.0.0.1');
 await new Promise(resolve=>server.on('listening',resolve));
 const browser=await chromium.launch({executablePath:'/usr/bin/chromium',args:['--no-sandbox']});
 try{
  const page=await browser.newPage();await page.goto(`http://127.0.0.1:${server.address().port}`);
  await page.locator('[data-pz-push-invite]').waitFor({state:'visible'});
  await page.locator('[data-pz-push-accept]').click();
  await page.waitForFunction(()=>calls.length===1);
  const result=await page.evaluate(()=>({calls,decision:JSON.parse(localStorage.getItem('pzPushDecision')),code:localStorage.getItem('pzPushCode')}));
  if(result.calls[0].method!=='POST'||result.calls[0].body.topics.join(',')!=='article,promo'||result.decision.value!=='accepted'||result.code!=='test-recipient-code')throw Error('accept flow failed');
  await page.locator('[data-pz-push-open]').click();await page.locator('[data-pz-push-off]').click();
  await page.waitForFunction(()=>calls.length===2);
  if((await page.evaluate(()=>calls[1].method))!=='DELETE')throw Error('unsubscribe failed');
  const later=await browser.newPage();await later.goto(`http://127.0.0.1:${server.address().port}`);
  await later.locator('[data-pz-push-invite]').waitFor({state:'visible'});await later.locator('[data-pz-push-later]').first().click();
  if((await later.evaluate(()=>JSON.parse(localStorage.getItem('pzPushDecision')).value))!=='later')throw Error('dismiss flow failed');
  const denied=await browser.newPage();await denied.goto(`http://127.0.0.1:${server.address().port}`);
  await denied.locator('[data-pz-push-invite]').waitFor({state:'visible'});
  await denied.evaluate(()=>{window.permissionResult='denied'});
  await denied.locator('[data-pz-push-accept]').click();
  const deniedState=await denied.evaluate(()=>({calls:calls.length,decision:JSON.parse(localStorage.getItem('pzPushDecision')).value}));
  if(deniedState.calls!==0||deniedState.decision!=='denied')throw Error('denied permission was incorrectly subscribed');
  console.log('PASS: invitation, browser consent, subscription, unsubscribe, later choice, and denied permission.');
 }finally{await browser.close();server.close()}
})().catch(error=>{console.error(error);process.exitCode=1});
