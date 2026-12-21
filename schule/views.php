<?php
// Kleine gemeinsame Vorlagen halten die sieben Seiten einheitlich.
function token(): void {
    echo '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">';
}

function button(string $action, string $label, string $id=''): void { ?>
    <form method="post">
        <?php token() ?>
        <input type="hidden" name="id" value="<?= h($id) ?>">
        <button class="quiet" name="action" value="<?= $action ?>"><?= h($label) ?></button>
    </form>
<?php }

function top(string $title, string $subtitle): void {
    global $pages,$page,$uid;
    $active = $page === 'team.php' ? 'index.php' : $page;
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> · NBA Hub</title>
    <link rel="stylesheet" href="hub.css">
    <script defer src="hub.js"></script>
</head>
<body>
<a class="skip" href="#inhalt">Zum Inhalt</a>
<header><div class="wrap bar">
    <a class="brand" href="index.php"><span class="ball"></span>NBA HUB</a>
    <nav aria-label="Hauptmenü">
        <?php foreach ($pages as $url=>$text): ?>
        <a href="<?= $url ?>" <?= $active===$url ? 'aria-current="page"' : '' ?>><?= $text ?></a>
        <?php endforeach ?>
    </nav>
    <?php if ($uid): ?>
        <div class="account"><strong><?= h($_SESSION['name']) ?></strong><?php button('logout','Abmelden') ?></div>
    <?php else: ?><a class="cta" href="konto.php">Anmelden</a><?php endif ?>
</div></header>
<main id="inhalt" class="wrap">
    <?php if (isset($_SESSION['flash'])):
        [$message,$error] = $_SESSION['flash'];
        unset($_SESSION['flash']); ?>
        <p role="<?= $error?'alert':'status' ?>" class="flash"><?= h($message) ?></p>
    <?php endif ?>
    <section class="hero">
        <small>BASKETBALL &nbsp; / &nbsp; SAISON 2026–27</small>
        <h1><?= h($title) ?></h1>
        <p><?= h($subtitle) ?></p>
    </section>
<?php }

function bottom(): void { ?>
</main>
<footer class="wrap">NBA Hub · Schulprojekt von Ilhan, Yassine und Farichan · Beispieldaten ohne Live-Anbindung</footer>
</body></html>
<?php }

// Ein LEFT JOIN erhält auch Teams ohne Favoriteneintrag.
function teams(bool $favorites=false): void {
    global $uid;
    $rows = sql('SELECT t.*, f.user_id AS marked FROM teams t
        LEFT JOIN favorites f ON t.id=f.team_id AND f.user_id=? '.
        ($favorites ? 'WHERE f.user_id IS NOT NULL ' : '').'ORDER BY t.name',[$uid])->fetchAll();
    if (!$rows) {
        echo '<p>Noch keine Favoriten. <a href="index.php">Teams entdecken</a></p>';
        return;
    } ?>
    <div class="filters">
        <label>Team suchen<input type="search" id="search" placeholder="Name, Stadt oder Kürzel"></label>
        <label>Conference<select id="division"><option value="">Alle</option><option>East</option><option>West</option></select></label>
        <span id="count" role="status"><?= count($rows) ?> Teams</span>
    </div>
    <div class="grid">
    <?php foreach ($rows as $t): ?>
        <article class="card" data-conf="<?= h($t['conference']) ?>" data-name="<?= h($t['name'].' '.$t['city'].' '.$t['id']) ?>">
            <div class="line"><strong class="badge"><?= h($t['id']) ?></strong><small><?= h($t['conference']) ?></small></div>
            <h2><a href="team.php?id=<?= h($t['id']) ?>"><?= h($t['name']) ?></a></h2>
            <p><?= h($t['arena']) ?></p>
            <div class="line">
                <a href="team.php?id=<?= h($t['id']) ?>">Details ↗</a>
                <?php if ($uid) button($t['marked']?'remove':'add',$t['marked']?'★ Entfernen':'☆ Favorit',$t['id']); ?>
            </div>
        </article>
    <?php endforeach ?>
    </div>
<?php }

// Nur eigene Notizen anzeigen. Dieselbe Vorlage funktioniert auf der Detailseite.
function notes(string $id=''): void {
    global $uid;
    $rows = sql('SELECT n.*,t.name FROM notes n JOIN teams t ON n.team_id=t.id
        WHERE n.user_id=? '.($id ? 'AND n.team_id=? ' : '').'ORDER BY n.id DESC',
        $id ? [$uid,$id] : [$uid])->fetchAll(); ?>
    <section class="panel">
    <h2>Neue Notiz</h2>
    <form method="post">
        <?php token() ?>
        <?php if ($id): ?>
            <input type="hidden" name="id" value="<?= h($id) ?>">
        <?php else: ?>
            <label>Team<select name="id" required><option value="">Team auswählen</option>
            <?php foreach (sql('SELECT id,name FROM teams ORDER BY name') as $t): ?>
                <option value="<?= h($t['id']) ?>"><?= h($t['name']) ?></option>
            <?php endforeach ?></select></label>
        <?php endif ?>
        <label>Meine Notiz<textarea name="body" required maxlength="1500" placeholder="Was möchtest du dir merken?"></textarea></label>
        <button name="action" value="create">Notiz speichern</button>
    </form></section>
    <h2>Gespeichert (<?= count($rows) ?>)</h2>
    <?php foreach ($rows as $n): ?>
        <article class="panel">
        <h3><?= h($n['name']) ?> · <?= date('d.m.Y',strtotime($n['created_at'])) ?></h3>
        <p class="note"><?= h($n['body']) ?></p>
        <details><summary>Bearbeiten oder löschen</summary>
            <form method="post">
                <?php token() ?>
                <input type="hidden" name="id" value="<?= $n['id'] ?>">
                <label>Text ändern<textarea name="body" maxlength="1500" required><?= h($n['body']) ?></textarea></label>
                <button name="action" value="update">Änderung speichern</button>
                <button class="quiet" name="action" value="delete" formnovalidate>Löschen</button>
            </form>
        </details></article>
    <?php endforeach;
}
