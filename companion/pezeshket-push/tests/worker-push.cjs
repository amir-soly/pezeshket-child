const fs=require('fs');
const vm=require('vm');
const path=require('path');
const source=fs.readFileSync(path.join(__dirname,'../../../assets/app/worker.js'),'utf8');
const handlers={};let shown;
const self={pezeshketWorker:{enabled:true,icon:'https://pezeshket.com/default.png',badge:'https://pezeshket.com/badge.png',assets:[]},location:{origin:'https://pezeshket.com',hostname:'pezeshket.com'},registration:{showNotification:async(title,options)=>{shown={title,options}}},addEventListener:(type,handler)=>{handlers[type]=handler}};
vm.runInNewContext(source,{self,URL,Set,Promise,caches:{},fetch:async()=>{},Response});
(async()=>{
 let pending;
 handlers.push({data:{json:()=>({title:'خبر تازه',body:'متن تست',url:'https://pezeshket.com/magazine/',icon:'https://pezeshket.com/logo.png',image:'https://pezeshket.com/banner.jpg'})},waitUntil:p=>{pending=p}});
 await pending;
 if(shown.options.icon!=='https://pezeshket.com/logo.png'||shown.options.image!=='https://pezeshket.com/banner.jpg'||shown.options.dir!=='rtl')throw Error('notification artwork or RTL missing');
 shown=null;
 handlers.push({data:{json:()=>({title:'خطا',url:'https://untrusted.example/path'})},waitUntil:p=>{pending=p}});
 if(shown!==null)throw Error('external click target accepted');
 console.log('PASS: notification icon, image, RTL, and target validation.');
})().catch(error=>{console.error(error);process.exitCode=1});
