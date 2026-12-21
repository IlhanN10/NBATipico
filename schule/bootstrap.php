<?php
declare(strict_types=1);
// Die Sitzung enthält nur Kontokennung, Anzeigenamen und kurzlebige Formulardaten.
session_name('nbahub');
session_start(['cookie_httponly'=>true, 'cookie_samesite'=>'Lax', 'use_strict_mode'=>true]);
header("Content-Security-Policy: default-src 'self'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
header('X-Content-Type-Options: nosniff');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$uid = $_SESSION['user'] ?? 0;
$page = basename($_SERVER['SCRIPT_NAME']);
$pages = ['index.php'=>'Teams','favoriten.php'=>'Favoriten','notizen.php'=>'Notizen','tipps.php'=>'Tipps','tabelle.php'=>'Tabelle'];

// Technische Details gehören ins lokale Terminal und nicht in die öffentliche Seite.
set_exception_handler(function (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(503);
    echo '<p>Die Anwendung ist gerade nicht verfügbar. Bitte prüfe den Datenbankstart im Terminal und lade die Seite neu.</p>';
});
$db = new PDO('mysql:host=127.0.0.1;port=3317;dbname=nba_hub;charset=utf8mb4', 'nba_app', getenv('NBA_PASSWORD'), [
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

function h(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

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
$here = $page === 'team.php' ? 'team.php?id='.urlencode($team) : $page;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__.'/actions.php';
}
if (!$uid && in_array($page, ['favoriten.php','notizen.php'], true)) {
    redirect('konto.php','Melde dich für deine persönlichen Einträge an.');
}
require __DIR__.'/views.php';
