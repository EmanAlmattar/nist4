<?php
// 1. بدء الجلسة في أول السطر تماماً وقبل أي وسم HTML
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. التقاط اسم الملف الحالي تلقائياً لتجنب خطأ 404 إذا اختلف اسم الملف في السيرفر
$current_file = basename($_SERVER['PHP_SELF']);

// 3. التقاط اللغة من الرابط وتخزينها في الجلسة
if (isset($_GET['lang'])) {
    if ($_GET['lang'] == 'en' || $_GET['lang'] == 'ar') {
        $_SESSION['lang'] = $_GET['lang'];
    }
}

// 4. اعتماد اللغة الحالية (الافتراضية: العربية)
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';

// 5. مصفوفة الترجمة الكاملة لصفحة الاعتمادات والشراكات
$words = [
    'ar' => [
        'title' => 'N.I.S.T | الاعتمادات والشراكات',
        'home_hint' => 'الرئيسية',
        'main_title' => 'الاعتمادات والشراكات الرسمية',
        'subtitle' => 'يسعى المعهد الوطني للعلوم والتكنولوجيا بنجاح دائم لتوفير بيئة تعليمية معترف بها رسمياً، ومدعومة بشراكات استراتيجية تضمن التدريب العملي المكثف وفرص العمل المباشرة لمخرجاتنا.',
        
        // الأقسام
        'sec_accreditations' => '🏛️ الاعتمادات والتراخيص الرسمية',
        'sec_partnerships' => '🤝 الشراكات الاستراتيجية والتدريبية',
        
        // تفاصيل الاعتمادات
        'acc_1_title' => 'وزارة التعليم الفني والتدريب المهني',
        'acc_1_desc' => 'جميع برامج الدبلوم ومناهج المعهد مرخصة ومصادق عليها رسمياً وتخضع لمعايير الجودة الأكاديمية للوزارة.',
        
        'acc_2_title' => 'وزارة التعليم العالي والبحث العلمي',
        'acc_2_desc' => 'اعتماد وتنسيق مشترك لضمان سلاسة التجسير الأكاديمي ومواصلة البكالوريوس لخريجي المعهد المتفوقين.',
        
        'acc_3_title' => 'المجلس الطبي الأعلى',
        'acc_3_desc' => 'اعتماد خاص للبرامج الطبية (صيدلة، مساعد طبيب) مما يتيح للخريجين الحصول على تراخيص مزاولة المهنة فور التخرج.',
        
        // تفاصيل الشراكات
        'part_1_title' => 'المستشفيات والمراكز الطبية الكبرى',
        'part_1_desc' => 'شراكات تدريبية مكثفة توفر لطلاب الأقسام الطبية فرص التطبيق العملي السريري تحت إشراف نخبة من الأطباء.',
        
        'part_2_title' => 'شركات ومصانع الأدوية الرائدة',
        'part_2_desc' => 'بروتوكولات تعاون لتدريب طلاب تخصص الصيدلة على خطوط الإنتاج والرقابة الدوائية والتسويق الصيدلاني.',
        
        'part_3_title' => 'المؤسسات التقنية وشركات البرمجيات',
        'part_3_desc' => 'توفر لطلاب تخصص البرمجيات والحاسوب فرص الاحتكاك بسوق العمل الحقيقي وتطوير مشاريع تخرج نوعية.',
        
        'footer_text' => 'شراكاتنا هي الجسر الذي يعبر بطلابنا من مقاعد الدراسة إلى التميز المهني في سوق العمل.'
    ],
    'en' => [
        'title' => 'N.I.S.T | Accreditations & Partnerships',
        'home_hint' => 'Home',
        'main_title' => 'Official Accreditations & Partnerships',
        'subtitle' => 'The National Institute of Science and Technology consistently strives to provide an officially recognized educational environment, backed by strategic partnerships that guarantee intensive practical training and direct career opportunities.',
        
        // Sections
        'sec_accreditations' => '🏛️ Official Accreditations & Licenses',
        'sec_partnerships' => '🤝 Strategic & Training Partnerships',
        
        // Accreditations Details
        'acc_1_title' => 'Ministry of Technical Education & Vocational Training',
        'acc_1_desc' => 'All diploma programs and curricula are officially licensed and approved, complying with the ministry\'s academic quality standards.',
        
        'acc_2_title' => 'Ministry of Higher Education & Scientific Research',
        'acc_2_desc' => 'Joint accreditation and coordination to ensure smooth academic bridging for top graduates to pursue their Bachelor\'s degrees.',
        
        'acc_3_title' => 'Supreme Medical Council',
        'acc_3_desc' => 'Special accreditation for medical programs (Pharmacy, Physician Assistant), enabling graduates to obtain professional practice licenses immediately upon graduation.',
        
        // Partnerships Details
        'part_1_title' => 'Major Hospitals & Medical Centers',
        'part_1_desc' => 'Intensive training partnerships providing medical students with clinical application opportunities under the supervision of elite physicians.',
        
        'part_2_title' => 'Leading Pharmaceutical Companies & Factories',
        'part_2_desc' => 'Cooperation protocols to train pharmacy students on production lines, quality control, and pharmaceutical marketing.',
        
        'part_3_title' => 'Tech Corporations & Software Houses',
        'part_3_desc' => 'Providing IT and software students with real-world market exposure and opportunities to develop innovative graduation projects.',
        
        'footer_text' => 'Our partnerships are the bridge carrying our students from classrooms to professional excellence in the labor market.'
    ]
];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $words[$lang]['title']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Orbitron:wght@600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <style>
        :root {
            --primary: #1c2b59; --accent: #f26b21; --bg-gradient: linear-gradient(135deg, #f5f8ff 0%, #eef3ff 100%);
            --text-dark: #121c3a; --card-bg: rgba(255, 255, 255, 0.85); 
            --card-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.04);
            --border-color: rgba(28, 43, 89, 0.08);
        }
        .dark-mode {
            --primary: #4475f6; --bg-gradient: linear-gradient(135deg, #050914 0%, #0b1326 100%);
            --text-dark: #e2e8f0; --card-bg: rgba(17, 26, 51, 0.75); 
            --card-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            --border-color: rgba(255, 255, 255, 0.08);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; transition: background 0.3s, color 0.3s, border-color 0.3s, transform 0.3s; }
        
        body { background: var(--bg-gradient); color: var(--text-dark); min-height: 100vh; padding-top: 130px; overflow-x: hidden; }
        
        header { position: fixed; top: 0; left: 0; width: 100%; background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px); border-bottom: 1px solid var(--border-color); padding: 18px 5%; display: flex; justify-content: space-between; align-items: center; z-index: 1000; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03); }
        .dark-mode header { background: rgba(11, 19, 38, 0.8); }
        .logo-box h2 { font-family: 'Orbitron', sans-serif; color: var(--primary); font-size: 1.6rem; font-weight: 800; }
        .logo-box span { color: var(--accent); }
        
        .home-btn { text-decoration: none; background: rgba(242, 107, 33, 0.1); color: var(--accent); width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
        .home-btn:hover { background: var(--accent); color: white; transform: scale(1.05); }
        .lang-btn { background: var(--primary); color: white; border: none; padding: 8px 18px; border-radius: 12px; cursor: pointer; font-weight: 700; text-decoration: none; font-size: 0.9rem; box-shadow: 0 4px 12px rgba(28, 43, 89, 0.15); }
        .lang-btn:hover { opacity: 0.9; transform: translateY(-1px); }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        
        .page-title-area { text-align: center; margin-bottom: 50px; }
        .page-title-area h1 { font-size: 2.8rem; font-weight: 900; color: var(--primary); }
        .dark-mode .page-title-area h1 { color: #fff; }
        .page-title-area p { max-width: 850px; margin: 15px auto 0; font-size: 1.1rem; line-height: 1.8; font-weight: 600; opacity: 0.85; }
        .page-title-area::after { content: ''; display: block; width: 80px; height: 5px; background: var(--accent); margin: 20px auto 0; border-radius: 10px; }

        .section-area { margin-bottom: 50px; }
        .section-title { font-size: 1.4rem; font-weight: 800; color: var(--primary); margin-bottom: 25px; padding: 10px 20px; background: rgba(28, 43, 89, 0.05); border-radius: 12px; display: inline-block; }
        .dark-mode .section-title { color: #fff; background: rgba(255, 255, 255, 0.05); }

        .cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 25px; }
        
        .partner-card { 
            background: var(--card-bg); 
            backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--border-color); 
            border-radius: 20px; padding: 30px; 
            box-shadow: var(--card-shadow); 
            display: flex; flex-direction: column; gap: 12px;
            text-align: start;
        }
        .partner-card:hover { 
            transform: translateY(-5px); 
            border-color: var(--accent); 
            box-shadow: 0 12px 35px rgba(242, 107, 33, 0.1);
        }
        
        .card-icon { width: 50px; height: 50px; background: rgba(242, 107, 33, 0.1); color: var(--accent); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
        .partner-card h3 { font-size: 1.25rem; font-weight: 800; color: var(--text-dark); }
        .dark-mode .partner-card h3 { color: #fff; }
        .partner-card p { font-size: 0.95rem; opacity: 0.8; line-height: 1.7; font-weight: 600; }

        .footer-banner { text-align: center; margin: 40px 0 80px; padding: 25px; background: var(--card-bg); border-radius: 20px; border: 1px solid var(--border-color); font-weight: 700; font-size: 1rem; box-shadow: var(--card-shadow); display: flex; align-items: center; justify-content: center; gap: 10px; }
        
        @media (max-width: 768px) {
            .page-title-area h1 { font-size: 2.1rem; }
            .cards-grid { grid-template-columns: 100%; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo-box" style="display: flex; align-items: center; gap: 15px;">
            <a href="index.php" class="home-btn" title="<?php echo $words[$lang]['home_hint']; ?>">
                <i class="fas fa-home"></i>
            </a>
            <h2>N.I.S.T <span>PORTAL</span></h2>
        </div>
        <div style="display: flex; align-items: center; gap: 12px;">
            <?php if ($lang == 'ar'): ?>
                <a href="<?php echo $current_file; ?>?lang=en" class="lang-btn">English</a>
            <?php else: ?>
                <a href="<?php echo $current_file; ?>?lang=ar" class="lang-btn" style="font-family:'Cairo';">العربية</a>
            <?php endif; ?>
            <button onclick="document.body.classList.toggle('dark-mode')" style="background: rgba(28, 43, 89, 0.05); border: none; width: 40px; height: 40px; border-radius: 12px; cursor: pointer; font-size: 1.1rem; color: var(--primary);"><i class="fas fa-moon"></i></button>
        </div>
    </header>

    <div class="container">
        
        <div class="page-title-area" data-aos="fade-down">
            <h1><?php echo $words[$lang]['main_title']; ?></h1>
            <p><?php echo $words[$lang]['subtitle']; ?></p>
        </div>

        <div class="section-area" data-aos="fade-up">
            <div class="section-title"><?php echo $words[$lang]['sec_accreditations']; ?></div>
            <div class="cards-grid">
                
                <div class="partner-card">
                    <div class="card-icon"><i class="fas fa-gavel"></i></div>
                    <h3><?php echo $words[$lang]['acc_1_title']; ?></h3>
                    <p><?php echo $words[$lang]['acc_1_desc']; ?></p>
                </div>

                <div class="partner-card">
                    <div class="card-icon"><i class="fas fa-graduation-cap"></i></div>
                    <h3><?php echo $words[$lang]['acc_2_title']; ?></h3>
                    <p><?php echo $words[$lang]['acc_2_desc']; ?></p>
                </div>

                <div class="partner-card">
                    <div class="card-icon"><i class="fas fa-heart-pulse"></i></div>
                    <h3><?php echo $words[$lang]['acc_3_title']; ?></h3>
                    <p><?php echo $words[$lang]['acc_3_desc']; ?></p>
                </div>

            </div>
        </div>

        <div class="section-area" data-aos="fade-up">
            <div class="section-title"><?php echo $words[$lang]['sec_partnerships']; ?></div>
            <div class="cards-grid">
                
                <div class="partner-card">
                    <div class="card-icon"><i class="fas fa-hospital"></i></div>
                    <h3><?php echo $words[$lang]['part_1_title']; ?></h3>
                    <p><?php echo $words[$lang]['part_1_desc']; ?></p>
                </div>

                <div class="partner-card">
                    <div class="card-icon"><i class="fas fa-capsules"></i></div>
                    <h3><?php echo $words[$lang]['part_2_title']; ?></h3>
                    <p><?php echo $words[$lang]['part_2_desc']; ?></p>
                </div>

                <div class="partner-card">
                    <div class="card-icon"><i class="fas fa-laptop-code"></i></div>
                    <h3><?php echo $words[$lang]['part_3_title']; ?></h3>
                    <p><?php echo $words[$lang]['part_3_desc']; ?></p>
                </div>

            </div>
        </div>

        <div class="footer-banner" data-aos="zoom-in">
            <i class="fas fa-handshake" style="color: var(--accent); font-size: 1.3rem;"></i>
            <span><?php echo $words[$lang]['footer_text']; ?></span>
        </div>

    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 600, once: true });
    </script>
</body>
</html>