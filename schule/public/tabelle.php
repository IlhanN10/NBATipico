<?php
require dirname(__DIR__).'/bootstrap.php';
top('Conferences','Vorsaison · Alphabetische Übersicht ohne Live-Ergebnisse oder berechnete Platzierungen.');
foreach (['East','West'] as $side): ?>
<h2><?= $side ?> Conference</h2>
<table><thead><tr><th>Team</th><th>Siege</th><th>Niederlagen</th></tr></thead><tbody>
<?php foreach (sql('SELECT name,id FROM teams WHERE conference=? ORDER BY name',[$side]) as $t): ?>
<tr><td><a href="team.php?id=<?= h($t['id']) ?>"><?= h($t['name']) ?></a></td><td>0</td><td>0</td></tr>
<?php endforeach ?>
</tbody></table>
<?php endforeach; bottom(); ?>
