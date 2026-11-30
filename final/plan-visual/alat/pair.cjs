// node pair.cjs [theme] -> shots/pair/<role>-<id>-<theme>.png (kiri prototipe, kanan web)
const { chromium } = require('./node_modules/playwright');
const fs = require('fs');
const theme = process.argv[2] || 'light';
const D = __dirname + '/shots';
const MAP = { home: 'dashboard', inbox: 'approvals', att: 'attendances', leave: 'leave-requests', ot: 'overtimes', emp: 'employees', face: 'face-enrollments', org: 'departments', rb: 'reimbursements', pay: 'payrolls', rep: 'reports', ann: 'announcements', docs: 'shared-files', users: 'users', roles: 'roles', audit: 'audit-logs', settings: 'settings', tenants: 'companies', plans: 'platform_plans', status: 'platform_status', integ: 'settings_integrations', psettings: 'platform_settings', account: 'settings_account' };
const OVR = { tw: { att: 'attendances_recap', rb: 'reimbursements_type-central-request' }, emp: { home: 'login' } };
(async () => {
  const b = await chromium.launch({ executablePath: process.env.CHROME });
  const p = await b.newPage({ viewport: { width: 1800, height: 900 } });
  fs.mkdirSync(D + '/pair', { recursive: true });
  const miss = [];
  for (const role of fs.readdirSync(D + '/proto').filter(r => !r.endsWith('.json'))) {
    for (const f of fs.readdirSync(`${D}/proto/${role}`).filter(f => f.endsWith(`-${theme}.png`))) {
      const id = f.replace(`-${theme}.png`, '');
      const w = (OVR[role] || {})[id] || MAP[id];
      const wf = `${D}/web/${role}/${w}-${theme}.png`;
      const has = w && fs.existsSync(wf);
      if (!has) miss.push(`${role}:${id}`);
      const img = x => 'data:image/png;base64,' + fs.readFileSync(x).toString('base64');
      await p.setContent(`<body style="margin:0;display:flex;gap:8px;background:#888;align-items:flex-start;font:14px sans-serif">
        <div style="width:896px"><div style="background:#000;color:#fff;padding:4px">PROTOTIPE ${role}:${id}</div><img style="width:896px" src="${img(`${D}/proto/${role}/${f}`)}"></div>
        <div style="width:896px"><div style="background:#000;color:#fff;padding:4px">WEB ${w || '-'}</div>${has ? `<img style="width:896px" src="${img(wf)}">` : '<div style="padding:40px;background:#fff">TIDAK ADA HALAMAN</div>'}</div></body>`);
      await p.waitForTimeout(200);
      await p.screenshot({ path: `${D}/pair/${role}-${id}-${theme}.png`, fullPage: true });
    }
  }
  console.log('missing web:', miss.join(' '));
  await b.close();
})();
