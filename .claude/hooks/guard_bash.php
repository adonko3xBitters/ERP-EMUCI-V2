<?php
// ============================================================
//  .claude/hooks/guard_bash.php — garde-fou PreToolUse (Bash) des agents
//
//  Déclaré dans le frontmatter des agents (.claude/agents/*.md), donc actif
//  uniquement pendant l'exécution de l'agent concerné.
//
//      php guard_bash.php dev        développeur : écrit du code, mais pas de
//                                    git commit/push/reset…, pas de prod
//      php guard_bash.php readonly   architecte / QA / reviewer : en plus,
//                                    aucune écriture de fichier par le shell
//
//  Refus = JSON permissionDecision "deny" (la commande n'est pas exécutée,
//  la raison est renvoyée à l'agent). Heuristique : une commande shell
//  obscurcie peut passer à travers — c'est une barrière, pas un bac à sable.
// ============================================================

$mode  = $argv[1] ?? 'dev';
$input = json_decode((string) stream_get_contents(STDIN), true);
$cmd   = (string) ($input['tool_input']['command'] ?? '');
if ($cmd === '') exit(0);

function refuser(string $raison): never {
    echo json_encode(['hookSpecificOutput' => [
        'hookEventName'            => 'PreToolUse',
        'permissionDecision'       => 'deny',
        'permissionDecisionReason' => "[garde-fou orchestration] $raison",
    ]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit(0);
}

// --- Interdit à tous les agents -------------------------------------------
$interdits = [
    // Historique Git et état de travail : décision humaine ou orchestrateur.
    '~\bgit\b[^|;&\n]*?\s(commit|push|reset|rebase|merge|cherry-pick|revert|clean|stash|tag|switch|checkout|restore|am|filter-branch|update-ref|config)(\s|$)~i'
        => 'commande Git qui modifie l\'historique, la branche ou l\'état de travail : réservée à l\'humain',
    '~\bgit\b[^|;&\n]*?\sbranch\s+(-\S*[dDmM])~'
        => 'suppression/renommage de branche interdit',
    '~\bgh\s+(pr|release|repo|api)\b~i'
        => 'opération GitHub externe interdite aux agents',
    // Production et données réelles.
    '~stockapp-p8us\.onrender\.com|neon\.tech|\.env\.recette|RECETTE_DSN|DATABASE_URL~i'
        => 'accès production / base Neon / recette interdit (utiliser l\'environnement Docker local)',
    '~\bdocker(-compose|\s+compose)\b[^|;&]*\bdown\b[^|;&]*(-v|--volumes)~i'
        => 'destruction du volume de base locale : décision humaine',
    '~\bdocker\s+(system|volume|image)\s+(prune|rm)~i'
        => 'nettoyage Docker interdit',
    // Destructions massives.
    '~\brm\s+(-\S*[rR]\S*|--recursive)~'
        => 'suppression récursive interdite',
    '~\b(curl|wget)\b[^|;&]*\|\s*(ba|z)?sh\b~i'
        => 'exécution d\'un script distant interdite',
    '~\bcomposer\s+(require|remove|update)\b|\bnpm\s+(i|install|uninstall)\b|\bpip\s+install\b~i'
        => 'ajout/retrait de dépendance : à proposer, pas à exécuter',
];
foreach ($interdits as $motif => $raison) {
    if (preg_match($motif, $cmd)) refuser($raison);
}

// --- Lecture seule (architecte, QA, reviewer) ------------------------------
if ($mode === 'readonly') {
    // Écritures de fichiers par le shell. Les redirections vers /dev/null,
    // vers un répertoire temporaire ou vers 2>&1 restent permises (le QA
    // enregistre des pages rendues pour les inspecter).
    // Une cible en variable shell ("$O") est admise : c'est l'usage mktemp
    // du skill emuci-checks (limite connue : la variable n'est pas résolue).
    $temp = '(/dev/null|/tmp/|\$|[Tt]emp[/\\\\]|scratchpad|&\d)';
    if (preg_match_all('~(?<![<>&\d])>{1,2}\s*([^\s;&|]+)~', $cmd, $m)) {
        foreach ($m[1] as $cible) {
            if (!preg_match("~^[\"']?$temp~", $cible) && !preg_match('~^&\d~', $cible)) {
                refuser("agent en lecture seule : redirection vers « $cible » interdite (utiliser un fichier temporaire)");
            }
        }
    }
    if (preg_match_all('~\b(?:curl|wget)\b[^|;&]*?\s(?:-o|--output|-O|--output-document)[\s=]+([^\s;&|]+)~', $cmd, $m)) {
        foreach ($m[1] as $cible) {
            if (!preg_match("~^[\"']?$temp~", $cible)) refuser("agent en lecture seule : téléchargement vers « $cible » interdit (fichier temporaire uniquement)");
        }
    }
    $ecritures = [
        '~\bsed\s+(-\S+\s+)*-i~'                       => 'sed -i',
        '~\b(perl|ruby)\s+(-\S+\s+)*-[a-z]*i~'         => 'édition en place',
        '~(^|[;&|]\s*)\s*(rm|mv|cp|mkdir|touch|chmod|truncate|dd|ln)\s~' => 'commande d\'écriture fichier',
        '~\btee\s+(?!(-a\s+)?(/dev/null|/tmp/))~'      => 'tee vers un fichier du projet',
        '~\bgit\b[^|;&\n]*?\s(add|rm|mv|apply|init|worktree|notes|gc|prune)(\s|$)~i' => 'git en écriture',
        '~\bphp\s+(-\S+\s+)*-r\b[^|;&]*(file_put_contents|fopen|unlink|rename|mkdir)~i' => 'écriture via php -r',
        '~\bpython[0-9.]*\s+(-\S+\s+)*-c\b[^|;&]*(open\(|write|unlink|remove|rmtree)~i' => 'écriture via python -c',
        '~\b(INSERT\s+INTO|UPDATE\s+\w+\s+SET|DELETE\s+FROM|DROP\s+|TRUNCATE\s+|ALTER\s+TABLE|CREATE\s+TABLE)~i' => 'SQL en écriture',
    ];
    foreach ($ecritures as $motif => $quoi) {
        if (preg_match($motif, $cmd)) refuser("agent en lecture seule : $quoi interdit. Signaler le besoin à l'orchestrateur.");
    }
}

exit(0);
