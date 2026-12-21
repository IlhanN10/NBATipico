<?php
// Nur Formulare aus der aktuellen Sitzung annehmen.
if (!hash_equals($_SESSION['csrf'], field('csrf'))) {
    redirect('index.php', 'Formular abgelaufen. Bitte erneut versuchen.', true);
}
if (!isset($_COOKIE['nba_key']) || $_COOKIE['nba_key'] !== $key) {
    redirect($here, 'Bitte Cookies zulassen, damit deine Einträge zugeordnet werden können.', true);
}

$action = field('action');
$id = field('id');

// Bei neuen Einträgen bezeichnet id das Team, beim Bearbeiten die Notiz.
if (in_array($action, ['add', 'remove', 'create'], true)) {
    if (!preg_match('/^[A-Z]{3}$/D', $id) || !sql('SELECT id FROM teams WHERE id = ?', [$id])->fetchColumn()) {
        redirect('index.php', 'Team nicht gefunden.', true);
    }
} elseif (in_array($action, ['update', 'delete'], true)) {
    if (!preg_match('/^[1-9][0-9]{0,9}$/D', $id)) {
        redirect($here, 'Ungültige Eintragsnummer.', true);
    }
} else {
    redirect('index.php', 'Unbekannte Aktion.', true);
}

// Der zusammengesetzte Schlüssel verhindert doppelte Favoriten bei erneutem Absenden.
if ($action === 'add') {
    sql('INSERT INTO favorites (browser_id, team_id) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE team_id = VALUES(team_id)', [$browser, $id]);
    redirect($here, 'Favorit gespeichert.');
}
if ($action === 'remove') {
    sql('DELETE FROM favorites WHERE browser_id = ? AND team_id = ?', [$browser, $id]);
    redirect($here, 'Favorit entfernt.');
}

// Die Notiznummer allein reicht nicht aus. Auch die Browserkennung muss passen.
if ($action === 'delete') {
    $result = sql('DELETE FROM notes WHERE id = ? AND browser_id = ?', [$id, $browser]);
    if (!$result->rowCount()) {
        redirect($here, 'Eintrag nicht gefunden.', true);
    }
    redirect($here, 'Notiz gelöscht.');
}

// Auch ohne JavaScript müssen ausschließlich gültige Texte in die Datenbank gelangen.
$body = trim(field('body'));
if (!preg_match('/\S/u', $body) || mb_strlen($body, 'UTF-8') > 1500) {
    redirect($here, 'Bitte gib einen Text mit 1 bis 1.500 Zeichen ein.', true);
}
if ($action === 'create') {
    sql('INSERT INTO notes (browser_id, team_id, body) VALUES (?, ?, ?)', [$browser, $id, $body]);
} else {
    $result = sql('UPDATE notes SET body = ? WHERE id = ? AND browser_id = ?', [$body, $id, $browser]);
    if (!$result->rowCount()) {
        redirect($here, 'Keine Änderung gespeichert. Prüfe, ob der Text bereits aktuell ist.');
    }
}
redirect($here, 'Notiz gespeichert.');
