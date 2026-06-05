<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Google Translate Clone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Myanmar:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined">
    
    <style>
        :root {
            --google-blue: #1a73e8;
            --google-blue-hover: #1557b0;
            --text-dark: #202124;
            --text-muted: #5f6368;
            --border-color: #dadce0;
            --bg-light: #f8f9fa;
        }

        body { 
            font-family: 'Roboto', 'Noto Sans Myanmar', sans-serif; 
            background-color: var(--bg-light); 
            color: var(--text-dark);
            margin: 0; 
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header Style */
        header {
            background-color: white;
            padding: 15px 30px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        header i { color: var(--google-blue); font-size: 28px; }
        header h1 { margin: 0; font-size: 22px; font-weight: 400; color: var(--text-muted); }

        /* Main Container */
        .main-content {
            flex: 1;
            max-width: 1200px;
            width: 100%;
            margin: 40px auto;
            padding: 0 20px;
            box-sizing: border-box;
        }

        /* Translate Workspace Card */
        .translate-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Top Bar within Card (Control Bar) */
        .control-bar {
            display: flex;
            border-bottom: 1px solid var(--border-color);
            background: white;
        }
        .control-half {
            flex: 1;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .control-half:first-child {
            border-right: 1px solid var(--border-color);
        }

        /* Select Styling */
        select {
            border: none;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-muted);
            background: transparent;
            cursor: pointer;
            outline: none;
            padding: 5px 10px;
            border-radius: 4px;
            transition: background 0.2s;
        }
        select:hover { background-color: #f1f3f4; color: var(--text-dark); }

        .detected-lang-label {
            font-size: 14px;
            font-weight: 500;
            color: var(--google-blue);
            padding: 5px 10px;
        }

        /* Two-column Layout for Textareas */
        .panel-container {
            display: flex;
            min-height: 250px;
        }
        .panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .panel:first-child {
            border-right: 1px solid var(--border-color);
        }

        textarea {
            width: 100%;
            height: 100%;
            min-height: 220px;
            border: none;
            padding: 20px;
            padding-bottom: 60px;
            font-size: 18px;
            line-height: 1.6;
            resize: none;
            box-sizing: border-box;
            color: var(--text-dark);
            outline: none;
            background: transparent;
        }
        .output-panel textarea {
            background-color: #f1f3f4;
        }

        /* Bottom Action Bar within Panels */
        .panel-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: transparent;
            pointer-events: none; /* Let clicks pass through to container if needed */
        }
        .panel-bottom * { pointer-events: auto; } /* Re-enable for buttons */

        /* Action Buttons (Audio, Copy, etc.) */
        .action-btn {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, color 0.2s;
        }
        .action-btn:hover {
            background-color: #f1f3f4;
            color: var(--text-dark);
        }
        .action-btn:active { background-color: #e8f0fe; }

        .char-counter {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Loading Spinner */
        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid var(--google-blue);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive Layout for Mobile Devices */
        @media (max-width: 768px) {
            .panel-container, .control-bar { flex-direction: column; }
            .panel:first-child { border-right: none; border-bottom: 1px solid var(--border-color); }
            .control-half:first-child { border-right: none; border-bottom: 1px solid var(--border-color); }
        }
    </style>
</head>
<body>

    <header>
        <i class="material-icons-outlined">g_translate</i>
        <h1>My Translate</h1>
    </header>

    <div class="main-content">
        <div class="translate-card">
            
            <div class="control-bar">
                <div class="control-half">
                    <span class="detected-lang-label">Detect Language (အလိုအလျောက်)</span>
                </div>
                <div class="control-half">
                    <span style="font-size: 14px; color: var(--text-muted);">Translate to:</span>
                    <select id="targetLang">
                        <option value="my" selected>မြန်မာစာ (Burmese)</option>
                <option value="en">English (အင်္ဂလိပ်)</option>
                <option value="th">Thai (ထိုင်း)</option>
                <option value="ja">Japanese (ဂျပန်)</option>
                <option value="ko">Korean (ကိုရီးယား)</option>
                <option value="zh-CN">Chinese Simplified (တရုတ် - ရိုးရှင်း)</option>
                <option value="zh-TW">Chinese Traditional (တရုတ် - ရိုးရာ)</option>
                <option value="af">Afrikaans</option>
                <option value="sq">Albanian (အယ်လ်ဘေးနီးယား)</option>
                <option value="am">Amharic</option>
                <option value="ar">Arabic (အာရပ်)</option>
                <option value="hy">Armenian (အာမေးနီးယား)</option>
                <option value="az">Azerbaijani</option>
                <option value="eu">Basque</option>
                <option value="be">Belarusian</option>
                <option value="bn">Bengali (ဘင်္ဂါလီ)</option>
                <option value="bs">Bosnian</option>
                <option value="bg">Bulgarian</option>
                <option value="ca">Catalan</option>
                <option value="ceb">Cebuano</option>
                <option value="ny">Chichewa</option>
                <option value="co">Corsican</option>
                <option value="hr">Croatian</option>
                <option value="cs">Czech (ချက်)</option>
                <option value="da">Danish (ဒိန်းမတ်)</option>
                <option value="nl">Dutch (ဒတ်ခ်ျ)</option>
                <option value="eo">Esperanto</option>
                <option value="et">Estonian</option>
                <option value="tl">Filipino (ဖိလစ်ပိုင်)</option>
                <option value="fi">Finnish (ဖင်လန်)</option>
                <option value="fr">French (ပြင်သစ်)</option>
                <option value="fy">Frisian</option>
                <option value="gl">Galician</option>
                <option value="ka">Georgian</option>
                <option value="de">German (ဂျာမန်)</option>
                <option value="el">Greek (ဂရိ)</option>
                <option value="gu">Gujarati</option>
                <option value="ht">Haitian Creole</option>
                <option value="ha">Hausa</option>
                <option value="haw">Hawaiian</option>
                <option value="iw">Hebrew</option>
                <option value="hi">Hindi (ဟိန္ဒီ)</option>
                <option value="hmn">Hmong</option>
                <option value="hu">Hungarian</option>
                <option value="is">Icelandic</option>
                <option value="ig">Igbo</option>
                <option value="id">Indonesian (အင်ဒိုနီးရှား)</option>
                <option value="ga">Irish</option>
                <option value="it">Italian (အီတလီ)</option>
                <option value="jw">Javanese (ဂျာဗား)</option>
                <option value="kn">Kannada</option>
                <option value="kk">Kazakh</option>
                <option value="km">Khmer (ကမ္ဘောဒီးယား)</option>
                <option value="rw">Kinyarwensa</option>
                <option value="ku">Kurdish</option>
                <option value="ky">Kyrgyz</option>
                <option value="lo">Lao (လာအို)</option>
                <option value="la">Latin (လတ်တင်)</option>
                <option value="lv">Latvian</option>
                <option value="lt">Lithuanian</option>
                <option value="lb">Luxembourgish</option>
                <option value="mk">Macedonian</option>
                <option value="mg">Malagasy</option>
                <option value="ms">Malay (မလေး)</option>
                <option value="ml">Malayalam</option>
                <option value="mt">Maltese</option>
                <option value="mi">Maori</option>
                <option value="mr">Marathi</option>
                <option value="mn">Mongolian</option>
                <option value="ne">Nepali (နီပေါ)</option>
                <option value="no">Norwegian</option>
                <option value="or">Odia (Oriya)</option>
                <option value="ps">Pashto</option>
                <option value="fa">Persian (ပါရှန်း)</option>
                <option value="pl">Polish (ပိုလန်)</option>
                <option value="pt">Portuguese (ပေါ်တူဂီ)</option>
                <option value="pa">Punjabi</option>
                <option value="ro">Romanian</option>
                <option value="ru">Russian (ရုရှား)</option>
                <option value="sm">Samoan</option>
                <option value="gd">Scots Gaelic</option>
                <option value="sr">Serbian</option>
                <option value="st">Sesotho</option>
                <option value="sn">Shona</option>
                <option value="sd">Sindhi</option>
                <option value="si">Sinhala (သီဟိုဠ်)</option>
                <option value="sk">Slovak</option>
                <option value="sl">Slovenian</option>
                <option value="so">Somali</option>
                <option value="es">Spanish (စပိန်)</option>
                <option value="su">Sundanese</option>
                <option value="sw">Swahili</option>
                <option value="sv">Swedish (ဆွီဒင်)</option>
                <option value="tg">Tajik</option>
                <option value="ta">Tamil (တာမီးလ်)</option>
                <option value="tt">Tatar</option>
                <option value="te">Telugu</option>
                <option value="tr">Turkish (တာကီ)</option>
                <option value="tk">Turkmen</option>
                <option value="uk">Ukrainian</option>
                <option value="ur">Urdu</option>
                <option value="ug">Uyghur</option>
                <option value="uz">Uzbek</option>
                <option value="vi">Vietnamese (ဗီယက်နမ်)</option>
                <option value="cy">Welsh</option>
                <option value="xh">Xhosa</option>
                <option value="yi">Yiddish</option>
                <option value="yo">Yoruba</option>
                <option value="zu">Zulu</option>
                    </select>
                </div>
            </div>

            <div class="panel-container">
                
                <div class="panel">
                    <textarea id="sourceText" placeholder="စာသားများကို ဒီမှာ ရိုက်ထည့်ပါ..."></textarea>
                    <div class="panel-bottom">
                        <button class="action-btn" onclick="speakText('sourceText', 'en')" title="Listen (အသံနားထောင်မည်)">
                            <span class="material-icons-outlined">volume_up</span>
                        </button>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div id="loadingSpinner" class="spinner"></div>
                            <span id="charCount" class="char-counter">0 / 5000</span>
                        </div>
                    </div>
                </div>

                <div class="panel output-panel">
                    <textarea id="outputText" readonly placeholder="ဘာသာပြန် ရလဒ်..."></textarea>
                    <div class="panel-bottom">
                        <div style="display: flex; gap: 5px;">
                            <button class="action-btn" onclick="speakText('outputText', document.getElementById('targetLang').value)" title="Listen (အသံနားထောင်မည်)">
                                <span class="material-icons-outlined">volume_up</span>
                            </button>
                            <button class="action-btn" onclick="copyToClipboard()" title="Copy translation (ကူးယူမည်)">
                                <span class="material-icons-outlined">content_copy</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script>
        const sourceText = document.getElementById('sourceText');
        const targetLang = document.getElementById('targetLang');
        const outputText = document.getElementById('outputText');
        const charCount = document.getElementById('charCount');
        const loadingSpinner = document.getElementById('loadingSpinner');
        
        let typingTimer;
        const doneTypingInterval = 500; // 0.5 seconds debounce time

        // Input Handle
        sourceText.addEventListener('input', () => {
            // Count characters
            const len = sourceText.value.length;
            charCount.innerText = `${len} / 5000`;

            clearTimeout(typingTimer);
            if (sourceText.value.trim() === '') {
                outputText.value = '';
                loadingSpinner.style.display = 'none';
                return;
            }
            
            loadingSpinner.style.display = 'block';
            typingTimer = setTimeout(performTranslate, doneTypingInterval);
        });

        // Dropdown Language Handle
        targetLang.addEventListener('change', () => {
            if (sourceText.value.trim() !== '') {
                loadingSpinner.style.display = 'block';
                performTranslate();
            }
        });

        // Async Translation
        async function performTranslate() {
            try {
                const response = await fetch("{{ route('translate.action') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        text_to_translate: sourceText.value,
                        target_lang: targetLang.value
                    })
                });

                const data = await response.json();

                if (data.success) {
                    outputText.value = data.translated_text;
                } else {
                    outputText.value = 'ဘာသာပြန်ရာတွင် အမှားအယွင်းရှိခဲ့ပါသည်။';
                }
            } catch (error) {
                console.error(error);
                outputText.value = 'Network ချိတ်ဆက်မှု မရှိပါ။';
            } finally {
                loadingSpinner.style.display = 'none';
            }
        }

        // Text To Speech
        function speakText(textareaId, langCode) {
            const text = document.getElementById(textareaId).value;
            if (!text.trim()) return;

            window.speechSynthesis.cancel();
            const utterance = new SpeechSynthesisUtterance(text);
            
            let formattedLang = langCode;
            const langMapping = {
            'my': 'my-MM', 'th': 'th-TH', 'en': 'en-US', 'ja': 'ja-JP', 'ko': 'ko-KR',
            'vi': 'vi-VN', 'zh-CN': 'zh-CN', 'zh-TW': 'zh-TW', 'fr': 'fr-FR', 'de': 'de-DE',
            'es': 'es-ES', 'ru': 'ru-RU', 'ar': 'ar-SA', 'hi': 'hi-IN', 'id': 'id-ID',
            'ms': 'ms-MY', 'pt': 'pt-PT', 'tr': 'tr-TR', 'nl': 'nl-NL', 'it': 'it-IT',
            'fil': 'fil-PH', 'tl': 'fil-PH', 'km': 'km-KH', 'lo': 'lo-LA', 'bn': 'bn-BD'
        };

            if (langMapping[langCode]) {
                formattedLang = langMapping[langCode];
            }

            utterance.lang = formattedLang;

            const voices = window.speechSynthesis.getVoices();
            const foundVoice = voices.find(voice => 
                voice.lang.toLowerCase() === formattedLang.toLowerCase() || 
                voice.lang.toLowerCase().startsWith(langCode.toLowerCase())
            );

            if (foundVoice) utterance.voice = foundVoice;
            window.speechSynthesis.speak(utterance);
        }

        // Copy Feature
        function copyToClipboard() {
            if (!outputText.value.trim()) return;
            navigator.clipboard.writeText(outputText.value);
            // alert('ဘာသာပြန်စာသားကို Copy ကူးယူပြီးပါပြီ။');
        }

        if (typeof speechSynthesis !== 'undefined' && speechSynthesis.onvoiceschanged !== undefined) {
            speechSynthesis.onvoiceschanged = () => window.speechSynthesis.getVoices();
        }
    </script>
</body>
</html>