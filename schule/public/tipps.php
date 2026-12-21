<?php
require dirname(__DIR__).'/bootstrap.php';
top('Deine Tipps','Fiktive Spiele · Uhrzeit in Berlin · Bis zum Spielbeginn kannst du deinen Tipp ändern.');
$games = sql('SELECT g.*,g.starts>UTC_TIMESTAMP() AS open_game,t.home_score,t.away_score,
    a.name AS host,b.name AS guest FROM games g
    JOIN teams a ON a.id=g.home JOIN teams b ON b.id=g.away
    LEFT JOIN tips t ON g.id=t.game_id AND t.user_id=? ORDER BY g.starts',[$uid]);
?>
<div class="grid">
<?php foreach ($games as $g):
    $date = new DateTimeImmutable($g['starts'],new DateTimeZone('UTC')); ?>
<article class="card">
    <small><?= $date->setTimezone(new DateTimeZone('Europe/Berlin'))->format('d.m.Y · H:i') ?></small>
    <h2><?= h($g['host']) ?><br>– <?= h($g['guest']) ?></h2>
    <?php if (!$uid): ?><a href="konto.php">Zum Tippen anmelden</a>
    <?php elseif (!$g['open_game']): ?>
        Geschlossen · <?= $g['home_score']===null?'Kein Tipp':$g['home_score'].' : '.$g['away_score'] ?>
    <?php else: ?>
    <form method="post">
        <?php token() ?>
        <input type="hidden" name="id" value="<?= $g['id'] ?>">
        <div class="line">
            <?php foreach (['home','away'] as $side): ?>
                <label><?= h($g[$side]) ?><input name="<?= $side ?>" type="number" min="0" max="999" required value="<?= $g[$side.'_score'] ?>"></label>
            <?php endforeach ?>
        </div>
        <button name="action" value="predict">Tipp speichern</button>
        <?php if ($g['home_score']!==null): ?><button class="quiet" name="action" value="clear" formnovalidate>Entfernen</button><?php endif ?>
    </form>
    <?php endif ?>
</article>
<?php endforeach ?>
</div>
<?php bottom(); ?>
