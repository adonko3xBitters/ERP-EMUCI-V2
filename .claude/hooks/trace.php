<?php
// ============================================================
//  .claude/hooks/trace.php — journal des agents (SubagentStart / SubagentStop)
//
//  Déclaré dans .claude/settings.json, filtré sur les 5 agents du workflow.
//  Ajoute une ligne JSON par événement dans .claude/orchestration/trace.jsonl
//  (non versionné) : horodatage, session, agent, et à l'arrêt le verdict ou
//  statut extrait du message final. Sert à l'orchestrateur (compter les
//  cycles de correction, retrouver un verdict) et à l'humain (audit).
//  N'influence jamais l'exécution : sortie 0 dans tous les cas.
// ============================================================

require __DIR__ . '/lib.php';

$input = json_decode((string) stream_get_contents(STDIN), true) ?: [];
$dir   = (getenv('CLAUDE_PROJECT_DIR') ?: dirname(__DIR__, 2)) . '/.claude/orchestration';
@mkdir($dir, 0775, true);

$ligne = [
    'ts'      => date('c'),
    'event'   => $input['hook_event_name'] ?? '?',
    'session' => $input['session_id'] ?? null,
    'agent'   => $input['agent_type'] ?? null,
    'id'      => $input['agent_id'] ?? null,
];
if (($input['hook_event_name'] ?? '') === 'SubagentStop') {
    // Rapport remis par SubagentHandback (last_assistant_message est vide dans ce cas).
    $msg = rapport_agent($input, outils_utilises(transcript_agent($input)));
    if (preg_match('~^\s*\**(VERDICT|STATUS):\s*\**\s*([A-Z_]+)~m', $msg, $m)) $ligne[strtolower($m[1])] = strtoupper($m[2]);
    elseif (str_contains($msg, 'NO_DESIGN_CHANGE_REQUIRED'))           $ligne['status'] = 'NO_DESIGN_CHANGE_REQUIRED';
    $ligne['resume'] = mb_substr(trim(preg_replace('~\s+~', ' ', $msg)), 0, 200);
}
@file_put_contents("$dir/trace.jsonl", json_encode($ligne, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND | LOCK_EX);
exit(0);
