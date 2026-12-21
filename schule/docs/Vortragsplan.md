# Vortragsplan | 20 Minuten und 10 Minuten Fragen

Vorgeschlagene Rollen. Bitte an eure tatsächliche Zusammenarbeit anpassen. Vorab zwei Testkonten erstellen, Server starten und die Seiten in Edge öffnen. Bei einem Ausfall die Screenshots in den Folien nutzen.

## 00–01 Minuten · Ilhan · NBA Hub

Was passiert, wenn ich heute Chicago als Favorit speichere und morgen wiederkomme? Mit dieser Frage starten. Kurz erklären, dass die Gruppe eine Schulwebsite für NBA-Fans vorstellt.

## 01–03 Minuten · Ilhan · Was braucht ein Fan?

An einem konkreten Beispiel erklären, warum eine lange Liste allein nicht reicht. Einsteiger kennen oft nur eine Stadt. Wer mehrere Teams verfolgt, möchte später pro Team eigene Notizen wiederfinden.

## 03–05 Minuten · Ilhan · Von Chicago zum Teamprofil

Im Screenshot die Suchleiste und die Teamkarten zeigen. Der Server liefert alle Teams aus SQL. JavaScript filtert sie lokal nach Stadt, Name und Kürzel. Anschließend den Weg zu Teamdetails und persönlichem Konto erläutern.

## 05–06 Minuten · Ilhan · Sieben PHP-Seiten

Die drei Kernseiten nennen. Die gemeinsame Navigation liegt in views.php. Die Zusatzfunktionen als fiktive Spieldaten erklären. Übergabe an Yassine mit der Frage, wo die Daten liegen.

## 06–08 Minuten · Yassine · Vom Klick zur Antwort

POST am Beispiel einer Notiz erklären. Den Unterschied zwischen einer Eingabe im Browser und der Prüfung in PHP erläutern. Nach dem Schreiben lädt eine Weiterleitung die Daten neu. Den Vorteil beim Aktualisieren der Seite nennen.

## 08–10 Minuten · Yassine · Wer speichert welches Team?

Den Pfad users über favorites zu teams verfolgen. Ein Konto kann viele Teams speichern und umgekehrt. Der gemeinsame Schlüssel verhindert Duplikate. Mehrere Notizen pro Team sind durch eigene IDs möglich.

## 10–12 Minuten · Yassine · Eine Notiz in vier Schritten

In actions.php die UPDATE-Abfrage zeigen. Warum stehen id und user_id in der Bedingung? PDO bindet Werte und verhindert, dass die Eingabe Teil der SQL-Anweisung wird. SELECT in views.php zeigen.

## 12–13 Minuten · Yassine · Persönliche Daten trennen

Erklären, warum das Formular die Identität nicht bestimmen darf. Der Sitzungstoken schützt Formulare, das Passwort wird über password_verify geprüft. Übergabe an Farichan zur Demo.

## 13–17 Minuten · Farichan · Live-Demo mit zwei Konten

Minute 1: Konto A anmelden und Chicago suchen. Minute 2: Favorit setzen, Notiz speichern und unter Notizen ändern. Minute 3: Abmelden und mit Konto B die leere Ansicht zeigen. Minute 4: Wieder mit A anmelden, Notiz und Favorit entfernen. Vorab zwei Konten mit Testpasswörtern vorbereiten.

## 17–19 Minuten · Farichan · Was haben wir getestet?

Die frühere Beschränkung auf zwei Ziffern erläutern. Das Unentschieden demonstrieren. Auf die Browserprüfung in Edge und den Unterschied zwischen einem Breitentest und einer vollständigen Prüfung der Barrierefreiheit eingehen.

## 19–20 Minuten · Farichan · Was bleibt nach dem Abmelden?

Die Einstiegsfrage beantworten. Spieltermine sind fiktiv, die Tabelle zeigt die Vorsaison. Als mögliche Erweiterung eine Datenquelle für Ergebnisse nennen. Die Fragerunde eröffnen.

## Fragerunde

**Warum PHP?** Das Bewertungsraster verlangt PHP. Der Server prüft Eingaben unabhängig vom Browser und greift über PDO auf SQL zu.

**Warum MariaDB?** XAMPP liefert den Server mit. PHP nutzt den MySQL-Treiber. Die Daten bleiben lokal erhalten.

**Warum ein LEFT JOIN?** Auch Teams ohne Favorit sollen in der Teamübersicht sichtbar bleiben.

**Wozu zwei Schlüssel bei Favoriten?** Die Kombination verhindert, dass dasselbe Konto ein Team doppelt speichert.

**Was schützt private Notizen?** Die Datenbankabfrage prüft bei jedem Zugriff die Nutzer-ID aus der Sitzung.

**Welche Grenzen hat die Demo?** Sie verwendet Beispieldaten, einen lokalen Entwicklungsserver und keine Live-Schnittstelle.