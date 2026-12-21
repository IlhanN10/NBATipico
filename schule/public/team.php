<?php
require dirname(__DIR__).'/bootstrap.php';
$t = sql('SELECT * FROM teams WHERE id=?',[$team])->fetch();
if (!$t) redirect('index.php','Team nicht gefunden.',true);
top($t['name'],$t['city'].' · '.$t['conference'].' · '.$t['arena']);
echo '<p><a href="index.php">← Alle Teams</a></p>';
if ($uid) {
    $marked = sql('SELECT 1 FROM favorites WHERE team_id=? AND user_id=?',[$team,$uid])->fetchColumn();
    button($marked?'remove':'add',$marked?'★ Entfernen':'☆ Favorit',$team);
    notes($team);
} else {
    echo '<a href="konto.php">Anmelden, um Favoriten und Notizen zu speichern</a>';
}
bottom();
