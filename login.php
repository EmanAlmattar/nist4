<?php
// 1. بدء الجلسة في أول السطر تماماً بدون أي مسافات قبله
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. تضمين ملف الاتصال بقاعدة البيانات الخاص بك على InfinityFree
include('db_connect.php');

// 3. التقاط اسم الملف الحالي لزر تبديل اللغة ديناميكياً
$current_file = basename($_SERVER['PHP_SELF']);

// 4. التقاط اللغة المسجلة في الجلسة واعتمادها (الافتراضية: العربية)
if (isset($_GET['lang'])) {
    if ($_GET['lang'] == 'en' || $_GET['lang'] == 'ar') {
        $_SESSION['lang'] = $_GET['lang'];
    }
}
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';

// 5. مصفوفة الترجمة الكاملة لصفحة تسجيل الدخول ودعم اللغتين
$words = [
    'ar' => [
        'title' => 'N.I.S.T | بوابة تسجيل دخول الطلاب',
        'home_hint' => 'الرئيسية',
        'main_title' => 'مرحباً بك في بوابتك الذكية',
        'subtitle' => 'سجّل دخولك الآن باستخدام رقمك الأكاديمي وكلمة المرور الممنوحة لك للوصول إلى خدماتك الأكاديمية.',
        
        // الحقول والنموذج
        'label_user' => 'الرقم الأكاديمي أو البريد الإلكتروني:',
        'placeholder_user' => 'أدخل رقمك الأكاديمي أو بريدك',
        'label_pass' => 'كلمة المرور:',
        'placeholder_pass' => 'أدخل كلمة المرور الخاصة بك',
        'remember_me' => 'تذكرني على هذا الجهاز',
        'btn_login' => 'تسجيل الدخول للبوابة 🚀',
        'forgot_pass' => 'هل نسيت كلمة المرور؟',
        
        // أسفل الكرت والربط
        'no_account' => 'طالب جديد؟',
        'create_account' => 'قدّم طلب تسجيل الآن من هنا',
        'error_msg' => '❌ عذراً، الرقم الأكاديمي أو كلمة المرور غير صحيحة!'
    ],
    'en' => [
        'title' => 'N.I.S.T | Student Login Portal',
        'home_hint' => 'Home',
        'main_title' => 'Welcome to Your Smart Portal',
        'subtitle' => 'Log in now using your Academic ID and password to access your academic services.',
        
        // Fields & Form
        'label_user' => 'Academic ID or Email Address:',
        'placeholder_user' => 'Enter your academic ID or email',
        'label_pass' => 'Password:',
        'placeholder_pass' => 'Enter your password',
        'remember_me' => 'Remember me on this device',
        'btn_login' => 'Log In to Portal 🚀',
        'forgot_pass' => 'Forgot Password?',
        
        // Card Footer & Linking
        'no_account' => 'New Student?',
        'create_account' => 'Apply for registration now',
        'error_msg' => '❌ Invalid Academic ID or Password!'
    ]
];

// 6. معالجة بيانات النموذج والتحقق من الحساب عند الضغط على زر تسجيل الدخول
$login_error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // حماية المدخلات من ثغرات SQL Injection
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // الاستعلام متوافق 100% مع بنيتكِ الحقيقية (البحث بالرقم الأكاديمي أو الإيميل مع مطابقة الباسورد)
    $query = "SELECT * FROM students WHERE (student_id = '$username' OR email = '$username') AND password = '$password'";
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        die("خطأ في استعلام قاعدة البيانات: " . mysqli_error($conn));
    }
    
    // إذا تم إيجاد تطابق تام لسجل واحد فقط في الجدول
    if (mysqli_num_rows($result) == 1) {
        $student_data = mysqli_fetch_assoc($result);
        
        // حفظ بيانات الطالب داخل الجلسة (Session) لتمريرها للوحة التحكم
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_id'] = $student_data['student_id'];
        $_SESSION['student_name'] = $student_data['full_name']; 
        
        // استخدام جافا سكريبت للتوجيه لضمان عمله بقوة على استضافة InfinityFree الفعالة
        echo "<script>window.location.href='dashboard.php';</script>";
        exit();
    } else {
        // إظهار رسالة الخطأ الأنيقة في حال فشل التحقق
        $login_error = $words[$lang]['error_msg'];
    }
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
        
        body { background: var(--bg-gradient); color: var(--text-dark); min-height: 100vh; padding-top: 130px; display: flex; flex-direction: column; align-items: center; justify-content: center; overflow-x: hidden; padding-bottom: 40px; }
        
        header { position: fixed; top: 0; left: 0; width: 100%; background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px); border-bottom: 1px solid var(--border-color); padding: 18px 5%; display: flex; justify-content: space-between; align-items: center; z-index: 1000; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03); }
        .dark-mode header { background: rgba(11, 19, 38, 0.8); }
        .logo-box h2 { font-family: 'Orbitron', sans-serif; color: var(--primary); font-size: 1.6rem; font-weight: 800; }
        .logo-box span { color: var(--accent); }
        
        .home-btn { text-decoration: none; background: rgba(242, 107, 33, 0.1); color: var(--accent); width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
        .home-btn:hover { background: var(--accent); color: white; transform: scale(1.05); }
        .lang-btn { background: var(--primary); color: white; border: none; padding: 8px 18px; border-radius: 12px; cursor: pointer; font-weight: 700; text-decoration: none; font-size: 0.9rem; box-shadow: 0 4px 12px rgba(28, 43, 89, 0.15); }
        .lang-btn:hover { opacity: 0.9; transform: translateY(-1px); }

        .login-container { width: 100%; max-width: 500px; padding: 0 24px; text-align: center; }
        
        .page-title-area { margin-bottom: 35px; }
        .page-title-area h1 { font-size: 2.2rem; font-weight: 900; color: var(--primary); }
        .dark-mode .page-title-area h1 { color: #fff; }
        .page-title-area p { margin: 12px auto 0; font-size: 1rem; line-height: 1.7; font-weight: 600; opacity: 0.85; }
        .page-title-area::after { content: ''; display: block; width: 60px; height: 5px; background: var(--accent); margin: 15px auto 0; border-radius: 10px; }

        .login-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 24px; padding: 40px; box-shadow: var(--card-shadow); text-align: start; }
        
        .error-banner { background: rgba(231, 76, 60, 0.1); color: #e74c3c; padding: 12px; border-radius: 12px; font-weight: 700; font-size: 0.95rem; margin-bottom: 20px; text-align: center; border: 1px solid rgba(231, 76, 60, 0.2); }

        .form-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 22px; }
        .form-group label { font-size: 0.95rem; font-weight: 800; color: var(--primary); }
        .dark-mode .form-group label { color: #fff; }
        
        .input-control { width: 100%; padding: 14px 18px; border-radius: 12px; border: 2px solid var(--border-color); background: transparent; color: var(--text-dark); font-size: 1rem; font-weight: 700; outline: none; }
        .input-control:focus { border-color: var(--accent); }
        
        .form-options { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; font-size: 0.88rem; font-weight: 700; }
        .remember-box { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .remember-box input { width: 16px; height: 16px; accent-color: var(--accent); cursor: pointer; }
        .forgot-link { color: var(--accent); text-decoration: none; }
        .forgot-link:hover { text-decoration: underline; }

        .btn-login { width: 100%; background: var(--accent); color: white; border: none; padding: 15px; border-radius: 12px; font-weight: 800; font-size: 1.1rem; cursor: pointer; box-shadow: 0 5px 20px rgba(242, 107, 33, 0.25); }
        .btn-login:hover { transform: translateY(-2px); opacity: 0.95; }

        .card-footer { text-align: center; margin-top: 25px; font-size: 0.9rem; font-weight: 700; opacity: 0.9; }
        .card-footer a { color: var(--primary); text-decoration: none; font-weight: 800; border-bottom: 2px solid var(--accent); padding-bottom: 2px; margin-inline-start: 5px; cursor: pointer; }
        .dark-mode .card-footer a { color: #4475f6; }
        
        @media (max-width: 768px) {
            .page-title-area h1 { font-size: 1.8rem; }
            .login-card { padding: 30px 20px; }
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

    <div class="login-container">
        
        <div class="page-title-area" data-aos="fade-down">
            <h1><?php echo $words[$lang]['main_title']; ?></h1>
            <p><?php echo $words[$lang]['subtitle']; ?></p>
        </div>

        <div class="login-card" data-aos="fade-up">
            
            <?php if (!empty($login_error)): ?>
                <div class="error-banner"><?php echo $login_error; ?></div>
            <?php endif; ?>

            <form action="<?php echo $current_file; ?>" method="POST">
                
                <div class="form-group">
                    <label><?php echo $words[$lang]['label_user']; ?></label>
                    <input type="text" name="username" class="input-control" placeholder="<?php echo $words[$lang]['placeholder_user']; ?>" required autocomplete="username">
                </div>
                
                <div class="form-group">
                    <label><?php echo $words[$lang]['label_pass']; ?></label>
                    <input type="password" name="password" class="input-control" placeholder="<?php echo $words[$lang]['placeholder_pass']; ?>" required autocomplete="current-password">
                </div>
                
                <div class="form-options">
                    <label class="remember-box">
                        <input type="checkbox" name="remember">
                        <span><?php echo $words[$lang]['remember_me']; ?></span>
                    </label>
                    <a href="#" class="forgot-link"><?php echo $words[$lang]['forgot_pass']; ?></a>
                </div>
                
                <button type="submit" class="btn-login"><?php echo $words[$lang]['btn_login']; ?></button>
            </form>
            
            <div class="card-footer">
                <span><?php echo $words[$lang]['no_account']; ?></span>
                <a onclick="window.location.href='student_guide.php';"><?php echo $words[$lang]['create_account']; ?></a>
            </div>
        </div>

    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 600, once: true });
    </script>
</body>
</html>