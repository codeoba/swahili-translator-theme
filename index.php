<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <div class="vp-terminal-wrapper">
        <div class="t-navbar">
            <div class="t-nav-logo">
                <span class="t-icon">📖</span> Pata <strong>Tafsiri ya Kitabu</strong>
            </div>
            <div class="t-nav-links">
                <a href="#">Nyumbani</a>
                <a href="#">Translator</a>
                <a href="#">Sifa</a>
                <a href="#">Bei</a>
                <button class="t-nav-btn">Jaribu Sasa</button>
            </div>
        </div>

        <div class="t-hero">
            <div class="t-hero-icon">📖</div>
            <div class="t-hero-text">
                <h1>Swahili Translator</h1>
                <p>God-Mode Edition by Mohamed Mgaza</p>
            </div>
            <div class="t-badge">Premium Ready</div>
        </div>

        <!-- Section 1: Upload/Input Terminal -->
        <div class="t-card" id="step-1-card">
            <div class="t-step-header">
                <div class="t-step-number">1</div>
                <div>
                    <h2>Pakia au Bandika Maandishi</h2>
                    <p>Pakia faili (PDF, TXT, DOCX, EPUB) au weka maandishi moja kwa moja</p>
                </div>
            </div>

            <div class="t-lang-selector">
                <div class="t-lang-col">
                    <label>📌 Lugha ya awali</label>
                    <select class="t-select" disabled>
                        <option>Detect Language</option>
                    </select>
                </div>
                <div class="t-arrow">→</div>
                <div class="t-lang-col">
                    <label>🎯 Lugha lengwa</label>
                    <select id="target-lang" class="t-select t-select-active">
                        <option value="sw">🇹🇿 Kiswahili</option>
                        <option value="en">🇬🇧 Kiingereza</option>
                        <option value="fr">🇫🇷 Kifaransa</option>
                        <option value="zu">🇿🇦 Kizulu</option>
                        <option value="so">🇸🇴 Kisomali</option>
                    </select>
                </div>
            </div>

            <div class="t-input-area" id="drop-zone">
                <div id="upload-state">
                    <div class="t-folder-icon">📂</div>
                    <p class="t-upload-title" id="file-name-display">Pakia Faili au Text</p>
                    <p class="t-upload-sub">Inasaidia: <strong>PDF, TXT, DOCX, EPUB</strong></p>
                    <button class="t-btn t-btn-outline" id="btn-browse" onclick="document.getElementById('file-input').click();">Chagua Faili</button>
                    <input type="file" id="file-input" accept=".txt,.pdf,.epub,.docx" style="display:none;">
                    
                    <div class="t-divider"><span>au bandika (paste) maandishi</span></div>
                    
                    <!-- Raw Text Input Toggle -->
                    <textarea id="raw-text-input" class="t-textarea" placeholder="Bandika maandishi hapa..."></textarea>

                    <div class="t-divider"><span>⚙️ Extraterrestrial Settings (Chaguzi za Kibingwa)</span></div>
                    <textarea id="custom-glossary" class="t-textarea" style="height: 60px; margin-bottom: 10px;" placeholder="Weka maneno yasitafsiriwe (Mfn: Hogwarts, John Doe) ukiwatenganisha kwa koma..."></textarea>
                    
                    <div style="text-align: left; margin-bottom: 15px;">
                        <label style="color: #e2e8f0; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                            <input type="checkbox" id="enable-analysis" checked style="accent-color: var(--primary); transform: scale(1.2);"> 
                            🧠 Fanya Uchambuzi wa Kitabu (Sentimenti & Wahusika)
                        </label>
                    </div>

                    <div class="t-divider"><span>🌌 God-Mode Settings (Nguvu za Ubinifu)</span></div>
                    <div style="text-align: left; margin-bottom: 15px;">
                        <label style="color: #f59e0b; font-weight: bold; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                            <input type="checkbox" id="enable-multi-agent" checked style="accent-color: #f59e0b; transform: scale(1.2);"> 
                            🤖 Multi-Agent Translation (Kikosi Kazi cha AI 3)
                        </label>
                        <label style="color: #e2e8f0; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                            <input type="checkbox" id="enable-localization" style="accent-color: var(--primary); transform: scale(1.2);"> 
                            🌍 Cultural Localization (Badili Mazingira kuwa Afrika Mashariki)
                        </label>
                        <label style="color: #10b981; font-weight: bold; font-size: 0.9rem; display: flex; flex-direction: column; gap: 5px; margin-top: 15px;">
                            Jinsi Kitabu Kitakavyoonekana (Display Mode):
                            <select id="display-mode" class="t-select" style="max-width: 300px;">
                                <option value="0" selected>Kiswahili Pekee (Lugha Moja)</option>
                                <option value="1">Ndimi Mbili (Original Juu, Tafsiri Chini)</option>
                            </select>
                        </label>
                    </div>
                    <button class="t-btn t-btn-primary" id="btn-translate-raw" style="margin-top:15px; width:100%;">Tafsiri Maandishi</button>
                </div>

                <!-- Progress State -->
                <div id="progress-state" style="display:none;">
                    <div class="t-spinner"></div>
                    <p id="status-text" style="color:#e2e8f0; font-weight:600;">Inachakata...</p>
                    <div class="t-progress-bar">
                        <div class="t-progress-fill" id="progress-bar-fill"></div>
                    </div>
                    <p id="progress-percentage">0%</p>
                </div>
            </div>
        </div>

        <!-- Section 2: Results & Stats Terminal -->
        <div class="t-card" id="step-2-card" style="display:none;">
            <div class="t-success-header">
                <div class="t-check-icon">✓</div>
                <div>
                    <h2>Tafsiri Imekamilika! 🎉</h2>
                    <p>Pitia maandishi yako hapa chini</p>
                </div>
            </div>

            <!-- AI Dashboard Section (Default Hidden until filled) -->
            <div id="ai-analysis-dashboard" class="t-settings-box" style="display:none; border-color: var(--primary); border-left: 4px solid var(--primary);">
                <h4 style="color: var(--primary);">🧠 AI Book Analysis Dashboard</h4>
                <div style="font-size: 0.9rem; margin-top: 10px; color: #cbd5e1; line-height: 1.6;" id="analysis-content">
                    Inasubiri...
                </div>
            </div>

            <div class="t-stats-grid">
                <div class="t-stat-box">
                    <h3 id="stat-orig-words">0</h3>
                    <p>Original Words</p>
                </div>
                <div class="t-stat-box t-stat-active">
                    <h3 id="stat-trans-words">0</h3>
                    <p>Swahili/Target Words</p>
                </div>
                <div class="t-stat-box">
                    <h3 id="stat-pdf-pages">~0</h3>
                    <p>Estimated PDF Pages</p>
                </div>
            </div>

            <div class="t-settings-box">
                <h4>⚙ Mipangilio ya PDF</h4>
                <div class="t-settings-row">
                    <div class="t-setting-col">
                        <label>Font Size</label>
                        <select id="pdf-font-size" class="t-select">
                            <option value="10">10pt</option>
                            <option value="12" selected>12pt</option>
                            <option value="14">14pt</option>
                        </select>
                    </div>
                    <div class="t-setting-col">
                        <label>Theme</label>
                        <select id="pdf-theme" class="t-select">
                            <option value="minimal">Minimal White</option>
                            <option value="vintage" selected>Vintage Cream</option>
                            <option value="dark">Dark Mode</option>
                        </select>
                    </div>
                    <div class="t-setting-col">
                        <label>Size</label>
                        <select id="pdf-size" class="t-select">
                            <option value="A4">A4 Standard</option>
                            <option value="A5">A5 riwaya</option>
                            <option value="KDP_6x9" style="font-weight: bold; color: var(--primary);">Amazon KDP (6x9 in)</option>
                        </select>
                    </div>
                    <div class="t-setting-col">
                        <label>Format</label>
                        <select id="pdf-format-style" class="t-select" disabled>
                            <option value="standard" selected>Standard Layout</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Live Text Editor -->
            <textarea id="translated-result-text" class="t-textarea-result" spellcheck="false"></textarea>
            
            <div class="t-actions">
                <button class="t-btn t-btn-outline" id="btn-reset">🔄 Upya</button>
                <div style="display:flex; gap:10px;">
                    <button class="t-btn t-btn-outline" id="btn-audiobook" style="border-color: #8b5cf6; color: #8b5cf6;">🎙️ Sikiliza Audiobook</button>
                    <button class="t-btn t-btn-success" id="btn-copy">📋 Nakili</button>
                    <button class="t-btn t-btn-primary" id="btn-download-pdf">📄 Pakua PDF</button>
                    <button class="t-btn t-btn-outline" id="btn-generate-video" style="border-color: #ef4444; color: #ef4444; font-weight: bold; animation: pulse 2s infinite;">🎬 Trailer (Tiktok/IG)</button>
                </div>
            </div>
            <p id="pdf-status-msg" style="text-align:right; font-size:12px; margin-top:5px; color:#cbd5e1; display:none;"></p>
        </div>
    </div>

    <!-- Video Trailer Simulation Overlay -->
    <div id="video-sim-overlay" class="t-overlay" style="display:none;">
        <div class="t-overlay-card">
            <div class="t-overlay-header">
                <h3>🎬 AI Video Trailer Generator</h3>
                <button id="btn-close-sim" class="t-close-btn">×</button>
            </div>
            <div class="t-overlay-body">
                <div id="video-sim-stages">
                    <p class="t-sim-step" data-step="1">● Analysing Story context...</p>
                    <p class="t-sim-step" data-step="2">● Drawing cinematic keyframes (SDXL)...</p>
                    <p class="t-sim-step" data-step="3">● Synthesizing AI Voiceover...</p>
                    <p class="t-sim-step" data-step="4">● Final Mastering (MP4)...</p>
                </div>
                
                <div id="video-preview-container" style="display:none;">
                    <div class="t-video-frame-wrapper">
                        <img id="video-frame-display" src="" alt="AI Video Frame">
                        <div class="t-video-overlay-text">STORY TRAILER</div>
                    </div>
                </div>

                <div id="video-sim-footer" style="display:none; margin-top:20px;">
                    <button class="t-btn t-btn-primary" style="width:100%;">📄 Pakua Video Trailer (Full Version Needed)</button>
                    <p style="font-size: 11px; text-align: center; margin-top: 10px; color: var(--text-muted);">Hii ni Demo: Kwenye mfumo kamili, utapokea file la MP4.</p>
                </div>
            </div>
        </div>
    </div>

    <?php get_footer(); ?>

