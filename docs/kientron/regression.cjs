// Only run against the isolated fixture with pre_wp_mail intercepted.
const { chromium } = require('playwright-core');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const base = 'http://127.0.0.1:18762/';
const views = {home:'',about:'?page_id=5',services:'?page_id=6',projects:'?page_id=7',single:'?ot_portfolio=nha-chi-trang',contact:'?page_id=8'};
async function test(browser) {
  let page;
  const external = new Set();
  const errors = [];

  async function fresh(width) {
    if (page) await page.close();
    page = await browser.newPage({viewport:{width,height:width<1000?844:900}});
    page.setDefaultTimeout(10000);
    page.on('pageerror', e => errors.push(e.message));

    page.on('console', m => {
      if (m.type() !== 'error') return;
      if (m.location().url.includes('.kaspersky-labs.com/')) {
        external.add('Blocked local antivirus injection');
      } else errors.push([m.location().url,m.text()]);
    });
    await page.route('**/*', r => r.request().url().startsWith(base) ? r.continue() : r.abort());
  }
  async function visit(path) {
    const response = await page.goto(base + path);
    assert.equal(response.status(), 200, path);
  }
  fs.mkdirSync('shots',{recursive:true});
  const results = [];
  for (const [key,path] of Object.entries(views)) {
    for (const width of [390,768,1366,1920]) {
      await fresh(width);
      await visit(path);
      assert.equal(await page.locator('body.kt26.kt-'+key).count(),1,key);
      assert.equal(await page.locator('h1').count(),1,key);
      assert.equal(await page.locator('script[src*="/theratio/js/"]').count(),0);

      await page.evaluate(() => { for (const img of document.images) img.loading = 'eager'; });
      await page.waitForLoadState('networkidle');
      await page.evaluate(() => Promise.all([...document.images].map(img => img.decode())));
      const overflow = await page.evaluate(() => document.documentElement.scrollWidth - innerWidth);
      results.push({key,width,overflow});
      // Warm the off-screen tiles before recording the full document.
      await page.screenshot({fullPage:true,type:'jpeg'});
      await page.waitForTimeout(1500);
      await page.screenshot({path:'shots/'+key+'-'+width+'.jpg',fullPage:true,quality:85});
      if (width === 390 && key === 'home') {
        const menu = page.locator('.kt-bar button');
        await menu.press('Enter');
        assert(await page.locator('#kt-nav').isVisible());
        await menu.press('Escape');
        assert(await page.locator('#kt-nav').isHidden());
      }
    }
    if (key === 'about') {
      for (const summary of await page.locator('summary').all()) {
        await summary.press('Enter');
        assert.equal(await page.locator('details[open]').count(),1);
        await summary.press('Space');
      }
    }
    console.log(key,results.slice(-4).map(r=>r.overflow));
  }
  fs.writeFileSync('shots/matrix.json', JSON.stringify(results,null,2));
  await visit(views.projects);
  await page.getByRole('link',{name:'Nhà ở',exact:true}).click();
  assert.equal(await page.locator('.kt-list a').count(),9);
  await page.locator('.kt-pagination').getByText('2',{exact:true}).click();
  assert.match(page.url(),/ktcat=2/);
  assert.match(page.url(),/ktpg=2/);
  assert.equal(await page.locator('.kt-list a').count(),2);
  await page.locator('.kt-list a').filter({hasText:'Nhà chị Trang'}).click();
  assert.equal(page.url(),base+views.single);
  await visit('?ot_portfolio=du-an-14');
  assert(await page.locator('input[type=password]').isVisible());
  assert.equal(await page.locator('.kt-gallery').count(),0);
  await visit('?ot_portfolio=du-an-13');
  assert.match(await page.locator('.kt-description').innerText(),/Nội dung cũ/);
  assert.equal(await page.locator('.kt-cover img').count(),0);
  await visit(views.projects+'&ktpg[]=9&ktcat[]=3');
  assert.equal(await page.locator('.kt-list a').count(),9);
  console.log('navigation, filtering, page 2, fallback, password OK');
  if (process.env.KT_MAIL_INTERCEPTED === '1') {
    await visit(views.contact);
    const submit = page.locator('.wpcf7-submit');
    await submit.click();
    await page.locator('.wpcf7-not-valid').first().waitFor();
    await page.fill('[name=your-name]','QA');
    await page.fill('[name=your-phone]','+12025550123');
    for (const name of ['service','building']) await page.selectOption('[name='+name+']',{index:1});
    await submit.click();
    await page.locator('form.sent').waitFor();
    console.log('CF7 invalid + sent (mail intercepted) OK');
  }
  console.log('console',errors,external);
  assert.deepEqual(errors,[]);
  assert(!results.some(r=>r.overflow));
  await visit('?page_id=9');
  assert.equal(await page.locator('body.kt26').count(),0);
  await page.getByText(/Nội dung cũ/).first().waitFor({timeout:15000});
  console.log('legacy page OK');
}
chromium.launch({channel:'chrome'}).then(async browser=>{
  try { await test(browser); } finally { await browser.close(); }
}).catch(err=>{console.error(err);process.exitCode=1;});
