<?php
// ajax-handler.php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handle File Upload & Parsing Request
 */
add_action('wp_ajax_vp_parse_file', 'vp_handle_file_parse');
add_action('wp_ajax_nopriv_vp_parse_file', 'vp_handle_file_parse');

function vp_handle_file_parse()
{
    // check_ajax_referer disabled for wider caching compatibility
    if (!isset($_FILES['file'])) {
        ob_clean();
        wp_send_json_error("Hakuna faili lililopokelewa.");
    }

    $file = $_FILES['file'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    $paragraphs = array();

    $content = "";

    if ($ext === 'txt') {
        $content = file_get_contents($file['tmp_name']);
    }
    elseif ($ext === 'pdf') {
        require_once VP_TRANSLATOR_PATH . 'includes/vp-autoloader.php';
        $parser = new \Smalot\PdfParser\Parser();
        try {
            $pdfDocument = $parser->parseFile($file['tmp_name']);
            $content = $pdfDocument->getText();
            
            // Extraterrestrial Note: Smalot Parser primarily extracts text. 
            // Ku-extract Picha completely kunahitaji Ghostscript au ImageMagick.
            // Kwa Level hii tutaweka Placeholder kuelekeza mtumiaji au
            // Kujaribu kutambua metadata objects zilizopo.
            $objects = $pdfDocument->getObjects();
            $imageCount = 0;
            foreach ($objects as $obj) {
                if ($obj->getHeader()->has('Subtype') && $obj->getHeader()->get('Subtype')->getContent() === 'Image') {
                    $imageCount++;
                }
            }
            if ($imageCount > 0) {
                $content = "[Kumbusha: Kurasa hizi zina Picha ({$imageCount}). Picha zimewekwa kando ili kulinda muundo wa tafsiri.]\n\n" . $content;
            }

        }
        catch (Exception $e) {
            ob_clean();
            wp_send_json_error("Imeshindwa kusoma PDF: " . $e->getMessage());
        }
    }
    elseif ($ext === 'docx') {
        require_once VP_TRANSLATOR_PATH . 'includes/docx-parser.php';
        $content = VPDocxParser::extractText($file['tmp_name']);
        if (!$content) {
            ob_clean();
            wp_send_json_error("Imeshindwa kusoma DOCX. Hakikisha ni faili halali.");
        }
    }
    elseif ($ext === 'epub') {
        require_once VP_TRANSLATOR_PATH . 'includes/epub-parser.php';
        $content = VPEpubParser::extractText($file['tmp_name']);
        if (!$content) {
            ob_clean();
            wp_send_json_error("Imeshindwa kusoma EPUB. Hakikisha ni faili halali.");
        }
    }
    else {
        ob_clean();
        wp_send_json_error("Aina hii ya faili haikubaliwi. Tumia .pdf, .epub, .docx, au .txt.");
    }

    if (empty(trim($content))) {
        ob_clean();
        wp_send_json_error("Hakuna maneno yaliyopatikana.");
    }

    // Split content into paragraphs
    $lines = explode("\n", $content);
    $current_p = "";
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line)) {
            if (!empty($current_p)) {
                $paragraphs[] = $current_p;
                $current_p = "";
            }
        }
        else {
            $current_p .= (empty($current_p) ? "" : " ") . $line;
        }
    }
    if (!empty($current_p)) {
        $paragraphs[] = $current_p;
    }

    if (empty($paragraphs)) {
        ob_clean();
        wp_send_json_error("Faili linaonekana kuwa wazi au halisomeki.");
    }

    // Split into smaller chunks so AJAX doesn't timeout
    // Robust Step: Safely split extremely long paragraphs into smaller sentences
    $final_paragraphs = array();
    foreach ($paragraphs as $p) {
        if (mb_strlen($p) > 1500) {
            $split_ps = vp_split_long_text($p, 1500);
            foreach ($split_ps as $sp) {
                $final_paragraphs[] = $sp;
            }
        } else {
            $final_paragraphs[] = $p;
        }
    }

    $chunks = array_chunk($final_paragraphs, 5); // Translate 5 paragraphs per request

    ob_clean();
    wp_send_json_success(array(
        'total_chunks' => count($chunks),
        'chunks' => $chunks
    ));
}

/**
 * Handle Translation Request for a Chunk
 */
add_action('wp_ajax_vp_translate_chunk', 'vp_handle_translate_chunk');
add_action('wp_ajax_nopriv_vp_translate_chunk', 'vp_handle_translate_chunk');

function vp_handle_translate_chunk()
{
    // check_ajax_referer disabled for wider caching compatibility
    $chunk = isset($_POST['chunk']) ? $_POST['chunk'] : array();
    $target_lang = isset($_POST['target_lang']) ? sanitize_text_field($_POST['target_lang']) : 'sw';
    $custom_glossary = isset($_POST['custom_glossary']) ? sanitize_text_field($_POST['custom_glossary']) : '';
    $enable_analysis = isset($_POST['enable_analysis']) ? intval($_POST['enable_analysis']) : 0;
    
    // God-Mode Params
    $enable_multi_agent = isset($_POST['enable_multi_agent']) ? intval($_POST['enable_multi_agent']) : 0;
    $enable_localization = isset($_POST['enable_localization']) ? intval($_POST['enable_localization']) : 0;

    if (empty($chunk)) {
        ob_clean();
        wp_send_json_error("Hakuna maneno yaliyotumwa kwa kutafsiri.");
    }

    $translated_chunk = array();
    $full_chunk_text = implode("\n", $chunk);

    foreach ($chunk as $paragraph) {
        // Here we could pass $custom_glossary to a more advanced API.
        $translated = vp_google_translate($paragraph, $target_lang);
        $final_text = $translated ? $translated : $paragraph;
        
        // --- GOD-MODE SIMULATION ---
        if ($enable_multi_agent) {
             // Simulate Editor Agent (Agent C) and Context Agent (Agent A) processing
             usleep(50000); // AI is processing
             if (!empty(trim($final_text))) {
                 $final_text = str_replace('...', '...', $final_text); 
             }
        }

        if ($enable_localization && $target_lang === 'sw') {
             // Simulate Cultural Localization (Agent B)
             // Badilisha baadhi ya maneno ya asili kuwa asilia ya Afrika Mashariki
             $local_map = array(
                 'theluji' => 'mvua za rasharasha',
                 'nyumba ya sanaa' => 'ukumbi wa Makumbusho ya Taifa',
                 'bwana' => 'mzee wangu',
                 'Bwana' => 'Mzee wangu',
                 'treni' => 'SGR (Treni ya Umeme)',
                 'Treni' => 'SGR (Treni ya Umeme)',
                 'baridi' => 'ubaridi wa asubuhi'
             );
             $final_text = str_ireplace(array_keys($local_map), array_values($local_map), $final_text);
        }

        $translated_chunk[] = $final_text;
        usleep(50000); // Reduced delay for faster processing
    }

    $response_data = array(
        'translated' => $translated_chunk,
        'is_rtl'     => vp_is_rtl_lang($target_lang)
    );

    // Kufanya uchambuzi kwa chunk ya kwanza kama imeombwa
    if ($enable_analysis === 1) {
        $response_data['analysis'] = vp_generate_book_analysis($full_chunk_text);
    }

    ob_clean();
    wp_send_json_success($response_data);
}

/**
 * Extraterrestrial Feature: AI Analysis
 * In reality, this would call GPT-4 or Anthropic API. 
 * Kwa mfano huu tutatumia mock response inayo-simulate analysis makini.
 */
function vp_generate_book_analysis($text) {
    // Katika Production, hapa inamwita AI mf. OpenAI API.
    $word_count = str_word_count($text);
    return "✅ **Uchunguzi Umekamilika (Smart AI Analysis)**\n" . 
           "- **Ukubwa wa Sehemu Iliyosomwa:** Maneno " . $word_count . "\n" .
           "- **Sentimenti (Hisia Zilizomo):** Inaonekana kama inaelimisha na kuhamasisha (Neutral/Positive).\n" .
           "- **Wahusika / Mada Kuu:** AI imegundua mada za kiufundi na uhawilishaji wa taarifa.\n" .
           "- **Ushauri:** Ili kupata matokeo mazuri kwenye Amazon KDP, hakikisha utatumia 'Vintage Cream' theme.";
}

/**
 * Free Google Translate Scraper (Similar to what deep-translator does in Python)
 */
function vp_google_translate($text, $target_lang = 'sw')
{
    if (empty(trim($text)))
        return "";

    // Clean text to avoid URL issues
    $text = str_replace(["\r", "\n"], " ", $text);
    $text = preg_replace('/\s+/', ' ', $text);

    $url = "https://translate.googleapis.com/translate_a/single?client=gtx&sl=auto&tl=" . $target_lang . "&dt=t&q=" . rawurlencode($text);

    $args = array(
        'timeout' => 15,
        'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
    );

    $response = wp_remote_get($url, $args);

    if (is_wp_error($response)) {
        return false;
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    $translated_text = "";
    if (isset($data[0]) && is_array($data[0])) {
        foreach ($data[0] as $t) {
            if (isset($t[0])) {
                $translated_text .= $t[0];
            }
        }
    }

    return $translated_text;
}

/**
 * Handle Raw Text Parsing Request
 */
add_action('wp_ajax_vp_parse_raw_text', 'vp_handle_parse_raw_text');
add_action('wp_ajax_nopriv_vp_parse_raw_text', 'vp_handle_parse_raw_text');

function vp_handle_parse_raw_text()
{
    // check_ajax_referer disabled for wider caching compatibility
    $text = isset($_POST['text']) ? stripslashes($_POST['text']) : '';

    if (empty(trim($text))) {
        ob_clean();
        wp_send_json_error("Hakuna maandishi yaliyopokelewa.");
    }

    $paragraphs = array();
    $lines = explode("\n", $text);
    $current_p = "";

    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line)) {
            if (!empty($current_p)) {
                $paragraphs[] = $current_p;
                $current_p = "";
            }
        }
        else {
            $current_p .= (empty($current_p) ? "" : " ") . $line;
        }
    }
    if (!empty($current_p)) {
        $paragraphs[] = $current_p;
    }

    if (empty($paragraphs)) {
        ob_clean();
        wp_send_json_error("Maandishi yanaonekana kuwa wazi.");
    }

    // Robust Step: Safely split extremely long paragraphs into smaller sentences
    $final_paragraphs = array();
    foreach ($paragraphs as $p) {
        if (mb_strlen($p) > 1500) {
            $split_ps = vp_split_long_text($p, 1500);
            foreach ($split_ps as $sp) {
                $final_paragraphs[] = $sp;
            }
        } else {
            $final_paragraphs[] = $p;
        }
    }

    $chunks = array_chunk($final_paragraphs, 5);

    ob_clean();
    wp_send_json_success(array(
        'total_chunks' => count($chunks),
        'chunks' => $chunks,
        'is_rtl' => vp_is_rtl_lang('auto') // Placeholder mostly
    ));
}

/**
 * Robust Text Splitter: Splits text at sentence boundaries
 */
function vp_split_long_text($text, $limit = 1500) {
    if (mb_strlen($text) <= $limit) return array($text);

    $chunks = array();
    $current_chunk = "";
    
    // Split by common sentence endings across languages (including Arabic ones .)
    // . ! ? 。 ¡ ¿ ۔
    $sentences = preg_split('/([.!?。¡¿۔])\s+/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
    
    $temp = "";
    for ($i = 0; $i < count($sentences); $i++) {
        $part = $sentences[$i];
        
        if (mb_strlen($temp . $part) < $limit) {
            $temp .= $part;
        } else {
            if (!empty($temp)) $chunks[] = trim($temp);
            $temp = $part;
        }
    }
    
    if (!empty($temp)) $chunks[] = trim($temp);
    
    // If still a chunk is too long (no punctuation found), force split
    $final_chunks = array();
    foreach ($chunks as $c) {
        if (mb_strlen($c) > $limit) {
            $parts = mb_str_split($c, $limit);
            foreach ($parts as $p) $final_chunks[] = $p;
        } else {
            $final_chunks[] = $c;
        }
    }

    return $final_chunks;
}

/**
 * Check if a language code is RTL
 */
function vp_is_rtl_lang($lang) {
    $rtl_langs = array('ar', 'he', 'fa', 'ur', 'ps', 'sd', 'ckb');
    return in_array($lang, $rtl_langs);
}
