# lin-todo

Mit lin-todo kannst du Aufgaben mit Fälligkeitsdatum verwalten, Listen anlegen und sie mit anderen lokalen Konten teilen.

## Lokal starten

Du brauchst Docker mit Compose und eine Internetverbindung für den ersten Build. Die Oberfläche lädt Bootstrap und jQuery von externen CDNs.

1. Im Projektordner `docker compose up -d --build --wait` ausführen.
2. [lin-todo starten](http://127.0.0.1:8080/main.php?action=signup) und ein neues Konto anlegen.
3. Eine Liste erstellen und die erste Aufgabe mit Datum hinzufügen.

Die App nutzt PHP 8.4 mit Apache und MySQL 8.4. Docker initialisiert das leere Schema und erzeugt das Datenbankpasswort automatisch. Du brauchst keine API-Schlüssel und keine .env-Datei.

## Betrieb

- Status prüfen mit `docker compose ps`.
- Stoppen mit `docker compose down`. Aufgaben und Zugangsdaten bleiben in lokalen Docker-Volumes gespeichert.
- Erneut starten mit `docker compose up -d --wait`.
- Bei einem Portkonflikt in compose.yaml die 8080 ersetzen und die URL entsprechend anpassen.

Das Projekt ist für den lokalen Betrieb vorgesehen. Nur die Webapp ist über die Loopback-Adresse erreichbar. Die Datenbank hat keinen veröffentlichten Port. Vor einem Internetbetrieb sind weitere Schutzmaßnahmen erforderlich, insbesondere CSRF-Schutz, HTTPS und Anfragelimits. Keine produktiven Daten oder Docker-Volumes ins Repository aufnehmen.
