<?php
// Nur Formulare aus der aktuellen Sitzung annehmen.
if (!hash_equals($_SESSION['csrf'], field('csrf'))) {
    redirect('index.php','Formular abgelaufen. Bitte erneut versuchen.',true);
}
$action = field('action');
if ($action === 'logout') {
    $_SESSION = [];
    session_regenerate_id(true);
    redirect('index.php','Du bist abgemeldet.');
}

if (in_array($action, ['register','login'], true)) {
    $name = trim(field('name'));
    $password = field('password');
    if (!preg_match('/^[a-zA-Z0-9_-]{3,32}$/D',$name) || strlen($password)<8 || strlen($password)>72 || str_contains($password,chr(0))) {
        redirect('konto.php','Name mit 3–32 Buchstaben, Ziffern, _ oder - und Passwort mit 8–72 Bytes verwenden.',true);
    }
    if ($action === 'register') {
        try {
            sql('INSERT INTO users (name,password_hash) VALUES (?,?)',[$name,password_hash($password,PASSWORD_DEFAULT)]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) !== 1062) throw $e;
            redirect('konto.php','Dieser Name ist bereits vergeben.',true);
        }
    }
    $user = sql('SELECT * FROM users WHERE name=?',[$name])->fetch();
    if (!$user || !password_verify($password,$user['password_hash'])) {
        redirect('konto.php','Name oder Passwort stimmt nicht.',true);
    }
    session_regenerate_id(true);
    $_SESSION = ['user'=>$user['id'],'name'=>$user['name']];
    redirect('index.php','Willkommen, '.$user['name'].'!');
}

if (!$uid) redirect('konto.php','Bitte zuerst anmelden.',true);
$id = field('id');
if (in_array($action,['update','delete','predict','clear'],true) && !preg_match('/^[1-9][0-9]{0,9}$/D',$id)) {
    redirect($here,'Ungültige Eintragsnummer.',true);
}
// Der Eigentümer stammt immer aus der Sitzung, nie aus einem versteckten Formularfeld.
if (in_array($action,['add','remove','create'],true)) {
    if (!sql('SELECT id FROM teams WHERE id=?',[$id])->fetch()) {
        redirect('index.php','Team nicht gefunden.',true);
    }
    if ($action === 'add') {
        sql('INSERT INTO favorites VALUES (?,?) ON DUPLICATE KEY UPDATE team_id=VALUES(team_id)',[$uid,$id]);
        redirect($here,'Favorit gespeichert.');
    }
    if ($action === 'remove') {
        sql('DELETE FROM favorites WHERE user_id=? AND team_id=?',[$uid,$id]);
        redirect($here,'Favorit entfernt.');
    }
}

if ($action === 'create' || $action === 'update') {
    $body = trim(field('body'));
    if ($body === '' || mb_strlen($body)>1500) redirect($here,'Bitte 1 bis 1.500 Zeichen eingeben.',true);
    if ($action === 'create') {
        sql('INSERT INTO notes (user_id,team_id,body) VALUES (?,?,?)',[$uid,$id,$body]);
    } else {
        $result = sql('UPDATE notes SET body=? WHERE id=? AND user_id=?',[$body,$id,$uid]);
        if (!$result->rowCount()) redirect($here,'Keine Änderung gespeichert.');
    }
    redirect($here,'Notiz gespeichert.');
}
if ($action === 'delete') {
    $result = sql('DELETE FROM notes WHERE id=? AND user_id=?',[$id,$uid]);
    redirect($here,$result->rowCount() ? 'Notiz gelöscht.' : 'Eintrag nicht gefunden.');
}

// Die Datenbankuhr entscheidet auch dann, wenn das Formular lange geöffnet war.
if (in_array($action,['predict','clear'],true)) {
    $game = sql('SELECT id FROM games WHERE id=? AND starts>UTC_TIMESTAMP()',[$id])->fetch();
    if (!$game) redirect('tipps.php','Spiel nicht verfügbar oder bereits gestartet.',true);
    if ($action === 'clear') {
        sql('DELETE FROM tips WHERE user_id=? AND game_id=?',[$uid,$id]);
        redirect('tipps.php','Tipp entfernt.');
    }
    $home = field('home');
    $away = field('away');
    foreach ([$home,$away] as $score) {
        if (!preg_match('/^[0-9]{1,3}$/D',$score)) redirect('tipps.php','Bitte 0 bis 999 Punkte eingeben.',true);
    }
    if ((int)$home === (int)$away) redirect('tipps.php','Ein NBA-Endstand braucht einen Sieger.',true);
    sql('INSERT INTO tips VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE home_score=VALUES(home_score),away_score=VALUES(away_score)',[$uid,$id,$home,$away]);
    redirect('tipps.php','Tipp gespeichert.');
}
redirect('index.php','Unbekannte Aktion.',true);
