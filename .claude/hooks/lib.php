<?php
// ============================================================
//  .claude/hooks/lib.php — fonctions communes aux hooks d'orchestration
//
//  Constat du test de bout en bout (2026-12-14, Claude Code 2.1.346) : un
//  sous-agent remet son rapport via l'outil SubagentHandback({message}) ;
//  last_assistant_message est alors VIDE dans SubagentStop. Le rapport se lit
//  dans tool_input.message (PreToolUse) ou dans le transcript de l'agent.
// ============================================================

/** Transcript JSONL de l'agent courant, quelle que soit la forme de l'entrée. */
function transcript_agent(array $in): ?string {
    $cands = [];
    if (!empty($in['agent_transcript_path'])) $cands[] = $in['agent_transcript_path'];
    $tp = (string) ($in['transcript_path'] ?? '');
    if ($tp !== '') {
        if (str_contains(str_replace('\\', '/', $tp), '/subagents/')) $cands[] = $tp;
        if (!empty($in['agent_id'])) {
            $cands[] = preg_replace('~\.jsonl$~', '', $tp) . '/subagents/agent-' . $in['agent_id'] . '.jsonl';
        }
    }
    foreach ($cands as $c) if (is_file($c)) return $c;
    return null;
}

/** Blocs tool_use du transcript : [['name'=>…, 'input'=>[…]], …]. */
function outils_utilises(?string $chemin): array {
    if (!$chemin || !is_file($chemin)) return [];
    $out = [];
    foreach (file($chemin, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $ligne) {
        $contenu = json_decode($ligne, true)['message']['content'] ?? null;
        if (!is_array($contenu)) continue;
        foreach ($contenu as $b) {
            if (($b['type'] ?? '') === 'tool_use') $out[] = ['name' => $b['name'] ?? '', 'input' => $b['input'] ?? []];
        }
    }
    return $out;
}

/** Commandes shell exécutées par l'agent. */
function commandes_executees(array $outils): array {
    $cmds = [];
    foreach ($outils as $o) {
        if (in_array($o['name'], ['Bash', 'PowerShell'], true)) $cmds[] = (string) ($o['input']['command'] ?? '');
    }
    return $cmds;
}

/** Rapport final de l'agent : SubagentHandback, sinon dernier message texte. */
function rapport_agent(array $in, array $outils): string {
    if (($in['tool_name'] ?? '') === 'SubagentHandback') return (string) ($in['tool_input']['message'] ?? '');
    for ($i = count($outils) - 1; $i >= 0; $i--) {
        if ($outils[$i]['name'] === 'SubagentHandback') return (string) ($outils[$i]['input']['message'] ?? '');
    }
    return (string) ($in['last_assistant_message'] ?? '');
}
