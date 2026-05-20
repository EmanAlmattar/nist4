<?php
session_start();

// 1. إدارة جلسة اللغة (الافتراضي: العربية)
if (isset($_GET['lang'])) {
    if ($_GET['lang'] == 'en' || $_GET['lang'] == 'ar') {
        $_SESSION['lang'] = $_GET['lang'];
    }
}
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';

// 2. مصفوفة الترجمة الكاملة لدليل الطالب
$words = [
    'ar' => [
        'title' => 'N.I.S.T | دليل الطالب الأكاديمي',
        'home_hint' => 'العودة للصفحة الرئيسية',
        'main_title' => 'دليل الطالب والمستجدين',
        'subtitle' => 'كل ما تحتاجه من معلومات، شروط القبول، والوثائق المطلوبة للالتحاق بالمعهد الوطني للعلوم والتكنولوجيا',
        
        // الأقسام الرئيسية
        'tab_rules' => '📋 شروط القبول والتسجيل',
        'tab_docs' => '📂 الوثائق المطلوبة',
        'tab_steps' => '💡 خطوات الالتحاق',
        
        // محتوى شروط القبول
        'rule_1_title' => 'شهادة الثانوية العامة أو ما يعادلها',
        'rule_1_desc' => 'أن يكون المتقدم حاصلاً على معدل يتوافق مع الحد الأدنى المقر للقسم المطلوب (سنتين بعد الثانوية).',
        'rule_2_title' => 'شهادة الصف التاسع (للدبلوم المهني)',
        'rule_2_desc' => 'بالنسبة لأقسام دبلوم الـ 3 سنوات، يجب تقديم شهادة إتمام مرحلة التعليم الأساسي بنجاح.',
        'rule_3_title' => 'التفرغ والالتزام بنظام المعهد',
        'rule_3_desc' => 'الالتزام الكامل باللوائح الداخلية للمعهد الوطني وحضور المحاضرات والتطبيقات العملية في المختبرات.',
        
        // محتوى الوثائق المطلوبة
        'doc_1' => 'أصل شهادة الثانوية العامة (أو شهادة تاسع) مع كشف الدرجات، بالإضافة إلى كرت التنسيق.',
        'doc_2' => 'صورة من البطاقة الشخصية أو جواز السفر (أو شهادة الميلاد للمستجدين بعد تاسع).',
        'doc_3' => 'عدد (6) صور شخصية حديثة مقاس 4×6 بخلفية بيضاء.',
        'doc_4' => 'ملف كرتوني لحفظ الوثائق وسند تسديد رسوم التسجيل المقررة.',
        
        // محتوى خطوات الالتحاق
        'step_1_title' => 'أولاً: التقديم الإلكتروني',
        'step_1_desc' => 'تعبئة استمارة القبول عبر بوابة التسجيل الذكية وتوليد رقم طلبك الفريد لتتبع المعاملة.',
        'step_2_title' => 'ثانياً: المراجعة الأكاديمية',
        'step_2_desc' => 'تقوم إدارة القبول بمراجعة ملفاتك المرفوعة ومعدلك لمطابقتها مع الشروط المقرة برمجياً.',
        'step_3_title' => 'ثالثاً: تسليم الأصول والقبول النهائي',
        'step_3_desc' => 'عند الموافقة المبدئية، تتوجه إلى مبنى المعهد لتسليم الوثائق الأصلية واستلام كرت الطالب الموحد.',
        
        // أزرار عامة
        'btn_apply_now' => 'انتقل إلى بوابة التسجيل الإلكتروني',
        'footer_note' => 'ملاحظة: اللوائح الأكاديمية خاضعة لمعايير وزارة التعليم الفني والتدريب المهني.'
    ],
    'en' => [
        'title' => 'N.I.S.T | Academic Student Guide',
        'home_hint' => 'Back to Home',
        'main_title' => 'Student & Admission Guide',
        'subtitle' => 'All the information, admission requirements, and documents needed to join the National Institute of Science and Technology',
        
        // Main Sections
        'tab_rules' => '📋 Admission Requirements',
        'tab_docs' => '📂 Required Documents',
        'tab_steps' => '💡 Enrollment Steps',
        
        // Requirements Content
        'rule_1_title' => 'High School Certificate',
        'rule_1_desc' => 'Applicants must hold a high school diploma matching the minimum rate for the chosen major (2-year programs).',
        'rule_2_title' => '9th Grade Certificate (Vocational)',
        'rule_2_desc' => 'For the 3-year diploma programs, applicants must provide successful completion of basic education.',
        'rule_3_title' => 'Commitment to Institute Rules',
        'rule_3_desc' => 'Full commitment to N.I.S.T internal regulations and attendance of lectures and practical lab sessions.',
        
        // Documents Content
        'doc_1' => 'Original High School Certificate (or 9th Grade) with transcripts, plus coordination card.',
        'doc_2' => 'Copy of National ID card, Passport, or Birth Certificate.',
        'doc_3' => '6 recent personal passport-size photos (4x6) with a white background.',
        'doc_4' => 'Document folder and the payment receipt of prescribed registration fees.',
        
        // Steps Content
        'step_1_title' => '1st: Online Application',
        'step_1_desc' => 'Fill out the admission form via the online portal and get your unique Order ID for tracking.',
        'step_2_title' => '2nd: Academic Review',
        'step_2_desc' => 'The admissions office reviews your submitted files and GPA to match eligibility rules.',
        'step_3_title' => '3rd: Submitting Originals & Final Acceptance',
        'step_3_desc' => 'Upon initial approval, visit the campus to submit physical documents and receive your student card.',
        
        // General Actions
        'btn_apply_now' => 'Go to Online Registration Portal',
        'footer_note' => 'Note: Academic regulations are subject to the standards of the Ministry of Technical Education.'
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

        .container { max-width: 1000px; margin: 0 auto; padding: 0 24px; }
        .page-title-area { text-align: center; margin-bottom: 50px; }
        .page-title-area h1 { font-size: 2.5rem; font-weight: 900; color: var(--primary); }
        .dark-mode .page-title-area h1 { color: #fff; }
        .page-title-area::after { content: ''; display: block; width: 80px; height: 4px; background: var(--accent); margin: 15px auto 0; border-radius: 2px; }

        /* هيكلة الدليل المقسمة كأعمدة أو ألواح مرنة */
        .guide-section { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 24px; padding: 35px; box-shadow: var(--card-shadow); margin-bottom: 35px; }
        .guide-section-title { font-size: 1.4rem; font-weight: 900; color: var(--primary); margin-bottom: 25px; display: flex; align-items: center; gap: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 12px; }
        .dark-mode .guide-section-title { color: #fff; }

        /* قائمة الشروط واللوائح */
        .rule-card { background: var(--bg-light); border-radius: 16px; padding: 20px; border-right: 4px solid var(--accent); margin-bottom: 15px; }
        html[dir="ltr"] .rule-card { border-right: none; border-left: 4px solid var(--accent); }
        .rule-card h4 { font-size: 1.1rem; font-weight: 800; color: var(--text-dark); margin-bottom: 6px; }
        .dark-mode .rule-card h4 { color: #fff; }
        .rule-card p { font-size: 0.9rem; opacity: 0.8; line-height: 1.6; font-weight: 600; }

        /* قائمة الوثائق بنقاط ذكية مخصصة */
        .docs-list { list-style: none; display: flex; flex-direction: column; gap: 15px; }
        .docs-list li { background: var(--bg-light); padding: 16px 20px; border-radius: 12px; font-weight: 700; font-size: 0.95rem; display: flex; align-items: center; gap: 15px; border: 1px solid var(--border-color); }
        .docs-list li i { color: var(--success); font-size: 1.2rem; }

        /* خريطة مسار خطوات الطالب */
        .roadmap { display: flex; flex-direction: column; gap: 20px; position: relative; }
        .roadmap-item { display: flex; gap: 20px; background: var(--bg-light); padding: 20px; border-radius: 16px; align-items: flex-start; border: 1px solid var(--border-color); }
        .roadmap-num { background: var(--primary); color: white; font-family: 'Orbitron', sans-serif; font-weight: 800; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.1rem; box-shadow: 0 4px 10px rgba(28, 43, 89, 0.2); }
        .roadmap-content h4 { font-size: 1.1rem; font-weight: 800; margin-bottom: 5px; }
        .roadmap-content p { font-size: 0.9rem; opacity: 0.75; line-height: 1.6; font-weight: 600; }

        /* زر الإجراء السفلي الموحد لربط الصفحات */
        .action-container { text-align: center; margin: 50px 0 80px; }
        .apply-redirect-btn { inline-size: auto; display: inline-flex; align-items: center; gap: 12px; background: var(--accent); color: white; text-decoration: none; padding: 15px 35px; border-radius: 14px; font-weight: 700; font-size: 1.1rem; box-shadow: 0 6px 25px rgba(242, 107, 33, 0.25); }
        .apply-redirect-btn:hover { background: #d95a16; transform: translateY(-3px); }

        @media (max-width: 768px) {
            .page-title-area h1 { font-size: 1.9rem; }
            .guide-section { padding: 25px; }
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
                <a href="student_guide.php?lang=en" class="lang-btn">English</a>
            <?php else: ?>
                <a href="student_guide.php?lang=ar" class="lang-btn" style="font-family:'Cairo';">العربية</a>
            <?php endif; ?>
            <button onclick="document.body.classList.toggle('dark-mode')" style="background: rgba(28, 43, 89, 0.05); border: none; width: 40px; height: 40px; border-radius: 12px; cursor: pointer; font-size: 1.1rem; color: var(--primary);"><i class="fas fa-moon"></i></button>
        </div>
    </header>

    <div class="container">
        
        <div class="page-title-area" data-aos="fade-down">
            <h1><?php echo $words[$lang]['main_title']; ?></h1>
            <p><?php echo $words[$lang]['subtitle']; ?></p>
        </div>

        <div class="guide-section" data-aos="fade-up">
            <h3 class="guide-section-title"><i class="fas fa-clipboard-list" style="color: var(--accent);"></i> <?php echo $words[$lang]['tab_rules']; ?></h3>
            
            <div class="rule-card">
                <h4><?php echo $words[$lang]['rule_1_title']; ?></h4>
                <p><?php echo $words[$lang]['rule_1_desc']; ?></p>
            </div>
            
            <div class="rule-card">
                <h4><?php echo $words[$lang]['rule_2_title']; ?></h4>
                <p><?php echo $words[$lang]['rule_2_desc']; ?></p>
            </div>
            
            <div class="rule-card">
                <h4><?php echo $words[$lang]['rule_3_title']; ?></h4>
                <p><?php echo $words[$lang]['rule_3_desc']; ?></p>
            </div>
        </div>

        <div class="guide-section" data-aos="fade-up" data-aos-delay="100">
            <h3 class="guide-section-title"><i class="fas fa-folder-open" style="color: var(--accent);"></i> <?php echo $words[$lang]['tab_docs']; ?></h3>
            <ul class="docs-list">
                <li><i class="fas fa-check-circle"></i> <span><?php echo $words[$lang]['doc_1']; ?></span></li>
                <li><i class="fas fa-check-circle"></i> <span><?php echo $words[$lang]['doc_2']; ?></span></li>
                <li><i class="fas fa-check-circle"></i> <span><?php echo $words[$lang]['doc_3']; ?></span></li>
                <li><i class="fas fa-check-circle"></i> <span><?php echo $words[$lang]['doc_4']; ?></span></li>
            </ul>
        </div>

        <div class="guide-section" data-aos="fade-up" data-aos-delay="200">
            <h3 class="guide-section-title"><i class="fas fa-route" style="color: var(--accent);"></i> <?php echo $words[$lang]['tab_steps']; ?></h3>
            <div class="roadmap">
                
                <div class="roadmap-item">
                    <div class="roadmap-num">1</div>
                    <div class="roadmap-content">
                        <h4><?php echo $words[$lang]['step_1_title']; ?></h4>
                        <p><?php echo $words[$lang]['step_1_desc']; ?></p>
                    </div>
                </div>
                
                <div class="roadmap-item">
                    <div class="roadmap-num">2</div>
                    <div class="roadmap-content">
                        <h4><?php echo $words[$lang]['step_2_title']; ?></h4>
                        <p><?php echo $words[$lang]['step_2_desc']; ?></p>
                    </div>
                </div>
                
                <div class="roadmap-item">
                    <div class="roadmap-num">3</div>
                    <div class="roadmap-content">
                        <h4><?php echo $words[$lang]['step_3_title']; ?></h4>
                        <p><?php echo $words[$lang]['step_3_desc']; ?></p>
                    </div>
                </div>

            </div>
        </div>

        <div class="action-container" data-aos="zoom-in">
            <a href="apply.php" class="apply-redirect-btn">
                <span><?php echo $words[$lang]['btn_apply_now']; ?></span>
                <i class="fas fa-chevron-left"></i>
            </a>
            <p style="font-size:0.8rem; opacity:0.5; margin-top:15px; font-weight:700;"><?php echo $words[$lang]['footer_note']; ?></p>
        </div>

    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 500, once: true });

        // مطابقة اتجاه أيقونات الأسهم تبعا للغة لتكون متناسقة هندسياً
        const langMode = "<?php echo $lang; ?>";
        if(langMode === 'en') {
            const arrowIcon = document.querySelector('.apply-redirect-btn i');
            if(arrowIcon) {
                arrowIcon.classList.remove('fa-chevron-left');
                arrowIcon.classList.add('fa-chevron-right');
            }
        }
    </script>
</body>
</html>