<?php
declare(strict_types=1);

/* Cookie Policy content — see lib/pages.php for the shape. */

return [
    'en' => [
        'title' => 'Cookie Policy',
        'intro' => 'This Cookie Policy explains what cookies are, how we use them, and your choices regarding cookies on Bhakti Sagar.',
        'sections' => [
            [
                'h2' => 'What are cookies',
                'p' => [
                    'Cookies are small text files stored on your device (computer, phone, tablet) when you visit a website. They help the site remember your preferences and improve your experience.',
                    'Cookies can be "session cookies" (deleted when you close your browser) or "persistent cookies" (remain until they expire or you delete them).',
                ],
            ],
            [
                'h2' => 'Cookies we set (first-party)',
                'p' => [
                    'Bhakti Sagar itself sets only a few essential cookies:',
                ],
                'li' => [
                    'Session preference cookies: text size, chosen city, lyrics display settings — stored in localStorage, not sent to our server',
                    'Visit counter: a single aggregate number (no personal data) to show total visits in the footer',
                ],
                'p2' => [
                    'We do NOT set tracking cookies, analytics cookies, or advertising cookies ourselves.',
                ],
            ],
            [
                'h2' => 'Third-party cookies',
                'p' => [
                    'The following third parties may set cookies when you use Bhakti Sagar:',
                ],
                'li' => [
                    'YouTube (Google): When you play an embedded video, YouTube may set cookies (e.g., VISITOR_INFO1_LIVE, YSC, CONSENT) for analytics, preferences, and ad personalization. We use youtube-nocookie.com (privacy-enhanced mode) to limit this until playback starts.',
                    'Google Fonts: Your browser requests fonts from fonts.gstatic.com, which may set cookies (e.g., NID) for font delivery.',
                    'Google AdSense (when enabled): If advertising is active, Google and its partners (including DoubleClick) set cookies (e.g., IDE, DSID, FLC, AID, TAID, exchange_uid) to serve personalized ads based on your browsing across sites.',
                ],
            ],
            [
                'h2' => 'Purpose of cookies',
                'li' => [
                    'Essential: Remember your text size, city, and UI preferences (first-party, localStorage)',
                    'Analytics (YouTube): Aggregate playback statistics for content owners',
                    'Advertising (AdSense): Serve relevant ads, limit frequency, measure effectiveness, prevent fraud',
                ],
            ],
            [
                'h2' => 'Your choices',
                'p' => [
                    'You can control cookies in your browser settings:',
                ],
                'li' => [
                    'Block all cookies (may break video playback and preferences)',
                    'Block third-party cookies only (recommended — allows first-party preferences, blocks most tracking)',
                    'Clear cookies on exit or manually',
                    'Opt out of personalized ads: <a href="https://adssettings.google.com">Google Ads Settings</a> or <a href="https://www.aboutads.info/choices">Network Advertising Initiative</a>',
                    'Opt out of DoubleClick: <a href="https://adssettings.google.com/authenticated">Google Ads Settings (signed in)</a>',
                ],
            ],
            [
                'h2' => 'Cookie details',
                'p' => [
                    'The table below lists the main cookies you may encounter. Names and durations can change at any time by the third party.',
                ],
                'h2' => 'First-party (Bhakti Sagar)',
                'li' => [
                    'bs.textsize — localStorage — persistent — stores text size preference (1, 2, or 3)',
                    'bs.city — localStorage — persistent — stores chosen city key',
                    'bs.cityAuto — localStorage — persistent — whether city was auto-detected',
                    'bs.lyrics.translit — localStorage — persistent — transliteration toggle',
                    'bs.lyrics.meaning — localStorage — persistent — meaning toggle',
                    'bs.lyrics.size — localStorage — persistent — lyrics font size',
                    'bs.visitCount — localStorage — persistent — local fallback visit counter',
                ],
                'h2' => 'YouTube / Google (third-party)',
                'li' => [
                    'VISITOR_INFO1_LIVE — 6 months — bandwidth estimation',
                    'YSC — session — playback tracking',
                    'CONSENT — 2 years — EU consent status',
                    'NID — 6 months — Google Fonts/preferences',
                    'IDE — 13 months — DoubleClick ad targeting',
                    'DSID — 2 weeks — signed-in user identification',
                ],
            ],
            [
                'h2' => 'Changes',
                'p' => [
                    'This policy may be updated as we add features or third-party services change. The date below reflects the current version.',
                ],
            ],
            [
                'h2' => 'Contact',
                'p' => [
                    'Questions about this Cookie Policy? Email {email}.',
                ],
            ],
        ],
    ],

    'hi' => [
        'title' => 'कुकी नीति',
        'intro' => 'यह कुकी नीति बताती है कि कुकीज़ क्या हैं, हम उनका उपयोग कैसे करते हैं, और भक्ति सागर पर कुकीज़ के संबंध में आपके विकल्प क्या हैं।',
        'sections' => [
            [
                'h2' => 'कुकीज़ क्या हैं',
                'p' => [
                    'कुकीज़ छोटी टेक्स्ट फ़ाइलें होती हैं जो आपके डिवाइस (कंप्यूटर, फ़ोन, टैबलेट) पर तब स्टोर होती हैं जब आप किसी वेबसाइट पर जाते हैं। वे साइट को आपकी प्राथमिकताएँ याद रखने और अनुभव बेहतर बनाने में मदद करती हैं।',
                    'कुकीज़ "सेशन कुकीज़" (ब्राउज़र बंद करने पर डिलीट) या "पर्सिस्टेंट कुकीज़" (एक्सपायर होने या आपके डिलीट करने तक रहती हैं) हो सकती हैं।',
                ],
            ],
            [
                'h2' => 'हम कौन-सी कुकीज़ सेट करते हैं (फर्स्ट-पार्टी)',
                'p' => [
                    'भक्ति सागर खुद केवल कुछ आवश्यक कुकीज़ सेट करता है:',
                ],
                'li' => [
                    'सेशन प्राथमिकता कुकीज़: टेक्स्ट साइज़, चुना हुआ शहर, गीतों की डिस्प्ले सेटिंग — localStorage में, हमारे सर्वर नहीं भेजी जातीं',
                    'विज़िट काउंटर: एक कुल संख्या (कोई व्यक्तिगत डेटा नहीं) ताकि फुटर में कुल विज़िट दिख सकें',
                ],
                'p2' => [
                    'हम ट्रैकिंग कुकीज़, एनालिटिक्स कुकीज़, या विज्ञापन कुकीज़ खुद सेट नहीं करते।',
                ],
            ],
            [
                'h2' => 'थर्ड-पार्टी कुकीज़',
                'p' => [
                    'जब आप भक्ति सागर उपयोग करते हैं तो ये थर्ड पार्टी कुकीज़ सेट कर सकते हैं:',
                ],
                'li' => [
                    'YouTube (Google): जब आप एम्बेडेड वीडियो चलाते हैं, YouTube कुकीज़ (जैसे VISITOR_INFO1_LIVE, YSC, CONSENT) सेट कर सकता है — एनालिटिक्स, प्राथमिकताओं और विज्ञापन वैयक्तिकरण के लिए। हम youtube-nocookie.com (प्राइवेसी-एनहांस्ड मोड) उपयोग करते हैं ताकि प्लेबैक शुरू होने तक यह सीमित रहे।',
                    'Google Fonts: आपका ब्राउज़र fonts.gstatic.com से फ़ॉन्ट माँगता है, जो कुकीज़ (जैसे NID) सेट कर सकता है।',
                    'Google AdSense (सक्रिय होने पर): अगर विज्ञापन सक्रिय हैं, Google और उसके पार्टनर (DoubleClick सहित) कुकीज़ (जैसे IDE, DSID, FLC, AID, TAID, exchange_uid) सेट करते हैं ताकि आपकी अन्य साइट्स पर ब्राउज़िंग के आधार पर वैयक्तिकृत विज्ञापन दिखाए जा सकें।',
                ],
            ],
            [
                'h2' => 'कुकीज़ के उद्देश्य',
                'li' => [
                    'आवश्यक: आपका टेक्स्ट साइज़, शहर, UI प्राथमिकताएँ याद रखना (फर्स्ट-पार्टी, localStorage)',
                    'एनालिटिक्स (YouTube): कंटेंट मालिकों के लिए समग्र प्लेबैक आँकड़े',
                    'विज्ञापन (AdSense): प्रासंगिक विज्ञापन दिखाना, फ़्रीक्वेंसी सीमित करना, प्रभावशीलता मापना, धोखाधड़ी रोकना',
                ],
            ],
            [
                'h2' => 'आपके विकल्प',
                'p' => [
                    'आप ब्राउज़र सेटिंग्स में कुकीज़ नियंत्रित कर सकते हैं:',
                ],
                'li' => [
                    'सभी कुकीज़ ब्लॉक करें (वीडियो प्लेबैक और प्राथमिकताएँ टूट सकती हैं)',
                    'केवल थर्ड-पार्टी कुकीज़ ब्लॉक करें (सुझाया गया — फर्स्ट-पार्टी प्राथमिकताएँ चलती रहेंगी, अधिकांश ट्रैकिंग ब्लॉक होगी)',
                    'एग्ज़िट पर या मैन्युअली कुकीज़ क्लियर करें',
                    'वैयक्तिकृत विज्ञापन से ऑप्ट-आउट: <a href="https://adssettings.google.com">Google Ads Settings</a> या <a href="https://www.aboutads.info/choices">Network Advertising Initiative</a>',
                    'DoubleClick से ऑप्ट-आउट: <a href="https://adssettings.google.com/authenticated">Google Ads Settings (साइन-इन)</a>',
                ],
            ],
            [
                'h2' => 'कुकी विवरण',
                'p' => [
                    'नीचे दी गई टेबल में मुख्य कुकीज़ सूचीबद्ध हैं। नाम और अवधि थर्ड पार्टी द्वारा कभी भी बदले जा सकते हैं।',
                ],
                'h2' => 'फर्स्ट-पार्टी (भक्ति सागर)',
                'li' => [
                    'bs.textsize — localStorage — पर्सिस्टेंट — टेक्स्ट साइज़ प्राथमिकता (1, 2, या 3)',
                    'bs.city — localStorage — पर्सिस्टेंट — चुना हुआ शहर की कुंजी',
                    'bs.cityAuto — localStorage — पर्सिस्टेंट — क्या शहर अपने-आप चुना गया था',
                    'bs.lyrics.translit — localStorage — पर्सिस्टेंट — लिप्यंतरण टॉगल',
                    'bs.lyrics.meaning — localStorage — पर्सिस्टेंट — अर्थ टॉगल',
                    'bs.lyrics.size — localStorage — पर्सिस्टेंट — गीतों का फ़ॉन्ट साइज़',
                    'bs.visitCount — localStorage — पर्सिस्टेंट — लोकल फॉलबैक विज़िट काउंटर',
                ],
                'h2' => 'YouTube / Google (थर्ड-पार्टी)',
                'li' => [
                    'VISITOR_INFO1_LIVE — 6 महीने — बैंडविड्थ अनुमान',
                    'YSC — सेशन — प्लेबैक ट्रैकिंग',
                    'CONSENT — 2 साल — EU सहमति स्थिति',
                    'NID — 6 महीने — Google Fonts/प्राथमिकताएँ',
                    'IDE — 13 महीने — DoubleClick विज्ञापन लक्ष्यीकरण',
                    'DSID — 2 हफ्ते — साइन-इन उपयोगकर्ता पहचान',
                ],
            ],
            [
                'h2' => 'बदलाव',
                'p' => [
                    'यह नीति अपडेट हो सकती है जब हम फीचर जोड़ें या थर्ड-पार्टी सेवाएँ बदलें। नीचे दी गई तारीख़ वर्तमान संस्करण दर्शाती है।',
                ],
            ],
            [
                'h2' => 'संपर्क',
                'p' => [
                    'इस कुकी नीति के बारे में सवाल? {email} पर ईमेल करें।',
                ],
            ],
        ],
    ],

        "gu" => [
        "title" => "કુકી નીતિ",
        "intro" => "આ કુકી નીતિ સમજાવે છે કે કુકીઝ શું છે, અમે સેટ અને શરતો: https://www.aboutads.info/choices. DoubleClick ઑપ્ટ-આઉટ: <a href=\"https://adssettings.google.com/authenticated\">Google Ads Settings (સાઇન-ઇન)</a>.",
        "sections" => [
            [
                "h2" => "કુકીઝ શું છે",
                "p" => [
                    "કુકીઝ નાના ટેક્સ્ટ ફાઇલ્સ છે જે તમારા ઉપકરણ (કમ્પ્યુટર, ફોન, ટેબ્લેટ) પર સ્ટોર થાય છે જ્યારે તમે કોઈ વેબસાઈટ પર જાઓ. તે સાઈટને તમારી પસંદગીઓ યાદ રાખવામાં અને તમારો અનુભવ સુધારવામાં મદદ કરે છે.",
                    "કુકીઝ \"સેશન કુકીઝ\" (બ્રાઉઝર બંધ કરતાં ડિલીટ થાય) અથવા \"પર્સિસ્ટન્ટ કુકીઝ\" (એક્સપાઈર થાય અથવા તમે ડિલીટ કરો ત્યા સુધી રહે) હોઈ શકે છે."
                ],
            ],
            [
                "h2" => "અમે કયા કુકીઝ સેટ કરીએ છીએ (ફર્સ્ટ-પાર્ટી)",
                "p" => [
                    "ભક્તિ સાગર જાતે માત્ર થોડી જરૂરિયાતની કુકીઝ સેટ કરે છે:",
                ],
                "li" => [
                    "સેશન પસંદગી કુકીઝ: ટેક્સ્ટ સાઇઝ, પસંદ કરેલ શહેર, લીરિક્સ ડિસ્પ્લે સેટિંગ્સ — localStorage માં, અમારા સર્વરને મોકલવામાં નથી",
                    "વિજિટ કાઉન્ટર: એક કુલ નંબર (કોઈ પર્સનલ ડેટા નહીં) જેથી ફૂટરમાં કુલ વિજિટ બતાવી શકાય"
                ],
                "p2" => [
                    "અમે ટ્રેકિંગ કુકીઝ, એનાલિટિક્સ કુકીઝ, અથવા જાહેરાત કુકીઝ જાતે સેટ નથી કરીએ."
                ],
            ],
            [
                "h2" => "થર્ડ-પાર્ટી કુકીઝ",
                "p" => [
                    "નીચેના થર્ડ પાર્ટી કુકીઝ સેટ કરી શકે છે જ્યારે તમે ભક્તિ સાગર વાપરો:",
                ],
                "li" => [
                    "YouTube (Google): જ્યારે તમે એમ્બેડેડ વિડિયો પ્લે કરો, YouTube કુકીઝ (જેમ કે VISITOR_INFO1_LIVE, YSC, CONSENT) સેટ કરી શકે છે — એનાલિટિક્સ, પસંદગીઓ અને જાહેરાત વ્યક્તિગત બનાવવા માટે. અમે youtube-nocookie.com (પ્રાઇવસી-એનહાન્સ્ડ મોડ) વાપરીએ છીએ જેથી પ્લેબેક શરૂ થાય સુધી એ 경계 રાખી શકાય.",
                    "Google Fonts: તમારો બ્રાઉઝર fonts.gstatic.com થી ફોન્ટ્સ મांगે છે, જે કુકીઝ (જેમ કે NID) સેટ કરી શકે છે.",
                    "Google AdSense (સક્રિય હોય ત્યારે): જો જાહેરાત સક્રિય હોય, તો Google અને તેના ભાગીદારો (DoubleClick સહિત) કુકીઝ (જેમ કે IDE, DSID, FLC, AID, TAID, exchange_uid) સેટ કરે છે ત vicomતને અન્ય સાઇટ્સ પર 브라উઝિંગ આધારે વ્યક્તિગત જાહેરાતો બતાવવા."
                ],
            ],
            [
                "h2" => "કુકીઝનાં ઉદ્દેશ્ય",
                "li" => [
                    "જરૂરિયાત: તમારો ટેક્સ્ટ સાઇઝ, શહેર, અને UI પસંદગીઓ યાદ રાખવા (ફર્સ્ટ-પાર્ટી, localStorage)",
                    "એનાલિટિક્સ (YouTube): કન્ટેન્ટ માલિકો માટે સમગ્ર પ્લેબેક આંકડાઓ",
                    "જાહેરાત (AdSense): સંબંધિત જાહેરાતો બતાવવા, ફ્રિક્વેન્સી મર્યાદિત કરવા, અસર માપવા, કપટ રોકવા"
                ],
            ],
            [
                "h2" => "તમારા વિકલ્પો",
                "p" => [
                    "તમે બ્રાઉઝર સેટિંગ્સમાં કુકીઝ નિયંત્રિત કરી શકો છો:",
                ],
                "li" => [
                    "બધી કુકીઝ બ્લોક કરો (વિડિયો પ્લેબેક અને પસંદગીઓ ટૂટી શકે છે)",
                    "માત્ર થર્ડ-પાર્ટી કુકીઝ બ્લોક કરો (સૂચવાયેલું — ફર્સ્ટ-પાર્ટી પસંદગીઓ ચાલુ રહેશે, অধিকंश ટ્રેકિંગ બ્લોક થશે)",
                    "એગ્ઝિટ પર અથવા મેન્યુઅલી કુકીઝ ક્લિયર કરો",
                    "વ્યક્તિગત જાહેરાત થી ઓપ્ટ-આઉટ: <a href=\"https://adssettings.google.com\">Google Ads Settings</a> અથવા <a href=\"https://www.aboutads.info/choices\">Network Advertising Initiative</a>",
                    "DoubleClick થી ઓપ્ટ-આઉટ: <a href=\"https://adssettings.google.com/authenticated\">Google Ads Settings (સાઇન-ઇન)</a>"
                ],
            ],
            [
                "h2" => "કુકી વિગતો",
                "p" => [
                    "નીચેની ટેબલમાં મુખ્ય કુકીઝ લિસ્ટીધરા છે. નામ અને અવધિ થર્ડ પાર્ટી દ્વારા ક્યારેય બદલી શકાય છે."
                ],
                "h2" => "ફર્સ્ટ-પાર્ટી (ભક્તિ સાગર)",
                "li" => [
                    "bs.textsize — localStorage — પર્સિસ્ટન્ટ — લખાણના કદની પસંદગી (1, 2, અથવા 3)",
                    "bs.city — localStorage — પર્સિસ્ટન્ટ — પસંદ કરેલ શહેરની કી",
                    "bs.cityAuto — localStorage — પર્સિસ્ટન્ટ — શહેર આપોઆપ પસંદ થયું હતું કે નહીં",
                    "bs.lyrics.translit — localStorage — પર્સિસ્ટન્ટ — લિપ્યંતરણ ટોગલ",
                    "bs.lyrics.meaning — localStorage — પર્સિસ્ટન્ટ — અર્થ ટોગલ",
                    "bs.lyrics.size — localStorage — પર્સિસ્ટન્ટ — ગીતોનું ફોન્ટ સાઇઝ",
                    "bs.visitCount — localStorage — પર્સિસ્ટન્ટ — લોકલ ફોલબેક મુલાકાત કાઉન્ટર"
                ],
                "h2" => "YouTube / Google (થર્ડ-પાર્ટી)",
                "li" => [
                    "VISITOR_INFO1_LIVE — 6 મહિના — બેન્ડવિડ્થ અંદાજ",
                    "YSC — સેશન — પ્લેબેક ટ્રેકિંગ",
                    "CONSENT — 2 વર્ષ — EU સહમતી સ્થિતિ",
                    "NID — 6 મહિના — Google Fonts/પસંદગીઓ",
                    "IDE — 13 મહિના — DoubleClick જાહેરાત લક્ષ્યીકરણ",
                    "DSID — 2 અઠવાડિયા — સાઇન-ઇન વપરાશકર્તા ઓળખ"
                ],
            ],
            [
                "h2" => "ફેરફાર",
                "p" => [
                    "આ નીતિ અપડેટ થઈ શકે છે જ્યારે અમે ફીચર ઉમેરીએ અથવા થર્ડ-પાર્ટી સેવાઓ બદલે. નીચેની તારીખ વર્તમાન આવૃત્તિ દર્શાવે છે."
                ],
            ],
            [
                "h2" => "સંપર્ક",
                "p" => [
                    "આ કુકી નીતિ વિશે પ્રશ્ન? {email} પર ઇમેઇલ કરો."
                ],
            ],
        ],
    ],
    'sa' => [
        'title' => 'कुकीनीतिः',
        'intro' => 'अयं कुकीनीतिः कुकीः का:, तेषां उपयोगः कथं, भक्तिसागरे कुकीषु च विकल्पाः इति विवरयति।',
        'sections' => [
            [
                'h2' => 'कुकीः का:',
                'p' => [
                    'कुकीः लघवः पाठसंग्रहिका: सन्ति या: तव उपकरणे (गणकः, दूरभाषः, टैबलेटः) संचीयन्ते यदा कश्चित् जालस्थलं गच्छसि। ताः स्थलं तव रुचीन् स्मरितुं अनुभवं च सुधारयितुं सहायन्ते।',
                    'कुकीः "सत्रकुकीः" (ब्राउज़रं बन्दकाले विलीयन्ते) वा "स्थायी-कुकीः" (अवसाने वा त्वया विलोपिते तिष्ठन्ति) इति द्विविधा भवतः।',
                ],
            ],
            [
                'h2' => 'वयं कुकीः कुत्र कुर्वामः (प्रथमपक्षः)',
                'p' => [
                    'भक्तिसागरम् केवलं किञ्चित् आवश्यककुकीः करोति:',
                ],
                'li' => [
                    'सत्ररुचिकुकीः: अक्षरपरिमाणं, चयनितं नगरं, गीतप्रदर्शनसेटिंग्स — स्थानीयसंग्रहे, न अस्माकं सर्वरे प्रेषिताः',
                    'दर्शनगणकः: एका समग्रसङ्ख्या (न व्यक्तिगतं डेटा) यथा पादे कुलदर्शनानि दृश्यन्ते',
                ],
                'p2' => [
                    'वयं ट्रैकिंगकुकीः, विश्लेषणकुकीः, विज्ञापनकुकीः वा न कुर्वामः।',
                ],
            ],
            [
                'h2' => 'तृतीयपक्षकुकीः',
                'p' => [
                    'यदा भक्तिसागरं प्रयुञ्जसि तदा इमे तृतीयपक्षाः कुकीः कुर्वन्ति:',
                ],
                'li' => [
                    'यूट्यूब (गूगल्): यदा प्रविष्टं चलचित्रं चलयसि तदा यूट्यूब कुकीः (यथा VISITOR_INFO1_LIVE, YSC, CONSENT) करोति — विश्लेषणाय, रुच्यर्थं, विज्ञापनवैयक्तिकरणाय च। वयं youtube-nocookie.com (गोपनीयतावर्धकमोडः) प्रयुञ्जमः यावत् प्लेबैकं न आरभ्यते तावत् अयं नियन्त्रितः।',
                    'गूगलफोण्ट्स: तव ब्राउज़र fonts.gstatic.com इत्यादीन् फोण्टान् याचते, यत्र कुकीः (यथा NID) स्यात्।',
                    'गूगलऐडसेन्स (सक्रियसति): यदा विज्ञापनं सक्रियं तदा गूगल् तस्य च सहभागिनः (डबलक्लिक्सहिताः) कुकीः (यथा IDE, DSID, FLC, AID, TAID, exchange_uid) कुर्वन्ति यथाऽन्यसु स्थलेषु तव भ्रमणानुसारं वैयक्तिकृतविज्ञापनानि दर्शयन्तु।',
                ],
            ],
            [
                'h2' => 'कुकीनामानि उद्देश्याः',
                'li' => [
                    'आवश्यकम्: तव अक्षरपरिमाणं, नगरं, UIरुचीन् स्मरितुम् (प्रथमपक्षः, localStorage)',
                    'विश्लेषणम् (यूट्यूब): सामग्रीस्वामिनां समग्रप्लेबैकसांख्यिकाः',
                    'विज्ञापनम् (ऐडसेन्स): सुसंगतविज्ञापनानि दर्शयितुम्, आवृत्तिं परिमितं कर्तुम्, प्रभावं मापयितुम्, कपटं प्रतिबन्धयितुम्',
                ],
            ],
            [
                'h2' => 'तव विकल्पाः',
                'p' => [
                    'त्वं ब्राउज़रसेटिंग्सु कुकीन् नियन्त्रयितुं शक्नोषि:',
                ],
                'li' => [
                    'सर्वकुकीन् अवरोधय (चलचित्रप्रदर्शनं रुचयश्च भङ्क्तुं शक्नोति)',
                    'केवलं तृतीयपक्षकुकीन् अवरोधय (अनुशंसितम् — प्रथमपक्षरुचयः चलन्ति, बहूनां ट्रैकिंग अवरुध्यते)',
                    'निर्गमने वा हस्तेन कुकीन् विलोपय',
                    'वैयक्तिकृतविज्ञापनाद् बहिः: <a href="https://adssettings.google.com">गूगलऐड्ससेटिंग्स्</a> अथवा <a href="https://www.aboutads.info/choices">नेटवर्कऐडव्हरटाइजिंगइनिशिएटिव</a>',
                    'डबलक्लिकाद् बहिः: <a href="https://adssettings.google.com/authenticated">गूगलऐड्ससेटिंग्स् (साइन-इन)</a>',
                ],
            ],
            [
                'h2' => 'कुकीविवरणानि',
                'p' => [
                    'अधस्तात् मुख्यकुकीनामानि सूच्यन्ते। नामानि अवधयश्च तृतीयपक्षेन कदापि परिवर्त्यन्ते।',
                ],
                'h2' => 'प्रथमपक्षः (भक्तिसागरः)',
                'li' => [
                    'bs.textsize — localStorage — स्थायिन् — अक्षरपरिमाणरुचिः (१, २, वा ३)',
                    'bs.city — localStorage — स्थायिन् — चयनितनगरकुंजी',
                    'bs.cityAuto — localStorage — स्थायिन् — किम् नगरम् स्वयमेव चयनितम्',
                    'bs.lyrics.translit — localStorage — स्थायिन् — लिप्यन्तरणटोगल्',
                    'bs.lyrics.meaning — localStorage — स्थायिन् — अर्थटोगल्',
                    'bs.lyrics.size — localStorage — स्थायिन् — गीतफोण्टपरिमाणम्',
                    'bs.visitCount — localStorage — स्थायिन् — स्थानीयफोलबेकदर्शनगणकः',
                ],
                'h2' => 'यूट्यूब / गूगल् (तृतीयपक्षः)',
                'li' => [
                    'VISITOR_INFO1_LIVE — ६मासाः — बैंडविड्थअनुमानम्',
                    'YSC — सत्रम् — प्लेबेकट्रैकिंग',
                    'CONSENT — २वर्षौ — EUसहमतिः',
                    'NID — ६मासाः — गूगलफोण्ट्स/रुचयः',
                    'IDE — १३मासाः — डबलक्लिकविज्ञापनलक्ष्यीकरणम्',
                    'DSID — २सप्ताहौ — साइन-इनउपयोक्ताओळख',
                ],
            ],
            [
                'h2' => 'परिवर्तनानि',
                'p' => [
                    'इयं नीतिः अद्यतनं भवति यदा वयं वैशिष्ट्यानि योजयामः वा तृतीयपक्षसेवाः परिवर्तन्ते। अधस्तात्तिथिः वर्तमानावृत्तिं दर्शयति।',
                ],
            ],
            [
                'h2' => 'सम्पर्कः',
                'p' => [
                    'इयं कुकीनीतिः विषये प्रश्ना:? {email} इति ईमेलम् प्रेषय।',
                ],
            ],
        ],
    ],
];