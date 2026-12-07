# Multisite Toolbar Additions

![Multisite Toolbar Additions](assets-github/banner-de-1280x640.png)

## Kurzvorstellung

**Viele Sites. Ein Handgriff.**

**Für einzelne WordPress-Websites und Multisite-Netzwerke. Beide werden seit 2012 unterstützt.**

Dein WordPress-Menü in der Toolbar – ergänzt um praktische Schnellzugriffe für den WP-Admin. Teil der QuickNav-Serie.

Multisite Toolbar Additions habe ich 2012 für meinen eigenen Bedarf entwickelt. Seitdem gehört es zu jeder meiner privaten und Kundeninstallationen und ist bis heute eines meiner liebsten Helferplugins für den WordPress-Alltag.

**Version 4.3.0 · WordPress 6.7+ · PHP 8.2+**

**Release-Vorbereitung:** Version 4.3.0 ist zur Freigabe vorbereitet. Die zuletzt veröffentlichte Version bleibt [4.2.2](https://github.com/deckerweb/multisite-toolbar-additions/releases/tag/v4.2.2). Der Download für 4.3.0 folgt nach der Release-Freigabe. Die Kompatibilitätsprüfung umfasst WordPress 7.2 RC5; sie ersetzt keine Prüfung des kommenden finalen Core-Releases.

[English](README.md) · [Deutsch](README-de.md) · [Website](https://deckerwebplugins.com/de/plugins/multisite-toolbar-additions/) · [Download](https://github.com/deckerweb/multisite-toolbar-additions/releases/latest) · [Fragen nach Themen](https://github.com/deckerweb/multisite-toolbar-additions/wiki/FAQ-Deutsch)

![Einstellungen auf einer einzelnen WordPress-Website: Toolbar-Menü, Sichtbarkeit, Position und Tiefe.](assets/screenshots/settings-de.png)

Einstellungen auf einer einzelnen WordPress-Website: Toolbar-Menü, Sichtbarkeit, Position und Tiefe.

## Inhalt

[Auf einen Blick](#auf-einen-blick) · [Installation und erste Schritte](#installation-und-erste-schritte) · [Hauptfunktionen](#hauptfunktionen) · [FAQ](#faq) · [Screenshots](#screenshots) · [Changelog](#changelog) · [Über das Projekt](#über-das-projekt) · [Hilfe und Sicherheit](#hilfe-und-sicherheit) · [Lizenz und Herkunft](#lizenz-und-herkunft)

## Auf einen Blick

- Wähle Quellwebsite und Menü unabhängig vom Theme. Zeige Haupteinträge einzeln oder gruppiere sie unter dem Menünamen. Eine eigene Beschriftung ist optional.
- Wähle zuerst/zuletzt, vor/nach einem Bezugseintrag oder die rechte Seite. Zeige das Menü im Frontend, im WP-Admin oder in beiden. Wähle eine bis zehn Kindebenen oder alle. Fehlt der Bezugseintrag, erscheint das Menü am Ende.
- Plugins und Themes stehen im Website-Toolbar-Menü direkt nacheinander, auch in Multisite. Ergänzungen unter Neu stehen am Ende und besitzen unabhängige Schalter: Plugins an, Themes aus. Beide ZIP-Admin-Untermenüs sind standardmäßig an. Upload-Links verwenden die verfügbaren gemeinsamen Upload-Seiten oder eigene Seiten mit Drag-and-drop und begrenzter Metadatenvorschau; WordPress übernimmt die Installation.
- Nutze eine netzwerkweite Menüquelle mit optionaler Sichtbarkeit für Website-Administratoren. Gemeinsame Menüs dürfen nur Super-Administratoren bearbeiten. Zielseiten-Rechte gelten weiterhin; zusätzliche Website-Verknüpfungen sind begrenzt.
- Library 1.3.0 bietet kuratierte Plugins mit Voraussetzungs-/Prüfsummenprüfung und optionalen Online-Katalogupdates. Updater 2.4.0 nutzt normale WordPress-Updates. Assets sind lokal; es gibt keine Telemetrie.
- Prüfe die Menüstruktur mit ausgewählter Tiefe und Gruppierung ohne Speichern. Eine kompakte Übersicht erklärt Sichtbarkeit, Positionierung und verwendete Uploader. Fehlende Quellen und auf der aktuellen Seite fehlende Toolbar-Bezugseinträge werden erläutert.
- Aktives DevKit Pro, WP Debug Toolkit und WP Admin Cleaner erscheinen in einer kompakten Gruppe unter dem Website-Eintrag der Toolbar. Geprüfte Modul- und Einstellungslinks sind nur für Administratoren und Super-Administratoren sichtbar. Zugriffsbeschränkungen der Plugins bleiben erhalten. Die Gruppe lässt sich unter dem Website-Eintrag oder rechts mit einem von drei eigenen Icons platzieren. Ihr Name ist anpassbar. WP Debug Toolkit öffnet zuerst seinen eingerichteten Debug Viewer mit dem konfigurierten Slug; die Plugin-Einstellungen bleiben direkt erreichbar. Site Essentials ab 1.1.0 ergänzt diese Gruppe um Einstellungen, PHP-Speicher/Systeminformationen, Upload-Limits und Website-Prüfungen; die Links erscheinen nur bei aktivem Plugin und verfügbarem Ziel. Netzwerkeinstellungen erfordern zusätzlich Netzwerkaktivierung und passende Berechtigungen.
- Der deckerweb Katalog erscheint bei Verfügbarkeit unter Neu → Plugin installieren unterhalb von Plugin-ZIP hochladen sowie unter Toolbar-Einstellungen. Library-Einstellungen bleiben auch bei ausgeblendetem Katalog erreichbar. Multisite-Verknüpfungen benötigen einen netzwerkaktiven Host und passende Berechtigungen.
- Wähle ein veröffentlichtes Block-Navigationsmenü, auch wenn es kein Template verwendet. Links, Startseitenlinks und Untermenüs werden zu nativen Toolbar-Einträgen. Suche, Logos, Seitenlisten und beliebige Blöcke werden nicht ausgeführt; die Diagnose erklärt übersprungene Inhalte. Die Navigation verwaltest du mit dem nativen Website-Editor, soweit verfügbar. Ein eigenständiges, leeres Menü lässt sich direkt in den Einstellungen anlegen; Header und Template-Zuordnungen werden nicht verändert. Sehr große oder zu tief verschachtelte Quellen werden mit einem Hinweis gestoppt. Ist der Schutzgraph in Multisite unvollständig, können Website-Administratoren Navigationsobjekte auf der gemeinsamen Quellwebsite vorübergehend nicht bearbeiten; ein Super-Administrator kann die Quelle vereinfachen oder korrigieren.
- Blende erkannte Werkzeuge einzeln ein oder aus. Hauptschalter und WordPress-Berechtigungen gelten weiterhin. Die bisherige Unterstützung bleibt erhalten.
- Exportiere übertragbare Einstellungen als JSON, prüfe einen Import und wähle ein Zielmenü. Website-/Menü-IDs und Assistenz-Freigaben werden nicht übertragen. Parallele Änderungen führen zu einem Vergleich, der deine Eingaben erhält.
- Optionale Verknüpfungen in der nativen Befehlspalette öffnen Einstellungen, Menübearbeitung und berechtigte Upload-/Systemseiten. Die optionale rein lesende Diagnose über deckerweb Abilities benötigt WordPress ab 6.9 und eine ausdrückliche Aktivierung. Sie liefert Status und Gründe, keine Menüinhalte, und kann nichts installieren oder verändern.
- Acht eigene lokale SVG-Icons stehen zur Auswahl. Behalte Text, kombiniere Icon und Text oder zeige ein Icon mit zugänglicher Beschriftung. Verfügbar am gemeinsamen Eintrag oder bei einem Menü mit genau einem Stamm-Eintrag.

## Installation und erste Schritte

Benötigt WordPress 6.7+ und PHP 8.2+. Installiere die veröffentlichte ZIP über Plugins → Installieren → Plugin hochladen. Öffne Einstellungen → Toolbar-Erweiterungen. Bei Netzwerkaktivierung verwende Netzwerk-Admin → Einstellungen → Toolbar-Erweiterungen. Einzelaktivierung verwendet die Einstellungsseite der aktiven Website; Netzwerkeinstellungen benötigen weiterhin einen Super-Administrator. Der optionale Katalog-Installer benötigt PHP ZipArchive. Prüfe eigene 3.x-Snippets vor einem großen Upgrade.

## Hauptfunktionen

### Dein WordPress-Menü

Wähle Quellwebsite und Menü unabhängig vom Theme. Zeige Haupteinträge einzeln oder gruppiere sie unter dem Menünamen. Eine eigene Beschriftung ist optional.

### Position, Sichtbarkeit und Tiefe

Wähle zuerst/zuletzt, vor/nach einem Bezugseintrag oder die rechte Seite. Zeige das Menü im Frontend, im WP-Admin oder in beiden. Wähle eine bis zehn Kindebenen oder alle. Fehlt der Bezugseintrag, erscheint das Menü am Ende.

### Upload-Verknüpfungen

Plugins und Themes stehen im Website-Toolbar-Menü direkt nacheinander, auch in Multisite. Ergänzungen unter Neu stehen am Ende und besitzen unabhängige Schalter: Plugins an, Themes aus. Beide ZIP-Admin-Untermenüs sind standardmäßig an. Upload-Links verwenden die verfügbaren gemeinsamen Upload-Seiten oder eigene Seiten mit Drag-and-drop und begrenzter Metadatenvorschau; WordPress übernimmt die Installation.

### Multisite-Admin

Nutze eine netzwerkweite Menüquelle mit optionaler Sichtbarkeit für Website-Administratoren. Gemeinsame Menüs dürfen nur Super-Administratoren bearbeiten. Zielseiten-Rechte gelten weiterhin; zusätzliche Website-Verknüpfungen sind begrenzt.

### Gemeinsame Komponenten

Library 1.3.0 bietet kuratierte Plugins mit Voraussetzungs-/Prüfsummenprüfung und optionalen Online-Katalogupdates. Updater 2.4.0 nutzt normale WordPress-Updates. Assets sind lokal; es gibt keine Telemetrie.

### Menüvorschau und Hinweise

Prüfe die Menüstruktur mit ausgewählter Tiefe und Gruppierung ohne Speichern. Eine kompakte Übersicht erklärt Sichtbarkeit, Positionierung und verwendete Uploader. Fehlende Quellen und auf der aktuellen Seite fehlende Toolbar-Bezugseinträge werden erläutert.

### Admin-Werkzeuge

Aktives DevKit Pro, WP Debug Toolkit und WP Admin Cleaner erscheinen in einer kompakten Gruppe unter dem Website-Eintrag der Toolbar. Geprüfte Modul- und Einstellungslinks sind nur für Administratoren und Super-Administratoren sichtbar. Zugriffsbeschränkungen der Plugins bleiben erhalten. Die Gruppe lässt sich unter dem Website-Eintrag oder rechts mit einem von drei eigenen Icons platzieren. Ihr Name ist anpassbar. WP Debug Toolkit öffnet zuerst seinen eingerichteten Debug Viewer mit dem konfigurierten Slug; die Plugin-Einstellungen bleiben direkt erreichbar. Site Essentials ab 1.1.0 ergänzt diese Gruppe um Einstellungen, PHP-Speicher/Systeminformationen, Upload-Limits und Website-Prüfungen; die Links erscheinen nur bei aktivem Plugin und verfügbarem Ziel. Netzwerkeinstellungen erfordern zusätzlich Netzwerkaktivierung und passende Berechtigungen.

### Library-Verknüpfungen

Der deckerweb Katalog erscheint bei Verfügbarkeit unter Neu → Plugin installieren unterhalb von Plugin-ZIP hochladen sowie unter Toolbar-Einstellungen. Library-Einstellungen bleiben auch bei ausgeblendetem Katalog erreichbar. Multisite-Verknüpfungen benötigen einen netzwerkaktiven Host und passende Berechtigungen.

### Gespeicherte Block-Navigation

Wähle ein veröffentlichtes Block-Navigationsmenü, auch wenn es kein Template verwendet. Links, Startseitenlinks und Untermenüs werden zu nativen Toolbar-Einträgen. Suche, Logos, Seitenlisten und beliebige Blöcke werden nicht ausgeführt; die Diagnose erklärt übersprungene Inhalte. Die Navigation verwaltest du mit dem nativen Website-Editor, soweit verfügbar. Ein eigenständiges, leeres Menü lässt sich direkt in den Einstellungen anlegen; Header und Template-Zuordnungen werden nicht verändert. Sehr große oder zu tief verschachtelte Quellen werden mit einem Hinweis gestoppt. Ist der Schutzgraph in Multisite unvollständig, können Website-Administratoren Navigationsobjekte auf der gemeinsamen Quellwebsite vorübergehend nicht bearbeiten; ein Super-Administrator kann die Quelle vereinfachen oder korrigieren.

### Einzelne Integrationen steuern

Blende erkannte Werkzeuge einzeln ein oder aus. Hauptschalter und WordPress-Berechtigungen gelten weiterhin. Die bisherige Unterstützung bleibt erhalten.

### Einstellungen übertragen und Konflikte erkennen

Exportiere übertragbare Einstellungen als JSON, prüfe einen Import und wähle ein Zielmenü. Website-/Menü-IDs und Assistenz-Freigaben werden nicht übertragen. Parallele Änderungen führen zu einem Vergleich, der deine Eingaben erhält.

### Befehlspalette und optionale Assistenz

Optionale Verknüpfungen in der nativen Befehlspalette öffnen Einstellungen, Menübearbeitung und berechtigte Upload-/Systemseiten. Die optionale rein lesende Diagnose über deckerweb Abilities benötigt WordPress ab 6.9 und eine ausdrückliche Aktivierung. Sie liefert Status und Gründe, keine Menüinhalte, und kann nichts installieren oder verändern.

### Dein Toolbar-Icon

Acht eigene lokale SVG-Icons stehen zur Auswahl. Behalte Text, kombiniere Icon und Text oder zeige ein Icon mit zugänglicher Beschriftung. Verfügbar am gemeinsamen Eintrag oder bei einem Menü mit genau einem Stamm-Eintrag.

## FAQ

### Ist Multisite erforderlich?

Nein. Einzelne WordPress-Websites und Multisite-Netzwerke werden beide seit der ersten Veröffentlichung 2012 unterstützt. Auch auf einer einzelnen Website sind das konfigurierbare Toolbar-Menü, Plugin-/Theme-ZIP-Uploader, Menüvorschau und Einstellungen nutzbar. In Multisite kommen Netzwerk-Admin und gemeinsame Menüs hinzu.

### Wie wähle ich das Toolbar-Menü?

Erstelle ein normales Navigationsmenü und wähle Quellwebsite und Menü in den Einstellungen. Netzwerkaktivierung verwendet standardmäßig die Haupt-Website; Einzelaktivierung die aktive Website. Aktiviere das Plugin auf der Quellwebsite oder netzwerkweit, damit der Schutz des gemeinsamen Menüs greifen kann. Die bisherige Toolbar-Zuweisung mstba_menu bleibt als Rückfalllösung erhalten.

### Kann ich Position und Sichtbarkeit ändern?

Ja: zuerst, zuletzt, vor oder nach einem Toolbar-Eintrag oder rechts. Wähle Frontend, Admin oder beide und die zugelassenen Benutzer. Fehlt der Bezugseintrag, erscheint das Menü am Ende.

### Dürfen Website-Administratoren das gemeinsame Menü bearbeiten?

Die Sichtbarkeit des Menüs und die Berechtigung zur Bearbeitung der Quelle sind getrennt. Gemeinsame Multisite-Quellmenüs werden vor unberechtigten Änderungen im Admin, per REST und im Customizer geschützt.

### Welche Upload-Verknüpfungen sind standardmäßig aktiv?

Plugin-ZIP- und Theme-ZIP-Admin-Untermenüs sind aktiv. Der frühere ausgeschaltete Theme-Untermenü-Standard wird einmalig ersetzt; beim nächsten Speichern wird dieser Übergang vermerkt, danach bleibt ein ausdrücklich ausgeschalteter Schalter erhalten. Unter + Neu bleibt Plugin aktiv und Theme deaktiviert. Jeder Eintrag besitzt einen eigenen Schalter. Themes steht im Website-Toolbar-Menü direkt unter Plugins, auch in Multisite.

### Wie funktionieren Plugin-Updates?

Der mitgelieferte deckerweb Updater 2.4.0 prüft dieses festgelegte öffentliche Repository und speichert Release-Metadaten zwischen. WordPress steuert einzelne, gemeinsame und automatische Updates. Das Plugin aktiviert keine automatischen Updates. Pakete müssen vor dem Austausch Angebotsversion, Plugin-Identität und Plattformanforderungen erfüllen.

### Was passiert bei Deaktivierung oder Deinstallation?

Deaktivierung erhält alle Einstellungen und WordPress-Menüs. Deinstallation leert den Updatecache dieses Plugins. Toolbar-Einstellungen bleiben erhalten, sofern die Löschoption für die jeweilige Website oder das Netzwerk nicht aktiviert wurde. Bei physischer Entfernung wird die eigene Entscheidung jedes Netzwerks berücksichtigt. Die gemeinsame Library wird erst beim letzten installierten Host bereinigt, auch deaktivierte Hosts zählen; ihre Löschoption ist unabhängig. Installierte Plugins, Navigationsmenüs und fremde Inhalte bleiben erhalten.

[Fragen nach Themen](https://github.com/deckerweb/multisite-toolbar-additions/wiki/FAQ-Deutsch)

## Screenshots

![Toolbar-Menüvorschau und wirksame Einstellungen auf einer einzelnen WordPress-Website.](assets/screenshots/preview-de.png)

Toolbar-Menüvorschau und wirksame Einstellungen auf einer einzelnen WordPress-Website.

![Gespeicherte Block-Navigation auswählen oder ein eigenständiges Menü anlegen, ohne den Website-Header zu verändern.](assets/screenshots/navigation-de.png)

Gespeicherte Block-Navigation auswählen oder ein eigenständiges Menü anlegen, ohne den Website-Header zu verändern.

![Eines von acht eigenen Icons auswählen und mit der Beschriftung des Toolbar-Eintrags kombinieren.](assets/screenshots/icons-de.png)

Eines von acht eigenen Icons auswählen und mit der Beschriftung des Toolbar-Eintrags kombinieren.

![Einstellungen exportieren oder einen JSON-Import vor der Übernahme prüfen.](assets/screenshots/transfer-de.png)

Einstellungen exportieren oder einen JSON-Import vor der Übernahme prüfen.

![Eine Plugin-ZIP mit klaren Schritten für Auswahl, Prüfung und Installation hochladen.](assets/screenshots/uploader-de.png)

Eine Plugin-ZIP mit klaren Schritten für Auswahl, Prüfung und Installation hochladen.

## Changelog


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

[Vollständiger Verlauf](docs/CHANGELOG-de.md)

## Über das Projekt

David Decker entwickelt und pflegt dieses Plugin seit 2012. Die Serie QuickNav erleichtert die tägliche WordPress-Verwaltung. Der gewachsene Pluginname bleibt erhalten.

## Hilfe und Sicherheit

[Issues](https://github.com/deckerweb/multisite-toolbar-additions/issues) · [Discussions](https://github.com/deckerweb/multisite-toolbar-additions/discussions) · [Sicherheitsmeldungen](SECURITY-de.md)

[Ko-fi](https://ko-fi.com/deckerweb) · [Buy Me a Coffee](https://buymeacoffee.com/daveshine) · [PayPal](https://paypal.me/deckerweb)

## Lizenz und Herkunft

© 2012–2026 David Decker – DECKERWEB. [GPL v2 or later](LICENSE).

Library und Updater: David Decker, GPL-2.0-or-later. Footer und Änderungsverlauf basieren auf den öffentlichen deckerweb Referenzplugins. Launch-Rail-Grafiken: David Decker, GPL-2.0-or-later; Manrope, SIL OFL 1.1. Quellen und Komponentenstände: [Gemeinsame Komponenten](docs/LIBRARIES-de.md).
