<?php
declare(strict_types=1);

/* About page content — see lib/pages.php for the shape. */

return [
    'en' => [
        'title' => 'About Bhakti Sagar',
        'intro' => 'Bhakti Sagar (भक्ति सागर — "ocean of devotion") is a free devotional web app that suggests Hindu shlokas, bhajans and aartis according to the panchang and the time of day, with a built-in YouTube player, live temple darshan and four languages. No login, no fees, no database — it loads fast even on a slow connection.',
        'sections' => [
            [
                'h2' => 'How the suggestions work',
                'p' => [
                    'Every suggestion follows the Hindu panchang: the week-day (वार), the lunar date (तिथि), the nakshatra and the day\'s festivals, combined with the six time slots of the day — from Brahma Muhurta (4–6 AM) through Pratah, Madhyahna, Sandhya, Godhuli to Ratri.',
                    'Pick a city and the panchang is computed for that place\'s sunrise. The "Today\'s picks" section always shows why a song was chosen — which rule matched today — so nothing is a black box.',
                ],
            ],
            [
                'h2' => 'What you will find',
                'li' => [
                    'A catalogue of 59 shlokas, bhajans and aartis with lyrics, transliteration and meaning in Hindi, English and Gujarati',
                    'Aartis for every major deity — Ganesh, Shiv, Lakshmi, Saraswati, Hanuman, Ram, Krishna, Durga, Ganga, Surya, Shani and more',
                    'Live darshan: 12 Jyotirlinga temples plus the Parmarth Niketan Ganga Aarti at Rishikesh, shown only while a stream is actually running',
                    'A panchang strip with tithi, nakshatra, sunrise/sunset and festivals for 40+ Indian cities',
                    'Festival pages with the date, panchang and devotional suggestions for that day',
                    'A player with a queue, large-print mode and keyboard controls — built for elderly readers',
                ],
            ],
            [
                'h2' => 'Where the audio comes from',
                'p' => [
                    'We do not host any audio or video. Every track plays from well-known official devotional channels on YouTube (T-Series Bhakti Sagar, Shemaroo Bhakti, Rajshri Soul, Saregama and others) through an embedded player in privacy-enhanced mode. All rights to the recordings remain with their artists and labels; this site simply helps you find the right one at the right time.',
                    'Lyrics are devotional texts in the public domain, presented with transliteration and meaning for readers.',
                ],
            ],
            [
                'h2' => 'Who runs this site',
                'p' => [
                    'Bhakti Sagar is an independent project, not affiliated with any temple, trust or company. Suggestions are computed locally in your browser and on our small file-based server — there is no account system and no tracking of who you are.',
                    'Found a wrong date, a broken video or a missing aarti? We fix things quickly — write to {email}.',
                ],
            ],
        ],
    ],

    'hi' => [
        'title' => 'भक्ति सागर के बारे में',
        'intro' => 'भक्ति सागर (Bhakti Sagar — "भक्ति का सागर") एक मुफ़्त भक्ति वेब ऐप है जो पंचांग और दिन के समय के अनुसार हिंदू श्लोक, भजन और आरती के सुझाव देता है — इसमें बिल्ट-इन YouTube प्लेयर, लाइव मंदिर दर्शन और चार भाषाएँ हैं। न लॉगिन, न फ़ीस, न डेटाबेस — धीमे इंटरनेट पर भी यह तेज़ी से खुलता है।',
        'sections' => [
            [
                'h2' => 'सुझाव कैसे बनते हैं',
                'p' => [
                    'हर सुझाव हिंदू पंचांग के अनुसार बनता है: वार, तिथि, नक्षत्र और उस दिन के त्योहार, साथ में दिन के छह समय-खंड — ब्रह्म मुहूर्त (सुबह 4–6) से प्रातः, मध्याह्न, संध्या, गोधूलि होते हुए रात्रि तक।',
                    'शहर चुनिए तो उस जगह के सूर्योदय के अनुसार पंचांग निकलता है। "आज के सुझाव" में यह भी लिखा रहता है कि गाना क्यों चुना गया — आज कौन-सा नियम मिला — कुछ भी छुपा नहीं रहता।',
                ],
            ],
            [
                'h2' => 'आपको क्या मिलेगा',
                'li' => [
                    '59 श्लोक, भजन और आरतियों की सूची — हिंदी, अंग्रेज़ी और गुजराती में बोल, लिप्यंतरण और अर्थ के साथ',
                    'हर प्रमुख देवता की आरती — गणेश, शिव, लक्ष्मी, सरस्वती, हनुमान, राम, कृष्ण, दुर्गा, गंगा, सूर्य, शनि और भी बहुत',
                    'लाइव दर्शन: 12 ज्योतिर्लिंग मंदिर और ऋषिकेश का परमार्थ निकेतन गंगा आरती — स्ट्रीम चलने पर ही दिखते हैं',
                    '40 से ज़्यादा भारतीय शहरों के लिए तिथि, नक्षत्र, सूर्योदय-सूर्यास्त और त्योहारों वाली पंचांग पट्टी',
                    'हर त्योहार के लिए अलग पेज — तिथि, पंचांग और उस दिन के भक्ति सुझाव',
                    'कतार वाला प्लेयर, बड़े-अक्षर मोड और कीबोर्ड कंट्रोल — बुज़ुर्ग पाठकों के लिए बनाया गया',
                ],
            ],
            [
                'h2' => 'आवाज़ कहाँ से आती है',
                'p' => [
                    'हम कोई ऑडियो या वीडियो होस्ट नहीं करते। हर गाना YouTube के जाने-माने आधिकारिक भक्ति चैनलों (T-Series Bhakti Sagar, Shemaroo Bhakti, Rajshri Soul, Saregama आदि) से प्राइवेसी-एनहांस्ड मोड के एम्बेडेड प्लेयर में चलता है। रिकॉर्डिंग के सारे अधिकार कलाकारों और लेबल के पास ही रहते हैं — यह साइट बस सही समय पर सही गाना खोजने में मदद करती है।',
                    'बोल जनता की संपत्ति (public domain) की भक्ति रचनाएँ हैं, जो पाठकों के लिए लिप्यंतरण और अर्थ के साथ प्रस्तुत हैं।',
                ],
            ],
            [
                'h2' => 'यह साइट कौन चलाता है',
                'p' => [
                    'भक्ति सागर एक स्वतंत्र प्रोजेक्ट है — किसी मंदिर, ट्रस्ट या कंपनी से जुड़ा नहीं। सुझाव आपके ब्राउज़र और हमारे छोटे फ़ाइल-आधारित सर्वर पर निकाले जाते हैं — न कोई अकाउंट सिस्टम है, न आप कौन हैं यह ट्रैक होता है।',
                    'तारीख़ ग़लत लगी, वीडियो टूटा या कोई आरती छूटी? हम जल्दी ठीक करते हैं — {email} पर लिखिए।',
                ],
            ],
        ],
    ],

    'gu' => [
        'title' => 'ભક્તિ સાગર વિશે',
        'intro' => 'ભક્તિ સાગર (Bhakti Sagar — "ભક્તિનું સાગર") એક મફત ભક્તિ વેબ એપ છે જે પંચાંગ અને દિવસના સમય મુજબ હિન્દુ શ્લોક, ભજન અને આરતીના સૂચનો આપે છે — તેમાં બિલ્ટ-ઇન YouTube પ્લેયર, લાઇવ મંદિર દર્શન અને ચાર ભાષાઓ છે. ન લોગિન, ન ફી, ન ડેટાબેસ — ધીમા ઇન્ટરનેટ પર પણ ઝડપથી ખૂલે છે.',
        'sections' => [
            [
                'h2' => 'સૂચનો કેવી રીતે બને છે',
                'p' => [
                    'દરેક સૂચન હિન્દુ પંચાંગ મુજબ બને છે: વાર, તિથિ, નક્ષત્ર અને તે દિવસના તહેવારો, સાથે દિવસના છ સમય-ખંડ — બ્રહ્મ મુહૂર્ત (સવારે 4–6) થી પ્રાતઃ, મધ્યાહ્ન, સંધ્યા, ગોધૂળિ થઈને રાત્રિ સુધી.',
                    'શહેર પસંદ કરો તો તે જગ્યાના સૂર્યોદય મુજબ પંચાંગ નીકળે છે. "આજના સૂચનો"માં એ પણ લખેલ રહે છે કે ગીત શા માટે પસંદ થયું — આજે કયો નિયમ મળ્યો — કંઈ પણ છુપાયેલું નથી.',
                ],
            ],
            [
                'h2' => 'તમને શું મળશે',
                'li' => [
                    '59 શ્લોક, ભજન અને આરતીની યાદી — હિન્દી, અંગ્રેજી અને ગુજરાતીમાં શબ્દો, લિપ્યંતરણ અને અર્થ સાથે',
                    'દરેક પ્રમુખ દેવતાની આરતી — ગણેશ, શિવ, લક્ષ્મી, સરસ્વતી, હનુમાન, રામ, કૃષ્ણ, દુર્ગા, ગંગા, સૂર્ય, શનિ અને વધુ',
                    'લાઇવ દર્શન: 12 જ્યોતિર્લિંગ મંદિરો અને ઋષિકેશની પરમાર્થ નિકેતન ગંગા આરતી — સ્ટ્રીમ ચાલે ત્યારે જ દેખાય',
                    '40 થી વધુ ભારતીય શહેરો માટે તિથિ, નક્ષત્ર, સૂર્યોદય-સૂર્યાસ્ત અને તહેવારોવાળી પંચાંગ પટ્ટી',
                    'દરેક તહેવાર માટે અલગ પેજ — તિથિ, પંચાંગ અને તે દિવસના ભક્તિ સૂચનો',
                    'કતારવાળો પ્લેયર, મોટા અક્ષરોનો મોડ અને કીબોર્ડ કંટ્રોલ — વૃદ્ધ વાચકો માટે બનાવેલ',
                ],
            ],
            [
                'h2' => 'અવાજ ક્યાંથી આવે છે',
                'p' => [
                    'અમે કોઈ ઓડિયો કે વિડિયો હોસ્ટ કરતા નથી. દરેક ગીત YouTube ના જાણીતા સત્તાવાર ભક્તિ ચેનલો (T-Series Bhakti Sagar, Shemaroo Bhakti, Rajshri Soul, Saregama વગેરે) માંથી પ્રાઇવસી-એનહાન્સ્ડ મોડના એમ્બેડેડ પ્લેયરમાં ચાલે છે. રેકોર્ડિંગના બધા અધિકાર કલાકારો અને લેબલ પાસે જ રહે છે — આ સાઇટ માત્ર સાચા સમયે સાચું ગીત શોધવામાં મદદ કરે છે.',
                    'શબ્દો જનતાની મિલકત (public domain)ની ભક્તિ રચનાઓ છે, જે વાચકો માટે લિપ્યંતરણ અને અર્થ સાથે છે.',
                ],
            ],
            [
                'h2' => 'આ સાઇટ કોણ ચલાવે છે',
                'p' => [
                    'ભક્તિ સાગર એક સ્વતંત્ર પ્રોજેક્ટ છે — કોઈ મંદિર, ટ્રસ્ટ કે કંપની સાથે જોડાયેલ નથી. સૂચનો તમારા બ્રાઉઝર અને અમારા નાના ફાઇલ-આધારિત સર્વર પર નીકળે છે — ન કોઈ એકાઉન્ટ સિસ્ટમ છે, ન તમે કોણ છો તે ટ્રેક થાય છે.',
                    'તારીખ ખોટી લાગી, વિડિયો તૂટ્યો કે કોઈ આરતી છૂટી? અમે ઝડપથી ઠીક કરીએ છીએ — {email} પર લખો.',
                ],
            ],
        ],
    ],
];
