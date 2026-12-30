# SportX

Webshop für Sportartikel (Schwerpunkt Fußball) in PHP mit MariaDB. Entstanden in einem Webtechnologie-Kurs, seitdem weiterentwickelt.

## Funktionen

- Registrierung und Login
- Produktübersicht, Suche und Detailansicht
- Warenkorb und Bestellabwicklung
- Merkliste und Bewertungen
- Admin-Bereich für Nutzer und Bestellungen
- Dark Mode, Formularprüfung im Browser

## Lokal starten

Voraussetzung: Docker Desktop läuft.

```bash
docker compose up -d --build
```

Dann <http://127.0.0.1:8081/> öffnen. Der Code wird ins Image kopiert, nach Änderungen also neu bauen. Beim ersten Start wird die Datenbank aus `sportx (1).sql` gefüllt.

Stoppen: `docker compose down`

## Aufbau

| Pfad | Inhalt |
|---|---|
| `index.php` | Einstieg, verteilt Anfragen über GET-Parameter |
| `controller/` | Ablauf je Bereich (Login, Produkte, Warenkorb, Bestellung, Admin …) |
| `model/` | Datenbankzugriff, Verbindung in `db.php` |
| `view/` | Seiten und Layout |
| `css/`, `js/`, `img/` | Gestaltung, Skripte, Bilder |
| `data/` | Produktdaten als JSON |
| `scripts/` | Hilfsskripte (Produktimport, Bilder erzeugen) |
| `DESIGN.md` | Gestaltungsregeln |

## Branches

Auf `main` wird nicht direkt gearbeitet. Die laufende Überarbeitung liegt auf `ueberarbeitung`.
