<?php
// ============================================================
//  .claude/hooks/require_contract.php — contrat de sortie des agents
//
//      php require_contract.php <architect|designer|developer|qa|reviewer>
//
//  Déclaré dans le frontmatter de chaque agent, à deux endroits :
//   1. PreToolUse, matcher SubagentHandback — VERROU PRINCIPAL : le rapport
//      (tool_input.message) est contrôlé avant d'être remis à
//      l'orchestrateur ; non conforme → remise refusée (permissionDecision
//      deny), l'agent doit compléter puis remettre à nouveau.
//   2. Stop (→ SubagentStop) — filet pour un agent qui termine en texte libre
//      sans SubagentHandback : {"decision":"block"} une fois (stop_hook_active).
//
//  Preuves minimales, lues dans le transcript de l'agent :
//    - qa       : VERDICT: PASS exige au moins une commande shell exécutée ;
//    - reviewer : tout VERDICT exige d'avoir lu le diff (git diff / git show).
// ============================================================
require __DIR__ . '/lib.php';

$role  = $argv[1] ?? '';
$in    = json_decode((string) stream_get_contents(STDIN), true) ?: [];
$avant = ($in['hook_event_name'] ?? '') === 'PreToolUse';

if (!$avant && !empty($in['stop_hook_active'])) exit(0);

$outils = outils_utilises(transcript_agent($in));
// Au Stop, si le rapport a déjà été remis par SubagentHandback, il a été
// contrôlé par le verrou PreToolUse : ne pas le re-bloquer après coup.
if (!$avant && array_filter($outils, fn($o) => $o['name'] === 'SubagentHandback')) exit(0);
$msg = rapport_agent($in, $outils);

function refuser(bool $avant, string $raison): never {
    $raison = "[contrat de sortie] $raison";
    echo json_encode($avant
        ? ['hookSpecificOutput' => ['hookEventName' => 'PreToolUse', 'permissionDecision' => 'deny',
                                    'permissionDecisionReason' => "$raison Compléter le rapport puis le remettre à nouveau."]]
        : ['decision' => 'block', 'reason' => $raison],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit(0);
}

$a = fn(string $re) => (bool) preg_match($re, $msg);
$manque = [];

switch ($role) {
    case 'architect':
        if (!$a('~^\s*STATUS:\s*(READY|NEEDS_CLARIFICATION)\b~miu')) $manque[] = 'ligne « STATUS: READY » ou « STATUS: NEEDS_CLARIFICATION »';
        if (!$a('~^#+\s*.*crit[eè]res d.acceptation~miu'))           $manque[] = 'section « Critères d\'acceptation »';
        if (!$a('~^#+\s*.*plan d.impl[eé]mentation~miu'))             $manque[] = 'section « Plan d\'implémentation »';
        break;
    case 'designer':
        if (!$a('~NO_DESIGN_CHANGE_REQUIRED~') && !$a('~^#+\s*.*crit[eè]res d.acceptation~miu'))
            $manque[] = '« NO_DESIGN_CHANGE_REQUIRED » ou une section « Critères d\'acceptation »';
        break;
    case 'developer':
        foreach (['fichiers modifi' => 'Fichiers modifiés', 'commandes ex[eé]cut' => 'Commandes exécutées',
                  'contr[oô]les non ex[eé]cut' => 'Contrôles non exécutés', 'points? [àa] v[eé]rifier' => 'Points à vérifier par le QA']
                 as $re => $titre) {
            if (!$a("~^#+\s*.*$re~miu")) $manque[] = "section « $titre »";
        }
        break;
    case 'qa':
    case 'reviewer':
        if (!preg_match('~^\s*\**VERDICT:\s*\**\s*(PASS|FAIL)\b~mu', $msg, $v)) {
            $manque[] = 'ligne « VERDICT: PASS » ou « VERDICT: FAIL » (en début de ligne)';
            break;
        }
        if (!$a('~^(#+|\*\*)\s*.*contr[oô]les~miu')) $manque[] = 'section « Contrôles » (exécutés / non exécutés)';
        $cmds = commandes_executees($outils);
        if ($role === 'qa' && $v[1] === 'PASS' && count($cmds) === 0) {
            refuser($avant, 'VERDICT: PASS sans aucune commande exécutée. Exécuter les contrôles applicables '
                . '(au minimum php -l et tools/controle_echappement.php) ou rendre VERDICT: FAIL en signalant '
                . 'les contrôles impossibles.');
        }
        if ($role === 'reviewer' && !preg_grep('~\bgit\b.*\b(diff|show)\b~', $cmds)) {
            refuser($avant, 'revue rendue sans avoir lu le diff réel. Exécuter git diff (ou git show) sur le périmètre puis conclure.');
        }
        break;
    default:
        exit(0);
}

if ($manque) refuser($avant, "rapport incomplet pour le rôle $role. Manque : " . implode(' ; ', $manque) . '.');
exit(0);
