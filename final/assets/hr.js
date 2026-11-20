/* PTI HRMS · Mockup final v2 · shell bersama
   - Menyisipkan sprite ikon (pakai: <svg class="i"><use href="#i-home"/></svg>)
   - Membangun sidebar + topbar web dari <div class="web" data-role=".." data-active=".." data-crumb="A / B">
   - Membangun status bar + tab bar mobile dari <div class="phone" data-time="07.52" data-tab="beranda" data-lt>
   - Navigasi dokumen + tombol Terang/Gelap
*/
(function () {
  /* ---------------- ikon (gaya Lucide, viewBox 24) ---------------- */
  var I = {
    home: '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
    inbox: '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
    users: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    user: '<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 12 0v1"/>',
    userPlus: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/>',
    userX: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m17 8 5 5M22 8l-5 5"/>',
    clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    cal: '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
    calCheck: '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/>',
    sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>',
    moon: '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9z"/>',
    card: '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>',
    wallet: '<path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>',
    receipt: '<path d="M4 2v20l3-2 3 2 3-2 3 2 3-2 1 .67V2l-1 .67L16 1l-3 2-3-2-3 2z"/><path d="M8 8h8M8 12h8M8 16h5"/>',
    mega: '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
    file: '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/>',
    fileText: '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h6"/>',
    folder: '<path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2z"/>',
    chart: '<path d="M3 3v18h18"/><path d="M18 17V9M13 17V5M8 17v-3"/>',
    pie: '<path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/>',
    trend: '<path d="m22 7-8.5 8.5-5-5L2 17"/><path d="M16 7h6v6"/>',
    gear: '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
    building: '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>',
    shield: '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
    shieldCheck: '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
    key: '<circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6M15.5 7.5l3 3L22 7l-3-3"/>',
    lock: '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
    history: '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5M12 7v5l4 2"/>',
    plug: '<path d="M12 22v-5M9 8V2M15 8V2M18 8v5a6 6 0 0 1-12 0V8z"/>',
    face: '<path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M9 10h.01M15 10h.01M9.5 15a3.5 3.5 0 0 0 5 0"/>',
    scan: '<path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><circle cx="12" cy="11" r="3"/><path d="M8 17c1-1.5 2.4-2 4-2s3 .5 4 2"/>',
    pin: '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
    bell: '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
    search: '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
    plus: '<path d="M12 5v14M5 12h14"/>',
    minus: '<path d="M5 12h14"/>',
    check: '<path d="M20 6 9 17l-5-5"/>',
    x: '<path d="M18 6 6 18M6 6l12 12"/>',
    chevR: '<path d="m9 18 6-6-6-6"/>',
    chevL: '<path d="m15 18-6-6 6-6"/>',
    chevD: '<path d="m6 9 6 6 6-6"/>',
    chevUD: '<path d="m7 15 5 5 5-5M7 9l5-5 5 5"/>',
    arrowR: '<path d="M5 12h14M13 6l6 6-6 6"/>',
    arrowL: '<path d="M19 12H5M11 18l-6-6 6-6"/>',
    arrowUp: '<path d="M12 19V5M5 12l7-7 7 7"/>',
    arrowDown: '<path d="M12 5v14M19 12l-7 7-7-7"/>',
    ext: '<path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
    filter: '<path d="M22 3H2l8 9.46V19l4 2v-8.54z"/>',
    sliders: '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/>',
    download: '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>',
    upload: '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/>',
    edit: '<path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
    trash: '<path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
    more: '<circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>',
    moreV: '<circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/>',
    eye: '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>',
    eyeOff: '<path d="M9.88 9.88a3 3 0 1 0 4.24 4.24M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68M6.61 6.61A13.53 13.53 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61M2 2l20 20"/>',
    info: '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>',
    alert: '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
    alertC: '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>',
    help: '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3M12 17h.01"/>',
    logout: '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
    globe: '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
    phone: '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/>',
    mail: '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 5L2 7"/>',
    plane: '<path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>',
    zap: '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/>',
    moonClock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    sparkle: '<path d="M12 3l1.9 5.8L20 10l-6.1 1.2L12 17l-1.9-5.8L4 10l6.1-1.2z"/>',
    layers: '<path d="m12 2 10 5-10 5L2 7z"/><path d="m2 17 10 5 10-5M2 12l10 5 10-5"/>',
    grid: '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>',
    list: '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
    tree: '<rect x="9" y="2" width="6" height="5" rx="1"/><rect x="2" y="17" width="6" height="5" rx="1"/><rect x="16" y="17" width="6" height="5" rx="1"/><path d="M12 7v5M5 17v-3h14v3"/>',
    briefcase: '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
    print: '<path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
    copy: '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
    refresh: '<path d="M21 12a9 9 0 0 1-15 6.7L3 16M3 12a9 9 0 0 1 15-6.7L21 8"/><path d="M21 3v5h-5M3 21v-5h5"/>',
    send: '<path d="m22 2-7 20-4-9-9-4z"/><path d="M22 2 11 13"/>',
    paperclip: '<path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/>',
    image: '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/>',
    camera: '<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z"/><circle cx="12" cy="13" r="3"/>',
    fingerprint: '<path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4M14 13.12c0 2.38 0 6.38-1 8.88M17.29 21.02c.12-.6.43-2.3.5-3.02M2 12a10 10 0 0 1 18-6M2 16h.01M21.8 16c.2-2 .131-5.354 0-6M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2M8.65 22c.21-.66.45-1.32.57-2M9 6.8a6 6 0 0 1 9 5.2v2"/>',
    logo: '<path d="M12 2 2 7l10 5 10-5z"/>',
    money: '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/>',
    calc: '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M16 14v4M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M8 18h.01M12 18h.01"/>',
    package: '<path d="m7.5 4.27 9 5.15M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.3 7 12 12l8.7-5M12 22V12"/>',
    flag: '<path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1zM4 22v-7"/>',
    smile: '<circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01"/>',
    wifi: '<path d="M5 12.55a11 11 0 0 1 14.08 0M1.42 9a16 16 0 0 1 21.16 0M8.53 16.11a6 6 0 0 1 6.95 0M12 20h.01"/>',
    battery: '<rect x="2" y="7" width="18" height="10" rx="2"/><path d="M22 11v2"/>',
    signal: '<path d="M2 20h.01M7 20v-4M12 20v-8M17 20V8M22 4v16"/>',
    star: '<path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"/>',
    cake: '<path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1M2 21h20M7 8v3M12 8v3M17 8v3M7 4h.01M12 4h.01M17 4h.01"/>',
    target: '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
    server: '<rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><path d="M6 6h.01M6 18h.01"/>',
    activity: '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
    toggle: '<rect x="1" y="5" width="22" height="14" rx="7"/><circle cx="16" cy="12" r="3"/>',
    hash: '<path d="M4 9h16M4 15h16M10 3 8 21M16 3l-2 18"/>',
    translate: '<path d="m5 8 6 6M4 14l6-6 2-3M2 5h12M7 2h1M22 22l-5-10-5 10M14 18h6"/>',
    dollar: '<path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
    hand: '<path d="M18 11V6a2 2 0 0 0-4 0v5M14 10V4a2 2 0 0 0-4 0v6M10 10.5V6a2 2 0 0 0-4 0v8"/><path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.86-5.99-2.34l-3.6-3.6a2 2 0 0 1 2.83-2.82L7 15"/>',
    coffee: '<path d="M17 8h1a4 4 0 1 1 0 8h-1M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4zM6 2v2M10 2v2M14 2v2"/>',
    box: '<path d="M21 8v13H3V8M1 3h22v5H1zM10 12h4"/>'
  };
  window.HR_ICONS = I;
  var sprite = '<svg xmlns="http://www.w3.org/2000/svg" style="display:none">' +
    Object.keys(I).map(function (k) { return '<symbol id="i-' + k + '" viewBox="0 0 24 24">' + I[k] + '</symbol>'; }).join('') + '</svg>';
  function ic(n, cls) { return '<svg class="i' + (cls ? ' ' + cls : '') + '"><use href="#i-' + n + '"/></svg>'; }
  window.ic = ic;

  /* ---------------- menu per role ---------------- */
  // [grup, [[key, label, icon, badge, sub[]]]]
  var NAV = {
    super_admin: {
      org: ['AT', 'Aranus Tech', 'Platform SaaS'], me: ['FS', 'Farhan Suryadicka', 'Super Admin', 'a3'],
      groups: [
        ['', [['dash', 'Dashboard Platform', 'grid']]],
        ['Tenant', [['perusahaan', 'Perusahaan & Klien', 'building'], ['langganan', 'Paket & Kuota', 'layers']]],
        ['Akses & keamanan', [['pengguna', 'Pengguna', 'users'], ['peran', 'Peran & Izin', 'key'], ['audit', 'Audit Trail', 'history']]],
        ['Sistem', [['integrasi', 'Integrasi & API', 'plug'], ['kesehatan', 'Status Layanan', 'activity'], ['pengaturan', 'Pengaturan', 'gear'], ['bantuan', 'Bantuan', 'help']]]
      ]
    },
    company_admin: {
      org: ['PTI', 'PT Perseverance', 'Admin Perusahaan'], me: ['DA', 'Dimas Aditya', 'Admin Perusahaan', 'a4'],
      groups: [
        ['', [['beranda', 'Beranda', 'home'], ['inbox', 'Inbox', 'inbox', '22']]],
        ['SDM', [['karyawan', 'Karyawan', 'users', '', [['karyawan', 'Daftar karyawan'], ['departemen', 'Departemen'], ['posisi', 'Posisi & jabatan'], ['resign', 'Karyawan keluar']]], ['pengguna', 'Pengguna & akses', 'key'], ['wajah', 'Registrasi wajah', 'face', '3']]],
        ['Waktu', [['absensi', 'Absensi', 'clock', '', [['absensi', 'Kehadiran harian'], ['matriks', 'Matriks bulanan'], ['rekap', 'Rekap bulanan'], ['evaluasi', 'Evaluasi keterlambatan']]], ['jadwal', 'Jadwal kerja', 'cal'], ['cuti', 'Cuti & izin', 'plane', '4'], ['lembur', 'Lembur', 'moonClock', '3']]],
        ['Keuangan', [['payroll', 'Payroll', 'wallet'], ['reimburse', 'Reimburse', 'receipt', '5']]],
        ['Perusahaan', [['pengumuman', 'Pengumuman', 'mega'], ['dokumen', 'Dokumen', 'folder'], ['laporan', 'Laporan', 'chart'], ['audit', 'Audit log', 'history']]],
        ['Sistem', [['pengaturan', 'Pengaturan', 'gear']]]
      ]
    },
    management: {
      org: ['PTI', 'PT Perseverance', 'Cikarang'], me: ['RW', 'Rina Wulandari', 'Management · HRD', 'a1'],
      groups: [
        ['', [['beranda', 'Beranda', 'home'], ['inbox', 'Inbox', 'inbox', '22']]],
        ['SDM', [['karyawan', 'Karyawan', 'users', '', [['karyawan', 'Daftar karyawan'], ['departemen', 'Departemen'], ['posisi', 'Posisi & jabatan'], ['resign', 'Karyawan keluar']]], ['wajah', 'Registrasi wajah', 'face', '3']]],
        ['Waktu', [['absensi', 'Absensi', 'clock', '', [['absensi', 'Kehadiran harian'], ['matriks', 'Matriks bulanan'], ['rekap', 'Rekap bulanan'], ['evaluasi', 'Evaluasi keterlambatan']]], ['jadwal', 'Jadwal kerja', 'cal'], ['cuti', 'Cuti & izin', 'plane', '4'], ['lembur', 'Lembur', 'moonClock', '3']]],
        ['Keuangan', [['payroll', 'Payroll', 'wallet'], ['reimburse', 'Reimburse', 'receipt', '5']]],
        ['Perusahaan', [['pengumuman', 'Pengumuman', 'mega'], ['dokumen', 'Dokumen', 'folder'], ['laporan', 'Laporan', 'chart'], ['audit', 'Audit log', 'history']]],
        ['Sistem', [['pengaturan', 'Pengaturan', 'gear']]]
      ]
    },
    taiwan: {
      org: ['PTI', 'PT Perseverance', 'Kantor pusat Taiwan'], me: ['LW', 'Lin Wei-Ting', 'Taiwan Account', 'a6'], ro: true,
      groups: [
        ['', [['beranda', 'Beranda', 'home'], ['pusat', 'Pengajuan ke pusat', 'package', '4']]],
        ['Pantauan', [['karyawan', 'Karyawan', 'users'], ['absensi', 'Absensi', 'clock'], ['cuti', 'Cuti & izin', 'plane'], ['lembur', 'Lembur', 'moonClock']]],
        ['Keuangan', [['payroll', 'Payroll', 'wallet'], ['reimburse', 'Reimburse', 'receipt']]],
        ['Laporan', [['laporan', 'Laporan', 'chart'], ['dokumen', 'Dokumen', 'folder']]],
        ['Akun', [['pengaturan', 'Akun & bahasa', 'gear']]]
      ]
    },
    employee: {
      org: ['PTI', 'PT Perseverance', 'Portal karyawan'], me: ['AS', 'Andi Saputra', 'Karyawan', 'a2'],
      groups: [
        ['', [['akun', 'Akun saya', 'user'], ['keamanan', 'Keamanan & 2FA', 'shieldCheck'], ['aplikasi', 'Aplikasi mobile', 'phone']]]
      ]
    }
  };
  window.HR_NAV = NAV;

  var EN = { 'Beranda': 'Home', 'Pengajuan ke pusat': 'Requests to HQ', 'Pantauan': 'Monitoring', 'Karyawan': 'Employees', 'Absensi': 'Attendance', 'Cuti & izin': 'Leave', 'Lembur': 'Overtime', 'Keuangan': 'Finance', 'Payroll': 'Payroll', 'Reimburse': 'Reimbursement', 'Laporan': 'Reports', 'Dokumen': 'Documents', 'Akun': 'Account', 'Akun & bahasa': 'Account & language', 'Kantor pusat Taiwan': 'Taiwan headquarters', 'Baca saja': 'Read-only', 'Cari…': 'Search…' };
  var LANG = 'id';
  function tr(s) { return LANG === 'en' && EN[s] ? EN[s] : s; }
  function buildSide(role, active) {
    var n = NAV[role]; if (!n) return '';
    if (LANG === 'en') n = JSON.parse(JSON.stringify(n, function (k, v) { return typeof v === 'string' ? tr(v) : v; }));
    var h = '<aside class="side"><div class="prod"><i><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="9" cy="12" r="5"/><circle cx="15" cy="12" r="5"/></svg></i>HRMS</div><div class="org"><div class="logo">' + n.org[0] + '</div><div><b>' + n.org[1] + '</b><small>' + n.org[2] + '</small></div>' + (role === 'super_admin' || role === 'employee' ? '' : '<span class="sw">' + ic('chevUD', 'sm') + '</span>') + '</div>';
    if (role !== 'employee') h += '<div class="find">' + ic('search', 'sm') + tr('Cari…') + '<kbd>Ctrl K</kbd></div>';
    n.groups.forEach(function (g) {
      if (g[0]) h += '<div class="grp">' + g[0] + '</div>';
      g[1].forEach(function (it) {
        var subOn = it[4] && it[4].some(function (s) { return s[0] === active; });
        var on = it[0] === active || subOn;
        h += '<a class="nv' + (on ? ' on' : '') + '" href="#">' + ic(it[2]) + '<span>' + it[1] + '</span>' + (it[3] ? '<span class="bd">' + it[3] + '</span>' : '') + (it[4] ? '<span style="margin-left:' + (it[3] ? '6px' : 'auto') + ';opacity:.6">' + ic(on ? 'chevD' : 'chevR', 'sm') + '</span>' : '') + '</a>';
        if (it[4] && on) {
          h += '<div class="sub">' + it[4].map(function (s) { return '<a href="#" class="' + (s[0] === active ? 'on' : '') + '">' + s[1] + '</a>'; }).join('') + '</div>';
        }
      });
    });
    h += '<div class="me"><div class="av ' + n.me[3] + '">' + n.me[0] + '</div><div style="min-width:0"><b>' + n.me[1] + '</b><small>' + n.me[2] + '</small></div>' + (n.ro ? '<span class="ro">' + tr('Baca saja') + '</span>' : '<span class="mla" style="color:var(--text-3)">' + ic('moreV', 'sm') + '</span>') + '</div></aside>';
    return h;
  }
  function buildBar(role, crumb, opts) {
    var parts = (crumb || '').split(' / ');
    var c = parts.map(function (p, i) { return i === parts.length - 1 ? '<b>' + p + '</b>' : '<span>' + p + '</span>' + ic('chevR', 'sm'); }).join('');
    var h = '<div class="bar"><div class="crumb">' + c + '</div><div class="sp"></div>';
    if (role === 'taiwan') h += '<span class="fbtn">' + ic('translate', 'sm') + 'ID · EN · 中文</span>';
    if (role === 'super_admin') h += '<span class="fbtn">' + ic('building', 'sm') + 'Semua tenant' + ic('chevD', 'sm') + '</span>';
    if (role !== 'employee') h += '<div class="ibtn">' + ic('help') + '</div>';
    h += '<div class="ibtn">' + ic('bell') + '<span class="dot"></span></div>';
    if (opts.create) h += '<span class="btn">' + ic('plus', 'sm') + opts.create + '</span>';
    h += '</div>';
    return h;
  }
  function initWeb(el) {
    if (el.dataset.built) return; el.dataset.built = 1;
    var role = el.dataset.role, active = el.dataset.active;
    LANG = el.dataset.lang || 'id';
    var inner = el.innerHTML;
    var overlay = '';
    // pisahkan overlay (modal/drawer) agar menutup seluruh bingkai
    var tmp = document.createElement('div'); tmp.innerHTML = inner;
    tmp.querySelectorAll(':scope > .overlay').forEach(function (o) { overlay += o.outerHTML; o.remove(); });
    var ro = NAV[role] && NAV[role].ro && el.dataset.nobanner === undefined ? '<div class="ro-banner">' + ic('eye', 'sm') + 'Mode baca saja. Data ini dipantau oleh kantor pusat; perubahan dilakukan oleh HRD PT Perseverance.</div>' : '';
    el.innerHTML = buildSide(role, active) + '<div class="main">' + buildBar(role, el.dataset.crumb || '', { create: el.dataset.create }) + '<div class="content">' + ro + tmp.innerHTML + '</div></div>' + overlay;
    if (!el.closest('.app')) el.classList.add('app');
  }

  /* ---------------- mobile ---------------- */
  function initPhone(el) {
    if (el.dataset.built) return; el.dataset.built = 1;
    var scr = el.querySelector('.scr'); if (!scr) return;
    if (el.dataset.nosb === undefined) {
      var sb = document.createElement('div');
      sb.className = 'sb' + (el.dataset.lt !== undefined ? ' lt' : '');
      sb.innerHTML = '<span>' + (el.dataset.time || '07.52') + '</span><span class="ico">' + ic('signal', 'sm') + ic('wifi', 'sm') + ic('battery', 'sm') + '</span>';
      scr.insertBefore(sb, scr.firstChild);
    }
    var tab = el.dataset.tab;
    if (tab) {
      var badge = el.dataset.badge || '';
      var t = document.createElement('div'); t.className = 'tabF';
      var items = [['beranda', 'Beranda', 'home'], ['kehadiran', 'Kehadiran', 'cal'], ['fab'], ['pengajuan', 'Pengajuan', 'file'], ['gaji', 'Gaji', 'wallet']];
      t.innerHTML = items.map(function (x) {
        if (x[0] === 'fab') return '<span class="fab">' + ic('face', 'xl') + '</span>';
        return '<div class="' + (x[0] === tab ? 'on' : '') + '">' + ic(x[2], 'lg') + x[1] + (x[0] === 'pengajuan' && badge ? '<span class="bd">' + badge + '</span>' : '') + '</div>';
      }).join('');
      scr.appendChild(t);
    }
  }

  /* ---------------- dokumen ---------------- */
  var PAGES = [
    ['index.html', 'Ringkasan'], ['umum.html', 'Login & umum'], ['web-superadmin.html', 'Super Admin'], ['web-admin.html', 'Admin Perusahaan'],
    ['web-management.html', 'HR · SDM'], ['web-management-waktu.html', 'HR · Waktu'], ['web-management-keuangan.html', 'HR · Keuangan'], ['web-management-perusahaan.html', 'HR · Perusahaan'],
    ['web-taiwan.html', 'Taiwan Account'], ['web-karyawan.html', 'Karyawan (web)'],
    ['mobile-karyawan.html', 'Mobile · Absen'], ['mobile-pengajuan.html', 'Mobile · Layanan'], ['mobile-approver.html', 'Mobile · Approver'], ['mobile-profil.html', 'Mobile · Profil']
  ];
  function buildTop() {
    var here = location.pathname.split('/').pop() || 'index.html';
    var top = document.createElement('header'); top.className = 'doc-top';
    top.innerHTML = '<div class="in"><a class="home" href="index.html"><i><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="9" cy="12" r="5"/><circle cx="15" cy="12" r="5"/></svg></i>Mockup HRMS v2</a><nav>' +
      PAGES.map(function (p) { return '<a href="' + p[0] + '" class="' + (p[0] === here ? 'on' : '') + '">' + p[1] + '</a>'; }).join('') +
      '</nav><div class="seg" id="modeSeg"><button data-m="light" aria-pressed="true">Terang</button><button data-m="dark" aria-pressed="false">Gelap</button></div></div>';
    document.body.insertBefore(top, document.body.firstChild);
    var seg = top.querySelector('#modeSeg');
    function setMode(m) {
      document.body.classList.toggle('dark', m === 'dark');
      document.querySelectorAll('.app').forEach(function (a) { if (!a.hasAttribute('data-dark')) a.classList.toggle('dark', m === 'dark'); });
      seg.querySelectorAll('button').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.m === m); });
      try { localStorage.setItem('hr-mode', m); } catch (e) {}
    }
    seg.addEventListener('click', function (e) { var b = e.target.closest('button'); if (b) setMode(b.dataset.m); });
    var m = 'light'; try { m = localStorage.getItem('hr-mode') || 'light'; } catch (e) {}
    setMode(m);
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.body.insertAdjacentHTML('afterbegin', sprite);
    // ikon deklaratif: <i data-i="home"></i>
    document.querySelectorAll('i[data-i]').forEach(function (x) { x.outerHTML = ic(x.dataset.i, x.className); });
    document.querySelectorAll('.web[data-role]').forEach(initWeb);
    document.querySelectorAll('.phone').forEach(function (p) { if (!p.closest('.app')) p.classList.add('app'); initPhone(p); });
    document.querySelectorAll('i[data-i]').forEach(function (x) { x.outerHTML = ic(x.dataset.i, x.className); });
    buildTop();
  });
})();
