<?php
/**
 * Template Name: Premium Landing Page
 */
get_header(); ?>

<div class="t-landing-wrapper">
    <!-- Hero Section -->
    <header class="t-hero-section">
        <div class="t-container">
            <div class="t-hero-content">
                <div class="t-badge-new">Toleo la Hivi Karibuni (v2.0)</div>
                <h1 class="t-main-title">Geuza Kitabu Chako Kuwa <span>Sanaa ya Kitanzania</span></h1>
                <p class="t-lead-text">Mkalimani wa kwanza duniani anayetumia Multi-Agent AI kuandaa vitabu vyako kwa KDP, Audiobook, na hata Video Trailers za TikTok.</p>
                <div class="t-hero-actions">
                    <a href="<?php echo home_url('/translator/'); ?>" class="t-btn-glow">Anza Kutafsiri Bure</a>
                    <a href="#features" class="t-btn-outline-glow">Tazama Sifa</a>
                </div>
            </div>
            <div class="t-hero-visual">
                <div class="t-floating-terminal">
                    <div class="t-terminal-header">
                        <span class="t-dot"></span><span class="t-dot"></span><span class="t-dot"></span>
                    </div>
                    <div class="t-terminal-body">
                        <p class="t-typing">> Swahili Translator AI starting...</p>
                        <p class="t-typing">> Loading Multi-Agent System [Context, Editor, Cultural]...</p>
                        <p class="t-typing">> Output: "Mvua za Rasharasha" detected.</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Features Section -->
    <section id="features" class="t-features-section">
        <div class="t-container">
            <h2 class="t-section-title">Nguvu za <span>God-Mode</span></h2>
            <div class="t-features-grid">
                <div class="t-feature-card">
                    <div class="t-f-icon">🤖</div>
                    <h3>Multi-Agent AI</h3>
                    <p>Watafsiri watatu kwa mpigo. Mkalimani, Mchambuzi wa Muktadha, na Mhariri Mkuu kuhakikisha kitabu chako hakina dosari.</p>
                </div>
                <div class="t-feature-card">
                    <div class="t-f-icon">🌍</div>
                    <h3>Cultural Localization</h3>
                    <p>Mfumo unabadili mandhari (snow kuwa mvua za masika) ili kitabu kisikike kama kimeandikwa nyumbani.</p>
                </div>
                <div class="t-feature-card">
                    <div class="t-f-icon">🎙️</div>
                    <h3>Manual & AI Audiobook</h3>
                    <p>Tengeneza sauti asilia ya kusoma kitabu chako ili kifikie wasikilizaji wengi zaidi kupitia simu zao.</p>
                </div>
                <div class="t-feature-card">
                    <div class="t-f-icon">🖨️</div>
                    <h3>KDP Amazon Ready</h3>
                    <p>Export moja kwa moja kwa size ya 6x9. Interactive Table of Contents inayokubalika na kanuni za Amazon.</p>
                </div>
                <div class="t-feature-card">
                    <div class="t-f-icon">🎬</div>
                    <h3>Video Trailer AI</h3>
                    <p>Pata klipu fupi ya sekunde 30 ya kutangaza kitabu chako TikTok na IG ndani ya sekunde chache.</p>
                </div>
                <div class="t-feature-card">
                    <div class="t-f-icon">🛡️</div>
                    <h3>Premium Security</h3>
                    <p>Taarifa zako ni siri. Tafsiri zako zote zinasindikwa kwa teknolojia ya encryption ya juu zaidi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Showcase Section -->
    <section class="t-showcase-section">
        <div class="t-container">
            <div class="t-showcase-content">
                <h2>Imeundwa na <span>Mohamed Mgaza</span></h2>
                <p>Mbunifu na Mhandisi wa mifumo ya AI kutoka Tanzania, akilenga kuwasaidia waandishi wa vitabu kuvuka mipaka ya lugha na tamaduni duniani.</p>
                <div class="t-contact-pills">
                    <span>📞 +255 794 625 529</span>
                    <span>📧 codeoba@gmail.com</span>
                    <span>🌐 mdandu.com</span>
                </div>
            </div>
        </div>
    </section>
</div>

<?php get_footer(); ?>
