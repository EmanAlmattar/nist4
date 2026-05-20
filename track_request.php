<?php
// 1. بدء الجلسة في أول السطر تماماً وقبل أي وسم HTML
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. التقاط اسم الملف الحالي تلقائياً لتجنب خطأ 404 عند تبديل اللغة
$current_file = basename($_SERVER['PHP_SELF']);

// 3. التقاط اللغة من الرابط وتخزينها في الجلسة
if (isset($_GET['lang'])) {
    if ($_GET['lang'] == 'en' || $_GET['lang'] == 'ar') {
        $_SESSION['lang'] = $_GET['lang'];
    }
}

// 4. اعتماد اللغة الحالية (الافتراضية: العربية)
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';

// 5. مصفوفة الترجمة الكاملة لصفحة متابعة الطلب والاستعلام
$words = [
    'ar' => [
        'title' => 'N.I.S.T | متابعة حالة طلب القبول',
        'home_hint' => 'الرئيسية',
        'main_title' => 'متابعة حالة طلبك خطوة بخطوة',
        'subtitle' => 'أدخل رقم الهوية الوطنية أو رقم الطلب الذي حصلت عليه أثناء التسجيل للاستعلام الفوري عن حالة قبولك في المعهد.',
        
        // نموذج الاستعلام
        'input_label' => 'الرقم الوطني / رقم طلب التسجيل:',
        'placeholder' => 'مثال: 0101XXXXXXXX',
        'btn_search' => 'استعلام عن حالة الطلب 🔍',
        
        // حالات الطلب (تظهر كمثال أو عند البحث التفاعلي مستقبلاً)
        'status_title' => 'حالة الطلب الحالية:',
        'status_step_1' => '⏳ قيد المراجعة والتدقيق',
        'status_step_1_desc' => 'تم استلام أوراقك بنجاح، ويقوم القسم المختص بمراجعة البيانات ومطابقتها حالياً.',
        
        'note_title' => '💡 تنويه هام للطلبة:',
        'note_desc' => 'في حال تم قبول طلبك مبدئياً، سيتم إرسال رسالة نصية (SMS) أو بريد إلكتروني يحتوي على تفاصيل المقابلة الشخصية وحسابك الشخصي على البوابة.'
    ],
    'en' => [
        'title' => 'N.I.S.T | Track Application Status',
        'home_hint' => 'Home',
        'main_title' => 'Track Your Application Step by Step',
        'subtitle' => 'Enter the National ID or the Application Number you received during registration to instantly check your admission status.',
        
        // Query Form
        'input_label' => 'National ID / Application Number:',
        'placeholder' => 'Example: 0101XXXXXXXX',
        'btn_search' => 'Check Application Status 🔍',
        
        // Application Statuses
        'status_title' => 'Current Application Status:',
        'status_step_1' => '⏳ Under Review & Verification',
        'status_step_1_desc' => 'Your documents have been received successfully. The admissions department is currently reviewing and verifying your data.',
        
        'note_title' => '💡 Important Note for Students:',
        'note_desc' => 'Once your application is provisionally accepted, an SMS or email will be sent to you containing interview details and your portal account credentials.'
    ]
];

// منطق بسيط لعرض نتيجة تجريبية عند الضغط على زر الاستعلام لتجربة الواجهة
$show_result = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['search_query'])) {
    $show_result = true;
}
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

        .container { max-width: 750px; margin: 0 auto; padding: 0 24px; text-align: center; }
        
        .page-title-area { margin-bottom: 40px; }
        .page-title-area h1 { font-size: 2.3rem; font-weight: 900; color: var(--primary); }
        .dark-mode .page-title-area h1 { color: #fff; }
        .page-title-area p { margin: 15px auto 0; font-size: 1.05rem; line-height: 1.8; font-weight: 600; opacity: 0.85; }
        .page-title-area::after { content: ''; display: block; width: 80px; height: 5px; background: var(--accent); margin: 20px auto 0; border-radius: 10px; }

        /* نموذج الاستعلام الصغير النظيف */
        .search-box-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 24px; padding: 35px; box-shadow: var(--card-shadow); text-align: start; margin-bottom: 30px; }
        .form-group { display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px; }
        .form-group label { font-size: 1rem; font-weight: 800; color: var(--primary); }
        .dark-mode .form-group label { color: #fff; }
        
        .input-control { width: 100%; padding: 14px 20px; border-radius: 12px; border: 2px solid var(--border-color); background: transparent; color: var(--text-dark); font-size: 1.1rem; font-weight: 700; outline: none; }
        .input-control:focus { border-color: var(--accent); }
        
        .btn-submit { width: 100%; background: var(--accent); color: white; border: none; padding: 15px; border-radius: 12px; font-weight: 800; font-size: 1.1rem; cursor: pointer; box-shadow: 0 5px 20px rgba(242, 107, 33, 0.25); }
        .btn-submit:hover { transform: translateY(-2px); opacity: 0.95; }

        /* بطاقة عرض النتيجة التفاعلية */
        .result-card { background: var(--card-bg); border: 2px dashed #2ecc71; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); text-align: start; margin-bottom: 30px; animation: fadeIn 0.5s ease-in-out; }
        .result-card h3 { color: #2ecc71; font-weight: 900; margin-bottom: 10px; font-size: 1.3rem; }
        .result-card p { font-size: 1rem; font-weight: 600; line-height: 1.7; opacity: 0.9; }

        /* صندوق التنويهات */
        .note-box { background: rgba(28, 43, 89, 0.04); border-radius: 16px; padding: 20px; text-align: start; border-inline-start: 4px solid var(--primary); }
        .dark-mode .note-box { background: rgba(255, 255, 255, 0.03); border-inline-start-color: #4475f6; }
        .note-box h4 { font-size: 1rem; font-weight: 800; margin-bottom: 5px; }
        .note-box p { font-size: 0.9rem; font-weight: 600; line-height: 1.6; opacity: 0.8; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .page-title-area h1 { font-size: 1.8rem; }
            .search-box-card { padding: 25px; }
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

        <div class="search-box-card" data-aos="fade-up">
            <form action="<?php echo $current_file; ?>" method="POST">
                <div class="form-group">
                    <label><?php echo $words[$lang]['input_label']; ?></label>
                    <input type="text" name="search_query" class="input-control" placeholder="<?php echo $words[$lang]['placeholder']; ?>" required autocomplete="off">
                </div>
                <button type="submit" class="btn-submit"><?php echo $words[$lang]['btn_search']; ?></button>
            </form>
        </div>

        <?php if ($show_result): ?>
            <div class="result-card" data-aos="zoom-in">
                <h3><?php echo $words[$lang]['status_title']; ?></h3>
                <p><strong><?php echo $words[$lang]['status_step_1']; ?></strong></p>
                <p style="margin-top: 5px; font-size: 0.95rem; opacity: 0.85;"><?php echo $words[$lang]['status_step_1_desc']; ?></p>
            </div>
        <?php endif; ?>

        <div class="note-box" data-aos="fade-up">
            <h4><?php echo $words[$lang]['note_title']; ?></h4>
            <p><?php echo $words[$lang]['note_desc']; ?></p>
        </div>

    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 600, once: true });
    </script>
</body>
</html>