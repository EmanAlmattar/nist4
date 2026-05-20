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

// 5. مصفوفة الترجمة الكاملة المعتمدة على بيانات الأوائل الحقيقية للمعهد
$words = [
    'ar' => [
        'title' => 'N.I.S.T | لوحة الشرف وقصص النجاح',
        'home_hint' => 'الرئيسية',
        'main_title' => 'لوحة الشرف وقصص النجاح',
        'subtitle' => 'للسنة الرابعة على التوالي.. المعهد الوطني للعلوم والتكنولوجيا يتربع على الصدارة ويحتفي بمخرجاته من أوائل الجمهورية',
        
        // الأعوام الدراسية
        'year_24_25' => '📅 العام الدراسي 2024 / 2025 م',
        'year_22_23' => '📅 العام الدراسي 2022 / 2023 م',
        'year_21_22' => '📅 العام الدراسي 2021 / 2022 م',
        
        // المراتب والتخصصات
        'major' => 'التخصص:',
        'rank_1' => '🥇 الأول على مستوى الجمهورية',
        'rank_2' => '🥈 الثاني على مستوى الجمهورية',
        'rank_3' => '🥉 الثالث على مستوى الجمهورية',
        
        // أسماء وتخصصات الطلاب
        'student_1' => 'يزيد أحمد علي مثنى العطري',
        'major_pharma' => 'صيدلة',
        
        'student_2' => 'إيمان محمد صالح أحمد',
        
        'student_3' => 'صفاء عبدالكريم قاسم أحمد ويس',
        'major_assistant' => 'مساعد طبيب',
        
        'student_4' => 'منجم الدين عبدالله محمد المسلمي',
        
        'student_5' => 'وضاح عبدالله الصغير البدجي',
        'major_software' => 'برمجيات (حاسوب)',
        
        'student_6' => 'هلال عبدالحكيم العودي',
        
        'student_7' => 'معين فضل محمد قاسم',
        
        'student_8' => 'رخيصة خالد إدريس',
        
        // العبارة الختامية وتحويلها لزر تفاعلي
        'cta_title' => 'عزيزي الطالب/ة.. ننتظرك لتكون أنت من أوائل الجمهورية السنة القادمة! 🎓',
        'cta_btn' => 'كن من النخبة وانضم إلينا الآن ⚡'
    ],
    'en' => [
        'title' => 'N.I.S.T | Honors & Success Stories',
        'home_hint' => 'Home',
        'main_title' => 'Honors & Success Stories',
        'subtitle' => 'For the 4th consecutive year.. The National Institute of Science and Technology leads the way, celebrating its top-ranking graduates nationwide.',
        
        // Academic Years
        'year_24_25' => '📅 Academic Year 2024 / 2025',
        'year_22_23' => '📅 Academic Year 2022 / 2023',
        'year_21_22' => '📅 Academic Year 2021 / 2022',
        
        // Ranks & Majors
        'major' => 'Major:',
        'rank_1' => '🥇 1st Place Republic-Wide',
        'rank_2' => '🥈 2nd Place Republic-Wide',
        'rank_3' => '🥉 3rd Place Republic-Wide',
        
        // Students names and majors
        'student_1' => 'Yazeed Ahmed Ali Muthanna Al-Atri',
        'major_pharma' => 'Pharmacy',
        
        'student_2' => 'Iman Mohamed Saleh Ahmed',
        
        'student_3' => 'Safaa Abdulkarim Qasim Ahmed Wais',
        'major_assistant' => 'Physician Assistant',
        
        'student_4' => 'Manjam Al-Din Abdullah Mohamed Al-Muslimi',
        
        'student_5' => 'Waddah Abdullah Al-Sagheer Al-Badji',
        'major_software' => 'Software (Computer Science)',
        
        'student_6' => 'Helal Abdulhakim Al-Oudi',
        
        'student_7' => 'Moeen Fadhl Mohamed Qasim',
        'student_8' => 'Rakhisa Khaled Idrees',
        
        // CTA Button Text
        'cta_title' => 'Dear Student.. We are waiting for you to be among the top in the Republic next year! 🎓',
        'cta_btn' => 'Be part of the elite and join us now ⚡'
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
        .page-title-area p { max-width: 850px; margin: 15px auto 0; font-size: 1.15rem; line-height: 1.8; font-weight: 700; color: #4a5568; }
        .dark-mode .page-title-area p { color: #cbd5e1; }
        .page-title-area::after { content: ''; display: block; width: 80px; height: 5px; background: var(--accent); margin: 20px auto 0; border-radius: 10px; }

        .year-section { margin-bottom: 50px; }
        .year-title { font-size: 1.4rem; font-weight: 800; color: var(--primary); margin-bottom: 25px; padding: 10px 20px; background: rgba(28, 43, 89, 0.05); border-radius: 12px; display: inline-block; }
        .dark-mode .year-title { color: #fff; background: rgba(255, 255, 255, 0.05); }

        .honors-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 25px; margin-bottom: 20px; }
        
        .honor-card { 
            background: var(--card-bg); 
            backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--border-color); 
            border-radius: 20px; padding: 30px; 
            box-shadow: var(--card-shadow); 
            display: flex; flex-direction: column; gap: 10px;
            text-align: start; position: relative; overflow: hidden;
        }
        .honor-card:hover { 
            transform: translateY(-5px); 
            border-color: var(--accent); 
            box-shadow: 0 12px 35px rgba(242, 107, 33, 0.1);
        }
        
        .honor-card h3 { font-size: 1.25rem; font-weight: 800; color: var(--text-dark); margin-top: 5px; }
        .dark-mode .honor-card h3 { color: #fff; }
        .major-info { font-size: 1rem; font-weight: 700; color: #4a5568; }
        .dark-mode .major-info { color: #cbd5e1; }
        .major-info span { color: var(--accent); }
        .rank-badge { font-size: 0.95rem; font-weight: 800; color: var(--primary); margin-top: 5px; padding: 6px 12px; background: rgba(28, 43, 89, 0.03); border-radius: 8px; display: inline-block; width: max-content; }
        .dark-mode .rank-badge { color: #a3bffa; background: rgba(255, 255, 255, 0.02); }

        .cta-banner { text-align: center; margin: 60px 0 80px; padding: 45px 30px; background: linear-gradient(135deg, #1c2b59 0%, #111a36 100%); color: white; border-radius: 24px; box-shadow: 0 15px 35px rgba(28, 43, 89, 0.2); display: flex; flex-direction: column; align-items: center; gap: 20px; }
        .cta-banner h2 { font-size: 1.6rem; font-weight: 800; line-height: 1.7; max-width: 800px; }
        
        .register-link-btn { text-decoration: none; background: var(--accent); color: white; padding: 15px 35px; border-radius: 14px; font-weight: 800; font-size: 1.1rem; box-shadow: 0 6px 25px rgba(242, 107, 33, 0.3); display: inline-flex; align-items: center; justify-content: center; gap: 10px; }
        .register-link-btn:hover { transform: translateY(-3px) scale(1.02); opacity: 0.95; box-shadow: 0 10px 30px rgba(242, 107, 33, 0.4); color: white; }
        
        @media (max-width: 768px) {
            .page-title-area h1 { font-size: 2.1rem; }
            .honors-grid { grid-template-columns: 100%; }
            .cta-banner h2 { font-size: 1.3rem; }
            .register-link-btn { width: 100%; padding: 14px; font-size: 1rem; }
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

        <div class="year-section" data-aos="fade-up">
            <div class="year-title"><?php echo $words[$lang]['year_24_25']; ?></div>
            <div class="honors-grid">
                
                <div class="honor-card">
                    <h3><?php echo $words[$lang]['student_1']; ?></h3>
                    <div class="major-info"><?php echo $words[$lang]['major']; ?> <span><?php echo $words[$lang]['major_pharma']; ?></span></div>
                    <div class="rank-badge"><?php echo $words[$lang]['rank_1']; ?></div>
                </div>

                <div class="honor-card">
                    <h3><?php echo $words[$lang]['student_2']; ?></h3>
                    <div class="major-info"><?php echo $words[$lang]['major']; ?> <span><?php echo $words[$lang]['major_pharma']; ?></span></div>
                    <div class="rank-badge"><?php echo $words[$lang]['rank_1']; ?></div>
                </div>

                <div class="honor-card">
                    <h3><?php echo $words[$lang]['student_3']; ?></h3>
                    <div class="major-info"><?php echo $words[$lang]['major']; ?> <span><?php echo $words[$lang]['major_assistant']; ?></span></div>
                    <div class="rank-badge"><?php echo $words[$lang]['rank_3']; ?></div>
                </div>

            </div>
        </div>

        <div class="year-section" data-aos="fade-up">
            <div class="year-title"><?php echo $words[$lang]['year_22_23']; ?></div>
            <div class="honors-grid">
                
                <div class="honor-card">
                    <h3><?php echo $words[$lang]['student_4']; ?></h3>
                    <div class="major-info"><?php echo $words[$lang]['major']; ?> <span><?php echo $words[$lang]['major_pharma']; ?></span></div>
                    <div class="rank-badge"><?php echo $words[$lang]['rank_1']; ?></div>
                </div>

                <div class="honor-card">
                    <h3><?php echo $words[$lang]['student_5']; ?></h3>
                    <div class="major-info"><?php echo $words[$lang]['major']; ?> <span><?php echo $words[$lang]['major_software']; ?></span></div>
                    <div class="rank-badge"><?php echo $words[$lang]['rank_1']; ?></div>
                </div>

                <div class="honor-card">
                    <h3><?php echo $words[$lang]['student_6']; ?></h3>
                    <div class="major-info"><?php echo $words[$lang]['major']; ?> <span><?php echo $words[$lang]['major_assistant']; ?></span></div>
                    <div class="rank-badge"><?php echo $words[$lang]['rank_2']; ?></div>
                </div>

            </div>
        </div>

        <div class="year-section" data-aos="fade-up">
            <div class="year-title"><?php echo $words[$lang]['year_21_22']; ?></div>
            <div class="honors-grid">
                
                <div class="honor-card">
                    <h3><?php echo $words[$lang]['student_7']; ?></h3>
                    <div class="major-info"><?php echo $words[$lang]['major']; ?> <span><?php echo $words[$lang]['major_pharma']; ?></span></div>
                    <div class="rank-badge"><?php echo $words[$lang]['rank_1']; ?></div>
                </div>

                <div class="honor-card">
                    <h3><?php echo $words[$lang]['student_8']; ?></h3>
                    <div class="major-info"><?php echo $words[$lang]['major']; ?> <span><?php echo $words[$lang]['major_assistant']; ?></span></div>
                    <div class="rank-badge"><?php echo $words[$lang]['rank_1']; ?></div>
                </div>

            </div>
        </div>

        <div class="cta-banner" data-aos="zoom-in">
            <h2><?php echo $words[$lang]['cta_title']; ?></h2>
            
            <a href="student_guide.php" class="register-link-btn">
                <?php echo $words[$lang]['cta_btn']; ?>
            </a>
        </div>

    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 600, once: true });
    </script>
</body>
</html>