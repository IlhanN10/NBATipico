<?php
require dirname(__DIR__).'/bootstrap.php';
// Details und Favoritenstatus direkt aus der Datenbank laden.
$t = sql('SELECT * FROM teams WHERE id=?',[$team])->fetch();
if (!$t) redirect('index.php','Team nicht gefunden.',true);
top($t['name'],$t['city'].' · '.$t['conference'].' · '.$t['arena']);
echo '<p><a href="index.php">← Alle Teams</a></p>';
$marked = sql('SELECT 1 FROM favorites WHERE team_id=? AND browser_id=?',[$team,$browser])->fetchColumn();
button($marked?'remove':'add',$marked?'★ Entfernen':'☆ Favorit', $team, $t['name']);
notes($team);
bottom();
