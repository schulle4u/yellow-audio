# Audio 1.0.2

HTML5 audio player. Extension for Yellow. Developed by Steffen Schultz.

<p align="center"><img src="screenshot.png" alt="Screenshot"></p>

## How to install an extension

[Download ZIP file](https://github.com/schulle4u/yellow-audio/archive/refs/heads/main.zip) and copy it into your `system/extensions` folder. [Learn more about extensions](https://github.com/annaesvensson/yellow-update).

## How to use the player

Create an `[audio]` shortcut.
 
The following arguments are available, all but the first argument are optional:

`Url` = URL of audio file, e.g. OGG or MP3  
`Caption` = A short description for the audio content  
`Download` = show download link for audio file, 1 or 0  
`Style` = CSS class of player 

## Examples

Embedding a single audio track:

    [audio /media/downloads/demo.mp3]

Embedding a single audio track, different style:

    [audio /media/downloads/episode-47.mp3 - - right]

Embedding a track from an external URL and allow downloading:

    [audio https://wolke.robbenradio.de/podcasts/rt033_yellow.mp3 "Podcast episode about Yellow" 1]

## Settings

The following settings can be configured in file `system/extensions/yellow-system.ini`: 

`AudioDownload` = show download link for audio files, 1 or 0  
`AudioUrlPrefix` = URL prefix for audio files on a CDN  
`AudioStyle` = CSS class to use for the player  
