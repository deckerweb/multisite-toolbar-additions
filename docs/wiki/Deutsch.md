# Anleitung

[English](English.md) · [Deutsch](Deutsch.md) · [Fragen nach Themen](FAQ-Deutsch.md) · [Home](Home.md)

**Für einzelne WordPress-Websites und Multisite-Netzwerke. Beide werden seit 2012 unterstützt.**

Dein WordPress-Menü in der Toolbar – ergänzt um praktische Schnellzugriffe für den WP-Admin. Teil der QuickNav-Serie.

Multisite Toolbar Additions habe ich 2012 für meinen eigenen Bedarf entwickelt. Seitdem gehört es zu jeder meiner privaten und Kundeninstallationen und ist bis heute eines meiner liebsten Helferplugins für den WordPress-Alltag.

**Release-Vorbereitung:** Version 4.3.0 ist zur Freigabe vorbereitet. Die zuletzt veröffentlichte Version bleibt [4.2.2](https://github.com/deckerweb/multisite-toolbar-additions/releases/tag/v4.2.2). Der Download für 4.3.0 folgt nach der Release-Freigabe. Die Kompatibilitätsprüfung umfasst WordPress 7.2 RC5; sie ersetzt keine Prüfung des kommenden finalen Core-Releases.

![Einstellungen auf einer einzelnen WordPress-Website: Toolbar-Menü, Sichtbarkeit, Position und Tiefe.](https://github.com/deckerweb/multisite-toolbar-additions/raw/master/assets/screenshots/settings-de.png)

Einstellungen auf einer einzelnen WordPress-Website: Toolbar-Menü, Sichtbarkeit, Position und Tiefe.

## Installation und erste Schritte

Benötigt WordPress 6.7+ und PHP 8.2+. Installiere die veröffentlichte ZIP über Plugins → Installieren → Plugin hochladen. Öffne Einstellungen → Toolbar-Erweiterungen. Bei Netzwerkaktivierung verwende Netzwerk-Admin → Einstellungen → Toolbar-Erweiterungen. Einzelaktivierung verwendet die Einstellungsseite der aktiven Website; Netzwerkeinstellungen benötigen weiterhin einen Super-Administrator. Der optionale Katalog-Installer benötigt PHP ZipArchive. Prüfe eigene 3.x-Snippets vor einem großen Upgrade.

## Dein WordPress-Menü

Wähle Quellwebsite und Menü unabhängig vom Theme. Zeige Haupteinträge einzeln oder gruppiere sie unter dem Menünamen. Eine eigene Beschriftung ist optional.

## Position, Sichtbarkeit und Tiefe

Wähle zuerst/zuletzt, vor/nach einem Bezugseintrag oder die rechte Seite. Zeige das Menü im Frontend, im WP-Admin oder in beiden. Wähle eine bis zehn Kindebenen oder alle. Fehlt der Bezugseintrag, erscheint das Menü am Ende.

## Upload-Verknüpfungen

Plugins und Themes stehen im Website-Toolbar-Menü direkt nacheinander, auch in Multisite. Ergänzungen unter Neu stehen am Ende und besitzen unabhängige Schalter: Plugins an, Themes aus. Beide ZIP-Admin-Untermenüs sind standardmäßig an. Upload-Links verwenden die verfügbaren gemeinsamen Upload-Seiten oder eigene Seiten mit Drag-and-drop und begrenzter Metadatenvorschau; WordPress übernimmt die Installation.

![Eine Plugin-ZIP mit klaren Schritten für Auswahl, Prüfung und Installation hochladen.](https://github.com/deckerweb/multisite-toolbar-additions/raw/master/assets/screenshots/uploader-de.png)

Eine Plugin-ZIP mit klaren Schritten für Auswahl, Prüfung und Installation hochladen.

## Multisite-Admin

Nutze eine netzwerkweite Menüquelle mit optionaler Sichtbarkeit für Website-Administratoren. Gemeinsame Menüs dürfen nur Super-Administratoren bearbeiten. Zielseiten-Rechte gelten weiterhin; zusätzliche Website-Verknüpfungen sind begrenzt.

## Gemeinsame Komponenten

Library 1.3.0 bietet kuratierte Plugins mit Voraussetzungs-/Prüfsummenprüfung und optionalen Online-Katalogupdates. Updater 2.4.0 nutzt normale WordPress-Updates. Assets sind lokal; es gibt keine Telemetrie.

## Menüvorschau und Hinweise

Prüfe die Menüstruktur mit ausgewählter Tiefe und Gruppierung ohne Speichern. Eine kompakte Übersicht erklärt Sichtbarkeit, Positionierung und verwendete Uploader. Fehlende Quellen und auf der aktuellen Seite fehlende Toolbar-Bezugseinträge werden erläutert.

![Toolbar-Menüvorschau und wirksame Einstellungen auf einer einzelnen WordPress-Website.](https://github.com/deckerweb/multisite-toolbar-additions/raw/master/assets/screenshots/preview-de.png)

Toolbar-Menüvorschau und wirksame Einstellungen auf einer einzelnen WordPress-Website.

## Admin-Werkzeuge

Aktives DevKit Pro, WP Debug Toolkit und WP Admin Cleaner erscheinen in einer kompakten Gruppe unter dem Website-Eintrag der Toolbar. Geprüfte Modul- und Einstellungslinks sind nur für Administratoren und Super-Administratoren sichtbar. Zugriffsbeschränkungen der Plugins bleiben erhalten. Die Gruppe lässt sich unter dem Website-Eintrag oder rechts mit einem von drei eigenen Icons platzieren. Ihr Name ist anpassbar. WP Debug Toolkit öffnet zuerst seinen eingerichteten Debug Viewer mit dem konfigurierten Slug; die Plugin-Einstellungen bleiben direkt erreichbar. Site Essentials ab 1.1.0 ergänzt diese Gruppe um Einstellungen, PHP-Speicher/Systeminformationen, Upload-Limits und Website-Prüfungen; die Links erscheinen nur bei aktivem Plugin und verfügbarem Ziel. Netzwerkeinstellungen erfordern zusätzlich Netzwerkaktivierung und passende Berechtigungen.

## Library-Verknüpfungen

Der deckerweb Katalog erscheint bei Verfügbarkeit unter Neu → Plugin installieren unterhalb von Plugin-ZIP hochladen sowie unter Toolbar-Einstellungen. Library-Einstellungen bleiben auch bei ausgeblendetem Katalog erreichbar. Multisite-Verknüpfungen benötigen einen netzwerkaktiven Host und passende Berechtigungen.

## Gespeicherte Block-Navigation

Wähle ein veröffentlichtes Block-Navigationsmenü, auch wenn es kein Template verwendet. Links, Startseitenlinks und Untermenüs werden zu nativen Toolbar-Einträgen. Suche, Logos, Seitenlisten und beliebige Blöcke werden nicht ausgeführt; die Diagnose erklärt übersprungene Inhalte. Die Navigation verwaltest du mit dem nativen Website-Editor, soweit verfügbar. Ein eigenständiges, leeres Menü lässt sich direkt in den Einstellungen anlegen; Header und Template-Zuordnungen werden nicht verändert. Sehr große oder zu tief verschachtelte Quellen werden mit einem Hinweis gestoppt. Ist der Schutzgraph in Multisite unvollständig, können Website-Administratoren Navigationsobjekte auf der gemeinsamen Quellwebsite vorübergehend nicht bearbeiten; ein Super-Administrator kann die Quelle vereinfachen oder korrigieren.

![Gespeicherte Block-Navigation auswählen oder ein eigenständiges Menü anlegen, ohne den Website-Header zu verändern.](https://github.com/deckerweb/multisite-toolbar-additions/raw/master/assets/screenshots/navigation-de.png)

Gespeicherte Block-Navigation auswählen oder ein eigenständiges Menü anlegen, ohne den Website-Header zu verändern.

## Einzelne Integrationen steuern

Blende erkannte Werkzeuge einzeln ein oder aus. Hauptschalter und WordPress-Berechtigungen gelten weiterhin. Die bisherige Unterstützung bleibt erhalten.

## Einstellungen übertragen und Konflikte erkennen

Exportiere übertragbare Einstellungen als JSON, prüfe einen Import und wähle ein Zielmenü. Website-/Menü-IDs und Assistenz-Freigaben werden nicht übertragen. Parallele Änderungen führen zu einem Vergleich, der deine Eingaben erhält.

![Einstellungen exportieren oder einen JSON-Import vor der Übernahme prüfen.](https://github.com/deckerweb/multisite-toolbar-additions/raw/master/assets/screenshots/transfer-de.png)

Einstellungen exportieren oder einen JSON-Import vor der Übernahme prüfen.

## Befehlspalette und optionale Assistenz

Optionale Verknüpfungen in der nativen Befehlspalette öffnen Einstellungen, Menübearbeitung und berechtigte Upload-/Systemseiten. Die optionale rein lesende Diagnose über deckerweb Abilities benötigt WordPress ab 6.9 und eine ausdrückliche Aktivierung. Sie liefert Status und Gründe, keine Menüinhalte, und kann nichts installieren oder verändern.

## Dein Toolbar-Icon

Acht eigene lokale SVG-Icons stehen zur Auswahl. Behalte Text, kombiniere Icon und Text oder zeige ein Icon mit zugänglicher Beschriftung. Verfügbar am gemeinsamen Eintrag oder bei einem Menü mit genau einem Stamm-Eintrag.

![Eines von acht eigenen Icons auswählen und mit der Beschriftung des Toolbar-Eintrags kombinieren.](https://github.com/deckerweb/multisite-toolbar-additions/raw/master/assets/screenshots/icons-de.png)

Eines von acht eigenen Icons auswählen und mit der Beschriftung des Toolbar-Eintrags kombinieren.

## Daten und Berechtigungen

Deaktivierung erhält alle Einstellungen und WordPress-Menüs. Deinstallation leert den Updatecache dieses Plugins. Toolbar-Einstellungen bleiben erhalten, sofern die Löschoption für die jeweilige Website oder das Netzwerk nicht aktiviert wurde. Bei physischer Entfernung wird die eigene Entscheidung jedes Netzwerks berücksichtigt. Die gemeinsame Library wird erst beim letzten installierten Host bereinigt, auch deaktivierte Hosts zählen; ihre Löschoption ist unabhängig. Installierte Plugins, Navigationsmenüs und fremde Inhalte bleiben erhalten.

Die Sichtbarkeit des Menüs und die Berechtigung zur Bearbeitung der Quelle sind getrennt. Gemeinsame Multisite-Quellmenüs werden vor unberechtigten Änderungen im Admin, per REST und im Customizer geschützt.
