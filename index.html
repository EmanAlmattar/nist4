<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N.I.S.T | المنظومة الأكاديمية المتكاملة</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800;900&family=Orbitron:wght@500;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        /* المتغيرات الافتراضية للوضع المضيء */
        :root {
            --primary: #1c2b59; --accent: #f26b21; --glass: rgba(255, 255, 255, 0.12);
            --text: #1c2b59; --bg: #f4f7fc; --sidebar-w: 360px;
            --card-bg: rgba(255, 255, 255, 0.7); --modal-bg: #ffffff;
            --glow: rgba(242, 107, 33, 0.3); --card-shadow: rgba(28, 43, 89, 0.06);
            /* متغيرات الاتجاه المرنة */
            --direction: rtl; --transform-dir: 1; --transform-side: -1;
        }

        /* تعديل متغيرات الاتجاه عند قلب اللغة */
        html[dir="ltr"] {
            --direction: ltr; --transform-dir: -1; --transform-side: 1;
        }

        /* المتغيرات الخاصة بالوضع الداكن عند تفعيله على الـ html */
        html.dark-mode {
            --primary: #3b82f6; --bg: #030712; --text: #f3f4f6; --glass: rgba(255, 255, 255, 0.04);
            --card-bg: rgba(17, 24, 39, 0.65); --modal-bg: #111827;
            --glow: rgba(59, 130, 246, 0.35); --card-shadow: rgba(0, 0, 0, 0.4);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; transition: background 0.4s cubic-bezier(0.4, 0, 0.2, 1), color 0.4s, border-color 0.4s; }
        body { background-color: var(--bg); color: var(--text); overflow-x: hidden; scroll-behavior: smooth; direction: var(--direction); }

        /* شريط تقدم القراءة السفلي للهيدر */
        #scroll-progress {
            position: fixed; top: 0; left: 0; width: 0%; height: 4px;
            background: linear-gradient(90deg, var(--accent), var(--primary));
            z-index: 10001; transition: width 0.1s ease;
        }

        /* خلفية الـ Canvas التفاعلية المتحركة */
        #tech-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; opacity: 0.65; pointer-events: none; }

        header {
            position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
            width: 90%; background: var(--glass); backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px);
            border-radius: 24px; border: 1px solid rgba(255,255,255,0.25);
            padding: 12px 30px; display: flex; justify-content: space-between;
            align-items: center; z-index: 1000; box-shadow: 0 15px 35px rgba(0,0,0,0.04);
        }

        .logo-box { display: flex; align-items: center; gap: 15px; }
        .logo-box img { height: 55px; border-radius: 12px; transform: scale(1); transition: transform 0.3s ease; }
        .logo-box:hover img { transform: scale(1.05) rotate(-2deg); }
        .logo-text { display: flex; flex-direction: column; justify-content: center; text-align: start; }
        .logo-text h2 { font-family: 'Orbitron'; font-weight: 900; color: var(--accent); font-size: 1.5rem; line-height: 1; margin-bottom: 4px; letter-spacing: 1px; }
        .logo-text span { font-size: 0.68rem; color: var(--text); font-weight: 800; white-space: nowrap; opacity: 0.9; }

        .news-ticker {
            position: fixed; top: 98px; left: 50%; transform: translateX(-50%);
            width: 80%; background: linear-gradient(90deg, var(--accent), #e05613); color: white;
            padding: 6px 25px; border-radius: 30px; z-index: 999;
            font-size: 0.85rem; overflow: hidden; white-space: nowrap; font-weight: 600;
            box-shadow: 0 8px 20px rgba(242, 107, 33, 0.25);
        }
        .ticker-content { display: inline-block; animation: ticker 25s linear infinite; padding-right: 100%; }
        @keyframes ticker { 
            0% { transform: translateX(calc(var(--transform-dir) * 100%)); } 
            100% { transform: translateX(calc(var(--transform-dir) * -100%)); } 
        }

        .nav-controls { display: flex; gap: 12px; align-items: center; }
        .control-btn { 
            background: rgba(255,255,255,0.05); border: 1px solid rgba(242, 107, 33, 0.4); color: var(--text);
            padding: 9px 16px; border-radius: 14px; cursor: pointer; font-weight: 800; font-size: 0.85rem;
            backdrop-filter: blur(5px); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .control-btn:hover { background: var(--accent); color: white; border-color: var(--accent); transform: translateY(-4px); box-shadow: 0 8px 20px var(--glow); }

        .mega-sidebar {
            position: fixed; top: 0;
            right: calc(var(--sidebar-w) * -1);
            width: var(--sidebar-w); height: 100%; background: linear-gradient(145deg, var(--primary), #111a36);
            color: white; z-index: 2000; padding: 50px 30px;
            box-shadow: calc(var(--transform-side) * 15px) 0 50px rgba(0,0,0,0.4); overflow-y: auto;
            transition: right 0.5s cubic-bezier(0.77, 0, 0.175, 1), left 0.5s cubic-bezier(0.77, 0, 0.175, 1);
        }
        html[dir="rtl"] .mega-sidebar { right: calc(var(--sidebar-w) * -1); left: auto; }
        html[dir="rtl"] .mega-sidebar.open { right: 0; left: auto; }
        html[dir="ltr"] .mega-sidebar { left: calc(var(--sidebar-w) * -1); right: auto; }
        html[dir="ltr"] .mega-sidebar.open { left: 0; right: auto; }

        .search-box { position: relative; margin-bottom: 30px; }
        .search-box input {
            width: 100%; padding: 12px 15px 12px 42px; border-radius: 24px;
            border: 1px solid rgba(255,255,255,0.15); background: rgba(255,255,255,0.07);
            color: white; outline: none; font-size: 0.88rem; transition: all 0.3s ease;
        }
        .search-box input:focus { border-color: var(--accent); background: rgba(255,255,255,0.12); box-shadow: 0 0 15px rgba(242, 107, 33, 0.3); }
        .search-box input::placeholder { color: #94a3b8; }
        .search-box i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: var(--accent); }

        .menu-category { margin-bottom: 25px; text-align: start; }
        .menu-category h3 { color: var(--accent); font-size: 0.82rem; letter-spacing: 1.5px; font-weight: 800; margin-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 6px; }
        .menu-item { display: flex; align-items: center; gap: 15px; padding: 11px 14px; border-radius: 14px; text-decoration: none; color: white; cursor: pointer; transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
        .menu-item:hover { background: rgba(255,255,255,0.08); transform: translateX(calc(var(--transform-side) * 6px)); color: var(--accent); }

        .dropdown-container { position: relative; }
        .dropdown-toggle { display: flex; justify-content: space-between; align-items: center; width: 100%; }
        .dropdown-menu { 
            max-height: 0; overflow: hidden; background: rgba(255,255,255,0.03);
            border-radius: 14px; margin-top: 5px; margin-bottom: 5px;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
        }
        .dropdown-menu.show { max-height: 500px; }
        .dropdown-item { padding: 10px 22px; color: #cbd5e1; display: flex; align-items: center; gap: 11px; text-decoration: none; font-size: 0.9rem; transition: all 0.3s ease; }
        .dropdown-item:hover { color: var(--accent); padding-inline-start: 28px; background: rgba(255,255,255,0.02); }

        .hero { height: 100vh; display: flex; align-items: center; justify-content: center; text-align: center; padding: 0 20px; position: relative; }
        .hero-title { font-size: clamp(2.2rem, 6.5vw, 4.2rem); font-weight: 900; line-height: 1.25; }
        
        .hero-title .gradient-text {
            background: linear-gradient(120deg, var(--accent), #ff9254, var(--primary));
            background-size: 200% auto;
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            animation: gradientMove 4s linear infinite;
        }
        html.dark-mode .hero-title .gradient-text {
            background: linear-gradient(120deg, var(--accent), #ff9254, #60a5fa);
            background-size: 200% auto;
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        @keyframes gradientMove { to { background-position: 200% center; } }
        .hero-title span { display: block; font-family: 'Orbitron', sans-serif; margin-top: 5px; }

        .journey-steps {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 28px; padding: 0 8% 60px 8%; text-align: center;
        }
        
        .journey-card {
            background: var(--card-bg); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);
            padding: 30px 22px; border-radius: 28px; border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 10px 30px var(--card-shadow); cursor: pointer;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); position: relative;
        }
        .journey-card:hover { transform: translateY(-10px); border-color: var(--accent); box-shadow: 0 20px 40px var(--glow); }
        .journey-card i { font-size: 2.2rem; color: var(--accent); margin-bottom: 18px; transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); display: inline-block; }
        .journey-card:hover i { transform: scale(1.25) translateY(-4px) rotate(calc(var(--transform-side) * -8deg)); }
        .journey-card h4 { font-weight: 800; margin-bottom: 10px; font-size: 1.1rem; }
        .journey-card p { font-size: 0.82rem; opacity: 0.75; font-weight: 600; line-height: 1.5; }

        .stats-container {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px; padding: 0 8% 80px 8%; text-align: center;
        }
        .stat-card {
            background: var(--card-bg); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);
            padding: 32px; border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 10px 30px var(--card-shadow); position: relative; overflow: hidden; transition: all 0.4s ease;
        }
        .stat-card:hover { transform: translateY(-5px) scale(1.03); border-color: var(--accent); box-shadow: 0 15px 30px var(--card-shadow); }
        .stat-card h3 { font-size: 2.8rem; color: var(--accent); font-family: 'Orbitron', sans-serif; font-weight: 800; margin-bottom: 6px; text-shadow: 0 0 20px var(--glow); }
        .stat-card p { font-size: 0.92rem; font-weight: 800; opacity: 0.85; }

        .node-container {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 28px; padding: 0 8% 80px 8%;
        }
        .node-card {
            background: var(--card-bg); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            padding: 45px 35px; border-radius: 32px; border: 1px solid rgba(255, 255, 255, 0.15);
            text-align: center; position: relative; cursor: pointer; overflow: hidden;
            box-shadow: 0 12px 35px var(--card-shadow);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .node-card::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            border-radius: 32px; background: linear-gradient(45deg, transparent, var(--glow), transparent);
            transform: translateX(-100%); transition: transform 0.7s cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        .node-card:hover::before { transform: translateX(100%); }
        .node-card:hover { border-color: var(--accent); transform: translateY(-12px) scale(1.025); box-shadow: 0 25px 50px var(--glow); }
        
        .node-card i { display: inline-block; transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.3); }
        .node-card:hover i { transform: scale(1.3) translateY(-6px); }
        .node-card h2 { font-weight: 900; font-size: 1.4rem; }

        #backToTop {
            position: fixed; bottom: 30px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            width: 52px; height: 52px; background: var(--accent); color: white;
            cursor: pointer; opacity: 0; visibility: hidden; z-index: 1000;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        html[dir="rtl"] #backToTop { right: 30px; left: auto; }
        html[dir="ltr"] #backToTop { left: 30px; right: auto; }
        #backToTop.show { opacity: 1; visibility: visible; }
        #backToTop:hover { transform: translateY(-6px) scale(1.12); box-shadow: 0 12px 25px var(--glow); }

        .support-float { position: fixed; bottom: 30px; z-index: 999; display: flex; flex-direction: column; gap: 14px; }
        html[dir="rtl"] .support-float { left: 30px; right: auto; }
        html[dir="ltr"] .support-float { right: 30px; left: auto; }

        .float-btn {
            width: 56px; height: 56px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.65rem; cursor: pointer;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15); border: none; text-decoration: none;
            animation: pulse 2s infinite; transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.1);
        }
        .float-btn:hover { transform: scale(1.15) rotate(calc(var(--transform-side) * -6deg)); }
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 var(--glow); }
            70% { transform: scale(1.06); box-shadow: 0 0 0 16px rgba(242, 107, 33, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(242, 107, 33, 0); }
        }

        .footer-location {
            padding: 45px 8%; background: var(--glass); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);
            text-align: center; border-top: 1px solid rgba(255,255,255,0.15); margin-top: 40px;
        }
        .footer-location p { font-size: 1.15rem; font-weight: 800; color: var(--text); }
        .footer-location i { color: var(--accent); margin-inline-end: 10px; }

        .custom-popup-modal {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(2, 4, 9, 0.45); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
            z-index: 9999; justify-content: center; align-items: center; padding: 20px;
        }
        .popup-box {
            background: var(--modal-bg); border: 2px solid var(--accent); border-radius: 28px;
            padding: 40px; width: 100%; max-width: 540px; box-shadow: 0 30px 70px rgba(0,0,0,0.3);
            animation: popupScale 0.45s cubic-bezier(0.175, 0.885, 0.32, 1.275); text-align: start;
        }
        .popup-box h3 { font-size: 1.45rem; font-weight: 900; margin-bottom: 18px; border-bottom: 2px solid rgba(242, 107, 33, 0.15); padding-bottom: 12px; display: flex; align-items: center; gap: 12px; color: var(--accent); }
        .popup-box p { font-size: 1.02rem; font-weight: 600; line-height: 1.85; margin-bottom: 25px; color: var(--text); }
        .popup-close-btn { width: 100%; background: var(--primary); color: white; border: none; padding: 14px; border-radius: 14px; font-weight: 800; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; }
        .popup-close-btn:hover { background: var(--accent); transform: translateY(-3px); box-shadow: 0 6px 18px var(--glow); }

        @keyframes popupScale { from { transform: scale(0.82); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        @media (max-width: 768px) {
            header { width: 95%; top: 12px; padding: 10px 15px; border-radius: 18px; }
            .news-ticker { width: 95%; top: 88px; }
            .mega-sidebar { width: 100%; }
            .logo-text span { font-size: 0.52rem; }
            html[dir="rtl"] .support-float { left: 20px; }
            html[dir="ltr"] .support-float { right: 20px; }
            .hero-title { font-size: 2.2rem; }
        }
    </style>
</head>
<body id="mainBody">

    <div id="scroll-progress"></div>
    <canvas id="tech-bg"></canvas>

    <header>
        <div class="logo-box">
            <img src="logo.jpg.jpg" alt="NIST Logo">
            <div class="logo-text">
                <h2>N.I.S.T</h2>
                <span data-lang-ar="المعهد الوطني للعلوم والتكنولوجيا" data-lang-en="National Institute of Science & Technology">المعهد الوطني للعلوم والتكنولوجيا</span>
            </div>
        </div>
        <div class="nav-controls">
            <button class="control-btn" onclick="toggleLang()" id="langBtn">English</button>
            <button class="control-btn" onclick="toggleDark()"><i class="fas fa-adjust"></i></button>
            <button class="control-btn" style="background: var(--accent); color: white; border-color: var(--accent);" onclick="toggleSidebar()"><i class="fas fa-bars-staggered"></i></button>
        </div>
    </header>

    <div class="news-ticker">
        <div class="ticker-content">
            <i class="fas fa-bullhorn"></i> 
            <span data-lang-ar="تنبيه: بدأ باب القبول والتسجيل للعام الدراسي الجديد 2026-2027 .. سارع بحجز مقعدك الآن!" 
                  data-lang-en="Notice: Admission for the 2026-2027 academic year has started .. Apply now!">
                  تنبيه: بدأ باب القبول والتسجيل للعام الدراسي الجديد 2026-2027 .. سارع بحجز مقعدك الآن!
            </span>
        </div>
    </div>

    <nav class="mega-sidebar" id="sidebar">
        <div style="display: flex; justify-content: space-between; margin-bottom: 30px;">
            <h2 style="font-family: 'Orbitron'; color: var(--accent); font-weight: 800;">NIST MENU</h2>
            <button onclick="toggleSidebar()" style="background:none; border:none; color:white; font-size: 2.2rem; cursor:pointer;">&times;</button>
        </div>

        <div class="search-box">
            <input type="text" id="searchInput" placeholder="ابحث في أقسام الموقع..." onkeyup="filterMenu()">
            <i class="fas fa-search"></i>
        </div>

        <div class="menu-category">
            <h3 data-lang-ar="عن المعهد" data-lang-en="About Institute">عن المعهد</h3>
            <div class="dropdown-container">
                <div class="menu-item dropdown-toggle" onclick="toggleDropdown('aboutInstitute')">
                    <span><i class="fas fa-info-circle"></i> <span data-lang-ar="معلومات عن المعهد" data-lang-en="Institute Info">معلومات عن المعهد</span></span>
                    <i class="fas fa-chevron-down" id="icon-aboutInstitute"></i>
                </div>
                <div class="dropdown-menu" id="aboutInstitute">
                    <a href="dean_word.php" class="dropdown-item"><i class="fas fa-user-tie"></i> <span data-lang-ar="كلمة عميد المعهد" data-lang-en="Dean's Message">كلمة عميد المعهد</span></a>
                    <a href="strategy.php" class="dropdown-item"><i class="fas fa-crosshairs"></i> <span data-lang-ar="التوجيهات الاستراتيجية" data-lang-en="Strategic Plan">التوجيهات الاستراتيجية</span></a>
                    <a href="why_nist.php" class="dropdown-item"><i class="fas fa-question-circle"></i> <span data-lang-ar="لماذا المعهد الوطني؟" data-lang-en="Why NIST?">لماذا المعهد الوطني؟</span></a>
                    <a href="overview.php" class="dropdown-item"><i class="fas fa-building"></i> <span data-lang-ar="نبذة عن المعهد" data-lang-en="Overview">نبذة عن المعهد</span></a>
                </div>
            </div>
        </div>

        <div class="menu-category">
            <h3 data-lang-ar="بوابة الطالب الأكاديمية" data-lang-en="Student Portal">بوابة الطالب الأكاديمية</h3>
            <div class="dropdown-container">
                <div class="menu-item dropdown-toggle" onclick="toggleDropdown('studentPortal')">
                    <span><i class="fas fa-user-graduate"></i> <span data-lang-ar="شؤون الطالب والامتحانات" data-lang-en="Affairs & Exams">شؤون الطالب والامتحانات</span></span>
                    <i class="fas fa-chevron-down" id="icon-studentPortal"></i>
                </div>
                <div class="dropdown-menu" id="studentPortal">
                    <a href="student_dashboard.php" class="dropdown-item"><i class="fas fa-id-card"></i> <span data-lang-ar="البيانات الشخصية للطالب" data-lang-en="Personal Dashboard">البيانات الشخصية للطالب</span></a>
                    <a href="grades_results.php" class="dropdown-item"><i class="fas fa-poll-h"></i> <span data-lang-ar="كشف الدرجات والنتائج" data-lang-en="Grades & Results">كشف الدرجات والنتائج</span></a>
                    <a href="schedule.php" class="dropdown-item"><i class="fas fa-calendar-alt"></i> <span data-lang-ar="الجدول الدراسي والقاعات" data-lang-en="Class Schedules">الجدول الدراسي والقاعات</span></a>
                    <a href="exams.php" class="dropdown-item"><i class="fas fa-clock"></i> <span data-lang-ar="جداول الامتحانات والمراقبين" data-lang-en="Exam Schedules">جداول الامتحانات والمراقبين</span></a>
                    <a href="fees.php" class="dropdown-item"><i class="fas fa-file-invoice-dollar"></i> <span data-lang-ar="الاستعلام عن الرسوم" data-lang-en="Tuition Fees">الاستعلام عن الرسوم</span></a>
                    <a href="apply.php" class="dropdown-item"><i class="fas fa-user-plus"></i> <span data-lang-ar="تسجيل طالب جديد" data-lang-en="New Registration">تسجيل طالب جديد</span></a>
                </div>
            </div>
        </div>

        <div class="menu-category">
            <h3 data-lang-ar="القبول والتسجيل" data-lang-en="Admissions">القبول والتسجيل</h3>
            <div class="dropdown-container">
                <div class="menu-item dropdown-toggle" onclick="toggleDropdown('admissionSection')">
                    <span><i class="fas fa-user-plus"></i> <span data-lang-ar="شؤون القبول" data-lang-en="Admission Desk">شؤون القبول</span></span>
                    <i class="fas fa-chevron-down" id="icon-admissionSection"></i>
                </div>
                <div class="dropdown-menu" id="admissionSection">
                    <a href="majors.php" class="dropdown-item"><i class="fas fa-book-open"></i> <span data-lang-ar="التخصصات المتاحة" data-lang-en="Available Majors">التخصصات المتاحة</span></a>
                </div>
            </div>
        </div>

        <div class="menu-category">
            <h3 data-lang-ar="الخدمات الأكاديمية" data-lang-en="Academic Services">الخدمات الأكاديمية</h3>
            <div class="dropdown-container">
                <div class="menu-item dropdown-toggle" onclick="toggleDropdown('studentServices')">
                    <span><i class="fas fa-graduation-cap"></i> <span data-lang-ar="الخدمات والإشعارات" data-lang-en="Guides & Hub">الخدمات والإشعارات</span></span>
                    <i class="fas fa-chevron-down" id="icon-studentServices"></i>
                </div>
                <div class="dropdown-menu" id="studentServices">
                    <a href="student_guide.php" class="dropdown-item"><i class="fas fa-info-circle"></i> <span data-lang-ar="دليل الطالب" data-lang-en="Student Guide">دليل الطالب</span></a>
                    <a href="contact_support.php" class="dropdown-item"><i class="fas fa-envelope"></i> <span data-lang-ar="تواصل مع الدعم" data-lang-en="Contact Support">تواصل مع الدعم</span></a>
                </div>
            </div>
        </div>

        <div class="menu-category">
            <h3 data-lang-ar="الابتكار والمشاريع" data-lang-en="Innovation Center">الابتكار والمشاريع</h3>
            <div class="dropdown-container">
                <div class="menu-item dropdown-toggle" onclick="toggleDropdown('innovationSection')">
                    <span><i class="fas fa-lightbulb"></i> <span data-lang-ar="مركز الإبداع" data-lang-en="Creativity Hub">مركز الإبداع</span></span>
                    <i class="fas fa-chevron-down" id="icon-innovationSection"></i>
                </div>
                <div class="dropdown-menu" id="innovationSection">
                    <a href="gallery.php" class="dropdown-item"><i class="fas fa-project-diagram"></i> <span data-lang-ar="معرض المشاريع" data-lang-en="Project Gallery">معرض المشاريع</span></a>
                    <a href="achievements.php" class="dropdown-item"><i class="fas fa-award"></i> <span data-lang-ar="قصص النجاح" data-lang-en="Success Stories">قصص النجاح</span></a>
                </div>
            </div>
        </div>

        <div class="menu-category">
            <h3>الجودة والاعتماد</h3>
            <a href="accreditation.php" class="menu-item"><i class="fas fa-certificate"></i> <span>الاعتمادات والشراكات</span></a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content" data-aos="fade-down" data-aos-duration="1200">
            <h1 class="hero-title">
                <span class="gradient-text" data-lang-ar="صرح علمي" data-lang-en="Academic Landmark">صرح علمي</span>
                <span style="font-size: 0.5em; color: var(--text);" data-lang-ar="يبني أجيال الغد" data-lang-en="Building Tomorrow's Generations">يبني أجيال الغد</span>
            </h1>
            <p style="max-width: 630px; margin: 22px auto; opacity: 0.85; font-weight: 800; line-height: 1.8;" data-lang-ar="المعهد الوطني للعلوم والتكنولوجيا - ريادة في التعليم التقني وبناء المستقبل." data-lang-en="NIST - Leadership in Technical Education & Future Horizons.">
                المعهد الوطني للعلوم والتكنولوجيا - ريادة في التعليم التقني وبناء المستقبل.
            </p>
            <div style="display: flex; gap: 15px; justify-content: center; margin-top: 35px;">
                <button class="control-btn" style="padding: 14px 45px; background: var(--accent); color: white; border: none; cursor:pointer;" onclick="startNow()" data-lang-ar="ابدأ الآن" data-lang-en="Get Started">ابدأ الآن</button>
            </div>
        </div>
    </section>

    <section class="journey-steps">
        <div class="journey-card" onclick="location.href='majors.php'" data-aos="fade-up" data-aos-delay="100">
            <i class="fas fa-search-location"></i>
            <h4 data-lang-ar="1. اكتشف التخصصات" data-lang-en="1. Explore Majors">1. اكتشف التخصصات</h4>
            <p data-lang-ar="تصفح أحدث البرامج التقنية والدورات المعتمدة داخل المعهد." data-lang-en="Browse modern tech programs & accredited courses.">تصفح أحدث البرامج التقنية والدورات المعتمدة داخل المعهد.</p>
        </div>
        <div class="journey-card" onclick="location.href='apply.php'" data-aos="fade-up" data-aos-delay="200">
            <i class="fas fa-user-edit"></i>
            <h4 data-lang-ar="2. قدّم الآن" data-lang-en="2. Apply Now">2. قدّم الآن</h4>
            <p data-lang-ar="املأ نموذج التسجيل الذكي والمترابط إلكترونياً وبسهولة." data-lang-en="Fill out the interconnected, dynamic application.">املأ نموذج التسجيل الذكي والمترابط إلكترونياً وبسهولة.</p>
        </div>
        <div class="journey-card" onclick="location.href='track_request.php'" data-aos="fade-up" data-aos-delay="300">
            <i class="fas fa-id-card"></i>
            <h4 data-lang-ar="3. تابع طلبك" data-lang-en="3. Track Application">3. تابع طلبك</h4>
            <p data-lang-ar="احصل على ملفك الأكاديمي الموحد وتابع حالتك خطوة بخطوة." data-lang-en="Get your unified account and track your approval status.">احصل على ملفك الأكاديمي الموحد وتابع حالتك خطوة بخطوة.</p>
        </div>
        <div class="journey-card" onclick="location.href='login.php'" data-aos="fade-up" data-aos-delay="400">
            <i class="fas fa-door-open"></i>
            <h4 data-lang-ar="4. ادخل بوابتك" data-lang-en="4. Portal Login">4. ادخل بوابتك</h4>
            <p data-lang-ar="سجّل دخولك فوراً واستفد من خدمات المنظومة الشاملة." data-lang-en="Log in to experience our comprehensive system services.">سجّل دخولك فوراً واستفد من خدمات المنظومة الشاملة.</p>
        </div>
    </section>

    <section class="stats-container">
        <div class="stat-card" data-aos="zoom-in-up" data-aos-delay="100">
            <h3>66+</h3>
            <p data-lang-ar="قاعدة بيانات مترابطة" data-lang-en="Relational Databases">قاعدة بيانات مترابطة</p>
        </div>
        <div class="stat-card" data-aos="zoom-in-up" data-aos-delay="200">
            <h3>20+</h3>
            <p data-lang-ar="سؤالاً لبناء متطلبات المنظومة" data-lang-en="System Requirements Queries">سؤالاً لبناء متطلبات المنظومة</p>
        </div>
        <div class="stat-card" data-aos="zoom-in-up" data-aos-delay="300">
            <h3>100%</h3>
            <p data-lang-ar="حلول تقنية وإدارية متكاملة" data-lang-en="Integrated Technical Solutions">حلول تقنية وإدارية متكاملة</p>
        </div>
    </section>

    <div class="node-container" id="nodesSection">
        <div class="node-card" data-aos="fade-up" data-aos-delay="100" onclick="openHomePopup('ai_assistant')">
            <i class="fas fa-brain" style="font-size: 2.6rem; color: var(--accent);"></i>
            <h2 style="margin-top: 18px;" data-lang-ar="المساعد الذكي" data-lang-en="Smart Assistant">المساعد الذكي</h2>
            <p style="font-size:0.82rem; margin-top:8px; opacity:0.8; font-weight: 600;" data-lang-ar="استفسر عن الرسوم والجداول فورياً" data-lang-en="Query your fees & schedules instantly">استفسر عن الرسوم والجداول فورياً</p>
        </div>
        <div class="node-card" data-aos="fade-up" data-aos-delay="200" onclick="openHomePopup('connected_systems')">
            <i class="fas fa-network-wired" style="font-size: 2.6rem; color: var(--accent);"></i>
            <h2 style="margin-top: 18px;" data-lang-ar="أنظمة مترابطة" data-lang-en="Linked Nodes">أنظمة مترابطة</h2>
            <p style="font-size:0.82rem; margin-top:8px; opacity:0.8; font-weight: 600;" data-lang-ar="بنية تحتية موحدة وشاملة" data-lang-en="Centralized & Unified Infrastructure">بنية تحتية موحدة وشاملة</p>
        </div>
        <div class="node-card" data-aos="fade-up" data-aos-delay="300" onclick="openHomePopup('international_accreditation')">
            <i class="fas fa-award" style="font-size: 2.6rem; color: var(--accent);"></i>
            <h2 style="margin-top: 18px;" data-lang-ar="اعتماد معماري" data-lang-en="Architecture Standards">اعتماد معماري</h2>
            <p style="font-size:0.82rem; margin-top:8px; opacity:0.8; font-weight: 600;" data-lang-ar="مصمم بأعلى المعايير البرمجية" data-lang-en="Engineered with global software specs">مصمم بأعلى المعايير البرمجية</p>
        </div>
    </div>

    <div class="support-float">
        <a href="https://wa.me/967700000000" target="_blank" class="float-btn" style="background-color: #25d366;" title="تواصل عبر واتساب">
            <i class="fab fa-whatsapp"></i>
        </a>
        <button class="float-btn" style="background-color: var(--accent);" onclick="openHomePopup('notifications_center')" title="مركز الإشعارات">
            <i class="fas fa-bell"></i>
        </button>
    </div>

    <div id="backToTop" onclick="window.scrollTo(0,0)"><i class="fas fa-chevron-up"></i></div>

    <div id="homeGlobalModal" class="custom-popup-modal" onclick="closePopupOutside(event)">
        <div class="popup-box" onclick="event.stopPropagation()">
            <div id="popupDynamicContent"></div>
            <button class="popup-close-btn" id="modalCloseBtnText" onclick="document.getElementById('homeGlobalModal').style.display='none'">إغلاق ✕</button>
        </div>
    </div>

    <footer class="footer-location">
        <p data-aos="fade-up">
            <i class="fas fa-map-marker-alt"></i> 
            <span data-lang-ar="الجمهورية اليمنية - الضالع - قعطبة" data-lang-en="Yemen - Ad Dali' - Qatabah">الجمهورية اليمنية - الضالع - قعطبة</span>
        </p>
        <p style="font-size: 0.72rem; opacity: 0.5; margin-top: 18px; font-weight: 600;">&copy; 2026 N.I.S.T | All Rights Reserved</p>
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true, offset: 100 });

        function startNow() {
            document.getElementById('nodesSection').scrollIntoView({ behavior: 'smooth' });
        }

        function filterMenu() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const categories = document.querySelectorAll('.mega-sidebar .menu-category');
            categories.forEach(category => {
                const text = category.innerText.toLowerCase();
                category.style.display = text.includes(input) ? 'block' : 'none';
            });
        }

        window.onscroll = function() {
            const btn = document.getElementById('backToTop');
            if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
                btn.classList.add('show');
            } else {
                btn.classList.remove('show');
            }

            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            document.getElementById("scroll-progress").style.width = scrolled + "%";
        };

        function toggleDropdown(id) {
            const menu = document.getElementById(id);
            const icon = document.getElementById('icon-' + id);
            menu.classList.toggle('show');
            icon.className = menu.classList.contains('show') ? 'fas fa-chevron-up' : 'fas fa-chevron-down';
        }

        const popupContentData = {
            ar: {
                closeBtn: 'إغلاق النافذة ✕',
                ai_assistant: { title: '🤖 المساعد الأكاديمي الذكي', desc: 'أهلاً بك في بيئة المساعد الذكي لـ N.I.S.T! عند قيامك بتسجيل الدخول إلى حسابك، يمكنك التفاعل مباشرة مع البوت الآلي للاستعلام الفوري والآمن عن جدولك الدراسي الأسبوعي، وحالتك المالية والرسوم المتبقية، بالإضافة إلى درجاتك الأكاديمية بنقرة واحدة.' },
                connected_systems: { title: '🔗 بيئة الأنظمة المترابطة', desc: 'تعتمد منظومتنا على ربط معماري كامل بنسبة 100% بين قاعدة البيانات المركزية للقبول والتسجيل، والكنترول الأكاديمي، والشؤون المالية، لضمان تدفق فوري وآمن للبيانات دون الحاجة للمعاملات الورقية التقليدية.' },
                international_accreditation: { title: '🏅 معايير الاعتماد الدولي', desc: 'تم هندسة وتصميم وتطوير هذه المنظومة البرمجية وفقاً لأعلى معايير الأمن السيبراني وجلسات الاتصال الآمنة، مع تبني قواعد تجربة المستخدم العالمية (UX/UI) لتوفير تصفح مرن ومتكامل للمؤسسات التعليمية.' },
                notifications_center: { title: '🔔 مركز الإشعارات والدعم الفني', desc: 'مرحباً بك في مركز تواصل الطلاب الفوري! يمكنك هنا متابعة آخر القرارات الأكاديمية الصادرة من إدارة المعهد، والتعميمات العاجلة، أو فتح تذكرة دعم فني مباشرة لحل أي مشكلة تواجهك داخل البوابة.' }
            },
            en: {
                closeBtn: 'Close Window ✕',
                ai_assistant: { title: '🤖 Smart Academic Assistant', desc: 'Welcome to the N.I.S.T AI Bot Assistant environment! Once you log into your portal, you can chat directly with our virtual assistant to instantly request class schedules, tuition fees, and transcripts securely.' },
                connected_systems: { title: '🔗 Fully Connected Systems', desc: 'Our portal architecture establishes a 100% centralized network linking student registration records, academic control, and financials together to avoid paperwork and lag times.' },
                international_accreditation: { title: '🏅 International Architecture Standards', desc: 'This infrastructure has been engineered following strict cybersecurity rules, session token validations, and responsive UX/UI frameworks fitting modern corporate educational portals.' },
                notifications_center: { title: '🔔 Notifications & Support Hub', desc: 'Welcome to the Student Hub! Here you can check institutional announcements, urgent administration broadcasts, or issue support tickets to fix any pending portal issues.' }
            }
        };

        let currentLang = 'ar';
        function toggleLang() {
            currentLang = currentLang === 'ar' ? 'en' : 'ar';
            document.documentElement.dir = currentLang === 'ar' ? 'rtl' : 'ltr';
            document.documentElement.lang = currentLang;
            
            const elements = document.querySelectorAll('[data-lang-ar]');
            elements.forEach(el => { el.innerText = el.getAttribute(`data-lang-${currentLang}`); });
            
            document.getElementById('langBtn').innerText = currentLang === 'ar' ? 'English' : 'العربية';
        }

        function openHomePopup(cardKey) {
            const data = popupContentData[currentLang][cardKey];
            if(data) {
                document.getElementById('popupDynamicContent').innerHTML = `<h3>${data.title}</h3><p>${data.desc}</p>`;
                document.getElementById('modalCloseBtnText').innerText = popupContentData[currentLang].closeBtn;
                document.getElementById('homeGlobalModal').style.display = 'flex';
            }
        }

        function closePopupOutside(e) { if(e.target.id === "homeGlobalModal") { document.getElementById('homeGlobalModal').style.display = 'none'; } }
        function toggleSidebar() { document.getElementById('sidebar').classList.toggle('open'); }
        
        // تعديل الدالة لتعمل على مستوى الـ html بدلاً من الـ body
        function toggleDark() { 
            document.documentElement.classList.toggle('dark-mode'); 
        }

        // ======= نظام جافا سكريبت لجزيئات الـ Canvas =======
        const canvas = document.getElementById('tech-bg');
        const ctx = canvas.getContext('2d');
        let particlesArray = [];
        const numberOfParticles = 65;

        function initCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        initCanvas();
        window.addEventListener('resize', initCanvas);

        const mouse = { x: null, y: null, radius: 160 };
        window.addEventListener('mousemove', function(event) { mouse.x = event.x; mouse.y = event.y; });
        window.addEventListener('mouseout', function() { mouse.x = null; mouse.y = null; });

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 2 + 1;
                this.speedX = Math.random() * 0.8 - 0.4;
                this.speedY = Math.random() * 0.8 - 0.4;
            }
            update() {
                this.x += this.speedX; this.y += this.speedY;
                if (this.x > canvas.width || this.x < 0) this.speedX = -this.speedX;
                if (this.y > canvas.height || this.y < 0) this.speedY = -this.speedY;

                if (mouse.x != null && mouse.y != null) {
                    let dx = mouse.x - this.x; let dy = mouse.y - this.y;
                    let distance = Math.sqrt(dx * dx + dy * dy);
                    if (distance < mouse.radius) {
                        this.x -= dx * 0.025; this.y -= dy * 0.025;
                    }
                }
            }
            draw() {
                // الربط البرمجي هنا ليتتبع حالة الـ html المحدثة
                ctx.fillStyle = document.documentElement.classList.contains('dark-mode') ? 'rgba(59, 130, 246, 0.45)' : 'rgba(242, 107, 33, 0.35)';
                ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2); ctx.fill();
            }
        }

        function createParticles() {
            particlesArray = [];
            for (let i = 0; i < numberOfParticles; i++) { particlesArray.push(new Particle()); }
        }
        createParticles();

        function connectParticles() {
            let opacityValue = 1;
            for (let a = 0; a < particlesArray.length; a++) {
                for (let b = a; b < particlesArray.length; b++) {
                    let dx = particlesArray[a].x - particlesArray[b].x;
                    let dy = particlesArray[a].y - particlesArray[b].y;
                    let distance = Math.sqrt(dx * dx + dy * dy);

                    if (distance < 115) {
                        opacityValue = 1 - (distance / 115);
                        ctx.strokeStyle = document.documentElement.classList.contains('dark-mode') ? `rgba(59, 130, 246, ${opacityValue * 0.18})` : `rgba(242, 107, 33, ${opacityValue * 0.15})`;
                        ctx.lineWidth = 0.85; ctx.beginPath();
                        ctx.moveTo(particlesArray[a].x, particlesArray[a].y);
                        ctx.lineTo(particlesArray[b].x, particlesArray[b].y); ctx.stroke();
                    }
                }
            }
        }

        function animateCanvas() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            for (let i = 0; i < particlesArray.length; i++) { particlesArray[i].update(); particlesArray[i].draw(); }
            connectParticles(); requestAnimationFrame(animateCanvas);
        }
        animateCanvas();
    </script>
</body>
</html>