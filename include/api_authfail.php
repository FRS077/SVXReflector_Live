<?php
/**
 * fichier api_authfail.php
 * Stations dont l'authentification a été refusée récemment (mot de passe incorrect), lues dans le log du SvxReflector.
 * Auteur : FRS077 Romuald pour RNFA
 *
 * Réservé à la personne concernée : seules les tentatives venant de l'IP du visiteur sont renvoyées, et seulement quand le
 * log montre « Authentication failed » puis « Client disconnected: Connection closed by remote peer ». Aucune IP n'est renvoyée.
 */

ini_set('display_errors', 0);
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/defaults_tg.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

if (!AUTH_ALERT_ENABLE) { echo json_encode(['alerts' => []]); exit; }
if (ENABLE_AUTH && (empty($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true)) {
    http_response_code(401);
    echo json_encode(['error' => 'Authentification requise']);
    exit;
}
session_write_close();

if (!is_readable(LOG_FILE)) { echo json_encode(['alerts' => []]); exit; }

$size = filesize(LOG_FILE);
$fh = fopen(LOG_FILE, 'rb');
$start = max(0, $size - (int)AUTH_ALERT_READ_BYTES);
fseek($fh, $start);
$data = stream_get_contents($fh);
fclose($fh);
if ($start > 0) $data = substr($data, (int)strpos($data, "\n") + 1);

$now = time();
$limit = $now - max(1, (int)AUTH_ALERT_MIN) * 60;

// Fuseau du log : on le déduit de l'écart entre la dernière ligne du log et l'heure réelle de dernière écriture du fichier
// (indépendant du fuseau de PHP, arrondi au quart d'heure).
$lastTs = 0;
foreach (array_reverse(explode("\n", $data)) as $ln) {
    if (preg_match('/^(\d{2})\.(\d{2})\.(\d{4}) (\d{2}:\d{2}:\d{2}):/', $ln, $m)) { $lastTs = strtotime($m[3] . '-' . $m[2] . '-' . $m[1] . ' ' . $m[4] . ' UTC'); break; }
}
$offset = $lastTs ? (int)(round((filemtime(LOG_FILE) - $lastTs) / 900) * 900) : 0;

// IP du visiteur : seule la personne concernée voit le message
$me = (string)($_SERVER['REMOTE_ADDR'] ?? '');
if (AUTH_ALERT_TRUST_PROXY && !empty($_SERVER['HTTP_X_FORWARDED_FOR'])) $me = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
$me = preg_replace('/^::ffff:/i', '', $me);

$fails = [];      // "ip:port" => [user, t]
$closed = [];     // "ip:port" => true : « Client disconnected: Connection closed by remote peer »
foreach (explode("\n", $data) as $line) {
    if (strpos($line, 'Authentication failed') !== false) {
        if (!preg_match('/^(\d{2})\.(\d{2})\.(\d{4}) (\d{2}:\d{2}:\d{2}): .*ERROR\[([0-9a-fA-F.:]+):(\d+)\]: Authentication failed for user \'([^\']{1,40})\'/', $line, $m)) continue;
        $t = strtotime($m[3] . '-' . $m[2] . '-' . $m[1] . ' ' . $m[4] . ' UTC');
        if ($t) $fails[$m[5] . ':' . $m[6]] = [$m[7], $t + $offset, $m[5]];
    } elseif (strpos($line, 'Login OK from') !== false) {
        // connexion réussie depuis cette IP : le problème est résolu, l'alerte disparaît
        if (preg_match('/Login OK from ([0-9a-fA-F.:]+):\d+ with protocol/', $line, $m)) {
            foreach ($fails as $k => $f) if ($f[2] === $m[1]) { unset($fails[$k]); unset($closed[$k]); }
        }
    } elseif (strpos($line, 'Connection closed by remote peer') !== false) {
        if (preg_match('/^\d{2}\.\d{2}\.\d{4} \d{2}:\d{2}:\d{2}: ([0-9a-fA-F.:]+:\d+): Client disconnected: Connection closed by remote peer/', $line, $m)) $closed[$m[1]] = true;
    }
}
$by = [];
foreach ($fails as $key => [$u, $t, $ip]) {
    if (!isset($closed[$key]) || $t < $limit) continue;       // refus suivi de la fermeture par le client
    if ($me === '' || preg_replace('/^::ffff:/i', '', $ip) !== $me) continue;   // uniquement l'IP concernée
    if (!isset($by[$u])) $by[$u] = ['user' => $u, 'count' => 0, 'last' => 0];
    $by[$u]['count']++;
    $by[$u]['last'] = max($by[$u]['last'], $t);
}
usort($by, fn($a, $b) => $b['last'] <=> $a['last']);
echo json_encode(['alerts' => array_slice(array_values($by), 0, 5), 'now' => $now, 'text' => AUTH_ALERT_TEXT], JSON_UNESCAPED_UNICODE);
