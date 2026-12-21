# NBA Hub | PHP-Schulversion

1. XAMPP mit PHP 8.2, pdo_mysql, mbstring und MariaDB installieren. Getestet mit PHP 8.2.12 und MariaDB 10.4.32. Apache und MySQL im Control Panel können aus bleiben.
2. Im entpackten Hauptordner neben Start-NBA.ps1 eine PowerShell öffnen und `.\Start-NBA.ps1` ausführen. Bei anderem Installationspfad z. B. `.\Start-NBA.ps1 -Xampp 'D:\xampp'` verwenden.
3. http://127.0.0.1:8000/ öffnen. Unter **Anmelden** einen Spitznamen und ein neues Testpasswort eingeben und **Konto erstellen** wählen. Später **Einloggen** verwenden.
4. Zum Beenden im Terminal Strg+C drücken. Vor dem Schließen das Ende des Datenbankprozesses abwarten.

Das Skript benötigt freie Ports 8000 und 3317. Bei belegtem Port zuerst prüfen, ob NBA Hub bereits läuft. Im Fehlerfall das Terminal und `%LOCALAPPDATA%\NBATipico\Schule\data\nba.err` prüfen.

## Daten und Grenzen

- Der PHP-Webserver liefert nur `public` aus. Die Datenbank heißt `nba_hub`. Die lokale Instanz und ihre zufällig erzeugten Zugangsdaten liegen unter `%LOCALAPPDATA%\NBATipico\Schule`. Diesen Ordner privat halten. Für ein Backup bei gestoppter Anwendung den gesamten Ordner sichern.
- Alle Kopien auf demselben Windows-Konto teilen sich diese Instanz. Beim Start werden fehlende Tabellen und Stammdaten ergänzt. Bestehende Datensätze bleiben erhalten. Frühere Browser- oder Cloudflare-Daten werden nicht importiert.
- Das Testprofil `-TestMode` nutzt eine eigene Datenbank im temporären Verzeichnis. Nur ein Profil gleichzeitig starten.
- MariaDB spricht das MySQL-Protokoll. PHP greift über PDO mit dem Treiber pdo_mysql darauf zu. Das Skript nutzt MariaDB-Werkzeuge aus XAMPP.
- Lokale Unterrichtsdemo. Keine echten Passwörter oder vertraulichen Notizen verwenden. Kein Internetbetrieb. Spieltermine beginnen relativ zur Ersteinrichtung. Keine Live-Ergebnisse, Quoten oder Geldwetten.

## Tests

Bei Bedarf im Hauptordner mit `.\Start-NBA.ps1 -TestMode` starten. In einem zweiten Terminal mit installiertem Python, Playwright und Microsoft Edge `python schule/tests/browser.py` ausführen. Der Test erzeugt zwei Konten. Screenshots liegen im temporären Verzeichnis. Bei Bedarf zuvor `python -m pip install playwright` ausführen. Weitere Testfälle und der Ablauf der Vorführung stehen in docs.
