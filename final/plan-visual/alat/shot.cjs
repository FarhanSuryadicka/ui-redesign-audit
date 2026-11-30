// node shot.cjs web|proto [role]  -> shots/<web|proto>/<role>/<slug>-<light|dark>.png + report-<kind>.json
const { chromium } = require('./node_modules/playwright');
const fs = require('fs');
const [kind, only] = process.argv.slice(2);
const OUT = __dirname + '/shots/' + kind;
const BASE = 'http://127.0.0.1:8010';
const PROTO = 'file:///C:/PROJECT/External/System%20HR/ui-redesign-audit/prototipe-web.html';
const WEB = { super: 'aranustechnology@gmail.com', admin: 'admin@aranustech.co.id', gm: 'sari@demo.local', lead: 'farhan@demo.local', ceo: 'ahmad@demo.local', tw: 'taiwan@demo.local', emp: 'haryanto@demo.local' };
const MAXH = 2400;
const slug = u => (new URL(u).pathname.replace(/^\//, '').replace(/\//g, '_') || 'root') + (new URL(u).search ? '_' + new URL(u).search.slice(1).replace(/[^a-z0-9]+/gi, '-') : '');

async function snap(page, file, w) {
  const h = await page.evaluate(() => document.documentElement.scrollHeight);
  await page.screenshot({ path: file, fullPage: h <= MAXH, clip: h > MAXH ? { x: 0, y: 0, width: w, height: MAXH } : undefined });
  return h;
}

async function web(browser, role, email) {
  const report = { pages: [], errs: [] };
  for (const theme of ['light', 'dark']) {
    const ctx = await browser.newContext({ viewport: { width: 1280, height: 800 } });
    await ctx.addInitScript(t => { try { localStorage.setItem('hrms-theme', t); } catch (e) {} }, theme);
    const page = await ctx.newPage();
    page.on('pageerror', e => report.errs.push(String(e).slice(0, 160)));
    await page.goto(BASE + '/login');
    await page.fill('input[name=email]', email);
    const pw = await page.$('input[name=password]'); if (pw) await pw.fill('password');
    await page.click('button[type=submit]');
    await page.waitForLoadState('networkidle').catch(() => {});
    const pw2 = await page.$('input[name=password]');
    if (pw2 && await pw2.isVisible()) { await pw2.fill('password'); await page.click('button[type=submit]'); await page.waitForLoadState('networkidle').catch(() => {}); }
    const landing = page.url();
    const links = await page.$$eval('aside a[href], nav a[href]', as => [...new Set(as.map(a => a.href))]);
    const urls = [landing, ...links.filter(h => h.startsWith(BASE + '/') && !/logout|export|download|\.pdf|#$/.test(h))];
    const seen = new Set();
    fs.mkdirSync(`${OUT}/${role}`, { recursive: true });
    for (const u of urls) {
      const key = u.split('#')[0]; if (seen.has(key)) continue; seen.add(key);
      try {
        const resp = await page.goto(key, { waitUntil: 'networkidle', timeout: 25000 });
        await page.waitForTimeout(250);
        const h = await snap(page, `${OUT}/${role}/${slug(key)}-${theme}.png`, 1280);
        if (theme === 'light') report.pages.push({ url: key.replace(BASE, ''), status: resp && resp.status(), title: await page.title(), h1: await page.$eval('h1', e => e.innerText.trim()).catch(() => ''), height: h });
      } catch (e) { report.pages.push({ url: key, error: String(e).slice(0, 120) }); }
    }
    // 375px: beranda saja (layar utama) + cek overflow horizontal semua halaman di light
    await page.setViewportSize({ width: 375, height: 812 });
    await page.goto(landing, { waitUntil: 'networkidle' });
    await snap(page, `${OUT}/${role}/_m375-landing-${theme}.png`, 375);
    if (theme === 'light') {
      report.overflow375 = [];
      for (const key of seen) {
        await page.goto(key, { waitUntil: 'networkidle', timeout: 25000 }).catch(() => {});
        const ov = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
        if (ov > 2) { report.overflow375.push({ url: key.replace(BASE, ''), px: ov }); await snap(page, `${OUT}/${role}/_m375-${slug(key)}.png`, 375); }
      }
    }
    await ctx.close();
  }
  report.errs = [...new Set(report.errs)].slice(0, 10);
  return report;
}

async function proto(browser, role) {
  const report = { pages: [] };
  for (const theme of ['light', 'dark']) {
    const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });
    await page.goto(PROTO); await page.waitForTimeout(600);
    await page.evaluate(([r, d]) => { setTheme(d); setRole(r); }, [role, theme === 'dark']);
    const ids = await page.evaluate(r => { const m = ROLES[r]; return [...m.menu.flatMap(g => g[1].map(x => x[0])), ...(m.bottom || []).map(x => x[0])]; }, role);
    fs.mkdirSync(`${OUT}/${role}`, { recursive: true });
    for (const id of ids) {
      await page.evaluate(i => go(i), id); await page.waitForTimeout(150);
      const bh = await page.evaluate(() => document.getElementById('body').scrollHeight);
      await page.addStyleTag({ content: `.app{height:${Math.min(bh + 80, 3000)}px !important}` });
      await page.waitForTimeout(100);
      const el = await page.$('.app');
      await el.screenshot({ path: `${OUT}/${role}/${id}-${theme}.png` });
      if (theme === 'light') report.pages.push({ id, h1: await page.$eval('#stage h1, #stage .ttl', e => e.innerText.trim()).catch(() => '') });
    }
    await page.close();
  }
  return report;
}

(async () => {
  const browser = await chromium.launch({ executablePath: process.env.CHROME });
  const rep = {};
  for (const role of Object.keys(WEB)) {
    if (only && only !== role) continue;
    rep[role] = kind === 'web' ? await web(browser, role, WEB[role]) : await proto(browser, role);
    console.log(role, kind === 'web' ? rep[role].pages.length : rep[role].pages.length);
  }
  fs.writeFileSync(`${OUT}/report${only ? '-' + only : ''}.json`, JSON.stringify(rep, null, 1));
  await browser.close();
})();
