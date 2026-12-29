const { chromium } = require("playwright-core"),
  fs = require("fs"),
  assert = require("node:assert/strict");
const site = process.argv[2],
  base = "http://127.0.0.1:" + (site === "Y" ? 18861 : 18864) + "/";
assert(["X", "Y"].includes(site));
const out = "dist/kt08/" + site + "/";
fs.mkdirSync(out, { recursive: true });
(async () => {
  const browser = await chromium.launch({ channel: "chrome" });
  const p = await browser.newPage();
  const issues = [],
    matrix = [];
  p.on("pageerror", (e) => issues.push(e.message));
  p.on("console", (m) => {
    if (
      m.type() === "error" &&
      !m.location().url.includes(".kaspersky-labs.com/")
    )
      issues.push(m.text());
  });
  p.on("response", (r) => {
    if (r.status() >= 400) issues.push(r.url() + " " + r.status());
  });
  await p.route("**/*", (r) =>
    r.request().url().startsWith(base) ? r.continue() : r.abort(),
  );
  await p.goto(base);
  const links = await p
    .locator("#kt-nav a")
    .evaluateAll((a) => a.map((el) => el.href));
  const featured = await p
    .locator(".kt-featured a")
    .evaluateAll((a) => a.map((el) => el.href));
  assert.equal(links.length, 5);
  assert.equal(featured.length, 4);
  const urls = [...links, featured[0]];
  for (const [i, key] of [
    "home",
    "about",
    "services",
    "projects",
    "contact",
    "single",
  ].entries()) {
    await p.goto(urls[i]);
    if (i === 0) await p.locator(".kt-slider button").first().click();
    assert.equal(await p.locator("body.kt26.kt-" + key).count(), 1);
    assert.equal(await p.locator('script[src*="/studio.js"]').count(), 1);
    assert.equal(await p.locator('link[href*="/studio.css"]').count(), 1);
    assert(
      !/client[1-6]\.svg|qa@example.invalid|localhost|Nội dung gốc home/.test(
        await p.content(),
      ),
    );

    if (key === "contact") assert(await p.locator("form.wpcf7-form").count());
    if (key === "home")
      assert.equal(await p.locator(".kt-services_list img").count(), 4);
    await p.evaluate(() => {
      for (const img of document.images) img.loading = "eager";
    });
    for (const width of [360, 390, 768, 1024, 1280, 1366, 1440, 1920, 2048]) {
      await p.setViewportSize({ width, height: width < 1000 ? 844 : 900 });
      await p.evaluate(() => document.fonts.ready);
      // A viewport change can invalidate a pending decode when srcset switches.
      await p.evaluate(
        () =>
          new Promise((resolve) =>
            requestAnimationFrame(() => requestAnimationFrame(resolve)),
          ),
      );
      await p.waitForFunction(() =>
        [...document.images].every(
          (img) => img.complete && img.naturalWidth > 0,
        ),
      );
      if (width > 900 && i !== 5) {
        const r = await p.locator("#kt-nav").boundingBox();
        assert(Math.abs(r.x + r.width / 2 - width / 2) < 1);
      }
      const stats = await p.evaluate(() => {
        const el = (s) => document.querySelector(s);
        return {
          overflow: document.documentElement.scrollWidth - innerWidth,
          font: getComputedStyle(document.body).fontFamily,
          logo: el(".kt-brand img")?.offsetHeight,
          partner: el(".kt-partners img")?.offsetHeight,
          hero: el(".kt-hero img")?.offsetWidth,
          grid:
            el(".kt-list") &&
            getComputedStyle(el(".kt-list")).gridTemplateColumns,
          form: el(".wpcf7-form")?.offsetWidth,
          images: document.images.length,
          footer: !!el(".kt-foot"),
          header: !!el(".kt-bar"),
          title: el("h1").textContent,
        };
      });
      if (stats.overflow) issues.push([key, width, stats.overflow]);
      assert(!(stats.logo > 110 || stats.partner > 110));
      assert.equal(stats.footer, !["contact", "single"].includes(key));
      assert.equal(stats.header, key !== "single");
      matrix.push({ key, width, ...stats });
      await p.screenshot({ type: "jpeg", fullPage: true });
      await p.waitForTimeout(220);
      await p.screenshot({
        path: out + key + "-" + width + ".jpg",
        quality: 86,
        fullPage: true,
      });
      if (key === "home" && width === 360) {
        await p.locator(".kt-bar>button").press("Enter");
        assert(await p.locator("#kt-nav").isVisible());
        await p.keyboard.press("Escape");
        assert(await p.locator("#kt-nav").isHidden());
      }
    }
    console.log(key, matrix.length);
    fs.writeFileSync(
      out + "matrix.json",
      JSON.stringify({ matrix, issues }, null, 2),
    );
  }
  assert.deepEqual(issues, []);
  await browser.close();
})().catch((e) => {
  console.error(e);
  process.exit(1);
});
