<?php
// includes/vp-autoloader.php

if (!defined('ABSPATH')) {
    exit;
}

// 1. Smalot PdfParser Autoloader
function vp_translator_autoloader($class)
{
    $prefix = 'Smalot\\PdfParser\\';
    $base_dir = VP_TRANSLATOR_PATH . 'vendor/pdfparser/src/Smalot/PdfParser/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) === 0) {
        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    }
}
spl_autoload_register('vp_translator_autoloader');

// 2. TCPDF Manual Inclusion
if (!class_exists('TCPDF')) {
    $tcpdf_path = VP_TRANSLATOR_PATH . 'vendor/tcpdf/tcpdf.php';
    if (file_exists($tcpdf_path)) {
        require_once $tcpdf_path;
    }
}
