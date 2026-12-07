# Änderungsverlauf

[English](Changelog-English.md) · [Deutsch](Changelog-Deutsch.md)

**Release-Vorbereitung:** Version 4.3.0 ist zur Freigabe vorbereitet. Die zuletzt veröffentlichte Version bleibt [4.2.2](https://github.com/deckerweb/multisite-toolbar-additions/releases/tag/v4.2.2). Der Download für 4.3.0 folgt nach der Release-Freigabe. Die Kompatibilitätsprüfung umfasst WordPress 7.2 RC5; sie ersetzt keine Prüfung des kommenden finalen Core-Releases.

### 4.3.0 · 2026-12-07

- **Neu:** Site-Essentials-Verknüpfungen unter Admin-Werkzeuge öffnen Einstellungen, PHP-Speicher und Systeminformationen, Upload-Limits und Website-Prüfungen. Berechtigte Netzwerkadministratoren erreichen zusätzlich die Netzwerkeinstellungen.
- **Neu:** Gespeicherte Block-Navigation kann ohne Einbindung in ein Website-Template als Toolbar-Quelle gewählt werden.
- **Neu:** Einzeln auswählen, welche Plugin-Integrationen in der Toolbar erscheinen.
- **Neu:** Übertragbare Einstellungen als JSON exportieren und einen Import vor der Übernahme prüfen.
- **Neu:** Optionale Verknüpfungen in der nativen WordPress-Befehlspalette.
- **Neu:** Optionale rein lesende Assistenz-Diagnose über deckerweb Abilities, standardmäßig deaktiviert.
- **Neu:** Eigenständige Block-Navigation direkt in den Toolbar-Einstellungen anlegen, ohne Header oder Templates zu verändern.
- **Neu:** Acht eigene SVG-Icons und die Darstellung als Text, Icon und Text oder nur Icon für einen gemeinsamen Toolbar-Eintrag oder einen einzelnen Stamm-Eintrag.
- **Verbessert:** Plugin-Informationen verlinken auf die passende englische oder deutsche Produktwebsite.
- **Verbessert:** Das Netzwerkmenü Neu verwendet das native SVG-Plus-Icon von WordPress 7.2 und behält den Rückfall für ältere WordPress-Versionen.
- **Verbessert:** Die Sichtbarkeitsdiagnose erklärt übersprungene Menüeinträge und persönliche Toolbar-Einstellungen.
- **Verbessert:** Zielhinweise unterscheiden Verknüpfungen zum WP-Admin und zum Netzwerk-Admin.
- **Verbessert:** Klarere Beschriftungen für Menüquelle und bisherige Toolbar-Zuweisung sowie einheitliche Bezeichnung WP-Admin.
- **Verbessert:** Die Plugins-Seite bietet native Plugin-Details und sprachabhängige Newsletter-Links.
- **Verbessert:** Der Admin-Footer verlinkt auf das Repository und den sprachabhängigen Newsletter.
- **Verbessert:** Die Auswertung von Block-Navigation nutzt Ergebnisse innerhalb der Anfrage erneut und begrenzt Gesamtgröße, Referenzen und Traversierung. Unvollständige Referenzgraphen erweitern keine Bearbeitungsrechte.
- **Behoben:** Der deckerweb Plugin-Katalog steht unter Neu → Plugin installieren unterhalb von Plugin-ZIP hochladen und beachtet die Sichtbarkeit des Plugin-Eintrags.
- **Behoben:** Gruppierte Toolbar-Menüs und Admin-Werkzeuge sind per Tastatur erreichbar und lassen sich mit Enter öffnen.
- **Behoben:** Gleichzeitige Einstellungsänderungen werden vor dem Speichern erkannt, auch bei der ersten Einrichtung einer Website oder eines Netzwerks. Ein Vergleich erhält deine Eingaben.
- **Behoben:** Die bisherige gemeinsame Toolbar-Menüzuweisung bleibt erhalten, wenn ein Website-Administrator andere Menüpositionen speichert.
- **Behoben:** Die Liste übertragbarer Felder wird bei der Importübernahme erneut durchgesetzt, getrennt von der Bestätigung vollständiger Einstellungskonflikte.
- **Behoben:** Datenbank-Lesefehler werden von fehlenden Einstellungen unterschieden und stoppen die Speicherung vor dem Schreibzugriff.

### 4.2.2 · 2026-11-08

- **Behoben:** deckerweb Library auf 1.3.0 und Updater auf 2.4.0 aktualisiert: Updates unabhängig vom Katalog, begrenzte Downloads und strengere Paketprüfung.

### 4.2.1 · 2026-10-22

- **Behoben:** Updater 2.2.1 hält die Updateversorgung dieses Plugins unabhängig von älteren Updater-Kopien anderer Plugins und bereinigt die eigenen versionsbezogenen Metadaten-Caches bei der Deinstallation.

### 4.2.0 · 2026-10-21

- **Neu:** Eine kompakte Gruppe Admin-Werkzeuge verlinkt aktives DevKit Pro, WP Debug Toolkit und WP Admin Cleaner mit geprüften Modul-/Tab-Zielen und Zugriff nur für Administratoren. Position, Name und Icon für die rechte Position sind einstellbar.
- **Neu:** Der deckerweb Plugin-Katalog ist unter Neu und Toolbar-Einstellungen erreichbar; verfügbare Library-Einstellungen sind ebenfalls verlinkt. Ausgeblendete Kataloge und Benutzerrechte bleiben berücksichtigt.
- **Verbessert:** Library 1.1.0 und Updater 2.2.0 bieten gemeinsame Katalogsteuerung, geprüfte Katalogupdates und klarere Hinweise bei aktivem Git Updater. Online-Katalogabfragen bleiben optional und standardmäßig aus.
- **Verbessert:** Aktualisierte lokale Grafiken und verständlichere, übersetzte Verwaltungsdokumentation. WordPress 6.7 und PHP 8.2 bleiben die Mindestanforderungen.
- **Behoben:** Doku- und Changelog-Dialoge bleiben geschlossen auch bei kollidierenden Admin-Stilen unsichtbar; das Schließen funktioniert auch ohne den Dokument-Controller.
- **Behoben:** Einstellungen und Vorschauanfragen prüfen eingehende Werte direkt bei der Übernahme; Vorschau- und Dokumentausgaben sind auf erlaubtes HTML begrenzt. Bestehende Toolbar-Einstellungen und WordPress-Menüs bleiben erhalten.

### 4.1.0 · 2026-10-07

- **Neu:** Eigene Plugin- und Theme-ZIP-Seiten bieten Drag-and-drop, Paketvorschau und ausdrückliche Installationsbestätigung. Verfügbare gemeinsame Uploader werden ohne doppelte Seiten verwendet.
- **Neu:** Menüstruktur, Gruppierung und Kindebenen lassen sich ohne Speichern prüfen; die Übersicht zeigt wirksame Einstellungen, verwendete Uploader und Hinweise zu fehlenden Menüquellen oder Toolbar-Bezugseinträgen.
- **Verbessert:** Eine beim Scrollen erreichbare Speichern-Leiste warnt vor dem Verlust ungespeicherter Änderungen. Das Feld für die gemeinsame Menübeschriftung ist größer.
- **Verbessert:** Beide ZIP-Admin-Untermenüs sind standardmäßig aktiv; der bisher ausgeschaltete Theme-Untermenü-Standard wird einmalig ersetzt. Spätere ausdrückliche Schalterentscheidungen bleiben erhalten. Der separate Theme-Eintrag unter Neu bleibt standardmäßig aus.
- **Verbessert:** Plugins und Themes stehen im Website-Toolbar-Menü direkt nacheinander, auch in Multisite. Einzelaktivierung wird mit durch Super-Administratoren verwalteten Netzwerkeinstellungen unterstützt.
- **Verbessert:** Gemeinsame Komponenten auf Library 0.6.0 und Updater 2.1.0 aktualisiert, mit deutschen Du-/Sie-Übersetzungen und lesbarem lokalem Änderungsverlauf.
- **Behoben:** Vertauschte Plugin-/Theme-ZIPs werden mit einem Hinweis zum passenden Uploader erkannt. Neue Theme-Pakete können vor ihrer ersten Installation korrekt angezeigt werden.
- **Behoben:** Identität, Version und Anforderungen von Updatepaketen werden auch bei Sammelupdates geprüft; das Speichern erfordert authentifizierte POST-Anfragen.
- **Behoben:** Toolbar-Funktionen bleiben bei unvollständigen gemeinsamen Komponenten verfügbar; fehlerhafte Integrationseinträge werden sicher übersprungen und die letzte Position bleibt auch nach späten Toolbar-Ergänzungen erhalten.
- **Behoben:** Lokale CSS- und JavaScript-Dateien werden bei geänderten Paketinhalten neu geladen, auch beim Austausch derselben Version.
- **Sonstiges:** Deaktivierung erhält Daten. Deinstallation leert eigene Update-Caches; das Löschen der Toolbar-Einstellungen bleibt optional und standardmäßig aus. WordPress-Menüs und Daten anderer Plugins bleiben erhalten.
- **Sonstiges:** Unterstützung für einzelne WordPress-Websites und Multisite-Netzwerke in der gesamten Dokumentation deutlicher herausgestellt.

### 4.0.0 · 2026-10-01

- **Neu:** Menüquelle, Zielgruppe, Frontend-/Admin-Anzeige, Position, Gruppierung und Kindebenen sind einstellbar.
- **Neu:** Plugin- und Theme-Verknüpfungen haben getrennte Schalter; Plugins sind standardmäßig aktiviert, Themes deaktiviert.
- **Neu:** Theme-ZIPs lassen sich auf einer eigenen Seite mit dem WordPress-Installer auch netzwerkweit installieren.
- **Neu:** Die mitgelieferte deckerweb Library 0.2.0 bietet freigegebene Plugins mit Paket- und Abhängigkeitsprüfung.
- **Verbessert:** Menüdaten werden pro Anfrage wiederverwendet; zusätzliche Website-Verknüpfungen sind für große Netzwerke begrenzt.
- **Verbessert:** Plugin- und Theme-Einträge stehen unter Neu am Ende; eine leere Gruppenbeschriftung übernimmt den WordPress-Menünamen.
- **Verbessert:** Lokale Dokumentation, Update-Grafiken und ein gemeinsamer Footer sind auf Englisch und Deutsch verfügbar.
- **Behoben:** Gemeinsame Menüs sind gegen unberechtigte Änderungen im klassischen Admin, per REST und im Customizer geschützt; Menüausgaben und Einstellungen werden geprüft.
- **Behoben:** Zwischengespeicherte WordPress-Updateangebote behalten die eigenen Plugin-Icons.
- **Sonstiges:** Benötigt WordPress 6.7 und PHP 8.2. Deutsche Sprachdateien mit Du- und Sie-Anrede sind enthalten.

### 3.1.0 · 2025-04-03

- **Neu:** Die Toolbar bleibt im Vollbildmodus des Block-Editors verfügbar.
- **Neu:** Verknüpfungen für Git Updater und DevKit Pro werden unterstützt; Git Updater kann dieses Plugin installieren und aktualisieren.
- **Verbessert:** Deutsche Sprachdateien enthalten native PHP-Übersetzungskataloge.

### 3.0.0 · 2025-03

- **Verbessert:** Die Verwaltungsverknüpfungen verwenden eine kleinere Auswahl aktueller Integrationen.
- **Sonstiges:** Das eingeschränkte Website-Administrator-Menü, veraltete Integrationen und die frühere Empfehlungs-Library wurden entfernt; das gemeinsame Super-Administrator-Menü bleibt erhalten.
- **Sonstiges:** Der Vertrieb wechselte von WordPress.org zur direkten ZIP-Installation und GitHub.

### 2.0.1 · 2019-09-23

- **Verbessert:** Die Empfehlungs-Library 1.5.0 speichert Daten zwischen und vermeidet wiederholte Abfragen.

### 2.0.0 · 2019-05-04

- **Neu:** Eigene Plugin-/Theme-ZIP-Seiten und Installer-Verknüpfungen sind verfügbar.
- **Neu:** Der Website-Zustand enthält Plugin-Diagnosen unter WordPress ab 5.2.
- **Neu:** Ein Newsletter für DECKERWEB Plugins ist verfügbar.
- **Verbessert:** Die Empfehlungs-Library 1.4.0 und deutsche Du-/Sie-Übersetzungen wurden aktualisiert.

### 1.9.4 · 2018-11-03

- **Verbessert:** Die Empfehlungs-Library 1.2.0 verbessert die Installer-Darstellung und Dark-Mode-Kompatibilität.

### 1.9.3 · 2018-10-01

- **Neu:** Eine Facebook-Gruppe bietet Unterstützung für DECKERWEB Plugins.
- **Verbessert:** Die Empfehlungs-Library 1.1.0 verbessert Upload-Bereiche und Plugin-Karten einschließlich sichtbarer Versionsnummern.
- **Verbessert:** Deutsche Übersetzungen wurden aktualisiert.

### 1.9.2 · 2018-09-08

- **Neu:** Plugin-Updateinformationen erscheinen in der Übersicht installierter Plugins.
- **Verbessert:** Empfehlungen und deutsche Übersetzungen wurden aktualisiert.
- **Behoben:** Super-Administrator-Verknüpfungen, Admin-Darstellung und eine Textdomain wurden korrigiert.

### 1.9.1 · 2018-08-22

- **Neu:** Deutsche Du-/Sie-Sprachpakete, Composer-Metadaten und eine GitHub-Readme sind enthalten.
- **Behoben:** Ein schwerwiegender Fehler in der Netzwerkverwaltung wurde behoben.
- **Sonstiges:** Die Unterstützung des eingestellten Plugins Quick Cache wurde entfernt.

### 1.9.0 · 2018-04-01

- **Verbessert:** Sicherheit, Verwaltungslinks, Übersetzungen und Plugin-Grafiken wurden aktualisiert; ungültige Links wurden entfernt.

### 1.7.0 · 2014-03-04

- **Neu:** Bearbeitbare Menüs, ein eingeschränktes Website-Administrator-Menü und Verknüpfungen für Netzwerk-Plugins und den Theme-Editor sind verfügbar.
- **Neu:** Gemeinsame Menüs sind vor Änderungen durch gewöhnliche Administratoren geschützt; Stream, Snitch und WPMS Admin Reports werden unterstützt.
- **Verbessert:** Die WP-Migrate-DB-Pro-Integration und deutsche Übersetzungen wurden aktualisiert; veraltete Darstellung für WordPress vor 3.8 wurde entfernt.
- **Behoben:** Doppelte Plugin-/Theme-Einträge im Netzwerk wurden behoben.

### 1.6.1 · 2013-12-08

- **Behoben:** Die Verfügbarkeitsprüfung einer Multisite-Funktion wurde korrigiert.

### 1.6.0 · 2013-12-07

- **Neu:** Verknüpfungen für Smart Security Tools und Better WP Security werden unterstützt.
- **Verbessert:** Netzwerk-Neu-Menü, Quick-Cache-Integration und deutsche Übersetzungen wurden aktualisiert.
- **Behoben:** Website-Ansichtslinks und doppelte Plugin-/Theme-Einträge im Netzwerk wurden korrigiert.

### 1.5.0 · 2013-11-21

- **Neu:** Website-Dashboards verlinken den Plugin-Installer; Genesis Simple Sidebars und Smart Tabber Widget werden unterstützt.
- **Verbessert:** MP6-Admin-Darstellung, Integrationen und deutsche Übersetzungen wurden aktualisiert.
- **Behoben:** Links für Menüpositionen und Google PageSpeed sowie Konstantenprüfungen wurden korrigiert.
- **Sonstiges:** Die Aktivierung in Multisite wurde auf Netzwerkaktivierung beschränkt.

### 1.4.0 · 2013-05-07

- **Neu:** Eigene Menüpriorität, Widgets-/Menü-/Customizer-Links, das Netzwerk-Neu-Menü und Plugin-Links für Einzel-Websites sind verfügbar.
- **Neu:** Website-Ansichtslinks enthalten Werkzeuge von Pingdom und Google PageSpeed.
- **Neu:** Zusätzliche Integrationen: Smart Options Optimizer, Simple System Info, Hide My WP, Widget Settings Importer/Exporter, Tabify Edit Screen, Restrict Widgets, P3, Blog Copier, NS Cloner, Codestyling Localization, WP Migrate DB, Multisite Robots.txt Manager, Domain Mapping und Go Sidebar Wizard.
- **Verbessert:** Bestehende Integrationen, Ladeverhalten, deutsche Übersetzungen und Hilfe wurden aktualisiert.

### 1.3.0 · 2013-03-21

- **Neu:** Plugin- und Theme-Verknüpfungen für Installation, Upload und Suche erscheinen unter Neu; Smart Cleanup Tools, Smart Admin Tweaks und Optimize Database after Deleting Revisions werden unterstützt.
- **Verbessert:** Netzwerk-Navigation, Snapshot-Speicherlinks, BackWPup-3.x-Integration und deutsche Übersetzungen wurden aktualisiert.

### 1.2.0 · 2012-11-27

- **Neu:** Snapshot, Ultimate Branding und Login Security Solution werden unterstützt; die Netzwerkverwaltung verlinkt das Dashboard der Haupt-Website.
- **Verbessert:** Deutsche Übersetzungen wurden aktualisiert.

### 1.1.1 · 2012-10-05

- **Behoben:** Der Einstellungslink für Multisite Language Switcher wurde korrigiert.

### 1.1.0 · 2012-09-18

- **Neu:** Integrationen umfassen User Management Tools, Network Mass Email, Organizational Message Notifier, Multisite Language Switcher, Code Snippets, Code With WP Code Snippets, BackWPup, Toolbox Modules und Relevanssi.
- **Neu:** Eigene Toolbar-Menüs unterstützen CSS-Klassen.
- **Verbessert:** Integrationscode wird nur bei Bedarf geladen; Übersetzungen wurden aktualisiert und Screenshots aus dem Plugin-Paket ausgelagert.
- **Sonstiges:** Ab dieser Veröffentlichung werden dreiteilige Versionsnummern verwendet.

### 1.0.0 · 2012-08-28

- **Neu:** Erstveröffentlichung mit vier Multisite- und sieben Website-Integrationen.
