<?php
// Audio extension, https://github.com/schulle4u/yellow-audio

class YellowAudio {
    const VERSION = "1.0.2";
    public $yellow;            //access to API
    
    // Handle initialisation
    public function onLoad($yellow) {
        $this->yellow = $yellow;
        $this->yellow->system->setDefault("audioDownload", "0");
        $this->yellow->system->setDefault("audioUrlPrefix", "");
        $this->yellow->system->setDefault("audioStyle", "audio");
    }
    
    // Handle page content element
    public function onParseContentElement($page, $name, $text, $attributes, $type) {
        $output = null;
        if ($name=="audio" && ($type=="block" || $type=="inline")) {
            list($url, $caption, $download, $style) = $this->yellow->toolbox->getTextArguments($text);
            if (!preg_match("/^\w+:/", $url)) {
                $url = $this->yellow->system->get("audioUrlPrefix").$url;
            }
            if (!preg_match("/^\w+:/", $url)) {
                $url = $this->yellow->lookup->normaliseUrl(
                    $this->yellow->system->get("coreServerScheme"),
                    $this->yellow->system->get("coreServerAddress"),
                    $this->yellow->system->get("coreServerBase"), $url);
            } else {
                $url = $this->yellow->lookup->normaliseUrl("", "", "", $url);
            }
            if (is_string_empty($caption)) $caption = $this->yellow->language->getTextHtml("audioDescription");
            if (is_string_empty($download)) $download = $this->yellow->system->get("audioDownload");
            if (is_string_empty($style)) $style = $this->yellow->system->get("audioStyle");
            $output = "<div class=\"".htmlspecialchars($style)."\">\n";
            $output .= "<figure>\n";
            $output .= "<audio src=\"".htmlspecialchars($url)."\" controls=\"controls\" preload=\"none\">HTML5 audio not supported.</audio>\n";
            if ($download) $output .= "<p><a href=\"".htmlspecialchars($url)."\">Download</a></p>\n";
            $output .= "<figcaption>".htmlspecialchars($caption)."</figcaption>\n";
            $output .= "</figure>\n";
            $output .= "</div>\n";
        }
        return $output;
    }
}
