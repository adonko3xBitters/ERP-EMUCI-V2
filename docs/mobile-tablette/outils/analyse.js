'use strict';
// MTT-003 — synthèse texte de results.json produit par capture.js (lecture seule).
// Usage : node analyse.js [chemin/vers/results.json]
//   défaut : $TRAVAIL_DIR/results.json, sinon <racine dépôt>/../captures/<CAPTURE_DOSSIER>/_travail/results.json
const fs = require('fs');
const path = require('path');
const REPO = process.env.EMUCI_REPO ? path.resolve(process.env.EMUCI_REPO) : path.resolve(__dirname, '..', '..', '..');
const DOSSIER = process.env.CAPTURE_DOSSIER || 'MTT-003_2026-12-14';
const HORS_DIR = process.env.HORS_DEPOT_DIR ? path.resolve(process.env.HORS_DEPOT_DIR) : path.resolve(REPO, '..', 'captures', DOSSIER);
const TRAVAIL = process.env.TRAVAIL_DIR ? path.resolve(process.env.TRAVAIL_DIR) : path.join(HORS_DIR, '_travail');
const FICHIER = process.argv[2] ? path.resolve(process.argv[2]) : path.join(TRAVAIL, 'results.json');
const BASE = new URL(process.env.BASE_URL || 'http://localhost:8080').origin;
const r = JSON.parse(fs.readFileSync(FICHIER, 'utf8'));
console.log(r.version, r.debut, r.fin, 'depotBytes', r.depotBytes);
const byMotif = {};
for (const b of r.blocked) { const k = [b.role, b.methode, b.type, b.motif, b.url.replace(/\?.*/, ''), b.page.replace(BASE, '')].join(' | '); byMotif[k] = (byMotif[k] || 0) + 1; }
console.log('--- bloquées', r.blocked.length); for (const [k, n] of Object.entries(byMotif)) console.log(n, 'x', k);
for (const ro of r.results) {
  console.log('=== ', ro.role, 'login', JSON.stringify(ro.login), 'arret:', ro.arret);
  if (ro.erreur) { console.log('  ERREUR', ro.erreur.split('\n')[0]); continue; }
  for (const p of ro.parcours) {
    console.log(p.largeur, p.nn, p.page, p.etat, '|', p.url, p.code_http, '|', p.titre, '| php:', p.erreurs_php, '| 403:', p.acces_refuse, '| essais:', (p.essais || []).join(','), '| idle', p.networkidle, '| excChg', JSON.stringify((p.exceptions_chargement || []).map((x) => x.split('\n')[0])), '|', p.resultat);
    for (const e of (p.etats || [])) console.log('    ', e.etat, e.resultat, e.fichier || '', e.octets || '', e.debordement ? e.debordement.txt + ' sh=' + e.debordement.sh : '', 'exc:', JSON.stringify((e.exceptions_js || []).map((x) => x.split('\n')[0])), e.texte_modale ? ('modale: ' + e.texte_modale.slice(0, 100)) : '', e.bouton_visible === false ? 'BOUTON_INVISIBLE' : '');
  }
  console.log('  groupes:'); for (const g of ro.menu.groupes) console.log('   ', g.href.replace(BASE, ''), '->', (g.atterrissage || '').replace(BASE, ''), g.code_http, g.exclu || '', g.repli || '');
  const L = ro.menu.liens; console.log('  liens:', L.length, 'exclus:', L.filter((l) => l.exclu).length, 'doublons prio:', L.filter((l) => l.doublon).length, 'captures M:', L.filter((l) => l.mnn).length);
  for (const l of L) {
    const caps = (l.captures || []).map((c) => `${c.largeur}:${c.code_http}${c.acces_refuse ? '/403' : ''}${c.erreurs_php !== 'aucune' ? '/php ' + c.erreurs_php : ''}${c.debordement && c.debordement.sw > c.debordement.iw ? '/DEBORD ' + c.debordement.txt : ''}${c.exceptions_js && c.exceptions_js.length ? '/JSEXC ' + c.exceptions_js.map((x) => x.split('\n')[0]).join(' ; ') : ''}${c.redirections && c.redirections.length ? '/redir ' + c.redirections.join('>') : ''}${c.url_finale && !c.url_finale.endsWith(l.abs.replace(BASE, '')) ? '/final ' + c.url_finale : ''}`).join(' ');
    console.log('   ', l.mnn || '', (l.href || '').replace(BASE, ''), '«' + l.texte + '»', l.exclu ? 'EXCLU ' + l.exclu : '', l.doublon ? 'DOUBLON ' + l.doublon : '', caps);
  }
}
