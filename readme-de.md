# Audio 1.0.2

HTML5-Audio-Player. Erweiterung für Yellow. Entwickelt von steffen Schultz.

<p align="center"><img src="screenshot.png" alt="Bildschirmfoto"></p>

## Wie man eine Erweiterung installiert

[ZIP-Datei herunterladen](https://github.com/schulle4u/yellow-audio/archive/refs/heads/main.zip) und in dein `system/extensions`-Verzeichnis kopieren. [Weitere Informationen zu Erweiterungen](https://github.com/annaesvensson/yellow-update/tree/main/README-de.md).

## Wie man den Player verwendet

Erstelle eine `[audio]`-Abkürzung.
 
Die folgenden Argumente sind verfügbar, mit Ausnahme des ersten Arguments sind alle Angaben optional:

`Url` = URL zur Audiodatei, z. B. OGG oder MP3  
`Caption` = Eine kurze Beschreibung des Audioinhalts  
`Download` = Zeige einen Download-Link für die Audiodatei, 1 oder 0  
`Style` = CSS-Klasse für den Player 

## Beispiele

Eine einzelne Audiodatei einbetten:

    [audio /media/downloads/demo.mp3]

Eine einzelne Audiodatei einbetten, Stil anpassen:

    [audio /media/downloads/episode-47.mp3 - - right]

Audiodatei von einer externen URL abrufen und Downloads erlauben: 

    [audio https://wolke.robbenradio.de/podcasts/rt033_yellow.mp3 "Podcastepisode über Yellow" 1]

## Einstellungen

Die folgenden Einstellungen können in der Datei `system/extensions/yellow-system.ini` vorgenommen werden:

`AudioDownload` = Zeige einen Download-Link für Audiodateien, 1 oder 0  
`AudioUrlPrefix` = URL-Präfix für Audiodateien auf einem CDN  
`AudioStyle` = CSS-Klasse für den Player  
