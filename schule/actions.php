<?php
// Nur Formulare aus der aktuellen Sitzung annehmen.
if (!hash_equals($_SESSION['csrf'], field('csrf'))) {
    redirect('index.php','Formular abgelaufen. Bitte erneut versuchen.',true);
}
$action = field('action');
$id = field('id');
if (in_array($action,['update','delete'],true) && !preg_match('/^[1-9][0-9]{0,9}$/D',$id)) {
    redirect($here,'Ungültige Eintragsnummer.',true);
}
// Vor dem Schreiben prüfen, ob das Team existiert.
if (in_array($action,['add','remove','create'],true)) {
    if (!sql('SELECT id FROM teams WHERE id=?',[$id])->fetch()) {
        redirect('index.php','Team nicht gefunden.',true);
    }
    if ($action === 'add') {
        sql('INSERT INTO favorites VALUES (?,?) ON DUPLICATE KEY UPDATE team_id=VALUES(team_id)',[$browser,$id]);
        redirect($here,'Favorit gespeichert.');
    }
    if ($action === 'remove') {
        sql('DELETE FROM favorites WHERE browser_id=? AND team_id=?',[$browser,$id]);
        redirect($here,'Favorit entfernt.');
    }
}

if ($action === 'create' || $action === 'update') {
    $body = trim(field('body'));
    if ($body === '' || mb_strlen($body)>1500) redirect($here,'Bitte 1 bis 1.500 Zeichen eingeben.',true);
    if ($action === 'create') {
        sql('INSERT INTO notes (browser_id,team_id,body) VALUES (?,?,?)',[$browser,$id,$body]);
    } else {
        $result = sql('UPDATE notes SET body=? WHERE id=? AND browser_id=?',[$body,$id,$browser]);
        if (!$result->rowCount()) redirect($here,'Keine Änderung gespeichert.');
    }
    redirect($here,'Notiz gespeichert.');
}
if ($action === 'delete') {
    $result = sql('DELETE FROM notes WHERE id=? AND browser_id=?',[$id,$browser]);
    redirect($here,$result->rowCount() ? 'Notiz gelöscht.' : 'Eintrag nicht gefunden.');
}

redirect('index.php','Unbekannte Aktion.',true);
