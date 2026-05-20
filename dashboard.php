<?php
// 1. بدء الجلسة في أول السطر تماماً وقبل أي وسم HTML
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. حماية الصفحة
if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// 3. التقاط اسم الملف الحالي وتحديد اللغة
$current_file = basename($_SERVER['PHP_SELF']);
if (isset($_GET['lang'])) {
    if ($_GET['lang'] == 'en' || $_GET['lang'] == 'ar') {
        $_SESSION['lang'] = $_GET['lang'];
    }
}
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';

// 4. مصفوفة الترجمة الشاملة للوحة والخدمات التفاعلية
$words = [
    'ar' => [
        'title' => 'N.I.S.T | لوحة تحكم الطالب',
        'welcome' => 'مرحباً بك يا هندسة،',
        'logout' => 'تسجيل الخروج 🚪',
        'student_info' => '📋 البيانات الأكاديمية والملف الشخصي',
        'lbl_name' => 'اسم الطالب:',
        'lbl_id' => 'الرقم الأكاديمي:',
        'lbl_status' => 'حالة الحساب:',
        'status_active' => 'نشط / منتظم',
        'services_title' => '⚡ الخدمات والأنظمة الذكية المتاحة لك',
        
        // أسماء الخدمات
        'srv_1' => '🗓️ الجدول الدراسي والمحاضرات',
        'srv_2' => '📊 كشف الدرجات والنتائج الفصلية',
        'srv_3' => '💳 السجل المالي والرسوم الدراسية',
        'srv_4' => '📝 تسجيل وتنزيل المواد الدراسية',
        
        // محتويات النوافذ المنبثقة التفاعلية
        'close' => 'إغلاق',
        'srv_1_details' => '<h4>الجدول الدراسي الحالي (الفصل الحالي):</h4><p>• السبت: هندسة برمجيات (9:00 ص - 11:00 ص)</p><p>• الأحد: قواعد بيانات متقدمة (11:00 ص - 1:00 م)</p><p>• الثلاثاء: برمجة الويب PHP (8:00 ص - 10:00 ص)</p>',
        'srv_2_details' => '<h4>كشف درجات الطالب للفصل السابق:</h4><p>• برمجة ووردبريس: <b>95% (امتياز)</b></p><p>• تراكيب بيانات: <b>88% (جيد جداً)</b></p><p>• معدل الفصل الحالي: <b>91.5%</b></p>',
        'srv_3_details' => '<h4>الحالة المالية والرسوم الدراسية:</h4><p>• إجمالي رسوم العام الدراسي: 100%</p><p>• المدفوع: 70%</p><p>• المتبقي المستحق: <span style="color:#e74c3c; font-weight:bold;">30%</span></p>',
        'srv_4_details' => '<h4>نظام تسجيل المواد الذكي:</h4><p>🟢 تم تسجيل جميع مواد المستوى الدراسي الحالي تلقائياً بنجاح وفقاً للخطة الأكاديمية المعتمدة للمعهد.</p>'
    ],
    'en' => [
        'title' => 'N.I.S.T | Student Dashboard',
        'welcome' => 'Welcome, Engineer',
        'logout' => 'Logout 🚪',
        'student_info' => '📋 Academic Information & Profile',
        'lbl_name' => 'Student Name:',
        'lbl_id' => 'Academic ID:',
        'lbl_status' => 'Account Status:',
        'status_active' => 'Active / Regular',
        'services_title' => '⚡ Smart Services & Systems Available',
        
        // Services names
        'srv_1' => '🗓️ Class Schedule & Lectures',
        'srv_2' => '📊 Transcript & Semester Results',
        'srv_3' => '💳 Financial Record & Tuition Fees',
        'srv_4' => '📝 Course Registration & Enrollment',
        
        // Modal interactive content
        'close' => 'Close',
        'srv_1_details' => '<h4>Current Class Schedule:</h4><p>• Saturday: Software Engineering (9:00 AM - 11:00 AM)</p><p>• Sunday: Advanced Databases (11:00 AM - 1:00 PM)</p><p>• Tuesday: Web Programming PHP (8:00 AM - 10:00 AM)</p>',
        'srv_2_details' => '<h4>Student Transcript (Previous Semester):</h4><p>• WordPress Web Design: <b>95% (Excellent)</b></p><p>• Data Structures: <b>88% (Very Good)</b></p><p>• Current GPA: <b>91.5%</b></p>',
        'srv_3_details' => '<h4>Financial Record & Fees:</h4><p>• Total Academic Tuition: 100%</p><p>• Paid Amount: 70%</p><p>• Remaining Balance: <span style="color:#e74c3c; font-weight:bold;">30%</span></p>',
        'srv_4_details' => '<h4>Smart Enrollment System:</h4><p>🟢 All courses for the current academic level have been successfully and automatically registered according to N.I.S.T plan.</p>'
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
        
        .logout-btn { text-decoration: none; background: rgba(231, 76, 60, 0.1); color: #e74c3c; padding: 8px 16px; border-radius: 12px; font-weight: 700; font-size: 0.9rem; }
        .logout-btn:hover { background: #e74c3c; color: white; transform: translateY(-1px); }
        .lang-btn { background: var(--primary); color: white; border: none; padding: 8px 18px; border-radius: 12px; cursor: pointer; font-weight: 700; text-decoration: none; font-size: 0.9rem; }

        .container { max-width: 1000px; margin: 0 auto; padding: 0 24px; }
        
        .welcome-banner { margin-bottom: 35px; text-align: start; }
        .welcome-banner h1 { font-size: 2.2rem; font-weight: 900; color: var(--primary); }
        .dark-mode .welcome-banner h1 { color: #fff; }
        .welcome-banner span { color: var(--accent); }

        .profile-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); text-align: start; margin-bottom: 40px; }
        .profile-card h3 { font-size: 1.2rem; font-weight: 800; color: var(--primary); margin-bottom: 20px; border-bottom: 2px solid var(--border-color); padding-bottom: 10px; }
        .dark-mode .profile-card h3 { color: #fff; }
        
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .info-item { display: flex; flex-direction: column; gap: 5px; }
        .info-item .label { font-size: 0.9rem; font-weight: 700; opacity: 0.7; }
        .info-item .value { font-size: 1.1rem; font-weight: 800; color: var(--text-dark); }
        .dark-mode .info-item .value { color: #fff; }
        .status-badge { background: rgba(46, 204, 113, 0.15); color: #2ecc71; padding: 4px 10px; border-radius: 6px; font-size: 0.85rem; font-weight: 800; width: max-content; }

        .services-section h3 { font-size: 1.2rem; font-weight: 800; margin-bottom: 20px; text-align: start; }
        .services-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; margin-bottom: 60px; }
        
        .service-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 18px; padding: 25px; box-shadow: var(--card-shadow); text-align: center; cursor: pointer; font-weight: 700; font-size: 1rem; line-height: 1.6; }
        .service-card:hover { transform: translateY(-4px); border-color: var(--accent); box-shadow: 0 10px 25px rgba(242, 107, 33, 0.1); }

        /* تصميم النافذة المنبثقة التفاعلية (Modal) */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); backdrop-filter: blur(5px); z-index: 2000; justify-content: center; align-items: center; }
        .modal-content { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 24px; padding: 30px; width: 90%; max-width: 500px; box-shadow: var(--card-shadow); text-align: start; animation: scaleUp 0.3s ease-in-out; }
        .modal-content h4 { color: var(--primary); margin-bottom: 15px; font-weight: 800; font-size: 1.15rem; border-bottom: 2px solid var(--border-color); padding-bottom: 8px; }
        .dark-mode .modal-content h4 { color: #fff; }
        .modal-content p { font-size: 1rem; font-weight: 600; line-height: 1.8; margin-bottom: 12px; }
        .close-btn { background: var(--accent); color: white; border: none; padding: 10px 20px; border-radius: 12px; font-weight: 700; cursor: pointer; float: unset; font-size: 0.95rem; display: block; margin: 20px auto 0; width: 100%; text-align: center; }

        @keyframes scaleUp {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        @media (max-width: 768px) {
            .welcome-banner h1 { font-size: 1.7rem; }
            .info-grid, .services-grid { grid-template-columns: 100%; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo-box" style="display: flex; align-items: center; gap: 15px;">
            <h2>N.I.S.T <span>DASHBOARD</span></h2>
        </div>
        <div style="display: flex; align-items: center; gap: 12px;">
            <?php if ($lang == 'ar'): ?>
                <a href="<?php echo $current_file; ?>?lang=en" class="lang-btn">English</a>
            <?php else: ?>
                <a href="<?php echo $current_file; ?>?lang=ar" class="lang-btn" style="font-family:'Cairo';">العربية</a>
            <?php endif; ?>
            <button onclick="document.body.classList.toggle('dark-mode')" style="background: rgba(28, 43, 89, 0.05); border: none; width: 40px; height: 40px; border-radius: 12px; cursor: pointer; font-size: 1.1rem; color: var(--primary);"><i class="fas fa-moon"></i></button>
            <a href="logout.php" class="logout-btn"><?php echo $words[$lang]['logout']; ?></a>
        </div>
    </header>

    <div class="container">
        
        <div class="welcome-banner" data-aos="fade-down">
            <h1><?php echo $words[$lang]['welcome']; ?> <span><?php echo $_SESSION['student_name']; ?></span> ✨</h1>
        </div>

        <div class="profile-card" data-aos="fade-up">
            <h3><?php echo $words[$lang]['student_info']; ?></h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="label"><?php echo $words[$lang]['lbl_name']; ?></span>
                    <span class="value"><?php echo $_SESSION['student_name']; ?></span>
                </div>
                <div class="info-item">
                    <span class="label"><?php echo $words[$lang]['lbl_id']; ?></span>
                    <span class="value" style="font-family: 'Orbitron', sans-serif; font-size: 1rem;"><?php echo $_SESSION['student_id']; ?></span>
                </div>
                <div class="info-item">
                    <span class="label"><?php echo $words[$lang]['lbl_status']; ?></span>
                    <span class="status-badge"><?php echo $words[$lang]['status_active']; ?></span>
                </div>
            </div>
        </div>

        <div class="services-section" data-aos="fade-up">
            <h3><?php echo $words[$lang]['services_title']; ?></h3>
            <div class="services-grid">
                <div class="service-card" onclick="openServiceModal('srv_1')"><?php echo $words[$lang]['srv_1']; ?></div>
                <div class="service-card" onclick="openServiceModal('srv_2')"><?php echo $words[$lang]['srv_2']; ?></div>
                <div class="service-card" onclick="openServiceModal('srv_3')"><?php echo $words[$lang]['srv_3']; ?></div>
                <div class="service-card" onclick="openServiceModal('srv_4')"><?php echo $words[$lang]['srv_4']; ?></div>
            </div>
        </div>

    </div>

    <div id="serviceModal" class="modal" onclick="closeServiceModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div id="modalBody"></div>
            <button class="close-btn" onclick="document.getElementById('serviceModal').style.display='none'"><?php echo $words[$lang]['close']; ?></button>
        </div>
    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 600, once: true });

        // مصفوفة جافا سكريبت تحتوي على المحتوى المترجم ديناميكياً لتمريره للمودال
        const modalData = {
            srv_1: `<?php echo $words[$lang]['srv_1_details']; ?>`,
            srv_2: `<?php echo $words[$lang]['srv_2_details']; ?>`,
            srv_3: `<?php echo $words[$lang]['srv_3_details']; ?>`,
            srv_4: `<?php echo $words[$lang]['srv_4_details']; ?>`
        };

        function openServiceModal(serviceKey) {
            document.getElementById('modalBody').innerHTML = modalData[serviceKey];
            document.getElementById('serviceModal').style.background = "rgba(0,0,0,0.5)";
            document.getElementById('serviceModal').style.display = 'flex';
        }

        function closeServiceModal(e) {
            if(e.target.id === "serviceModal") {
                document.getElementById('serviceModal').style.display = 'none';
            }
        }
    </script>
</body>
</html>