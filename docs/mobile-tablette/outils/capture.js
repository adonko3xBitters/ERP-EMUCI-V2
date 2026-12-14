'use strict';
// MTT-003 — captures desktop de référence (lecture seule).
// Pilote Chromium (cache Playwright ou tout Chrome) directement via le protocole
// DevTools (WebSocket natif de Node >= 22) : aucune dépendance npm.
// Gardes : (1) toute requête non-GET est annulée sauf POST /login.php pendant la
// connexion ; (2) filtrage des URL (navigation + XHR/fetch même hôte).
// Garde 0 : refus de démarrer si l'hôte de BASE_URL n'est pas localhost/127.0.0.1
// (jamais Neon ni la production).
// Le mot de passe est lu dans DEV_LOCAL.md (ou EMUCI_DEV_PASSWORD) à l'exécution,
// jamais écrit. Mode d'emploi : README.md du même dossier.
//
// Usage : node capture.js [roles,separes,par,virgule] [--a-sec]
//   --a-sec : vérifie la configuration et les gardes, n'ouvre aucun navigateur,
//             n'écrit aucun fichier.

const fs = require('fs');
const os = require('os');
const path = require('path');
const crypto = require('crypto');
const { spawn, execFileSync } = require('child_process');

const ARGS = process.argv.slice(2);
const A_SEC = ARGS.includes('--a-sec');
const POSITIONNELS = ARGS.filter((a) => !a.startsWith('--'));

// Racine du dépôt : docs/mobile-tablette/outils -> ../../..
const REPO = process.env.EMUCI_REPO ? path.resolve(process.env.EMUCI_REPO) : path.resolve(__dirname, '..', '..', '..');

// ---- garde 0 : hôte local uniquement
let baseUrl;
try { baseUrl = new URL(process.env.BASE_URL || 'http://localhost:8080'); } catch (e) { console.error('BASE_URL invalide :', process.env.BASE_URL); process.exit(2); }
if (!['localhost', '127.0.0.1'].includes(baseUrl.hostname) || !['http:', 'https:'].includes(baseUrl.protocol)) {
  console.error(`REFUS : BASE_URL doit viser localhost ou 127.0.0.1 (reçu : ${baseUrl.hostname}). Jamais Neon ni la production.`);
  process.exit(3);
}
const BASE = baseUrl.origin;
const BASE_HOST = baseUrl.host;

// ---- Chromium : CHROME_PATH, sinon cache Playwright (%LOCALAPPDATA%/ms-playwright ou ~/.cache/ms-playwright)
function detecterChrome() {
  if (process.env.CHROME_PATH) return process.env.CHROME_PATH;
  const caches = [];
  if (process.env.PLAYWRIGHT_BROWSERS_PATH) caches.push(process.env.PLAYWRIGHT_BROWSERS_PATH);
  if (process.env.LOCALAPPDATA) caches.push(path.join(process.env.LOCALAPPDATA, 'ms-playwright'));
  caches.push(path.join(os.homedir(), '.cache', 'ms-playwright'), path.join(os.homedir(), 'Library', 'Caches', 'ms-playwright'));
  const relatifs = ['chrome-win64/chrome.exe', 'chrome-win/chrome.exe', 'chrome-linux64/chrome', 'chrome-linux/chrome',
    'chrome-mac/Chromium.app/Contents/MacOS/Chromium', 'chrome-mac-arm64/Chromium.app/Contents/MacOS/Chromium'];
  for (const c of caches) {
    if (!fs.existsSync(c)) continue;
    const versions = fs.readdirSync(c).filter((d) => /^chromium-\d+$/.test(d))
      .sort((a, b) => Number(b.split('-')[1]) - Number(a.split('-')[1]));
    for (const v of versions) for (const r of relatifs) { const p = path.join(c, v, r); if (fs.existsSync(p)) return p; }
  }
  return null;
}
const CHROME = detecterChrome();
if (!CHROME || !fs.existsSync(CHROME)) { console.error('Chromium introuvable : définir CHROME_PATH (ou installer Chromium dans le cache Playwright).'); process.exit(2); }

// ---- sorties
const DOSSIER = process.env.CAPTURE_DOSSIER || 'MTT-003_2026-12-14';
const DEPOT_DIR = process.env.DEPOT_DIR ? path.resolve(process.env.DEPOT_DIR) : path.join(REPO, 'docs', 'mobile-tablette', 'rapports', DOSSIER);
const HORS_DIR = process.env.HORS_DEPOT_DIR ? path.resolve(process.env.HORS_DEPOT_DIR) : path.resolve(REPO, '..', 'captures', DOSSIER);
// profils Chromium jetables + results.json (jamais dans le dépôt)
const SCRATCH = process.env.TRAVAIL_DIR ? path.resolve(process.env.TRAVAIL_DIR) : path.join(HORS_DIR, '_travail');
const dansDepot = (p) => { const r = path.relative(REPO, p); return r === '' || (!r.startsWith('..') && !path.isAbsolute(r)); };
if (dansDepot(HORS_DIR) || dansDepot(SCRATCH)) {
  console.error('REFUS : HORS_DEPOT_DIR et TRAVAIL_DIR doivent être hors du dépôt.'); process.exit(3);
}

// ---- commit de référence inscrit au manifeste
function commitCourant() {
  if (process.env.COMMIT) return process.env.COMMIT;
  try { return execFileSync('git', ['-C', REPO, 'rev-parse', '--short', 'HEAD'], { encoding: 'utf8' }).trim(); } catch { return 'inconnu'; }
}
const COMMIT = commitCourant();
const WIDTHS = [[1280, 800], [1440, 900]];
const DEPOT_CAP = 60 * 1024 * 1024;

const ONLY = POSITIONNELS[0] ? POSITIONNELS[0].split(',') : null;

// ---- mot de passe des comptes de test (jamais affiché ni écrit)
function lireMotDePasse() {
  if (process.env.EMUCI_DEV_PASSWORD) return process.env.EMUCI_DEV_PASSWORD;
  const f = path.join(REPO, 'DEV_LOCAL.md');
  if (!fs.existsSync(f)) return null;
  const m = fs.readFileSync(f, 'utf8').match(/password=([^'&\s]+)/);
  return m ? m[1] : null;
}
const PASSWORD = lireMotDePasse();
if (!PASSWORD) { console.error('mot de passe introuvable dans DEV_LOCAL.md (ou EMUCI_DEV_PASSWORD)'); process.exit(2); }

if (A_SEC) {
  console.log('A SEC (aucun navigateur lancé, aucun fichier écrit)', {
    node: process.version, websocket_natif: typeof WebSocket === 'function', repo: REPO, base: BASE, chrome: CHROME,
    depot: DEPOT_DIR, hors_depot: HORS_DIR, travail: SCRATCH, commit: COMMIT, roles: ONLY || 'tous', mot_de_passe: 'trouvé (masqué)',
  });
  process.exit(0);
}
if (typeof WebSocket !== 'function') { console.error('Node >= 22 requis (WebSocket natif).'); process.exit(2); }

// ------------------------------------------------------------------ parcours
const P = (nn, page, url, o = {}) => ({ nn, page, url, ...o });
const ROLES = [
  { slug: 'coordinateur_site', email: 'coord.dev@local.test', crawl: true, parcours: [
    P('01', 'accueil', '/pages/accueil.php'),
    P('02', 'point_journalier', '/pages/operations/point_journalier.php', { etat: 'liste' }),
    P('03', 'point_journalier', '/pages/operations/point_journalier.php', { etat: 'modale_point', click: 'button[onclick="openPointForm()"]', wait: '#mPoint.open', modal: true }),
    P('04', 'point_journalier', '/pages/operations/point_journalier.php', { etat: 'modale_sans_prod', click: 'button[onclick="openPointFormSansProd()"]', wait: '#mPoint.open', modal: true }),
    P('05', 'reception_site', '/pages/reception_site.php', { etat: 'liste' }),
    P('05', 'reception_site', '/pages/reception_site.php', { etat: 'detail', click: 'button[onclick^="openDetail("]', wait: '#modalDetail', waitVisible: true, modal: true }),
    P('06', 'validation_stock_matin', '/pages/validation_stock_matin.php'),
    P('07', 'bobines', ['/pages/bobines.php', '/pages/operations/bobines.php']),
  ] },
  { slug: 'superviseur_operation', email: 'superv.dev@local.test', crawl: true, parcours: [
    P('01', 'validation_stock_matin', '/pages/validation_stock_matin.php', { etat: 'encours', click: '#tab-btn-encours' }),
    P('02', 'validation_stock_matin', '/pages/validation_stock_matin.php', { etat: 'historique', click: '#tab-btn-historique' }),
    P('03', 'point_journalier', '/pages/operations/point_journalier.php'),
    P('04', 'resume_superviseur', '/pages/resume_superviseur.php?vue=journalier', { etat: 'journalier' }),
    P('05', 'resume_superviseur', '/pages/resume_superviseur.php?vue=mensuel', { etat: 'mensuel' }),
    P('06', 'accueil', '/pages/accueil.php'),
    P('06', 'dashboard', '/pages/dashboard.php'),
  ] },
  { slug: 'gestionnaire_stock_bobines', email: 'gsb.dev@local.test', crawl: true, parcours: [
    P('01', 'bobines', ['/pages/bobines.php', '/pages/operations/bobines.php']),
    P('02', 'bobines', '/pages/operations/bobines.php', { tabs: '[onclick^="showTab("]' }),
    P('03', 'commandes_bobines', '/pages/commandes_bobines.php'),
    P('04', 'stock_bobines_vue', '/pages/stock_bobines_vue.php'),
    P('05', 'inventaire_bobines', '/pages/inventaire_bobines.php'),
    P('06', 'rapports_gsb', '/pages/rapports_gsb.php'),
    P('07', 'validation_stock_matin', '/pages/validation_stock_matin.php', { etat: 'encours', click: '#tab-btn-encours' }),
    P('07', 'validation_stock_matin', '/pages/validation_stock_matin.php', { etat: 'historique', click: '#tab-btn-historique' }),
  ] },
  { slug: 'livreur', email: 'livreur.dev@local.test', crawl: true, parcours: [
    P('01', 'commandes', '/pages/commandes.php'),
    P('02', 'accueil', '/pages/accueil.php'),
  ] },
  { slug: 'magasinier_entrepot', email: 'magasin.dev@local.test', crawl: true, parcours: [
    P('01', 'commandes', '/pages/commandes.php'),
    P('02', 'commandes_bobines', '/pages/commandes_bobines.php'),
    P('03', 'articles', '/pages/articles.php', { tabs: '[onclick^="showTab("]', includeDefault: true }),
    P('04', 'accueil', '/pages/accueil.php'),
  ] },
  { slug: 'lecteur', email: 'pdg.dev@local.test', crawl: true, parcours: [
    P('01', 'pdg_overview', '/pages/pdg_overview.php'),
    P('02', 'pdg_overview', '/pages/pdg_overview.php', { etat: 'modale_films', click: '[onclick^="openFilmsModal("]', wait: '#modal-films', waitVisible: true, modal: true }),
    P('03', 'pdg_overview', '/pages/pdg_overview.php', { etat: 'modale_pmma', click: '[onclick^="openPmmaModal("]', wait: '#modal-pmma', waitVisible: true, modal: true }),
    P('04', 'kpi_dashboard', '/pages/kpi_dashboard.php'),
    P('05', 'accueil', '/pages/accueil.php'),
    P('05', 'dashboard', '/pages/dashboard.php'),
  ] },
  { slug: 'superadmin', email: 'super.dev@local.test', crawl: false, parcours: [
    P('01', 'accueil', '/pages/accueil.php'),
    P('01', 'dashboard', '/pages/dashboard.php'),
    P('02', 'users', '/pages/admin/users.php'),
    P('03', 'users', '/pages/admin/users.php', { etat: 'modale_utilisateur', click: '[onclick^="openMU("]', wait: '#mU.open', modal: true }),
    P('04', 'permissions', '/pages/admin/permissions.php'),
    P('05', 'audit', '/pages/admin/audit.php'),
  ] },
];

// ------------------------------------------------------------------ garde 2
const PARAM_EXPORT = /^(export|export_rapport|pdf|download|print)$/i;
const PARAM_ACTION = /^(action|delete|del|suppr.*|toggle|mark.*|valider|annuler|reset|purge)$/i;
function garde2Raw(href) {
  const h = (href || '').trim();
  if (!h) return 'href_vide';
  if (/^mailto:/i.test(h)) return 'mailto';
  if (/^tel:/i.test(h)) return 'tel';
  if (/^javascript:/i.test(h)) return 'javascript';
  if (h.startsWith('#')) return 'ancre_seule';
  return null;
}
function garde2(u) {
  if (u.protocol !== 'http:' && u.protocol !== 'https:') return 'protocole_' + u.protocol;
  if (u.host !== BASE_HOST) return 'autre_hote';
  const p = u.pathname;
  if (p === '/logout.php') return 'logout';
  if (p.startsWith('/api/')) return 'api';
  if (p.startsWith('/uploads/')) return 'uploads';
  if (/\.(pdf|xlsx|xls|csv|pptx|docx|zip)$/i.test(p)) return 'fichier';
  if (/^\/[^/]+\.php$/.test(p) && p !== '/index.php' && p !== '/login.php') return 'php_racine';
  for (const [k, v] of u.searchParams) {
    if (PARAM_EXPORT.test(k)) return 'param_export:' + k;
    if (/^format$/i.test(k) && /^(pdf|xlsx|pptx|csv)$/i.test(v)) return 'param_format:' + v;
    if (PARAM_ACTION.test(k)) return 'param_action:' + k;
  }
  // prudence supplémentaire : scripts sous pages/ qui produisent un fichier
  // dès un GET sans paramètre (vérifié à la lecture du code)
  if (/\/(point_journalier_export|point_pdf|point_periode_pdf|fichier|inventaire_detail_export)\.php$/i.test(p)) return 'script_fichier';
  if (!(p === '/index.php' || p === '/login.php' || p.startsWith('/pages/'))) return 'hors_pages';
  return null;
}

// ------------------------------------------------------------------ CDP
class CDP {
  constructor(ws) {
    this.ws = ws; this.id = 0; this.pending = new Map(); this.handlers = [];
    ws.onmessage = (e) => {
      const m = JSON.parse(typeof e.data === 'string' ? e.data : e.data.toString());
      if (m.id) {
        const p = this.pending.get(m.id);
        if (p) { this.pending.delete(m.id); m.error ? p.rej(new Error(m.error.message)) : p.res(m.result); }
      } else for (const h of this.handlers) { try { h(m); } catch (err) { console.error('handler', err); } }
    };
  }
  send(method, params = {}, sessionId) {
    const id = ++this.id; const msg = { id, method, params };
    if (sessionId) msg.sessionId = sessionId;
    this.ws.send(JSON.stringify(msg));
    return new Promise((res, rej) => this.pending.set(id, { res, rej }));
  }
}
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

async function launch(profileDir) {
  fs.rmSync(profileDir, { recursive: true, force: true });
  fs.mkdirSync(profileDir, { recursive: true });
  const proc = spawn(CHROME, [
    '--headless=new', '--remote-debugging-port=0', `--user-data-dir=${profileDir}`,
    '--no-first-run', '--no-default-browser-check', '--disable-extensions', '--disable-sync',
    '--disable-background-networking', '--disable-component-update', '--hide-scrollbars',
    '--mute-audio', '--force-color-profile=srgb', '--window-size=1440,900', 'about:blank',
  ], { stdio: 'ignore' });
  const portFile = path.join(profileDir, 'DevToolsActivePort');
  for (let i = 0; i < 100 && !fs.existsSync(portFile); i++) await sleep(100);
  await sleep(200);
  const [port, wsPath] = fs.readFileSync(portFile, 'utf8').trim().split('\n');
  const ws = new WebSocket(`ws://127.0.0.1:${port}${wsPath}`);
  await new Promise((res, rej) => { ws.onopen = res; ws.onerror = rej; });
  const ver = await (await fetch(`http://127.0.0.1:${port}/json/version`)).json();
  return { proc, ws, cdp: new CDP(ws), version: ver };
}

const ANIM_OFF = `(function(){var css='*,*::before,*::after{animation-duration:0s!important;animation-delay:0s!important;transition-duration:0s!important;transition-delay:0s!important;caret-color:transparent!important;scroll-behavior:auto!important}';function add(){var s=document.createElement('style');s.setAttribute('data-mtt003','1');s.textContent=css;(document.head||document.documentElement).appendChild(s);}if(document.documentElement)add();else document.addEventListener('DOMContentLoaded',add);})();`;

// ------------------------------------------------------------------ état global
const blocked = [];      // garde 1 et garde 2 (sous-ressources)
const manifest = [];
const results = [];
let depotBytes = 0;
const nowIso = () => new Date().toISOString();

async function runRole(role, version) {
  const log = (...a) => console.log(`[${role.slug}]`, ...a);
  for (const base of [DEPOT_DIR, HORS_DIR]) {
    const d = path.join(base, role.slug);
    if (fs.existsSync(d)) for (const f of fs.readdirSync(d)) if (/^(M?\d\d)_.*\.png$/.test(f)) fs.unlinkSync(path.join(d, f));
  }
  const profileDir = path.join(SCRATCH, 'profiles', role.slug);
  const br = await launch(profileDir);
  version.chromium = br.version.Browser; version.protocol = br.version['Protocol-Version'];
  const { cdp } = br;
  const { targetId } = await cdp.send('Target.createTarget', { url: 'about:blank' });
  const { sessionId } = await cdp.send('Target.attachToTarget', { targetId, flatten: true });
  const s = (m, p) => cdp.send(m, p, sessionId);

  const st = { loginPhase: false, inflight: new Set(), lastNet: Date.now(), loadFired: false,
    mainFrame: null, doc: null, exceptions: [] };

  cdp.handlers.push((m) => {
    if (m.sessionId !== sessionId) return;
    const p = m.params || {};
    switch (m.method) {
      case 'Fetch.requestPaused': {
        const r = p.request; let reason = null; let u = null;
        try { u = new URL(r.url); } catch { /* data: etc */ }
        const isLoginPost = st.loginPhase && r.method === 'POST' && u && u.host === BASE_HOST && u.pathname === '/login.php';
        if (r.method !== 'GET' && !isLoginPost) reason = 'garde1_methode_' + r.method;
        else if (r.method === 'GET' && u && u.host === BASE_HOST && ['XHR', 'Fetch', 'Document', 'EventSource'].includes(p.resourceType)) {
          const g = garde2(u); if (g) reason = 'garde2_' + g;
        }
        if (reason) {
          blocked.push({ role: role.slug, url: r.url, methode: r.method, type: p.resourceType, motif: reason, page: st.currentUrl || '', horodatage: nowIso() });
          s('Fetch.failRequest', { requestId: p.requestId, errorReason: 'BlockedByClient' }).catch(() => {});
        } else {
          s('Fetch.continueRequest', { requestId: p.requestId }).catch(() => {});
        }
        break; }
      case 'Network.requestWillBeSent':
        st.inflight.add(p.requestId); st.lastNet = Date.now();
        if (p.type === 'Document' && p.frameId === st.mainFrame) {
          if (!st.doc || st.doc.requestId !== p.requestId) st.doc = { requestId: p.requestId, chain: [] };
          if (p.redirectResponse) st.doc.chain.push(`${p.redirectResponse.status} ${p.redirectResponse.url}`);
          st.doc.url = p.request.url;
        }
        break;
      case 'Network.responseReceived':
        if (p.type === 'Document' && st.doc && p.requestId === st.doc.requestId) { st.doc.status = p.response.status; st.doc.url = p.response.url; }
        break;
      case 'Network.loadingFinished': case 'Network.loadingFailed':
        st.inflight.delete(p.requestId); st.lastNet = Date.now(); break;
      case 'Page.loadEventFired': st.loadFired = true; break;
      case 'Runtime.exceptionThrown':
        st.exceptions.push((p.exceptionDetails && (p.exceptionDetails.exception && p.exceptionDetails.exception.description || p.exceptionDetails.text) || '').slice(0, 200));
        break;
    }
  });

  await s('Page.enable'); await s('Network.enable'); await s('Runtime.enable');
  await s('Fetch.enable', { patterns: [{ urlPattern: '*', requestStage: 'Request' }] });
  await cdp.send('Browser.setDownloadBehavior', { behavior: 'deny' });
  await s('Page.addScriptToEvaluateOnNewDocument', { source: ANIM_OFF });
  await s('Emulation.setEmulatedMedia', { features: [{ name: 'prefers-reduced-motion', value: 'reduce' }] });
  st.mainFrame = (await s('Page.getFrameTree')).frameTree.frame.id;

  const evalJs = async (expr) => {
    const r = await s('Runtime.evaluate', { expression: expr, returnByValue: true, awaitPromise: true });
    if (r.exceptionDetails) throw new Error('eval: ' + (r.exceptionDetails.exception && r.exceptionDetails.exception.description || r.exceptionDetails.text));
    return r.result.value;
  };
  const setVp = (w, h) => s('Emulation.setDeviceMetricsOverride', { width: w, height: h, deviceScaleFactor: 1, mobile: false });

  async function networkIdle(maxMs = 15000) {
    const t0 = Date.now();
    while (Date.now() - t0 < maxMs) {
      if (st.inflight.size === 0 && Date.now() - st.lastNet >= 500) return true;
      await sleep(100);
    }
    return false;
  }
  async function goto(url) {
    st.doc = null; st.loadFired = false; st.inflight.clear(); st.exceptions = []; st.currentUrl = url;
    const nav = await s('Page.navigate', { url });
    if (nav.errorText) return { error: nav.errorText };
    const t0 = Date.now();
    while (!st.loadFired && Date.now() - t0 < 30000) await sleep(100);
    const idle = await networkIdle();
    await sleep(300);
    const info = await evalJs('({href:location.href,title:document.title})');
    let body = null;
    if (st.doc) { try { body = (await s('Network.getResponseBody', { requestId: st.doc.requestId })).body; } catch { /* */ } }
    if (body == null) body = await evalJs('document.documentElement.outerHTML');
    return { status: st.doc ? st.doc.status : null, chain: st.doc ? st.doc.chain : [], finalUrl: info.href, title: info.title, idle, loadFired: st.loadFired, body };
  }
  function phpErrors(body) {
    const out = [];
    for (const k of ['Fatal error', 'Warning:', 'Notice:', 'Deprecated:']) {
      const n = body.split(k).length - 1; if (n) out.push(`${k.replace(':', '')}=${n}`);
    }
    const confirmed = (body.match(/(Fatal error|Warning|Notice|Deprecated)(<\/b>)?:\s[^\n]{0,300}? on line/g) || []).length;
    if (out.length) out.push(`confirme_php=${confirmed}`);
    return out.length ? out.join(';') : 'aucune';
  }
  async function overflow() {
    const o = await evalJs('({sw:document.documentElement.scrollWidth,iw:innerWidth,sh:document.documentElement.scrollHeight})');
    return { ...o, txt: o.sw > o.iw ? `oui (${o.sw}>${o.iw})` : 'non' };
  }
  async function shot(file, full) {
    let params = { format: 'png' };
    if (full) {
      const m = await s('Page.getLayoutMetrics');
      const c = m.cssContentSize || m.contentSize;
      const vp = m.cssLayoutViewport || m.layoutViewport;
      params = { format: 'png', captureBeyondViewport: true,
        clip: { x: 0, y: 0, width: Math.ceil(Math.max(c.width, vp.clientWidth)), height: Math.ceil(Math.max(c.height, vp.clientHeight)), scale: 1 } };
    }
    const { data } = await s('Page.captureScreenshot', params);
    const buf = Buffer.from(data, 'base64');
    return buf;
  }
  function save(buf, emplacement, fname) {
    const dir = path.join(emplacement === 'depot' ? DEPOT_DIR : HORS_DIR, role.slug);
    if (emplacement === 'depot' && depotBytes + buf.length > DEPOT_CAP) return null;
    fs.mkdirSync(dir, { recursive: true });
    fs.writeFileSync(path.join(dir, fname), buf);
    if (emplacement === 'depot') depotBytes += buf.length;
    return { sha: crypto.createHash('sha256').update(buf).digest('hex'), bytes: buf.length };
  }
  function addRow(r) {
    manifest.push({ role: role.slug, commit: COMMIT, horodatage: nowIso(), sha256: '', octets: '', code_http: '', erreurs_php: '', debordement_h: '', fichier: '', interaction: '', etat: '', nn: '', ...r });
  }
  const detect403 = (pg) => pg.status === 403 || /403|acc[eè]s refus/i.test(pg.title || '') || /Acc[eè]s refus[ée]/i.test(pg.body || '');

  // ---------------- connexion
  await setVp(1280, 800);
  let pg = await goto(BASE + '/login.php');
  st.loginPhase = true;
  const loginExpr = `(async()=>{const r=await fetch('/login.php',{method:'POST',credentials:'same-origin',headers:{'X-Requested-With':'XMLHttpRequest','Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams({email:${JSON.stringify(role.email)},password:${JSON.stringify(PASSWORD)}})});return {status:r.status,text:(await r.text()).slice(0,300)};})()`;
  const lr = await evalJs(loginExpr);
  st.loginPhase = false;
  let loginOk = false;
  try { loginOk = JSON.parse(lr.text).success === true; } catch { /* */ }
  log('login', lr.status, loginOk);
  const roleRes = { role: role.slug, email: role.email, login: { status: lr.status, success: loginOk }, parcours: [], menu: { groupes: [], liens: [] } };
  results.push(roleRes);
  if (!loginOk) {
    for (const pc of role.parcours) addRow({ type: 'prioritaire', nn: pc.nn, url: [].concat(pc.url).join(' | '), etat: 'non exécuté (connexion échouée)', emplacement: 'non_execute' });
    await cdp.send('Browser.close').catch(() => {}); br.proc.kill(); return;
  }

  let stopped = null;
  const isLogin = (u) => { try { return new URL(u).pathname === '/login.php'; } catch { return false; } };

  // résolution des URL candidates (une seule fois, à 1280)
  for (const pc of role.parcours) {
    if (!Array.isArray(pc.url)) { pc.realUrl = pc.url; continue; }
    pc.tried = [];
    for (const cand of pc.url) {
      const r = await goto(BASE + cand);
      pc.tried.push(`${cand} -> ${r.status}`);
      if (r.status && r.status !== 404) { pc.realUrl = cand; break; }
    }
  }

  // ---------------- parcours prioritaires
  for (const [w, h] of WIDTHS) {
    await setVp(w, h);
    for (const pc of role.parcours) {
      const rec = { nn: pc.nn, page: pc.page, etat: pc.etat || '', largeur: w, url_demandee: [].concat(pc.url).join(' | '), essais: pc.tried || [] };
      roleRes.parcours.push(rec);
      const baseRow = { type: 'prioritaire', nn: pc.nn, largeur: w };
      if (stopped) { rec.resultat = 'non exécuté (' + stopped + ')'; addRow({ ...baseRow, url: rec.url_demandee, etat: rec.resultat, emplacement: 'non_execute' }); continue; }
      if (!pc.realUrl) { rec.resultat = 'non exécuté (aucune URL candidate valide : ' + pc.tried.join(', ') + ')'; addRow({ ...baseRow, url: rec.url_demandee, etat: rec.resultat, emplacement: 'non_execute' }); continue; }
      const g = garde2(new URL(BASE + pc.realUrl));
      if (g) { rec.resultat = 'non exécuté (garde 2 : ' + g + ')'; addRow({ ...baseRow, url: pc.realUrl, etat: rec.resultat, emplacement: 'non_execute' }); continue; }
      pg = await goto(BASE + pc.realUrl);
      Object.assign(rec, { url: pc.realUrl, url_finale: pg.finalUrl, code_http: pg.status, redirections: pg.chain, titre: pg.title, networkidle: pg.idle, erreurs_php: phpErrors(pg.body), acces_refuse: detect403(pg) });
      if (isLogin(pg.finalUrl)) { stopped = 'rôle arrêté : redirection vers login.php sur ' + pc.realUrl; rec.resultat = 'non exécuté (' + stopped + ')'; addRow({ ...baseRow, url: pc.realUrl, etat: rec.resultat, emplacement: 'non_execute', code_http: pg.status }); continue; }
      if (pg.status === 404) { rec.resultat = 'non exécuté (404)'; addRow({ ...baseRow, url: pc.realUrl, etat: rec.resultat, emplacement: 'non_execute', code_http: 404 }); continue; }

      // liste des états à capturer pour cette entrée
      let states = [{ etat: pc.etat || '', interaction: '', click: pc.click, wait: pc.wait, waitVisible: pc.waitVisible, modal: pc.modal }];
      if (pc.tabs) {
        const tabs = await evalJs(`Array.from(document.querySelectorAll(${JSON.stringify(pc.tabs)})).map((b,i)=>({i,oc:b.getAttribute('onclick'),active:b.classList.contains('active'),vis:!!(b.offsetParent),txt:b.textContent.trim().replace(/\\s+/g,' ').slice(0,40)}))`);
        rec.onglets = tabs;
        if (!tabs.length) states = [{ etat: 'sans_onglet', interaction: 'aucun onglet ' + pc.tabs + ' dans la page' }];
        else states = tabs.map((t) => {
          const m = /showTab\('([^']+)'/.exec(t.oc || ''); const name = m ? m[1] : 'idx' + t.i;
          return { etat: 'onglet_' + name, interaction: `click ${pc.tabs}[${t.i}] ${t.oc}`, clickIdx: t.i, sel: pc.tabs, skip: (t.active && !pc.includeDefault) ? 'onglet actif par défaut = capture ' + (pc.nn === '02' ? '01' : pc.nn) : null };
        });
      }
      const sub = [];
      for (const stt of states) {
        const fbase = `${pc.nn}_${pc.page}${stt.etat ? '_' + stt.etat : ''}_${w}`;
        const row = { ...baseRow, url: pc.realUrl, etat: stt.etat || 'defaut', code_http: pg.status, erreurs_php: rec.erreurs_php };
        if (stt.skip) { sub.push({ etat: stt.etat, resultat: 'non capturé (' + stt.skip + ')' }); addRow({ ...row, interaction: stt.interaction, etat: stt.etat + ' — ' + stt.skip, emplacement: 'non_execute' }); continue; }
        // interaction
        if (stt.click || stt.sel) {
          rec.exceptions_chargement = rec.exceptions_chargement || st.exceptions.slice();
          st.exceptions = [];
          const selExpr = stt.sel ? `document.querySelectorAll(${JSON.stringify(stt.sel)})[${stt.clickIdx}]` : `document.querySelector(${JSON.stringify(stt.click)})`;
          const cr = await evalJs(`(()=>{const el=${selExpr};if(!el)return {r:'absent'};const t=(el.textContent||'').trim().replace(/\\s+/g,' ');if(el.closest('form')&&(el.type==='submit'||el.type==='image'))return {r:'refus_submit',t};if(/valider|enregistrer|supprimer|livrer|r[ée]ceptionner/i.test(t))return {r:'refus_libelle',t};const vis=!!(el.offsetParent||el.getClientRects().length);el.click();return {r:'ok',t:t.slice(0,60),vis};})()`);
          stt.interaction = stt.interaction || `click ${stt.click}`;
          if (cr.r !== 'ok') {
            const why = cr.r === 'absent' ? 'sélecteur absent : ' + (stt.click || stt.sel) : cr.r + ' (« ' + cr.t + ' »)';
            sub.push({ etat: stt.etat, resultat: 'non exécuté (' + why + ')' });
            addRow({ ...row, interaction: stt.interaction, etat: (stt.etat || 'defaut') + ' — non exécuté (' + why + ')', emplacement: 'non_execute' });
            continue;
          }
          let waitOk = true;
          if (stt.wait) {
            waitOk = false; const t0 = Date.now();
            const we = stt.waitVisible ? `(()=>{const e=document.querySelector(${JSON.stringify(stt.wait)});return !!e&&getComputedStyle(e).display!=='none'&&getComputedStyle(e).visibility!=='hidden';})()` : `!!document.querySelector(${JSON.stringify(stt.wait)})`;
            while (Date.now() - t0 < 5000) { if (await evalJs(we)) { waitOk = true; break; } await sleep(100); }
          }
          await networkIdle(); await sleep(400);
          stt.waitOk = waitOk; stt.libelle = cr.t; stt.visible = cr.vis;
          if (!waitOk) { sub.push({ etat: stt.etat, resultat: 'non exécuté (attente ' + stt.wait + ' échouée)' }); addRow({ ...row, interaction: stt.interaction, etat: stt.etat + ' — non exécuté (attente ' + stt.wait + ' échouée)', emplacement: 'non_execute' }); continue; }
        }
        const ov = await overflow();
        const curPhp = phpErrors(await evalJs('document.documentElement.outerHTML'));
        const buf = await shot(fbase + '.png', true);
        const sv = save(buf, 'depot', fbase + '.png');
        if (!sv) { sub.push({ etat: stt.etat, resultat: 'non exécuté (plafond 60 Mo atteint)' }); addRow({ ...row, interaction: stt.interaction || '', emplacement: 'non_execute', etat: (stt.etat || 'defaut') + ' — plafond 60 Mo' }); continue; }
        addRow({ ...row, interaction: stt.interaction || '', fichier: `${role.slug}/${fbase}.png`, emplacement: 'depot', sha256: sv.sha, octets: sv.bytes, debordement_h: ov.txt });
        const subRec = { etat: stt.etat, interaction: stt.interaction || '', fichier: fbase + '.png', octets: sv.bytes, debordement: ov, erreurs_php_dom: curPhp, exceptions_js: st.exceptions.slice(), libelle_clique: stt.libelle, bouton_visible: stt.visible, resultat: 'exécuté' };
        if (pc.modal) {
          const b2 = await shot(fbase + '_vp.png', false);
          const sv2 = save(b2, 'depot', fbase + '_vp.png');
          if (sv2) { addRow({ ...row, interaction: stt.interaction, fichier: `${role.slug}/${fbase}_vp.png`, emplacement: 'depot', sha256: sv2.sha, octets: sv2.bytes, debordement_h: ov.txt, etat: (stt.etat || 'defaut') + ' (viewport)' }); subRec.fichier_vp = fbase + '_vp.png'; }
          // contenu visible de la modale (pour signaler un état dégradé par la garde 1)
          if (stt.wait) subRec.texte_modale = await evalJs(`(()=>{const e=document.querySelector(${JSON.stringify(stt.wait)});return e?e.innerText.replace(/\\s+/g,' ').slice(0,300):''})()`);
        }
        sub.push(subRec);
      }
      rec.etats = sub;
      rec.resultat = sub.every((x) => x.resultat === 'exécuté' || /^non capturé/.test(x.resultat)) ? 'exécuté' : sub.map((x) => x.etat + ':' + x.resultat).join(' ; ');
      log(w, pc.nn, pc.page, pc.etat || '', pg.status, rec.resultat.slice(0, 80));
    }
  }

  // ---------------- menu (profondeur 1)
  if (role.crawl && !stopped) {
    await setVp(1280, 800);
    const links = new Map(); // key -> {href, sources:Set, texte}
    const collect = async (scopeSel, source) => {
      const arr = await evalJs(`Array.from(document.querySelectorAll(${JSON.stringify(scopeSel)})).map(a=>({raw:a.getAttribute('href'),abs:a.href,txt:a.textContent.trim().replace(/\\s+/g,' ').slice(0,60)}))`);
      for (const a of arr) {
        const key = a.raw && (garde2Raw(a.raw) ? a.raw : (() => { try { const u = new URL(a.abs); u.hash = ''; return u.toString(); } catch { return a.raw; } })());
        if (!links.has(key)) links.set(key, { raw: a.raw, abs: a.abs, txt: a.txt, sources: new Set() });
        links.get(key).sources.add(source);
      }
    };
    pg = await goto(BASE + '/pages/accueil.php');
    if (isLogin(pg.finalUrl)) stopped = 'redirection login pendant le menu';
    else {
      const groupes = await evalJs(`Array.from(document.querySelectorAll('.groupes-list a[href]')).map(a=>({href:a.href,txt:a.textContent.trim().replace(/\\s+/g,' ').slice(0,60)}))`);
      roleRes.menu.groupes = groupes;
      await collect('a[href]:not(.groupe-bloc)', 'accueil');
      for (const gr of groupes) {
        const g = garde2(new URL(gr.href));
        if (g) { gr.exclu = g; continue; }
        pg = await goto(gr.href);
        gr.atterrissage = pg.finalUrl; gr.code_http = pg.status;
        if (isLogin(pg.finalUrl)) { stopped = 'redirection login sur ' + gr.href; break; }
        if (pg.status == null || pg.error) {
          // atterrissage bloqué par la garde : le groupe reste mémorisé en session,
          // une page hors menu (profil) affiche alors le menu du groupe.
          gr.repli = 'atterrissage bloqué, menu relevé depuis /pages/mon_profil.php';
          pg = await goto(BASE + '/pages/mon_profil.php');
        }
        await collect('.sidebar-nav a[href], .sidebar-footer a[href], #user-menu-dd a[href]', 'groupe:' + gr.txt);
      }
    }
    // capture des liens retenus
    const prioUrls = new Map();
    for (const pc of role.parcours) if (pc.realUrl) { const u = new URL(BASE + pc.realUrl); if (!prioUrls.has(u.toString())) prioUrls.set(u.toString(), pc.nn); }
    let mi = 0;
    const toCapture = [];
    for (const [key, l] of links) {
      const raw = garde2Raw(l.raw);
      const motif = raw || garde2(new URL(l.abs));
      const lrec = { href: l.raw, abs: l.abs, texte: l.txt, sources: [...l.sources] };
      roleRes.menu.liens.push(lrec);
      if (motif) { lrec.exclu = motif; addRow({ type: 'exclu', url: l.raw, etat: 'exclu garde 2 : ' + motif + ' (« ' + l.txt + ' »)', emplacement: 'non_execute' }); continue; }
      const u = new URL(l.abs); u.hash = '';
      if (prioUrls.has(u.toString())) { lrec.doublon = prioUrls.get(u.toString()); addRow({ type: 'menu', url: u.pathname + u.search, etat: 'déjà couvert par le parcours prioritaire ' + lrec.doublon, emplacement: 'non_execute' }); continue; }
      mi++; lrec.mnn = 'M' + String(mi).padStart(2, '0');
      toCapture.push({ u, lrec });
    }
    for (const [w, h] of WIDTHS) {
      await setVp(w, h);
      for (const { u, lrec } of toCapture) {
        const pname = (u.pathname.replace(/^\/pages\//, '').replace(/\.php$/, '').replace(/\//g, '-') + (u.search ? '_' + u.search.slice(1).replace(/[^A-Za-z0-9=_-]+/g, '-').replace(/=/g, '-') : '')).slice(0, 80);
        const fname = `${lrec.mnn}_${pname}_${w}.png`;
        if (stopped) { addRow({ type: 'menu', nn: lrec.mnn, url: u.pathname + u.search, largeur: w, etat: 'non exécuté (' + stopped + ')', emplacement: 'non_execute' }); continue; }
        pg = await goto(u.toString());
        const info = { largeur: w, code_http: pg.status, url_finale: pg.finalUrl, titre: pg.title, erreurs_php: phpErrors(pg.body), acces_refuse: detect403(pg), redirections: pg.chain, networkidle: pg.idle, exceptions_js: st.exceptions.slice() };
        (lrec.captures = lrec.captures || []).push(info);
        if (isLogin(pg.finalUrl)) { stopped = 'rôle arrêté : redirection vers login.php sur ' + u.pathname; addRow({ type: 'menu', nn: lrec.mnn, url: u.pathname + u.search, largeur: w, etat: 'non exécuté (' + stopped + ')', emplacement: 'non_execute', code_http: pg.status }); continue; }
        const ov = await overflow(); info.debordement = ov;
        let buf;
        try { buf = await shot(fname, true); } catch (e) { info.erreur_capture = e.message; addRow({ type: 'menu', nn: lrec.mnn, url: u.pathname + u.search, largeur: w, etat: 'non exécuté (capture : ' + e.message + ')', emplacement: 'non_execute', code_http: pg.status }); continue; }
        const sv = save(buf, 'hors_depot', fname);
        info.fichier = fname; info.octets = sv.bytes;
        addRow({ type: 'menu', nn: lrec.mnn, url: u.pathname + u.search, largeur: w, etat: 'defaut', interaction: '', fichier: `${role.slug}/${fname}`, emplacement: 'hors_depot', sha256: sv.sha, octets: sv.bytes, code_http: pg.status, erreurs_php: info.erreurs_php, debordement_h: ov.txt });
        log(w, lrec.mnn, u.pathname + u.search, pg.status, info.erreurs_php, ov.txt);
      }
    }
  }
  roleRes.arret = stopped;
  await cdp.send('Browser.close').catch(() => {});
  await sleep(500); try { br.proc.kill(); } catch { /* */ }
}

function csv(v) { const s = v == null ? '' : String(v); return /[",\n;]/.test(s) ? '"' + s.replace(/"/g, '""') + '"' : s; }

(async () => {
  const version = { node: process.version };
  const t0 = nowIso();
  for (const role of ROLES) {
    if (ONLY && !ONLY.includes(role.slug)) continue;
    try { await runRole(role, version); } catch (e) { console.error('ERREUR rôle', role.slug, e); results.push({ role: role.slug, erreur: String(e && e.stack || e) }); }
  }
  const cols = ['role', 'type', 'nn', 'url', 'etat', 'interaction', 'largeur', 'fichier', 'emplacement', 'sha256', 'octets', 'code_http', 'erreurs_php', 'debordement_h', 'horodatage', 'commit'];
  const lines = [cols.join(',')].concat(manifest.map((r) => cols.map((c) => csv(r[c])).join(',')));
  fs.mkdirSync(DEPOT_DIR, { recursive: true });
  fs.writeFileSync(path.join(DEPOT_DIR, 'MANIFESTE.csv'), lines.join('\n') + '\n');
  fs.mkdirSync(SCRATCH, { recursive: true });
  fs.writeFileSync(path.join(SCRATCH, 'results.json'), JSON.stringify({ debut: t0, fin: nowIso(), version, depotBytes, results, blocked }, null, 1));
  console.log('FIN', { depotBytes, captures: manifest.filter((m) => m.fichier).length, bloquees: blocked.length });
})();
