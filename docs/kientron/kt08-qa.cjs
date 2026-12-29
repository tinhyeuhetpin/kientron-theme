const pw = require("playwright-core"),
  fs = require("fs"),
  assert = require("node:assert/strict");
const channel = process.argv[2] || "chrome",
  base = "http://127.0.0.1:18864/",
  out = "dist/kt08/" + channel + "/";
fs.mkdirSync(out, { recursive: true });
(async () => {
  const b = await (pw[channel] || pw.chromium).launch(
    pw[channel] ? {} : { channel },
  );
  const ctx = await b.newContext({
    viewport: { width: 1366, height: 840 },
    ...(channel === "chrome"
      ? { recordVideo: { dir: out, size: { width: 1366, height: 840 } } }
      : {}),
  });
  try {
    const p = await ctx.newPage(),
      wait = (n) => p.waitForTimeout(n),
      l = (s) => p.locator(s),
      shot = async (name) =>
        p.screenshot({ path: out + name + ".jpg", quality: 90 });
    const errors = [];
    p.on("pageerror", (e) => errors.push(e.message));
    p.setDefaultTimeout(9000);
    await ctx.route("**/*", (r) =>
      r.request().url().startsWith(base) ? r.continue() : r.abort(),
    );
    await p.goto(base);
    const links = await l("#kt-nav a").evaluateAll((xs) =>
      xs.map((x) => x.href),
    );
    const center = async (s) => {
      await l(s)
        .first()
        .evaluate((x) => x.scrollIntoView({ block: "center" }));
      await wait(320);
    };
    await wait(450);
    await l(".kt-slider button").nth(2).click();
    await wait(1100);
    await shot("hero");
    await center(".kt-services_list");
    for (const card of await l(".kt-services_list article").all()) {
      await card.hover();
      await wait(440);
      const t = await card
        .locator(".kt-lift")
        .evaluate((x) => getComputedStyle(x).transform);
      assert(t.includes("-12"), t);
    }
    await shot("lift");
    await p.mouse.move(0, 0);
    await wait(420);
    console.log("lift OK");
    await p.goto(links[1]);
    await center(".kt-letter");
    const letter = l(".kt-letter summary");
    await letter.hover();
    await wait(480);
    await shot("paper");
    await letter.click();
    await wait(970);
    await shot("story");
    assert(await l(".kt-letter[open] p").isVisible());
    await p.keyboard.press("Escape");
    await wait(980);
    assert.equal(await l(".kt-letter[open]").count(), 0);
    await letter.press("Enter");
    await p.keyboard.press("Space");
    await wait(960);
    assert(await l(".kt-letter[open] p").isVisible());
    await letter.press("Space");
    await wait(980);
    console.log("letter OK");
    await center(".kt-principles");
    const cards = l(".kt-flip");
    assert.equal(await cards.count(), 3);
    const heights = () =>
      cards.evaluateAll((xs) => xs.map((x) => x.offsetHeight));
    const h = await heights();
    await shot("front");
    for (const [i, card] of (await cards.all()).entries()) {
      await card.click();
      await wait(700);
      assert.equal(await card.getAttribute("aria-expanded"), "true");
      assert.deepEqual(await heights(), h);
      assert(
        await card
          .locator(".kt-reverse")
          .evaluate((x) => x.scrollHeight <= x.clientHeight + 1),
      );
      if (i === 0) await shot("reverse");
      await card.press("Enter");
      await wait(670);
    }
    console.log("flip OK");
    await center(".kt-orbit");
    const angle = () =>
      l(".kt-orbit i")
        .first()
        .evaluate((x) => getComputedStyle(x).rotate);
    const a = await angle();
    await shot("orbit1");
    await wait(channel === "chrome" ? 3150 : 640);
    await shot("orbit2");
    assert.notEqual(a, await angle());
    assert.equal(
      await l(".kt-orbit h2").evaluate((x) => getComputedStyle(x).transform),
      "none",
    );
    await p.evaluate(() => scrollTo(0, 0));
    await wait(350);
    assert.equal(
      await l(".kt-orbit i")
        .first()
        .evaluate((x) => getComputedStyle(x).animationPlayState),
      "paused",
    );
    console.log("orbit", a, await angle());
    const find = l(".kt-finder summary"),
      input = l("[type=search]");
    await find.click();
    await wait(250);
    assert(await input.evaluate((x) => x === document.activeElement));
    for (const [q, n] of [
      ["Không gian", 6],
      ["Vườn xanh", 1],
      ["Đà Lạt", 1],
      ["Về chúng tôi", 1],
      ["Ghi chú tuyệt mật", 0],
      ["zzztttt", 0],
    ]) {
      await input.fill(q);
      await p.waitForResponse(
        (r) =>
          r.url().includes("search") &&
          r.url().includes("q=") &&
          r.status() === 200,
      );
      await wait(250);
      const hits = l(".kt-finder .kt-hit");
      assert.equal(await hits.count(), n, q);
      if (q === "Vườn xanh") assert.match(await hits.innerText(), /publish/);
      if (n === 6) await shot("suggestions");
    }
    await p.keyboard.press("Escape");
    await wait(200);
    assert(await find.evaluate((x) => x === document.activeElement));
    await find.click();
    await p.mouse.click(5, 400);
    assert(!(await input.isVisible()));
    await find.click();
    await input.fill("Không gian");
    await input.press("Enter");
    await l(".kt-results").waitFor();
    assert.equal(await l(".kt-results .kt-hit").count(), 12);
    await l(".kt-results a.next").click();
    await p.waitForURL(/paged=2|page\/2/);
    assert.equal(await l(".kt-results .kt-hit").count(), 2);
    console.log("search OK");
    await p.goto(links[3]);
    const names = await l(".kt-filter a").allTextContents();
    console.log(names);
    assert.deepEqual(names, [
      "Tất cả",
      "Nhà ở",
      "Nội thất",
      "Công trình dịch vụ",
      "Công trình cảnh quan",
    ]);
    await l(".kt-filter a").nth(1).click();
    await p.waitForURL(/ktcat=/);
    await p.reload();
    assert.equal(await l(".kt-list a").count(), 9);
    const card = l(".kt-list a").first();
    await card.hover();
    await wait(450);
    await shot("projects");
    await l(".kt-pagination").getByText("2", { exact: true }).click();
    await p.waitForURL(/ktpg=2/);
    assert.match(p.url(), /ktcat=/);
    assert.equal(await l(".kt-list a").count(), 5);
    await l(".kt-filter a").nth(2).click();
    await p.waitForURL((u) => !u.href.includes("ktpg"));
    const href = await card.getAttribute("href");
    await card.click();
    await p.waitForURL(href);
    assert(await l("body.kt-single").count());
    console.log("listing OK");
    assert.deepEqual(errors, []);
  } finally {
    await ctx.close();
    await b.close();
  }
})().catch((e) => {
  console.error(e);
  process.exitCode = 1;
});
