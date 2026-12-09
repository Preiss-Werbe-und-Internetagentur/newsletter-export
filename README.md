# Newsletter-Export für Contao 5.3 LTS bis 5.7

CSV-Export-Button für die Abonnentenliste eines Newsletter-Verteilers im Contao-Backend.

Port der Erweiterung [lionel-m/newsletter-export](https://github.com/lionel-m/newsletter-export)
(ursprünglich von John Brand, gepflegt von Lionel Maccaud) auf Contao 5.

## Funktion

Unter **Inhalte › Newsletter › Verteiler › Abonnenten** erscheint neben „CSV-Import“ ein Button
**„CSV-Export“**. Er lädt eine CSV-Datei (`;`-getrennt, UTF-8 mit BOM, damit Excel Umlaute korrekt
anzeigt) mit den Spalten:

| Firstname | Lastname | Gender | E-mail | Active |
|-----------|----------|--------|--------|--------|

Vorname, Nachname und Geschlecht kommen aus einem Mitglied (`tl_member`) mit derselben E-Mail-Adresse,
falls vorhanden.

Exportieren darf nur, wer Zugriff auf das Newsletter-Modul **und** auf den jeweiligen Verteiler hat.

## Voraussetzungen

- Contao 5.3 bis 5.7 (getestet mit 5.3.54 und 5.7.17)
- PHP 8.1 oder neuer
- `contao/newsletter-bundle` (in der Managed Edition enthalten)

## Installation

### Contao Manager (ZIP-Upload)

1. ZIP `contao-newsletter-export-<version>.zip` aus den
   [Releases](https://github.com/Preiss-Werbe-und-Internetagentur/newsletter-export/releases) herunterladen.
2. Im Contao Manager **Pakete › Pakete hochladen** wählen und das ZIP hochladen.
3. **Änderungen anwenden**, danach die Datenbank im Install-Tool bzw. per `contao:migrate` prüfen
   (die Erweiterung legt keine Tabellen an).

Hinweis: Falls `lionel/newsletter-export` oder `pwi/newsletter-export-bundle` installiert ist, vorher entfernen.

### Composer (VCS-Repository)

```json
"repositories": [
    { "type": "vcs", "url": "https://github.com/Preiss-Werbe-und-Internetagentur/newsletter-export" }
],
"require": {
    "preiss-wa/contao-newsletter-export": "^5.0"
}
```

## Änderungen gegenüber dem Original (Contao 4)

- Moderne Bundle-Struktur (`contao/`, `config/`, `src/`), `AbstractBundle`, Autowiring
- Kein `TL_MODE`, kein `array_insert`, kein `autoload.php`/`ClassLoader` mehr (in Contao 5 entfernt)
- Datenbankzugriff über Doctrine DBAL statt `$this->Database`
- Download über `ResponseException` statt `exit()`
- Rechteprüfung über Contao-Security-Voter (Modul + Verteiler)
- Core-Icon `theme_export.svg` statt eigenem PNG/CSS, funktioniert mit Hell-/Dunkelmodus
- `data-turbo="false"`, damit Turbo den Download nicht abfängt
- UTF-8-BOM für Excel und Schutz vor CSV-/Formel-Injection
- Dateiname enthält die ID des Verteilers

## Lizenz

LGPL-3.0-or-later, siehe [LICENSE](LICENSE). Copyright der ursprünglichen Autoren bleibt erhalten.
