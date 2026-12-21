<?php
// Nur die Kommandozeile darf Tabellen anlegen und Rechte vergeben.
if (PHP_SAPI !== 'cli') exit;
$pdo = new PDO('mysql:host=127.0.0.1;port=3317;charset=utf8mb4', 'root', getenv('NBA_ADMIN'));
$pdo->exec('CREATE DATABASE IF NOT EXISTS nba_schule CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$pdo->exec('USE nba_schule');
$pdo->exec(file_get_contents(__DIR__.'/schema.sql'));
// Nur das Setup arbeitet als Administrator. Der Webserver erhält keine Strukturrechte.
$rights = $pdo->query("SELECT COUNT(*) FROM information_schema.SCHEMA_PRIVILEGES
    WHERE TABLE_SCHEMA = 'nba_schule' AND GRANTEE = '''nba_app''@''localhost'''
    AND PRIVILEGE_TYPE IN ('SELECT', 'INSERT', 'UPDATE', 'DELETE')")->fetchColumn();
if ((int)$rights < 4) {
    $password = $pdo->quote(getenv('NBA_PASSWORD'));
    $pdo->exec("CREATE USER IF NOT EXISTS 'nba_app'@'localhost' IDENTIFIED BY $password");
    $pdo->exec("GRANT SELECT, INSERT, UPDATE, DELETE ON nba_schule.* TO 'nba_app'@'localhost'");
}
echo "NBA Hub: ".$pdo->query("SELECT COUNT(*) FROM teams")->fetchColumn()." Teams.\n";
