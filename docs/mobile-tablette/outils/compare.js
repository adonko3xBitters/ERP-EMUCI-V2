'use strict';
// Comparaison de deux exécutions de capture.js (référence / nouvelle), sans dépendance npm.
// Origine : MTT-006 (rejeu de la matrice desktop MTT-003). Mode d'emploi : README.md du même dossier.
// Les pixels sont comparés dans Chromium (canvas) piloté par le protocole DevTools
// (WebSocket natif de Node >= 22, connexion à 127.0.0.1 uniquement ; images passées en data: URL).
// Lecture seule sur les captures et les manifestes ; écrit le CSV de comparaison, le JSON de détail
// et les images de différence.
//
// Usage : node compare.js [--a-sec]
//   --a-sec : affiche la configuration résolue et vérifie les gardes ; ne lance pas Chromium,
//             n'écrit aucun fichier.
//
// Variables (défauts entre parenthèses ; chemins relatifs résolus depuis le répertoire courant) :
//   REF_DOSSIER (MTT-003_2026-12-14), NEW_DOSSIER (MTT-006_2026-12-24) : noms de dossier servant aux défauts ;
//   REF_DEPOT / NEW_DEPOT (docs/mobile-tablette/rapports/<DOSSIER>) : dossier contenant MANIFESTE.csv et les captures versionnées ;
//   REF_HORS / NEW_HORS (../captures/<DOSSIER> relatif à la racine du dépôt) : captures non versionnées ;
//   RESULTS_NEW (<NEW_HORS>/_travail/results.json) : exceptions JS de la nouvelle exécution ;
//   DIFF_HORS (<NEW_HORS>/diff) : images de différence, toujours hors dépôt ;
//   DIFF_DEPOT (désactivé) : si défini, images de différence des parcours prioritaires dans ce dossier ;
//   OUT_CSV (<NEW_DEPOT>/COMPARAISON.csv), OUT_JSON (<NEW_HORS>/_travail/comparaison.json, hors dépôt) ;
//   TOL (16, écart max par canal toléré), SEUIL_PCT (1), SEUIL_H (2) ; CHROME_PATH (sinon cache Playwright) ;
//   EMUCI_REPO (racine déduite de l'emplacement du script).

const fs = require('fs');
const os = require('os');
const path = require('path');
const { spawn } = require('child_process');

const ARGS = process.argv.slice(2);
const A_SEC = ARGS.includes('--a-sec');

// Racine du dépôt : docs/mobile-tablette/outils -> ../../..
const REPO = process.env.EMUCI_REPO ? path.resolve(process.env.EMUCI_REPO) : path.resolve(__dirname, '..', '..', '..');
const env = (k, d) => process.env[k] || d;
const chemin = (k, d) => (process.env[k] ? path.resolve(process.env[k]) : d);

const REF_DOSSIER = env('REF_DOSSIER', 'MTT-003_2026-12-14');
const NEW_DOSSIER = env('NEW_DOSSIER', 'MTT-006_2026-12-24');
const RAPPORTS = path.join(REPO, 'docs', 'mobile-tablette', 'rapports');
const CAPTURES = path.resolve(REPO, '..', 'captures');
const REF_DEPOT = chemin('REF_DEPOT', path.join(RAPPORTS, REF_DOSSIER));
const REF_HORS = chemin('REF_HORS', path.join(CAPTURES, REF_DOSSIER));
const NEW_DEPOT = chemin('NEW_DEPOT', path.join(RAPPORTS, NEW_DOSSIER));
const NEW_HORS = chemin('NEW_HORS', path.join(CAPTURES, NEW_DOSSIER));
const RESULTS_NEW = chemin('RESULTS_NEW', path.join(NEW_HORS, '_travail', 'results.json'));
const DIFF_HORS = chemin('DIFF_HORS', path.join(NEW_HORS, 'diff'));
const DIFF_DEPOT = process.env.DIFF_DEPOT ? path.resolve(process.env.DIFF_DEPOT) : null; // désactivé par défaut
const OUT_CSV = chemin('OUT_CSV', path.join(NEW_DEPOT, 'COMPARAISON.csv'));
const OUT_JSON = chemin('OUT_JSON', path.join(NEW_HORS, '_travail', 'comparaison.json'));
const TOL = Number(env('TOL', '16'));
const SEUIL_PCT = Number(env('SEUIL_PCT', '1'));
const SEUIL_H = Number(env('SEUIL_H', '2'));

// ---------------------------------------------------------------- gardes
const dans = (racine, p) => { const r = path.relative(racine, p); return r === '' || (!r.startsWith('..') && !path.isAbsolute(r)); };
const refus = (msg) => { console.error('REFUS : ' + msg); process.exit(3); };
for (const [k, v] of [['TOL', TOL], ['SEUIL_PCT', SEUIL_PCT], ['SEUIL_H', SEUIL_H]]) if (!Number.isFinite(v) || v < 0) { console.error(`${k} invalide : ${process.env[k]}`); process.exit(2); }
for (const [k, v] of [['REF_DEPOT', REF_DEPOT], ['NEW_DEPOT', NEW_DEPOT]]) {
  if (!fs.existsSync(path.join(v, 'MANIFESTE.csv'))) { console.error(`${k} : MANIFESTE.csv introuvable dans ${v}`); process.exit(2); }
}
const sorties = [['OUT_CSV', OUT_CSV], ['OUT_JSON', OUT_JSON], ['DIFF_HORS', DIFF_HORS]];
if (DIFF_DEPOT) sorties.push(['DIFF_DEPOT', DIFF_DEPOT]);
// (1) jamais d'écriture dans un dossier de référence
for (const [k, v] of sorties) for (const [rk, rv] of [['REF_DEPOT', REF_DEPOT], ['REF_HORS', REF_HORS]]) {
  if (dans(rv, v)) refus(`${k} (${v}) est dans le dossier de référence ${rk}.`);
}
// (2) détail JSON et images de différence par défaut : jamais dans le dépôt
if (dans(REPO, OUT_JSON)) refus(`OUT_JSON doit être hors du dépôt (${OUT_JSON}).`);
if (dans(REPO, DIFF_HORS)) refus(`DIFF_HORS doit être hors du dépôt (${DIFF_HORS}).`);
// (3) les images de différence ne se mélangent pas aux captures ; le CSV n'écrase pas un manifeste
for (const [k, v] of [['DIFF_HORS', DIFF_HORS], ['DIFF_DEPOT', DIFF_DEPOT]]) {
  if (v && [NEW_DEPOT, NEW_HORS].some((c) => path.relative(c, v) === '')) refus(`${k} ne doit pas être un dossier de captures (${v}).`);
}
if (path.basename(OUT_CSV).toLowerCase() === 'manifeste.csv') refus('OUT_CSV ne doit pas s\'appeler MANIFESTE.csv.');

// ---------------------------------------------------------------- Chromium (même détection que capture.js)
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

if (A_SEC) {
  console.log('A SEC (Chromium non lancé, aucun fichier écrit)', {
    node: process.version, websocket_natif: typeof WebSocket === 'function', repo: REPO, chrome: CHROME,
    ref_depot: REF_DEPOT, ref_hors: REF_HORS, new_depot: NEW_DEPOT, new_hors: NEW_HORS,
    results_new: RESULTS_NEW + (fs.existsSync(RESULTS_NEW) ? '' : ' (absent : exceptions JS nouvelles non renseignées)'),
    diff_hors: DIFF_HORS, diff_depot: DIFF_DEPOT || 'désactivé (diffs des prioritaires dans DIFF_HORS)',
    out_csv: OUT_CSV, out_json: OUT_JSON, tol: TOL, seuil_pct: SEUIL_PCT, seuil_h: SEUIL_H,
  });
  process.exit(0);
}
if (typeof WebSocket !== 'function') { console.error('Node >= 22 requis (WebSocket natif).'); process.exit(2); }

// ---------------------------------------------------------------- CSV
function parseCsv(txt) {
  const rows = []; let row = []; let f = ''; let q = false;
  for (let i = 0; i < txt.length; i++) {
    const c = txt[i];
    if (q) { if (c === '"') { if (txt[i + 1] === '"') { f += '"'; i++; } else q = false; } else f += c; continue; }
    if (c === '"') q = true; else if (c === ',') { row.push(f); f = ''; } else if (c === '\n') { row.push(f); rows.push(row); row = []; f = ''; } else if (c !== '\r') f += c;
  }
  if (f !== '' || row.length) { row.push(f); rows.push(row); }
  const head = rows.shift();
  return rows.filter((r) => r.length > 1).map((r) => Object.fromEntries(head.map((h, i) => [h, r[i] ?? ''])));
}
const csv = (v) => { const s = v == null ? '' : String(v); return /[",\n;]/.test(s) ? '"' + s.replace(/"/g, '""') + '"' : s; };

// ---------------------------------------------------------------- appariement
const ref = parseCsv(fs.readFileSync(path.join(REF_DEPOT, 'MANIFESTE.csv'), 'utf8'));
const neu = parseCsv(fs.readFileSync(path.join(NEW_DEPOT, 'MANIFESTE.csv'), 'utf8'));
// prioritaires : rôle + nom de fichier (= nn + page + état + largeur [+ _vp]) ; non exécutés : rôle + nn + état + largeur
// menu : rôle + URL + largeur (le numéro MNN peut glisser si le menu change)
function key(r) {
  if (r.type === 'prioritaire') {
    if (r.fichier) return `P|${r.role}|${path.basename(r.fichier)}`;
    return `PX|${r.role}|${r.nn}|${r.largeur}|${r.etat.replace(/ — .*$/, '').replace(/ \(.*$/, '')}`;
  }
  if (r.type === 'menu' && r.fichier) return `M|${r.role}|${r.url}|${r.largeur}`;
  return null; // lignes exclu / doublon / menu non exécuté : traitées dans la comparaison des liens
}
const mapOf = (rows) => { const m = new Map(); for (const r of rows) { const k = key(r); if (k) { if (m.has(k)) console.warn('clé en double', k); m.set(k, r); } } return m; };
const MR = mapOf(ref); const MN = mapOf(neu);
const keys = [...new Set([...MR.keys(), ...MN.keys()])];

// liens de menu par rôle (toutes lignes non prioritaires : menu, exclu, doublon)
function liens(rows) {
  const m = {};
  for (const r of rows) if (r.type !== 'prioritaire') { (m[r.role] = m[r.role] || new Set()).add(r.url); }
  return m;
}
const LR = liens(ref); const LN = liens(neu);
const menuDiff = {};
for (const role of new Set([...Object.keys(LR), ...Object.keys(LN)])) {
  const a = LR[role] || new Set(); const b = LN[role] || new Set();
  menuDiff[role] = { ref: a.size, new: b.size, ajoutes: [...b].filter((x) => !a.has(x)), retires: [...a].filter((x) => !b.has(x)) };
}

// exceptions JS de la nouvelle exécution (results.json de capture.js)
const excNew = new Map();
if (RESULTS_NEW && fs.existsSync(RESULTS_NEW)) {
  const R = JSON.parse(fs.readFileSync(RESULTS_NEW, 'utf8'));
  for (const ro of R.results) {
    for (const p of ro.parcours || []) for (const e of p.etats || []) {
      const ex = [...(p.exceptions_chargement || []), ...(e.exceptions_js || [])].map((x) => x.split('\n')[0]);
      for (const f of [e.fichier, e.fichier_vp]) if (f) excNew.set(`P|${ro.role}|${f}`, [...new Set(ex)]);
    }
    for (const l of (ro.menu && ro.menu.liens) || []) for (const c of l.captures || []) {
      const u = new URL(l.abs); u.hash = '';
      excNew.set(`M|${ro.role}|${u.pathname + u.search}|${c.largeur}`, [...new Set((c.exceptions_js || []).map((x) => x.split('\n')[0]))]);
    }
  }
}
// exceptions JS de la référence MTT-003 : son results.json n'a pas été conservé ; elles sont
// reconstituées depuis MATRICE_NON_REGRESSION.md (NR-004, NR-006, NR-016 Écarts, A2).
// À adapter si la référence n'est plus MTT-003.
function excRef(k) {
  if (/^P\|coordinateur_site\|04_point_journalier_modale_sans_prod/.test(k)) return ['TypeError: Cannot read properties of undefined (reading \'gonflable\') [MATRICE NR-004]'];
  if (/^P\|coordinateur_site\|05_reception_site_detail/.test(k)) return ['TypeError: Failed to fetch [MATRICE NR-006]'];
  if (/^P\|gestionnaire_stock_bobines\|02_bobines_onglet_ecarts/.test(k)) return ['TypeError: Failed to fetch [MATRICE NR-016]'];
  if (/^M\|(coordinateur_site|superviseur_operation|gestionnaire_stock_bobines)\|\/pages\/equipements\.php\?categorie=(informatique|operationnel)\|/.test(k)) return ['TypeError: Cannot read properties of null (reading \'addEventListener\') [MATRICE A2]'];
  return [];
}

// ---------------------------------------------------------------- Chromium
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
async function launch() {
  const prof = fs.mkdtempSync(path.join(os.tmpdir(), 'emuci-compare-'));
  const proc = spawn(CHROME, ['--headless=new', '--remote-debugging-port=0', `--user-data-dir=${prof}`, '--no-first-run',
    '--no-default-browser-check', '--disable-extensions', '--disable-sync', '--disable-background-networking',
    '--disable-component-update', '--force-color-profile=srgb', 'about:blank'], { stdio: 'ignore' });
  const pf = path.join(prof, 'DevToolsActivePort');
  for (let i = 0; i < 100 && !fs.existsSync(pf); i++) await sleep(100);
  await sleep(200);
  const [port, wsPath] = fs.readFileSync(pf, 'utf8').trim().split('\n');
  const ws = new WebSocket(`ws://127.0.0.1:${port}${wsPath}`);
  await new Promise((res, rej) => { ws.onopen = res; ws.onerror = rej; });
  let id = 0; const pend = new Map();
  ws.onmessage = (e) => { const m = JSON.parse(e.data); if (m.id && pend.has(m.id)) { const p = pend.get(m.id); pend.delete(m.id); m.error ? p.rej(new Error(m.error.message)) : p.res(m.result); } };
  const send = (method, params = {}, sessionId) => { const i = ++id; ws.send(JSON.stringify({ id: i, method, params, ...(sessionId ? { sessionId } : {}) })); return new Promise((res, rej) => pend.set(i, { res, rej })); };
  const ver = await (await fetch(`http://127.0.0.1:${port}/json/version`)).json();
  const { targetId } = await send('Target.createTarget', { url: 'about:blank' });
  const { sessionId } = await send('Target.attachToTarget', { targetId, flatten: true });
  return { proc, prof, ver, send: (m, p) => send(m, p, sessionId), close: async () => { await send('Browser.close').catch(() => {}); await sleep(300); try { proc.kill(); } catch { /* */ } try { fs.rmSync(prof, { recursive: true, force: true }); } catch { /* */ } } };
}

// fonction exécutée dans la page : renvoie les métriques et, si différence, l'image de diff (PNG base64)
// pixel différent = écart max sur R, G ou B > tol ; hors zone commune (hauteurs/largeurs différentes) = différent.
// image de diff : rouge = différent, magenta = hors zone commune, gris clair = nouvelle capture atténuée.
const PAGE_FN = `async function(a, b, tol, wantDiff) {
  const load = (s) => new Promise((res, rej) => { const i = new Image(); i.onload = () => res(i); i.onerror = () => rej(new Error('decode')); i.src = 'data:image/png;base64,' + s; });
  const [A, B] = await Promise.all([load(a), load(b)]);
  const W = Math.max(A.width, B.width), H = Math.max(A.height, B.height);
  const get = (img) => { const c = new OffscreenCanvas(W, H); const x = c.getContext('2d', { willReadFrequently: true }); x.drawImage(img, 0, 0); return x.getImageData(0, 0, W, H).data; };
  const da = get(A), db = get(B);
  const cw = Math.min(A.width, B.width), ch = Math.min(A.height, B.height);
  let diff = 0, diffCommon = 0, exact = 0, rowsFirst = -1, rowsLast = -1;
  const out = wantDiff ? new Uint8ClampedArray(W * H * 4) : null;
  for (let y = 0; y < H; y++) for (let x = 0; x < W; x++) {
    const i = (y * W + x) * 4; const inA = x < A.width && y < A.height, inB = x < B.width && y < B.height;
    let d;
    if (inA && inB) {
      const m = Math.max(Math.abs(da[i] - db[i]), Math.abs(da[i + 1] - db[i + 1]), Math.abs(da[i + 2] - db[i + 2]));
      if (m > 0) exact++;
      d = m > tol; if (d) diffCommon++;
      if (out) { if (d) { out[i] = 255; out[i + 1] = 0; out[i + 2] = 0; out[i + 3] = 255; } else { const g = 200 + ((db[i] + db[i + 1] + db[i + 2]) / 3) * 55 / 255; out[i] = out[i + 1] = out[i + 2] = g; out[i + 3] = 255; } }
    } else { d = true; if (out) { out[i] = 255; out[i + 1] = 0; out[i + 2] = 255; out[i + 3] = 255; } }
    if (d) { diff++; if (rowsFirst < 0) rowsFirst = y; rowsLast = y; }
  }
  let png = null;
  if (out && diff > 0) {
    const c = new OffscreenCanvas(W, H); c.getContext('2d').putImageData(new ImageData(out, W, H), 0, 0);
    const blob = await c.convertToBlob({ type: 'image/png' });
    const buf = new Uint8Array(await blob.arrayBuffer()); let s = ''; for (let i = 0; i < buf.length; i += 0x8000) s += String.fromCharCode.apply(null, buf.subarray(i, i + 0x8000));
    png = btoa(s);
  }
  return { wa: A.width, ha: A.height, wb: B.width, hb: B.height, total: W * H, common: cw * ch, diff, diffCommon, exact, rowsFirst, rowsLast, png };
}`;

(async () => {
  const br = await launch();
  await br.send('Runtime.enable');
  const { result: fnObj } = await br.send('Runtime.evaluate', { expression: '(' + PAGE_FN + ')' });
  const rows = []; let diffDepotBytes = 0; let diffHorsBytes = 0;
  keys.sort();
  for (const k of keys) {
    const r = MR.get(k); const n = MN.get(k);
    const any = r || n;
    const isMenu = k.startsWith('M|');
    const row = {
      role: any.role, type: any.type, parcours: isMenu ? any.url : (path.basename(any.fichier || '') || `${any.nn} ${any.etat}`), largeur: any.largeur,
      fichier_ref: r ? r.fichier : '', fichier_new: n ? n.fichier : '', emplacement_ref: r ? r.emplacement : '', emplacement_new: n ? n.emplacement : '',
      http_ref: r ? r.code_http : '', http_new: n ? n.code_http : '', php_ref: r ? r.erreurs_php : '', php_new: n ? n.erreurs_php : '',
      debord_ref: r ? r.debordement_h : '', debord_new: n ? n.debordement_h : '',
      hauteur_ref: '', hauteur_new: '', delta_hauteur: '', pct_pixels_diff: '', pct_pixels_diff_zone_commune: '', pixels_diff_exacts_zone_commune: '', image_diff: '',
      exceptions_js_ref: excRef(k).join(' ; '), exceptions_js_new: (excNew.get(k) || []).join(' ; '), remarque: [],
    };
    if (!r) row.remarque.push('nouveau (absent de la référence)');
    if (!n) row.remarque.push('disparu (absent de la nouvelle exécution)');
    if (k.startsWith('PX|')) row.remarque.push('non exécuté : ' + (n ? n.etat : r.etat));
    if (r && n && r.code_http !== n.code_http) row.remarque.push(`HTTP ${r.code_http} -> ${n.code_http}`);
    if (r && n && r.erreurs_php !== n.erreurs_php) row.remarque.push(`erreurs PHP ${r.erreurs_php} -> ${n.erreurs_php}`);
    if (r && n && r.debordement_h !== n.debordement_h) row.remarque.push(`débordement ${r.debordement_h} -> ${n.debordement_h}`);
    if (r && n && r.fichier && n.fichier) {
      const fr = path.join(r.emplacement === 'depot' ? REF_DEPOT : REF_HORS, r.fichier);
      const fn = path.join(n.emplacement === 'depot' ? NEW_DEPOT : NEW_HORS, n.fichier);
      if (!fs.existsSync(fr) || !fs.existsSync(fn)) { row.remarque.push('fichier manquant : ' + (!fs.existsSync(fr) ? fr : fn)); }
      else if (r.sha256 && r.sha256 === n.sha256) { row.pct_pixels_diff = '0'; row.pct_pixels_diff_zone_commune = '0'; row.pixels_diff_exacts_zone_commune = '0'; row.remarque.push('SHA-256 identique'); }
      else {
        const a = fs.readFileSync(fr).toString('base64'); const b = fs.readFileSync(fn).toString('base64');
        const res = await br.send('Runtime.callFunctionOn', { functionDeclaration: PAGE_FN, arguments: [{ value: a }, { value: b }, { value: TOL }, { value: true }], returnByValue: true, awaitPromise: true, ...(fnObj.objectId ? { objectId: fnObj.objectId } : {}) });
        if (res.exceptionDetails) { row.remarque.push('erreur comparaison : ' + (res.exceptionDetails.exception && res.exceptionDetails.exception.description || res.exceptionDetails.text)); }
        else {
          const v = res.result.value;
          row.hauteur_ref = v.ha; row.hauteur_new = v.hb; row.delta_hauteur = v.hb - v.ha;
          if (v.wa !== v.wb) row.remarque.push(`largeur image ${v.wa} -> ${v.wb}`);
          row.pct_pixels_diff = (100 * v.diff / v.total).toFixed(3);
          row.pct_pixels_diff_zone_commune = v.common ? (100 * v.diffCommon / v.common).toFixed(3) : '';
          row.pixels_diff_exacts_zone_commune = v.exact;
          if (v.diff > 0) row.remarque.push(`lignes différentes y=${v.rowsFirst}..${v.rowsLast}`);
          if (v.png) {
            const buf = Buffer.from(v.png, 'base64');
            const versDepot = !isMenu && DIFF_DEPOT;
            const base = versDepot ? DIFF_DEPOT : DIFF_HORS;
            const cible = path.join(base, any.role, path.basename(n.fichier).replace(/\.png$/, '_diff.png'));
            fs.mkdirSync(path.dirname(cible), { recursive: true });
            fs.writeFileSync(cible, buf);
            if (versDepot) diffDepotBytes += buf.length; else diffHorsBytes += buf.length;
            // chemin relatif à la racine du dépôt (ex. ../captures/<dossier>/diff/<rôle>/<fichier>_diff.png)
            row.image_diff = path.relative(REPO, cible).replace(/\\/g, '/');
          }
        }
      }
      // hauteurs si SHA identique (non décodées) : lire l'en-tête PNG
      if (row.hauteur_ref === '') { const h = (f) => fs.readFileSync(f).readUInt32BE(20); try { row.hauteur_ref = h(fr); row.hauteur_new = h(fn); row.delta_hauteur = row.hauteur_new - row.hauteur_ref; } catch { /* */ } }
    }
    if (row.exceptions_js_ref !== row.exceptions_js_new) {
      const strip = (s) => s.replace(/ \[MATRICE [^\]]+\]/g, '').replace(/Uncaught (\(in promise\) )?/g, '');
      if (strip(row.exceptions_js_ref) !== strip(row.exceptions_js_new)) row.remarque.push('exceptions JS différentes');
    }
    // classe : identique (0 pixel différent) ; mineure (< SEUIL_PCT % et |Δhauteur| <= SEUIL_H % de la hauteur de référence) ; importante (sinon)
    if (!r) row.classe = 'nouveau'; else if (!n) row.classe = 'disparu'; else if (row.pct_pixels_diff === '') row.classe = 'non_compare';
    else { const p = Number(row.pct_pixels_diff); const dh = Math.abs(Number(row.delta_hauteur) || 0) / (Number(row.hauteur_ref) || 1) * 100;
      row.classe = p === 0 ? 'identique' : (p < SEUIL_PCT && dh <= SEUIL_H ? 'mineure' : 'importante'); }
    row.remarque = row.remarque.join(' ; ');
    rows.push(row);
    process.stdout.write('.');
  }
  await br.close();
  const cols = ['role', 'type', 'parcours', 'largeur', 'classe', 'fichier_ref', 'fichier_new', 'emplacement_ref', 'emplacement_new', 'http_ref', 'http_new', 'php_ref', 'php_new', 'debord_ref', 'debord_new', 'hauteur_ref', 'hauteur_new', 'delta_hauteur', 'pct_pixels_diff', 'pct_pixels_diff_zone_commune', 'pixels_diff_exacts_zone_commune', 'image_diff', 'exceptions_js_ref', 'exceptions_js_new', 'remarque'];
  fs.mkdirSync(path.dirname(OUT_CSV), { recursive: true });
  fs.writeFileSync(OUT_CSV, [cols.join(',')].concat(rows.map((r) => cols.map((c) => csv(r[c])).join(','))).join('\n') + '\n');
  fs.mkdirSync(path.dirname(OUT_JSON), { recursive: true });
  fs.writeFileSync(OUT_JSON, JSON.stringify({ chromium: br.ver.Browser, tolerance: TOL, seuil_pct: SEUIL_PCT, seuil_h: SEUIL_H, diffDepotBytes, diffHorsBytes, menuDiff, rows }, null, 1));
  console.log('\nFIN', { lignes: rows.length, diffDepotBytes, diffHorsBytes, chromium: br.ver.Browser });
})().catch((e) => { console.error(e); process.exit(1); });
