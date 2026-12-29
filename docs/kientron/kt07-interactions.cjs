const {chromium}=require('playwright-core'),assert=require('node:assert/strict');
(async()=>{const b=await chromium.launch({channel:'chrome'});try{
const p=await b.newPage(),base='http://127.0.0.1:18861/';
await p.route('**/*',r=>r.request().url().startsWith(base)?r.continue():r.abort());
await p.goto(base);const links=await p.locator('#kt-nav a').evaluateAll(a=>a.map(x=>x.href));
for(const i of [0,1,2]){
await p.goto(links[i]);const block=i===1?'.kt-values':'.kt-services_list';
if(i===0)await p.locator('.kt-slider button').first().click();
for(const width of [360,390,768,1024,1280,1366,1440,1920]){
await p.setViewportSize({width,height:900});
if(i===0){
for(let j=0;j<3;j++){
await p.locator('.kt-slider button').nth(j+1).click();await p.waitForTimeout(530);
const target=p.locator('.kt-slider a:not([inert])');assert.equal(await target.getAttribute('href'),await p.locator('.kt-featured a').nth(j).getAttribute('href'));
assert(await target.evaluate(x=>Math.abs(x.getBoundingClientRect().x-x.parentNode.getBoundingClientRect().x)<1))
}}
if(i===1){await p.locator('.kt-letter summary').press('Enter');await p.waitForTimeout(850);assert((await p.locator('.kt-letter p').boundingBox()).y<300);await p.locator('.kt-letter summary').press('Space')}
else{assert.deepEqual(await p.locator(block+' img').evaluateAll(xs=>xs.map(x=>x.src.match(/service-(\d)/)[1])),['0','1','2','3'])}
const cards=p.locator(block+' article');
for(let k=0;k<4;k++){
await cards.nth(k).hover();await p.waitForTimeout(320);
assert.equal(await cards.nth(k).locator('.kt-lift').evaluate(x=>getComputedStyle(x).transform),'matrix(1, 0, 0, 1, 0, -7)');
await p.mouse.move(0,0);await p.waitForTimeout(235);assert(await cards.locator('.kt-lift').evaluateAll(a=>a.every(x=>getComputedStyle(x).transform==='none')))
}console.log(i,width,'OK')
}
}
}finally{await b.close()}})()
