<?php
// ============================================================
//  .claude/hooks/scribe_scope.php — périmètre d'écriture de l'agent scribe
//
//  Déclaré dans le frontmatter de .claude/agents/scribe.md (PreToolUse,
//  matcher Edit|Write|MultiEdit), donc actif uniquement pendant l'exécution
//  du scribe. Refuse toute écriture dont le file_path n'est pas sous
//  <projet>/docs/mobile-tablette/ (DEC-003).
//
//  Normalisation avant comparaison : séparateurs \ et /, chemin relatif
//  résolu depuis cwd (ou le projet), segments . et .. réduits, forme Git Bash
//  /c/... ramenée à c:/..., comparaison insensible à la casse sous Windows.
//  Fail closed : chemin absent, UNC (\\serveur, \\?\), flux NTFS (a.md:flux)
//  ou ancêtre existant résolu (lien/jonction) hors du dossier → refus.
//
//  Test manuel (entrée JSON sur stdin ; aucune sortie = autorisé) :
//    echo '{"tool_name":"Write","cwd":"C:/projet","tool_input":{"file_path":"C:\\projet\\docs\\mobile-tablette\\BACKLOG.md"}}' \
//      | CLAUDE_PROJECT_DIR=C:/projet php scribe_scope.php
//
//  Refus = JSON permissionDecision "deny" (même protocole que guard_bash.php).
// ============================================================

$input  = json_decode((string) stream_get_contents(STDIN), true) ?: [];
$chemin = (string) ($input['tool_input']['file_path'] ?? '');
$outil  = (string) ($input['tool_name'] ?? 'écriture');
$cible  = 'docs/mobile-tablette/';

function refuser(string $raison): never {
    echo json_encode(['hookSpecificOutput' => [
        'hookEventName'            => 'PreToolUse',
        'permissionDecision'       => 'deny',
        'permissionDecisionReason' => "[périmètre scribe] $raison",
    ]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit(0);
}

/** Chemin absolu normalisé (séparateurs /, sans . ni ..), ou null si invalide. */
function normaliser(string $p, string $base): ?string {
    $p = str_replace('\\', '/', trim($p));
    if ($p === '' || str_contains($p, "\0")) return null;
    if (str_starts_with($p, '//')) return null;                      // UNC, \\?\, \\.\
    if (preg_match('~^/([a-zA-Z])(/|$)~', $p, $m)) {                  // Git Bash /c/...
        $p = $m[1] . ':/' . substr($p, 3);
    }
    $absolu = preg_match('~^[a-zA-Z]:/~', $p) || str_starts_with($p, '/');
    if (!$absolu) {
        if (preg_match('~^[a-zA-Z]:~', $p)) return null;              // "C:docs" : relatif au lecteur, refusé
        $p = rtrim(str_replace('\\', '/', $base), '/') . '/' . $p;
    }
    $prefixe = '';
    if (preg_match('~^([a-zA-Z]):/~', $p, $m)) { $prefixe = strtolower($m[1]) . ':'; $p = substr($p, 2); }
    $segments = [];
    foreach (explode('/', $p) as $s) {
        if ($s === '' || $s === '.') continue;
        if ($s === '..') { if (!$segments) return null; array_pop($segments); continue; }
        if (str_contains($s, ':')) return null;                       // flux NTFS alternatif
        $segments[] = $s;
    }
    return $prefixe . '/' . implode('/', $segments);
}

$projet = (string) (getenv('CLAUDE_PROJECT_DIR') ?: dirname(__DIR__, 2));
$racine = normaliser($projet, $projet);
if ($racine === null) refuser("répertoire projet indéterminable ; écriture refusée par précaution.");
$cwd    = (string) ($input['cwd'] ?? '') ?: $projet;
$abs    = $chemin === '' ? null : normaliser($chemin, $cwd);

$aide = "Le scribe n'écrit que sous $cible (registres, état, journal du chantier mobile-tablette). "
      . "Code, .claude/, CLAUDE.md et autres docs : signaler le besoin à l'orchestrateur.";
if ($abs === null) refuser("$outil refusé : chemin « $chemin » absent ou invalide. $aide");

$windows = PHP_OS_FAMILY === 'Windows' || preg_match('~^[a-z]:/~', $racine);
$dedans  = function (string $p, string $r) use ($windows): bool {
    return $windows ? str_starts_with(strtolower($p), strtolower($r)) : str_starts_with($p, $r);
};
$autorise = rtrim($racine, '/') . '/' . $cible;

if (!$dedans($abs, $autorise) || strlen($abs) <= strlen($autorise)) {
    refuser("$outil refusé : « $chemin » (résolu en $abs) est hors de $cible. $aide");
}

// Lien symbolique / jonction : l'ancêtre existant le plus proche, résolu,
// doit lui aussi être sous docs/mobile-tablette/ (ou être ce dossier, ou un
// de ses parents tant que le dossier n'existe pas encore).
$ancetre = $abs;
while (!file_exists($ancetre) && ($parent = dirname($ancetre)) !== $ancetre) $ancetre = $parent;
$reel = realpath($ancetre);
$reelRacine = realpath($projet);
if ($reel !== false && $reelRacine !== false) {
    $reel   = rtrim(str_replace('\\', '/', $reel), '/') . '/';
    $reelOk = rtrim(str_replace('\\', '/', $reelRacine), '/') . '/' . $cible;
    $profondeurAncetre = substr_count(rtrim($ancetre, '/'), '/');
    $profondeurCible   = substr_count(rtrim($autorise, '/'), '/');
    $valide = $profondeurAncetre >= $profondeurCible
        ? $dedans($reel, $reelOk)                                     // ancêtre dans le dossier : doit y rester
        : $dedans($reelOk, $reel);                                    // dossier pas encore créé : ancêtre = parent légitime
    if (!$valide) refuser("$outil refusé : « $chemin » traverse un lien ou une jonction qui sort de $cible. $aide");
}

exit(0);
