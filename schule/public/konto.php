<?php
require dirname(__DIR__).'/bootstrap.php';
top('Dein Konto','Verwende einen Spitznamen und ein eigenes Testpasswort. Eine E-Mail ist nicht nötig.');
?>
<form method="post" class="panel login">
    <?php token() ?>
    <label>Benutzername<input name="name" autocomplete="username" minlength="3" maxlength="32" required></label>
    <p>3–32 Zeichen aus A–Z, a–z, 0–9, Unterstrich oder Bindestrich.</p>
    <label>Passwort<input type="password" name="password" minlength="8" maxlength="72" autocomplete="current-password" required></label>
    <p>Mindestens 8 Zeichen, höchstens 72 Bytes.</p>
    <button name="action" value="login">Einloggen</button>
    <button name="action" value="register" class="quiet">Konto erstellen</button>
</form>
<?php bottom(); ?>
