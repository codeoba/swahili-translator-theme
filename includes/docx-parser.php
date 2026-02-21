<?php
// includes/docx-parser.php

if (!defined('ABSPATH')) {
    exit;
}

class VPDocxParser
{
    public static function extractText($filepath)
    {
        $text = "";
        $zip = new ZipArchive;

        if ($zip->open($filepath) === TRUE) {
            if (($index = $zip->locateName('word/document.xml')) !== false) {
                $data = $zip->getFromIndex($index);
                $zip->close();

                // Add newlines before paragraphs
                $data = str_replace(array('<w:p ', '<w:p>'), "\n<w:p ", $data);
                // Strip all XML tags leaving plain texts
                $text = strip_tags($data);
                $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
            }
            else {
                $zip->close();
            }
        }
        return $text;
    }
}
