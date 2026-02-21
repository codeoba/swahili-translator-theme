<?php
// epub-parser.php

class VPEpubParser
{
    public static function extractText($filepath)
    {
        $text = "";

        $zip = new ZipArchive;
        if ($zip->open($filepath) === TRUE) {
            $html_files = array();

            // Find HTML/XHTML files within the epub
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $filename = $zip->getNameIndex($i);
                if (preg_match("/\.(html|xhtml|htm)$/i", $filename)) {
                    $html_files[] = $filename;
                }
            }

            // Sort files so chapters are roughly in order
            sort($html_files);

            foreach ($html_files as $html_file) {
                $content = $zip->getFromName($html_file);

                // Strip tags to get plain text
                $plain = strip_tags($content);

                // Decode HTML entities
                $plain = html_entity_decode($plain, ENT_QUOTES, 'UTF-8');

                // Remove extra whitespace
                $plain = preg_replace('/\s+/', ' ', $plain);
                $plain = trim($plain);

                if (!empty($plain)) {
                    $text .= $plain . "\n\n";
                }
            }

            $zip->close();
            return $text;
        }
        else {
            return false;
        }
    }
}
