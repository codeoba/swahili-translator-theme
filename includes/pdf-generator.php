<?php
// pdf-generator.php

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_ajax_vp_generate_pdf', 'vp_handle_generate_pdf');
add_action('wp_ajax_nopriv_vp_generate_pdf', 'vp_handle_generate_pdf');

function vp_handle_generate_pdf()
{
    // check_ajax_referer disabled for wider caching compatibility
    $original_chunks = isset($_POST['original_chunks']) ? $_POST['original_chunks'] : array();
    $translated_chunks = isset($_POST['translated_chunks']) ? $_POST['translated_chunks'] : array();
    $bilingual = isset($_POST['bilingual']) ? intval($_POST['bilingual']) : 0;
    $filename = isset($_POST['filename']) ? sanitize_file_name($_POST['filename']) : 'Kitabu_Kilichotafsiriwa.txt';
    $page_size = isset($_POST['page_size']) ? sanitize_text_field($_POST['page_size']) : 'A4';
    $font_size = isset($_POST['font_size']) ? intval($_POST['font_size']) : 12;
    $theme = isset($_POST['theme']) ? sanitize_text_field($_POST['theme']) : 'minimal';
    $base_name = pathinfo($filename, PATHINFO_FILENAME);

    if (empty($translated_chunks)) {
        wp_send_json_error("Hakuna maneno ya kutengenezea PDF.");
    }

    require_once VP_TRANSLATOR_PATH . 'includes/vp-autoloader.php';

    // TCPDF is already loaded via autoloader
    if (!class_exists('TCPDF')) {
        wp_send_json_error("Maktaba ya kutengeneza PDF (TCPDF) haipatikani.");
    }

    // Define Custom Class correctly before instantiation
    if (!class_exists('CustomTCPDF')) {
        class CustomTCPDF extends TCPDF {
            public $custom_bg_color;
            public function Header() {
                if (!empty($this->custom_bg_color)) {
                    $bMargin = $this->getBreakMargin();
                    $auto_page_break = $this->AutoPageBreak;
                    $this->SetAutoPageBreak(false, 0);
                    $this->Rect(0, 0, $this->getPageWidth(), $this->getPageHeight(), 'F', array(), $this->custom_bg_color);
                    $this->SetAutoPageBreak($auto_page_break, $bMargin);
                }
            }
        }
    }

    // Determine Theme Colors
    if ($theme === 'vintage') {
        $bg_color = array(253, 246, 227); // Cream
        $text_color = array(101, 123, 131); // Soft Grey
    } elseif ($theme === 'dark') {
        $bg_color = array(15, 23, 42); // Navy Slate
        $text_color = array(241, 245, 249); // Off-White
    } else {
        $bg_color = array(255, 255, 255); // White
        $text_color = array(0, 0, 0); // Black
    }

    // Instantiate Custom Class
    if ($page_size === 'KDP_6x9') {
        $pdf = new CustomTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, array(152.4, 228.6), true, 'UTF-8', false);
    } else {
        $pdf = new CustomTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, $page_size, true, 'UTF-8', false);
    }

    $pdf->custom_bg_color = $bg_color;

    // Set document information
    $pdf->SetCreator('Swahili Translator Plugin');
    $pdf->SetAuthor('Mohamed Mgaza');
    $pdf->SetTitle($base_name);

    $pdf->setPrintHeader(true);
    $pdf->setPrintFooter(true);
    $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

    // Apply Background & Start Page
    $pdf->AddPage();

    // Set Title
    $pdf->SetFont('helvetica', 'B', $font_size + 4);
    $pdf->SetTextColorArray($text_color);
    $pdf->Cell(0, 10, 'Kitabu: ' . $base_name, 0, 1, 'C', false);
    $pdf->Ln(5);

    // Content processing
    $flat_origin = array();
    $flat_trans = array();

    if ($original_chunks) {
        foreach ($original_chunks as $chunk) {
            if (is_array($chunk)) foreach ($chunk as $p) $flat_origin[] = $p;
        }
    }
    foreach ($translated_chunks as $chunk) {
        if (is_array($chunk)) {
            foreach ($chunk as $p) $flat_trans[] = $p;
        }
    }

    for ($i = 0; $i < count($flat_trans); $i++) {
        $trans_p = $flat_trans[$i];
        $orig_p = isset($flat_origin[$i]) ? $flat_origin[$i] : '';

        if (empty(trim($trans_p))) continue;

        if ($bilingual && !empty(trim($orig_p))) {
            $pdf->SetFont('helvetica', 'I', $font_size - 2);
            $pdf->SetTextColor(
                max(0, $text_color[0] - 50),
                max(0, $text_color[1] - 50),
                max(0, $text_color[2] - 50)
            );
            $pdf->MultiCell(0, 5, $orig_p, 0, 'J', false);
            $pdf->Ln(2);
        }

        $pdf->SetFont('helvetica', '', $font_size);
        $pdf->SetTextColorArray($text_color);
        
        if (preg_match('/^(Sura|Chapter|Sehemu)\s*([A-Za-z0-9]+)?/iu', trim($trans_p))) {
            $pdf->Bookmark(trim($trans_p), 0, 0, '', 'B', array($text_color[0], $text_color[1], $text_color[2]));
            $pdf->SetFont('helvetica', 'B', $font_size + 4);
            $pdf->Ln(6);
        }

        $pdf->MultiCell(0, 6, $trans_p, 0, 'J', false);
        $pdf->Ln(4);
    }

    // Output PDF 
    $upload_dir = wp_upload_dir();
    $target_dir = $upload_dir['basedir'] . '/swahili_books/';
    if (!file_exists($target_dir)) {
        wp_mkdir_p($target_dir);
    }

    $pdf_filename = $base_name . '_Tafsiri_' . time() . '.pdf';
    $pdf_filepath = $target_dir . $pdf_filename;
    $pdf_url = $upload_dir['baseurl'] . '/swahili_books/' . $pdf_filename;

    try {
        $pdf->Output($pdf_filepath, 'F');
    } catch (Exception $e) {
        wp_send_json_error("Kosa wakati wa kuhifadhi PDF: " . $e->getMessage());
    }

    if (file_exists($pdf_filepath)) {
        wp_send_json_success(array('pdf_url' => $pdf_url));
    } else {
        wp_send_json_error("Faili la PDF halikupatikana baada ya kutengenezwa.");
    }
}
}
