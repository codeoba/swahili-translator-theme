jQuery(document).ready(function ($) {
    // UI Elements - Step 1
    const fileInput = $('#file-input');
    const dropZone = $('#drop-zone');
    const uploadTitle = $('#file-name-display');
    const rawTextInput = $('#raw-text-input');
    const btnTranslateRaw = $('#btn-translate-raw');
    const targetLangSelect = $('#target-lang');

    // UI Elements - Progress
    const uploadState = $('#upload-state');
    const progressState = $('#progress-state');
    const progressBarFill = $('#progress-bar-fill');
    const progressPercentage = $('#progress-percentage');
    const statusText = $('#status-text');

    // UI Elements - Step 2 (Results)
    const step1Card = $('#step-1-card');
    const step2Card = $('#step-2-card');
    const statOrigWords = $('#stat-orig-words');
    const statTransWords = $('#stat-trans-words');
    const statPdfPages = $('#stat-pdf-pages');
    const resultTextarea = $('#translated-result-text');

    const btnReset = $('#btn-reset');
    const btnCopy = $('#btn-copy');
    const btnDownloadPdf = $('#btn-download-pdf');
    const pdfStatusMsg = $('#pdf-status-msg');

    // PDF Settings
    const pdfFontSize = $('#pdf-font-size');
    const pdfTheme = $('#pdf-theme');
    const pdfSize = $('#pdf-size');
    const displayMode = $('#display-mode');

    let selectedFile = null;
    let originalTextContent = "";
    let translatedTextContent = "";
    let globalOriginalParagraphs = [];
    let globalTranslatedParagraphs = [];
    let isRtlContent = false;

    // ----------------------------------------------------
    // STEP 1: EVENT LISTENERS (UPLOAD OR TEXT)
    // ----------------------------------------------------

    dropZone.on('dragover', function (e) {
        e.preventDefault();
        dropZone.addClass('dragover');
    });

    dropZone.on('dragleave', function (e) {
        e.preventDefault();
        dropZone.removeClass('dragover');
    });

    dropZone.on('drop', function (e) {
        e.preventDefault();
        dropZone.removeClass('dragover');
        if (e.originalEvent.dataTransfer.files.length) {
            handleFileSelection(e.originalEvent.dataTransfer.files[0]);
        }
    });

    fileInput.on('change', function () {
        if (this.files.length) {
            handleFileSelection(this.files[0]);
        }
    });

    function handleFileSelection(file) {
        selectedFile = file;
        uploadTitle.text(file.name);
        rawTextInput.val(''); // Clear text input if file selected
        startProcess(true);
    }

    btnTranslateRaw.on('click', function () {
        if (rawTextInput.val().trim() !== "") {
            selectedFile = null;
            uploadTitle.text("Maandishi ya Kupakia");
            startProcess(false);
        } else {
            alert("Tafadhali weka maandishi au pakia faili.");
        }
    });

    // ----------------------------------------------------
    // STEP 2: PROCESSING (PARSE & TRANSLATE)
    // ----------------------------------------------------

    function startProcess(isFile) {
        uploadState.hide();
        progressState.show();
        updateProgress(5, "Inaanza...");

        globalOriginalParagraphs = [];
        globalTranslatedParagraphs = [];

        const formData = new FormData();
        formData.append('nonce', vpTranslatorArgs.nonce);

        // Extraterrestrial Additions
        const customGlossary = $('#custom-glossary').val();
        const enableAnalysis = $('#enable-analysis').is(':checked') ? 1 : 0;
        const enableMultiAgent = $('#enable-multi-agent').is(':checked') ? 1 : 0;
        const enableLocalization = $('#enable-localization').is(':checked') ? 1 : 0;

        formData.append('custom_glossary', customGlossary);
        formData.append('enable_analysis', enableAnalysis);
        formData.append('enable_multi_agent', enableMultiAgent);
        formData.append('enable_localization', enableLocalization);

        if (isFile) {
            formData.append('action', 'vp_parse_file');
            formData.append('file', selectedFile);

            $.ajax({
                url: vpTranslatorArgs.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    if (res.success) {
                        originalTextContent = res.data.raw_text || "";
                        handleChunkTranslation(res.data.chunks, res.data.total_chunks, customGlossary, enableAnalysis, enableMultiAgent, enableLocalization);
                    } else {
                        showError(res.data || "Imeshindwa kusoma faili.");
                    }
                },
                error: function () {
                    showError("Imeshindwa kufanya mawasiliano (Parse).");
                }
            });
        } else {
            // Raw text handling via AJAX
            formData.append('action', 'vp_parse_raw_text');
            formData.append('text', rawTextInput.val());

            $.ajax({
                url: vpTranslatorArgs.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    if (res.success) {
                        originalTextContent = rawTextInput.val();
                        handleChunkTranslation(res.data.chunks, res.data.total_chunks, customGlossary, enableAnalysis, enableMultiAgent, enableLocalization);
                    } else {
                        showError(res.data || "Imeshindwa kusoma maandishi.");
                    }
                },
                error: function () {
                    showError("Imeshindwa kufanya mawasiliano (Parse Text).");
                }
            });
        }
    }

    function handleChunkTranslation(chunks, totalChunks, customGlossary, enableAnalysis, enableMultiAgent, enableLocalization) {
        let currentIndex = 0;
        let allTranslatedParagraphs = [];
        const targetLang = targetLangSelect.val() || 'sw';

        function translateNextChunk() {
            if (currentIndex >= totalChunks) {
                translatedTextContent = allTranslatedParagraphs.join("\n\n");
                showResultsTerminal();
                return;
            }

            let progress = 10 + Math.round((currentIndex / totalChunks) * 90);
            updateProgress(progress, `Inatafsiri... (${currentIndex + 1}/${totalChunks})`);

            $.ajax({
                url: vpTranslatorArgs.ajax_url,
                type: 'POST',
                data: {
                    action: 'vp_translate_chunk',
                    nonce: vpTranslatorArgs.nonce,
                    chunk: chunks[currentIndex],
                    target_lang: targetLang,
                    custom_glossary: customGlossary,
                    enable_analysis: (currentIndex === 0) ? enableAnalysis : 0, // Omba uchambuzi chunk ya kwanza tu
                    enable_multi_agent: enableMultiAgent,
                    enable_localization: enableLocalization
                },
                success: function (res) {
                    if (res.success) {
                        globalOriginalParagraphs = globalOriginalParagraphs.concat(chunks[currentIndex]);
                        globalTranslatedParagraphs = globalTranslatedParagraphs.concat(res.data.translated);

                        // Kama kuna matokeo ya AI Analysis kwenye chunk ya kwanza
                        if (currentIndex === 0 && res.data.analysis) {
                            $('#ai-analysis-dashboard').show();
                            $('#analysis-content').html(res.data.analysis.replace(/\n/g, '<br>'));
                        }

                        if (res.data.is_rtl) {
                            isRtlContent = true;
                        }

                        currentIndex++;
                        translateNextChunk();
                    } else {
                        showError("Tafsiri imefeli kwenye hatua ya " + (currentIndex + 1));
                    }
                },
                error: function () {
                    showError("Imeshindwa kuwasiliana na server wakati wa kutafsiri.");
                }
            });
        }

        translateNextChunk();
    }

    // ----------------------------------------------------
    // STEP 3: SHOW RESULTS & LIVE EDITOR
    // ----------------------------------------------------

    function showResultsTerminal() {
        step1Card.slideUp();
        step2Card.slideDown();

        // Calculate Stats
        const origWordCount = originalTextContent.trim() ? originalTextContent.trim().split(/\s+/).length : 0;
        const transWordCount = translatedTextContent.trim() ? translatedTextContent.trim().split(/\s+/).length : 0;

        // Rough estimate: ~250 words per page
        const estimatedPages = Math.max(1, Math.ceil(transWordCount / 250));

        // Animate numbers
        animateValue(statOrigWords, 0, origWordCount, 1000);
        animateValue(statTransWords, 0, transWordCount, 1000);
        statPdfPages.text('~' + estimatedPages);

        // Populate Textarea using the new Display Mode
        updateTextareaDisplay();
    }

    // Live display toggle
    displayMode.on('change', updateTextareaDisplay);

    function updateTextareaDisplay() {
        if (displayMode.val() === '1') {
            let combined = [];
            for (let i = 0; i < globalTranslatedParagraphs.length; i++) {
                if (globalOriginalParagraphs[i] && globalOriginalParagraphs[i].trim()) {
                    combined.push(globalOriginalParagraphs[i]);
                }
                if (globalTranslatedParagraphs[i] && globalTranslatedParagraphs[i].trim()) {
                    // Tofautisha kidogo kwa jicho japo inaweza asibaki kwenye raw text sana
                    combined.push(globalTranslatedParagraphs[i]);
                }
            }
            translatedTextContent = combined.join('\n\n');
        } else {
            translatedTextContent = globalTranslatedParagraphs.join('\n\n');
        }

        resultTextarea.val(translatedTextContent);

        if (isRtlContent) {
            resultTextarea.addClass('rtl-mode').attr('dir', 'rtl');
        } else {
            resultTextarea.removeClass('rtl-mode').attr('dir', 'ltr');
        }

        applyThemePreview();
    }

    // PDF Preview Theme Handling
    pdfTheme.on('change', applyThemePreview);
    pdfFontSize.on('change', applyThemePreview);

    function applyThemePreview() {
        const theme = pdfTheme.val();
        const fSize = pdfFontSize.val() + 'pt';

        resultTextarea.css('font-size', fSize);

        if (theme === 'vintage') {
            resultTextarea.css({ 'background-color': '#fdf6e3', 'color': '#657b83' });
        } else if (theme === 'dark') {
            resultTextarea.css({ 'background-color': '#0f172a', 'color': '#f1f5f9' });
        } else {
            resultTextarea.css({ 'background-color': '#ffffff', 'color': '#111827' });
        }
    }

    // ----------------------------------------------------
    // STEP 4: PDF GENERATION, AUDIOBOOK & ACTIONS
    // ----------------------------------------------------

    let synth = window.speechSynthesis;

    $('#btn-audiobook').on('click', function () {
        if (!synth) {
            alert("Kivinjari chako hakikubali Mfumo wa Sauti (TTS).");
            return;
        }

        if (synth.speaking) {
            if (synth.paused) {
                synth.resume();
                $(this).html('⏸️ Sitisha Audiobook');
            } else {
                synth.pause();
                $(this).html('▶️ Endelea Kusikiliza');
            }
        } else {
            const textToSpeak = resultTextarea.val();
            if (!textToSpeak.trim()) return;

            const utterance = new SpeechSynthesisUtterance(textToSpeak);
            // Default to Swahili Kenyan/Tanzanian voice if available, else fallback
            utterance.lang = (targetLangSelect.val() === 'en') ? 'en-US' : 'sw-KE';
            utterance.rate = 0.9; // Spidi nzuri ya usomaji wa Kitabu

            utterance.onend = function () {
                $('#btn-audiobook').html('🎙️ Sikiliza Audiobook');
            };

            utterance.onerror = function (e) {
                console.error("Audiobook Error: ", e);
                $('#btn-audiobook').html('🎙️ Sikiliza Audiobook');
            };

            synth.speak(utterance);
            $(this).html('⏸️ Sitisha Audiobook');
        }
    });

    $('#btn-generate-video').on('click', function () {
        const overlay = $('#video-sim-overlay');
        const steps = $('.t-sim-step');
        const preview = $('#video-preview-container');
        const frameDisplay = $('#video-frame-display');
        const footer = $('#video-sim-footer');
        const closeBtn = $('#btn-close-sim');

        // Reset
        overlay.show();
        steps.removeClass('step-active step-done');
        preview.hide();
        footer.hide();

        const frames = [
            vpTranslatorArgs.theme_url + 'assets/video-sim/frame1.png',
            vpTranslatorArgs.theme_url + 'assets/video-sim/frame2.png',
            vpTranslatorArgs.theme_url + 'assets/video-sim/frame3.png',
        ];

        function runStep(index, callback) {
            if (index >= steps.length) {
                if (callback) callback();
                return;
            }

            const step = $(steps[index]);
            step.addClass('step-active');

            setTimeout(() => {
                step.removeClass('step-active').addClass('step-done');

                // Show frames when drawing
                if (index === 1) {
                    preview.fadeIn();
                    let fIdx = 0;
                    const interval = setInterval(() => {
                        frameDisplay.attr('src', frames[fIdx]);
                        fIdx = (fIdx + 1) % frames.length;
                    }, 1000);

                    // Stop cycling frames after some time or next steps
                    step.data('interval', interval);
                }

                runStep(index + 1, callback);
            }, 2000); // 2 seconds per AI state
        }

        runStep(0, () => {
            footer.fadeIn();
            const lastStep = $(steps[1]);
            clearInterval(lastStep.data('interval'));
            frameDisplay.attr('src', frames[2]); // Leave on final frame
        });

        closeBtn.on('click', () => {
            overlay.fadeOut();
            // Clear any running interval
            steps.each(function () {
                if ($(this).data('interval')) clearInterval($(this).data('interval'));
            });
        });
    });

    btnReset.on('click', function () {
        if (synth && synth.speaking) {
            synth.cancel();
            $('#btn-audiobook').html('🎙️ Sikiliza Audiobook');
        }
        step2Card.slideUp();
        step1Card.slideDown();
        uploadState.show();
        progressState.hide();
        fileInput.val('');
        selectedFile = null;
        rawTextInput.val('');
        uploadTitle.text("Pakia Faili au Text");
        globalOriginalParagraphs = [];
        globalTranslatedParagraphs = [];
        isRtlContent = false;
        resultTextarea.removeClass('rtl-mode').attr('dir', 'ltr');
    });

    btnCopy.on('click', function () {
        const textToCopy = resultTextarea.val();
        navigator.clipboard.writeText(textToCopy).then(() => {
            const originalText = btnCopy.text();
            btnCopy.text("✅ Imekopiwa");
            setTimeout(() => btnCopy.text(originalText), 2000);
        });
    });

    btnDownloadPdf.on('click', function () {
        const finalText = resultTextarea.val();
        if (!finalText.trim()) return;

        btnDownloadPdf.prop('disabled', true).text("Inatengeneza...");
        pdfStatusMsg.text("Inatengeneza mfumo wako wa PDF...").show();

        // Need to chunk the final text to send to PDF generator safely
        const finalLines = finalText.split('\n');
        const finalChunks = [];
        let currentArr = [];
        finalLines.forEach(line => {
            let l = line.trim();
            if (l) currentArr.push(l);
            if (currentArr.length === 5) {
                finalChunks.push([...currentArr]);
                currentArr = [];
            }
        });
        if (currentArr.length > 0) finalChunks.push(currentArr);

        // Also chunk original paragraphs for bilingual sync
        const originalChunks = [];
        let tempOrig = [];
        globalOriginalParagraphs.forEach((p, idx) => {
            tempOrig.push(p);
            if (tempOrig.length === 5) {
                originalChunks.push([...tempOrig]);
                tempOrig = [];
            }
        });
        if (tempOrig.length > 0) originalChunks.push(tempOrig);

        $.ajax({
            url: vpTranslatorArgs.ajax_url,
            type: 'POST',
            data: {
                action: 'vp_generate_pdf',
                nonce: vpTranslatorArgs.nonce,
                translated_chunks: finalChunks,
                original_chunks: originalChunks,
                bilingual: ($('#display-mode').val() === '1' ? 1 : 0),
                filename: (selectedFile ? selectedFile.name : 'translation_terminal'),
                page_size: pdfSize.val(),
                font_size: pdfFontSize.val(),
                theme: pdfTheme.val()
            },
            success: function (res) {
                btnDownloadPdf.prop('disabled', false).text("📄 Pakua PDF");
                if (res.success) {
                    pdfStatusMsg.text("PDF ipo tayari! Inapakua sasa...").css('color', '#10b981');
                    window.location.href = res.data.pdf_url;
                } else {
                    pdfStatusMsg.text("Kosa: " + res.data).css('color', '#ef4444');
                }
            },
            error: function () {
                btnDownloadPdf.prop('disabled', false).text("📄 Pakua PDF");
                pdfStatusMsg.text("Kosa la Mtandao.").css('color', '#ef4444');
            }
        });
    });

    // ----------------------------------------------------
    // HELPERS
    // ----------------------------------------------------

    function updateProgress(percent, text) {
        progressBarFill.css('width', percent + '%');
        progressPercentage.text(percent + '%');
        if (text) statusText.text(text);
    }

    function animateValue(obj, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            obj.text(Math.floor(progress * (end - start) + start).toLocaleString());
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }

    function showError(msg) {
        progressState.hide();
        uploadState.show();
        alert("KOSA: " + msg);
    }
});
