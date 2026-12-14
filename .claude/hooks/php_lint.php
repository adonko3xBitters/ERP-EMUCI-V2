<?php
// ============================================================
//  .claude/hooks/php_lint.php — PostToolUse (Edit|Write|MultiEdit)
//
//  Après chaque écriture d'un fichier .php (session principale comme
//  agents), lance `php -l`. Erreur de syntaxe → sortie 2 : le message part
//  vers Claude, qui doit corriger avant de continuer. Ne bloque pas
//  l'écriture déjà faite (PostToolUse), signale immédiatement.
//  PHP local (8.4) ≠ production (8.2) : une syntaxe 8.3+ ne serait pas
//  détectée ici — à surveiller par le reviewer.
// ============================================================

$input  = json_decode((string) stream_get_contents(STDIN), true) ?: [];
$chemin = (string) ($input['tool_input']['file_path'] ?? '');
if (!preg_match('~\.php$~i', $chemin) || !is_file($chemin)) exit(0);

$sortie = [];
exec('php -l ' . escapeshellarg($chemin) . ' 2>&1', $sortie, $code);
if ($code === 127 || $code === 9009) exit(0);   // php absent : ne pas gêner
if ($code !== 0) {
    fwrite(STDERR, "php -l a échoué sur $chemin :\n" . implode("\n", $sortie) . "\nCorriger la syntaxe avant de continuer.\n");
    exit(2);
}
exit(0);
