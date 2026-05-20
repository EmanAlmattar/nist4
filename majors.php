<?php
session_start();

// 1. إدارة جلسة اللغة (الافتراضي: العربية)
if (isset($_GET['lang'])) {
    if ($_GET['lang'] == 'en' || $_GET['lang'] == 'ar') {
        $_SESSION['lang'] = $_GET['lang'];
    }
}
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';

// 2. مصفوفة الترجمة الكاملة للتخصصات المأخوذة من البروشور
$words = [
    'ar' => [
        'title' => 'N.I.S.T | التخصصات الأكاديمية المتاحة',
        'home_hint' => 'العودة للصفحة الرئيسية',
        'main_title' => 'التخصصات والأقسام الأكاديمية',
        'subtitle' => 'اكتشف البرامج الدبلوماسية المعتمدة في المعهد الوطني للعلوم والتكنولوجيا وابدأ رحلتك الاحترافية',
        
        // الأقسام الرئيسية
        'sec_after_highschool' => '🎓 دبلوم سنتين (بعد الثانوية العامة)',
        'sec_after_highschool_sub' => 'فرص ذهبية لخريجي الثانوية العامة لمواصلة المسار التعليمي دون انقطاع',
        'sec_after_tase3' => '📚 دبلوم ثلاث سنوات (بعد الصف التاسع)',
        'sec_after_tase3_sub' => 'ابدأ رحلتك مبكراً نحو المستقبل بشهادة مهنية متخصصة تفتح لك أبواب العمل',
        
        // أسماء التخصصات (دبلوم سنتين)
        'pharmacy' => 'دبلوم صيدلة',
        'nursing' => 'تمريض عام',
        'midwife' => 'قبالة مجتمع',
        'doc_assistant' => 'مساعد طبيب',
        'accounting' => 'محاسبة',
        'architecture' => 'هندسة معمارية',
        'it' => 'تقنية معلومات (IT)',
        'mis' => 'نظم معلومات إدارية',
        'business' => 'إدارة أعمال',
        
        // أسماء التخصصات (دبلوم ثلاث سنوات)
        't_computer' => 'حاسوب عام',
        't_midwife' => 'قبالة مجتمع',
        't_accounting' => 'محاسبة محوسبة',
        
        // بطاقات وتفاصيل
        'new_badge' => 'جديد',
        'btn_apply' => 'سجل الآن والتحق بالدبلوم',
        'duration_2' => 'مدة الدراسة: سنتين أكاديميتين',
        'duration_3' => 'مدة الدراسة: ثلاث سنوات دراسية'
    ],
    'en' => [
        'title' => 'N.I.S.T | Available Academic Majors',
        'home_hint' => 'Back to Home',
        'main_title' => 'Academic Programs & Majors',
        'subtitle' => 'Explore accredited diploma programs at the National Institute of Science and Technology',
        
        // Main Sections
        'sec_after_highschool' => '🎓 Two-Year Diploma (After High School)',
        'sec_after_highschool_sub' => 'Golden opportunities for high school graduates to continue their academic path',
        'sec_after_tase3' => '📚 Three-Year Diploma (After 9th Grade)',
        'sec_after_tase3_sub' => 'Start your future early with a specialized professional degree',
        
        // Majors (2 Years)
        'pharmacy' => 'Pharmacy Diploma',
        'nursing' => 'General Nursing',
        'midwife' => 'Community Midwifery',
        'doc_assistant' => 'Physician Assistant',
        'accounting' => 'Accounting',
        'architecture' => 'Architectural Engineering',
        'it' => 'Information Technology (IT)',
        'mis' => 'Management Information Systems (MIS)',
        'business' => 'Business Administration',
        
        // Majors (3 Years)
        't_computer' => 'General Computer',
        't_midwife' => 'Community Midwifery',
        't_accounting' => 'Computerized Accounting',
        
        // Badges & Actions
        'new_badge' => 'New',
        'btn_apply' => 'Register Now & Apply',
        'duration_2' => 'Duration: 2 Academic Years',
        'duration_3' => 'Duration: 3 Academic Years'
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
            --primary: #1c2b59; --accent: #f26b21; --bg-light: #f5f8ff; --text-dark: #121c3a;
            --card-bg: #ffffff; --card-shadow: 0 12px 40px rgba(28, 43, 89, 0.05); --border-color: rgba(28, 43, 89, 0.06);
            --success: #10b981; --danger: #ef4444; --warning: #f59e0b;
        }
        .dark-mode {
            --primary: #4475f6; --bg-light: #080d1a; --text-dark: #e2e8f0; --card-bg: #111a33;
            --card-shadow: 0 15px 45px rgba(0, 0, 0, 0.3); --border-color: rgba(255, 255, 255, 0.08);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; transition: background-color 0.4s, color 0.4s, border-color 0.4s, transform 0.2s; }
        body { background-color: var(--bg-light); color: var(--text-dark); min-height: 100vh; padding-top: 130px; overflow-x: hidden; }
        
        header { position: fixed; top: 0; left: 0; width: 100%; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); border-bottom: 1px solid var(--border-color); padding: 18px 5%; display: flex; justify-content: space-between; align-items: center; z-index: 1000; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .dark-mode header { background: rgba(17, 26, 51, 0.85); }
        .logo-box h2 { font-family: 'Orbitron', sans-serif; color: var(--primary); font-size: 1.6rem; font-weight: 800; }
        .logo-box span { color: var(--accent); }
        
        .home-btn { text-decoration: none; background: rgba(242, 107, 33, 0.1); color: var(--accent); width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
        .home-btn:hover { background: var(--accent); color: white; transform: scale(1.05); }
        .lang-btn { background: var(--primary); color: white; border: none; padding: 8px 15px; border-radius: 10px; cursor: pointer; font-weight: 700; text-decoration: none; font-size: 0.9rem; }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .page-title-area { text-align: center; margin-bottom: 50px; }
        .page-title-area h1 { font-size: 2.5rem; font-weight: 900; color: var(--primary); }
        .dark-mode .page-title-area h1 { color: #fff; }
        .page-title-area::after { content: ''; display: block; width: 80px; height: 4px; background: var(--accent); margin: 15px auto 0; border-radius: 2px; }

        /* ترويسة أقسام الدبلوم */
        .section-header { margin: 40px 0 20px; padding-bottom: 10px; border-bottom: 2px solid var(--border-color); }
        .section-header h2 { font-size: 1.6rem; font-weight: 900; color: var(--primary); }
        .dark-mode .section-header h2 { color: #fff; }
        .section-header p { font-size: 0.9rem; opacity: 0.7; margin-top: 5px; font-weight: 600; }

        /* شبكة التخصصات والمربعات */
        .majors-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .major-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 20px; padding: 30px; text-align: center; box-shadow: var(--card-shadow); display: flex; flex-direction: column; align-items: center; gap: 15px; position: relative; overflow: hidden; }
        .major-card i { font-size: 2.5rem; color: var(--primary); background: rgba(28, 43, 89, 0.03); width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; border-radius: 50%; }
        .major-card h3 { font-size: 1.25rem; font-weight: 800; color: var(--text-dark); }
        .dark-mode .major-card h3 { color: #fff; }
        .major-card p { font-size: 0.85rem; opacity: 0.6; font-weight: 700; }
        
        /* شارة التخصصات الجديدة التلقائية */
        .new-badge { position: absolute; top: 15px; background: var(--accent); color: white; padding: 4px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 900; font-family: 'Cairo'; box-shadow: 0 4px 10px rgba(242, 107, 33, 0.3); }
        html[dir="rtl"] .new-badge { left: 15px; }
        html[dir="ltr"] .new-badge { right: 15px; }

        .apply-now-btn { display: inline-flex; align-items: center; gap: 10px; background: var(--accent); color: white; text-decoration: none; padding: 12px 25px; border-radius: 12px; font-weight: 700; font-size: 0.95rem; margin-top: auto; box-shadow: 0 5px 15px rgba(242, 107, 33, 0.2); }
        .apply-now-btn:hover { background: #d95a16; transform: translateY(-2px); }

        @media (max-width: 768px) {
            .page-title-area h1 { font-size: 1.9rem; }
            .majors-grid { grid-template-columns: 100%; }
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
                <a href="majors.php?lang=en" class="lang-btn">English</a>
            <?php else: ?>
                <a href="majors.php?lang=ar" class="lang-btn" style="font-family:'Cairo';">العربية</a>
            <?php endif; ?>
            <button onclick="document.body.classList.toggle('dark-mode')" style="background: rgba(28, 43, 89, 0.05); border: none; width: 40px; height: 40px; border-radius: 12px; cursor: pointer; font-size: 1.1rem; color: var(--primary);"><i class="fas fa-moon"></i></button>
        </div>
    </header>

    <div class="container">
        
        <div class="page-title-area" data-aos="fade-down">
            <h1><?php echo $words[$lang]['main_title']; ?></h1>
            <p><?php echo $words[$lang]['subtitle']; ?></p>
        </div>

        <div class="section-header" data-aos="fade-right">
            <h2><?php echo $words[$lang]['sec_after_highschool']; ?></h2>
            <p><?php echo $words[$lang]['sec_after_highschool_sub']; ?></p>
        </div>

        <div class="majors-grid">
            <div class="major-card" data-aos="zoom-in">
                <i class="fas fa-capsules" style="color: #e11d48;"></i>
                <h3><?php echo $words[$lang]['pharmacy']; ?></h3>
                <p><?php echo $words[$lang]['duration_2']; ?></p>
                <a href="apply.php" class="apply-now-btn"><?php echo $words[$lang]['btn_apply']; ?> <i class="fas fa-arrow-left"></i></a>
            </div>

            <div class="major-card" data-aos="zoom-in" data-aos-delay="50">
                <i class="fas fa-heartbeat" style="color: #10b981;"></i>
                <h3><?php echo $words[$lang]['nursing']; ?></h3>
                <p><?php echo $words[$lang]['duration_2']; ?></p>
                <a href="apply.php" class="apply-now-btn"><?php echo $words[$lang]['btn_apply']; ?> <i class="fas fa-arrow-left"></i></a>
            </div>

            <div class="major-card" data-aos="zoom-in" data-aos-delay="100">
                <i class="fas fa-baby" style="color: #ec4899;"></i>
                <h3><?php echo $words[$lang]['midwife']; ?></h3>
                <p><?php echo $words[$lang]['duration_2']; ?></p>
                <a href="apply.php" class="apply-now-btn"><?php echo $words[$lang]['btn_apply']; ?> <i class="fas fa-arrow-left"></i></a>
            </div>

            <div class="major-card" data-aos="zoom-in" data-aos-delay="150">
                <i class="fas fa-user-md" style="color: #2563eb;"></i>
                <h3><?php echo $words[$lang]['doc_assistant']; ?></h3>
                <p><?php echo $words[$lang]['duration_2']; ?></p>
                <a href="apply.php" class="apply-now-btn"><?php echo $words[$lang]['btn_apply']; ?> <i class="fas fa-arrow-left"></i></a>
            </div>

            <div class="major-card" data-aos="zoom-in" data-aos-delay="200">
                <i class="fas fa-calculator" style="color: #4b5563;"></i>
                <h3><?php echo $words[$lang]['accounting']; ?></h3>
                <p><?php echo $words[$lang]['duration_2']; ?></p>
                <a href="apply.php" class="apply-now-btn"><?php echo $words[$lang]['btn_apply']; ?> <i class="fas fa-arrow-left"></i></a>
            </div>

            <div class="major-card" data-aos="zoom-in" data-aos-delay="250">
                <span class="new-badge"><?php echo $words[$lang]['new_badge']; ?></span>
                <i class="fas fa-drafting-compass" style="color: #ca8a04;"></i>
                <h3><?php echo $words[$lang]['architecture']; ?></h3>
                <p><?php echo $words[$lang]['duration_2']; ?></p>
                <a href="apply.php" class="apply-now-btn"><?php echo $words[$lang]['btn_apply']; ?> <i class="fas fa-arrow-left"></i></a>
            </div>

            <div class="major-card" data-aos="zoom-in" data-aos-delay="300">
                <span class="new-badge"><?php echo $words[$lang]['new_badge']; ?></span>
                <i class="fas fa-laptop-code" style="color: var(--accent);"></i>
                <h3><?php echo $words[$lang]['it']; ?></h3>
                <p><?php echo $words[$lang]['duration_2']; ?></p>
                <a href="apply.php" class="apply-now-btn"><?php echo $words[$lang]['btn_apply']; ?> <i class="fas fa-arrow-left"></i></a>
            </div>

            <div class="major-card" data-aos="zoom-in" data-aos-delay="350">
                <span class="new-badge"><?php echo $words[$lang]['new_badge']; ?></span>
                <i class="fas fa-network-wired" style="color: #7c3aed;"></i>
                <h3><?php echo $words[$lang]['mis']; ?></h3>
                <p><?php echo $words[$lang]['duration_2']; ?></p>
                <a href="apply.php" class="apply-now-btn"><?php echo $words[$lang]['btn_apply']; ?> <i class="fas fa-arrow-left"></i></a>
            </div>

            <div class="major-card" data-aos="zoom-in" data-aos-delay="400">
                <span class="new-badge"><?php echo $words[$lang]['new_badge']; ?></span>
                <i class="fas fa-briefcase" style="color: #0d9488;"></i>
                <h3><?php echo $words[$lang]['business']; ?></h3>
                <p><?php echo $words[$lang]['duration_2']; ?></p>
                <a href="apply.php" class="apply-now-btn"><?php echo $words[$lang]['btn_apply']; ?> <i class="fas fa-arrow-left"></i></a>
            </div>
        </div>

        <div class="section-header" data-aos="fade-right">
            <h2><?php echo $words[$lang]['sec_after_tase3']; ?></h2>
            <p><?php echo $words[$lang]['sec_after_tase3_sub']; ?></p>
        </div>

        <div class="majors-grid" style="margin-bottom: 80px;">
            <div class="major-card" data-aos="zoom-in">
                <i class="fas fa-desktop" style="color: #0284c7;"></i>
                <h3><?php echo $words[$lang]['t_computer']; ?></h3>
                <p><?php echo $words[$lang]['duration_3']; ?></p>
                <a href="apply.php" class="apply-now-btn"><?php echo $words[$lang]['btn_apply']; ?> <i class="fas fa-arrow-left"></i></a>
            </div>

            <div class="major-card" data-aos="zoom-in" data-aos-delay="100">
                <i class="fas fa-baby-carriage" style="color: #db2777;"></i>
                <h3><?php echo $words[$lang]['t_midwife']; ?></h3>
                <p><?php echo $words[$lang]['duration_3']; ?></p>
                <a href="apply.php" class="apply-now-btn"><?php echo $words[$lang]['btn_apply']; ?> <i class="fas fa-arrow-left"></i></a>
            </div>

            <div class="major-card" data-aos="zoom-in" data-aos-delay="200">
                <i class="fas fa-file-invoice-dollar" style="color: #059669;"></i>
                <h3><?php echo $words[$lang]['t_accounting']; ?></h3>
                <p><?php echo $words[$lang]['duration_3']; ?></p>
                <a href="apply.php" class="apply-now-btn"><?php echo $words[$lang]['btn_apply']; ?> <i class="fas fa-arrow-left"></i></a>
            </div>
        </div>

    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 600, once: true });
        
        // تعديل اتجاه السهم برمجياً بناء على اتجاه لغة الصفحة الحالية ليكون منسق بصرياً
        const currentLang = "<?php echo $lang; ?>";
        if(currentLang === 'en') {
            document.querySelectorAll('.apply-now-btn i').forEach(icon => {
                icon.classList.remove('fa-arrow-left');
                icon.classList.add('fa-arrow-right');
            });
        }
    </script>
</body>
</html>