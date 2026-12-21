# NBA Hub

1. Im entpackten Hauptordner neben Start-NBA.ps1 PowerShell öffnen. XAMPP mit PHP 8.2, pdo_mysql, mbstring und MariaDB wird vorausgesetzt.
2. `.\Start-NBA.ps1` ausführen. Für einen anderen Installationsort z. B. `.\Start-NBA.ps1 -Xampp 'D:\xampp'` verwenden. Apache und MySQL im Control Panel können aus bleiben.
3. http://127.0.0.1:8000/ öffnen. Zum Beenden im Terminal Strg+C drücken.

Das Skript benötigt die freien Ports 8000 und 3317. Es richtet die drei Tabellen der Datenbank nba_schule automatisch ein. Die lokale Datenbank und ihre Zugangsdaten liegen außerhalb des Webordners unter %LOCALAPPDATA%\NBATipico\Schule.

Favoriten und Notizen werden über ein Browser-Cookie zugeordnet. Wer dasselbe Browserprofil benutzt, sieht dieselben Einträge. Nach dem Löschen des Cookies oder nach einem Jahr ist die Zuordnung nicht mehr verfügbar. Nur für lokale Demonstrationen mit Beispieldaten verwenden.

Die Dokumentation und die Präsentation befinden sich unter schule/docs.
