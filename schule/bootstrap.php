<?php
declare(strict_types=1);
// Die Seitenausgabe puffern, damit ein Datenbankfehler keine halbe Seite hinterlässt.
ob_start();
// Die Sitzung speichert Formularschutz und Rückmeldungen.
session_name('nbahub');
session_start(['cookie_httponly'=>true, 'cookie_samesite'=>'Lax', 'use_strict_mode'=>true]);
header("Content-Security-Policy: default-src 'self'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
header('X-Content-Type-Options: nosniff');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
// Ein zufälliger Browser-Schlüssel trennt Einträge ohne Benutzerkonten.
$key = $_COOKIE['nba_key'] ?? '';
if (!is_string($key) || !preg_match('/^[0-9a-f]{64}$/D', $key)) {
    $key = bin2hex(random_bytes(32));
    setcookie('nba_key', $key, ['expires'=>time()+31536000, 'path'=>'/', 'httponly'=>true, 'samesite'=>'Lax']);
}
$browser = hash('sha256', $key);
$page = basename($_SERVER['SCRIPT_NAME']);
$pages = ['index.php'=>'Teams','favoriten.php'=>'Favoriten','notizen.php'=>'Notizen'];

// Technische Details gehören ins lokale Terminal und nicht in die öffentliche Seite.
set_exception_handler(function (Throwable $e) {
    ob_clean();
    error_log($e->getMessage());
    http_response_code(503);
    echo '<!doctype html><html lang="de"><meta charset="utf-8"><title>NBA Hub · Verbindung</title>
          <link rel="stylesheet" href="hub.css"><main class="wrap panel">
          <h1>Seite nicht verfügbar</h1><p role="alert">Bitte prüfe den Datenbankstart im Terminal.</p>
          <a href="index.php">Erneut versuchen</a></main></html>';
});
$db = new PDO('mysql:host=127.0.0.1;port=3317;dbname=nba_schule;charset=utf8mb4', 'nba_app', getenv('NBA_PASSWORD'), [
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES=>false
]);

// Werte werden getrennt vom SQL-Text übertragen.
function sql(string $query, array $params=[]): PDOStatement {
    global $db;
    $statement = $db->prepare($query);
    $statement->execute($params);
    return $statement;
}

// Nutzertexte als Text anzeigen, auch wenn sie HTML-Zeichen enthalten.
function h(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Ein Formularfeld muss ein einzelner Textwert sein.
function field(string $key): string {
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

// Nach einem POST zum GET wechseln, damit Aktualisieren nichts doppelt speichert.
function redirect(string $target, string $message, bool $error=false): never {
    $_SESSION['flash'] = [$message,$error];
    header('Location: '.$target, true, 303);
    exit;
}

$team = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
// Nur die bekannten Filter in die Zieladresse nach einem POST übernehmen.
$here = $page === 'team.php' ? 'team.php?id='.urlencode($team) : $page;
if (in_array($page, ['index.php', 'favoriten.php'], true)) {
    $filters = [];
    foreach (['q', 'conference'] as $name) {
        if (is_string($_GET[$name] ?? null) && $_GET[$name] !== '') {
            $filters[$name] = mb_substr($_GET[$name], 0, 80);
        }
    }
    if ($filters) {
        $here .= '?' . http_build_query($filters);
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__.'/actions.php';
}
require __DIR__.'/views.php';
