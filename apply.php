<?php
session_start();

// 1. إدارة جلسة اللغة (الافتراضي: العربية)
if (isset($_GET['lang'])) {
    if ($_GET['lang'] == 'en' || $_GET['lang'] == 'ar') {
        $_SESSION['lang'] = $_GET['lang'];
    }
}
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';

// 2. مصفوفة الترجمة الكاملة للموقع
$words = [
    'ar' => [
        'title' => 'N.I.S.T | نظام الالتحاق الذكي',
        'header_title' => 'نظام الالتحاق الإلكتروني الذكي',
        'header_subtitle' => 'بوابة التسجيل الموحدة ومركز تتبع طلبات الطلاب الجدد',
        'home_hint' => 'العودة للصفحة الرئيسية',
        'step1' => 'البيانات الشخصية',
        'step2' => 'التخصص الأكاديمي',
        'step3' => 'رفع الوثائق',
        'step4' => 'مراجعة القبول',
        'sec_basic' => 'البيانات الأساسية',
        'label_name' => 'الاسم الكامل رباعي:',
        'p_name' => 'أدخل اسمك الرباعي كما بالشهادة',
        'label_gender' => 'الجنس:',
        'opt_male' => 'ذكر',
        'opt_female' => 'أنثى',
        'label_percent' => 'معدل الثانوية العامة (%):',
        'label_phone' => 'رقم الهاتف / الواتساب:',
        'label_email' => 'البريد الإلكتروني:',
        'sec_major' => 'اختر التخصص الأكاديمي',
        'sec_upload' => 'رفع وثيقة التقديم',
        'upload_hint' => 'اضغط هنا لرفع نسخة من شهادة الثانوية العامة (PDF أو صورة)',
        'btn_submit' => 'إرسال وتوليد رقم الطلب',
        'sec_track' => 'تتبع حالة طلبك',
        'track_hint' => 'أدخل رقم طلبك الفريد لمتابعة النتيجة الفورية لقبولك ومراجعة ملفك المرفوع:',
        'btn_track' => 'استعلام الموقف',
        'track_student' => 'الطالب:',
        'track_major' => 'التخصص:',
        'track_status' => 'حالة المعاملة الحالية:',
        'it' => 'تقنية معلومات',
        'pharmacy' => 'الصيدلة والأدوية',
        'doc_assistant' => 'مساعد طبيب',
        'midwife' => 'القِبالة والتوليد',
        'accounting' => 'المحاسبة والتدقيق',
        'nursing' => 'التمريض العام'
    ],
    'en' => [
        'title' => 'N.I.S.T | Smart Admission System',
        'header_title' => 'Smart Electronic Admission System',
        'header_subtitle' => 'Unified Registration Portal & Applicant Tracking Center',
        'home_hint' => 'Back to Home',
        'step1' => 'Personal Info',
        'step2' => 'Academic Major',
        'step3' => 'Upload Docs',
        'step4' => 'Admission Review',
        'sec_basic' => 'Basic Information',
        'label_name' => 'Full Name (Quadruple):',
        'p_name' => 'Enter your full name as in certificate',
        'label_gender' => 'Gender:',
        'opt_male' => 'Male',
        'opt_female' => 'Female',
        'label_percent' => 'High School Percent (%):',
        'label_phone' => 'Phone / WhatsApp Number:',
        'label_email' => 'Email Address:',
        'sec_major' => 'Select Academic Major',
        'sec_upload' => 'Upload Application Document',
        'upload_hint' => 'Click here to upload High School Certificate (PDF or Image)',
        'btn_submit' => 'Submit & Generate Order ID',
        'sec_track' => 'Track Your Application',
        'track_hint' => 'Enter your unique order number to check your admission and review status:',
        'btn_track' => 'Check Status',
        'track_student' => 'Student:',
        'track_major' => 'Major:',
        'track_status' => 'Current Status:',
        'it' => 'Information Technology',
        'pharmacy' => 'Pharmacy & Drugs',
        'doc_assistant' => 'Physician Assistant',
        'midwife' => 'Midwifery',
        'accounting' => 'Accounting & Auditing',
        'nursing' => 'General Nursing'
    ]
];

// تفعيل معالج الأخطاء لمنع الصفحة البيضاء
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'institute_final';

$conn = new mysqli($host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {  die("Database Connection Failed: " . $conn->connect_error); }
$conn->set_charset("utf8mb4");

$message = ''; $status = ''; $generated_order = '';
$tracking_result = null;

// --- معالجة طلب التسجيل الجديد ---
if (isset($_POST['submit_registration'])) {
    if (empty($_POST) && $_SERVER['CONTENT_LENGTH'] > 0) {
        $message = $lang == 'ar' ? "❌ حجم الملف كبير جداً! يرجى اختيار ملف أقل من 2 ميجا." : "❌ File size too large! Please choose a file under 2MB.";
        $status = 'error';
    } else {
        $student_name = trim($_POST['student_name']);
        $gender = $_POST['gender'];
        $phone = trim($_POST['phone']);
        $email = trim($_POST['email']);
        $major = $_POST['major'];
        $high_school_percent = floatval($_POST['high_school_percent']);
        
        $generated_order = "NIST-" . date('Y') . "-" . rand(1000, 9999);

        if (isset($_FILES['student_docs']) && $_FILES['student_docs']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
            $file_type = $_FILES['student_docs']['type'];
            $file_size = $_FILES['student_docs']['size'];
            
            if (in_array($file_type, $allowed_types) && $file_size <= 5 * 1024 * 1024) {
                $upload_dir = 'uploads/documents/';
                if (!file_exists($upload_dir)) { mkdir($upload_dir, 0755, true); }
                
                $file_ext = pathinfo($_FILES['student_docs']['name'], PATHINFO_EXTENSION);
                $new_file_name = $generated_order . "." . $file_ext;
                $destination = $upload_dir . $new_file_name;
                
                if (move_uploaded_file($_FILES['student_docs']['tmp_name'], $destination)) {
                    $query = "INSERT INTO `new_registrations` (`order_number`, `student_name`, `gender`, `phone`, `email`, `major`, `high_school_percent`, `documents_path`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $conn->prepare($query);
                    if ($stmt) {
                        $stmt->bind_param("ssssssds", $generated_order, $student_name, $gender, $phone, $email, $major, $high_school_percent, $destination);
                        if ($stmt->execute()) {
                            if($lang == 'ar') {
                                $message = "🎉 تهانينا! تم تقديم طلبك بنجاح ونقله للمراجعة الأكاديمية.<br>✨ <strong>رقم طلبك التلقائي هو: <span style='color:var(--accent); font-family:Orbitron;'>$generated_order</span></strong>";
                            } else {
                                $message = "🎉 Congratulations! Your application has been submitted.<br>✨ <strong>Your Order ID is: <span style='color:var(--accent); font-family:Orbitron;'>$generated_order</span></strong>";
                            }
                            $status = 'success';
                        } else { $message = "Error saving database."; $status = 'error'; }
                        $stmt->close();
                    }
                } else { $message = "Upload folder error."; $status = 'error'; }
            } else { $message = "Invalid file type or size."; $status = 'error'; }
        } else { $message = "Please upload document."; $status = 'error'; }
    }
}

// --- نظام تتبع حالة الطلب ---
if (isset($_POST['track_submit'])) {
    $search_order = trim($_POST['track_order_num']);
    if (!empty($search_order)) {
        $track_query = "SELECT * FROM `new_registrations` WHERE `order_number` = ?";
        $t_stmt = $conn->prepare($track_query);
        if ($t_stmt) {
            $t_stmt->bind_param("s", $search_order);
            $t_stmt->execute();
            $track_res = $t_stmt->get_result();
            if ($track_res->num_rows > 0) {
                $tracking_result = $track_res->fetch_assoc();
            } else {
                $message = $lang == 'ar' ? "رقم الطلب غير موجود بالنظام!" : "Order ID not found in system!";
                $status = 'error';
            }
            $t_stmt->close();
        }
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

        .container { max-width: 1100px; margin: 0 auto; padding: 0 24px; }
        .page-title-area { text-align: center; margin-bottom: 40px; }
        .page-title-area h1 { font-size: 2.3rem; font-weight: 900; color: var(--primary); }
        .dark-mode .page-title-area h1 { color: #fff; }
        .page-title-area::after { content: ''; display: block; width: 60px; height: 4px; background: var(--accent); margin: 15px auto 0; border-radius: 2px; }

        .steps-container { display: flex; justify-content: space-between; margin-bottom: 50px; background: var(--card-bg); padding: 25px; border-radius: 20px; box-shadow: var(--card-shadow); border: 1px solid var(--border-color); }
        .step-item { flex: 1; text-align: center; position: relative; display: flex; flex-direction: column; align-items: center; }
        
        /* ضبط الخط الممتد بين الخطوات حسب اتجاه اللغة */
        html[dir="rtl"] .step-item:not(:last-child)::after { content: ''; position: absolute; top: 25px; left: -50%; width: 100%; height: 2px; background: var(--border-color); z-index: 1; }
        html[dir="ltr"] .step-item:not(:last-child)::after { content: ''; position: absolute; top: 25px; right: -50%; width: 100%; height: 2px; background: var(--border-color); z-index: 1; }
        
        .step-icon { width: 50px; height: 50px; border-radius: 50%; background: rgba(28, 43, 89, 0.05); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.2rem; z-index: 2; margin-bottom: 10px; border: 2px solid var(--border-color); }
        .step-item.active .step-icon { background: var(--accent); color: white; border-color: var(--accent); box-shadow: 0 0 15px rgba(242, 107, 33, 0.3); }
        .step-title { font-size: 0.85rem; font-weight: 700; opacity: 0.8; }

        .majors-header { font-weight: 900; font-size: 1.3rem; margin-bottom: 20px; color: var(--primary); display: flex; align-items: center; gap: 10px; }
        .dark-mode .majors-header { color: #fff; }
        .majors-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 15px; margin-bottom: 35px; }
        .major-card { background: var(--card-bg); border: 2px solid var(--border-color); border-radius: 16px; padding: 20px; text-align: center; cursor: pointer; box-shadow: var(--card-shadow); display: flex; flex-direction: column; align-items: center; gap: 12px; position: relative; }
        .major-card i { font-size: 2rem; color: var(--primary); }
        .major-card h4 { font-size: 1.1rem; font-weight: 800; }
        
        /* ضبط اتجاه راديو بطاقة التخصصات */
        html[dir="rtl"] .major-card input[type="radio"] { position: absolute; top: 15px; left: 15px; width: 18px; height: 18px; accent-color: var(--accent); }
        html[dir="ltr"] .major-card input[type="radio"] { position: absolute; top: 15px; right: 15px; width: 18px; height: 18px; accent-color: var(--accent); }
        
        .major-card:hover { border-color: var(--accent); transform: translateY(-3px); }
        .major-card.selected { border-color: var(--accent); background: rgba(242, 107, 33, 0.03); }
        .major-card.selected i { color: var(--accent); }

        .main-layout { display: grid; grid-template-columns: 1.6fr 1fr; gap: 30px; align-items: start; margin-bottom: 60px; }
        .form-card, .track-card { background: var(--card-bg); border-radius: 24px; padding: 35px; box-shadow: var(--card-shadow); border: 1px solid var(--border-color); }
        .grid-form { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full-width { grid-column: span 2; }
        label { font-weight: 700; font-size: 0.95rem; display: flex; align-items: center; gap: 8px; }
        input, select { padding: 13px 16px; border-radius: 12px; border: 2px solid var(--border-color); background: var(--bg-light); color: var(--text-dark); font-size: 0.95rem; font-weight: 600; outline: none; }
        input:focus, select:focus { border-color: var(--accent); background: var(--card-bg); }
        
        .file-upload-box { border: 2px dashed var(--accent); background: rgba(242, 107, 33, 0.02); padding: 25px; border-radius: 14px; text-align: center; cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 10px; }
        .file-upload-box i { font-size: 2.2rem; color: var(--accent); }
        .file-upload-box input { display: none; }

        .submit-btn { width: 100%; background: var(--accent); color: #fff; border: none; padding: 14px; border-radius: 14px; font-weight: 700; font-size: 1.1rem; cursor: pointer; margin-top: 15px; display: flex; align-items: center; justify-content: center; gap: 10px; box-shadow: 0 6px 20px rgba(242, 107, 33, 0.2); }
        .submit-btn:hover { background: #d95a16; }

        .alert { padding: 18px; border-radius: 14px; margin-bottom: 25px; font-weight: 700; display: flex; align-items: center; gap: 12px; line-height: 1.5; }
        .alert-success { background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); color: var(--success); }
        .alert-error { background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger); }

        .status-pill { display: inline-block; padding: 5px 15px; border-radius: 50px; font-size: 0.85rem; font-weight: 700; margin-top: 5px; }
        .status-قيد.المراجعة, .status-Under.Review { background: rgba(245, 158, 11, 0.1); color: var(--warning); border: 1px solid var(--warning); }
        .status-مقبول.مبدئياً, .status-Accepted { background: rgba(16, 185, 129, 0.1); color: var(--success); border: 1px solid var(--success); }
        .status-مرفوض, .status-Rejected { background: rgba(239, 68, 68, 0.1); color: var(--danger); border: 1px solid var(--danger); }

        @media (max-width: 992px) {
            .main-layout { grid-template-columns: 100%; }
            .steps-container { display: none; }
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
                <a href="apply.php?lang=en" class="lang-btn">English</a>
            <?php else: ?>
                <a href="apply.php?lang=ar" class="lang-btn" style="font-family:'Cairo';">العربية</a>
            <?php endif; ?>
            
            <button onclick="document.body.classList.toggle('dark-mode')" style="background: rgba(28, 43, 89, 0.05); border: none; width: 40px; height: 40px; border-radius: 12px; cursor: pointer; font-size: 1.1rem; color: var(--primary);"><i class="fas fa-moon"></i></button>
        </div>
    </header>

    <div class="container">
        <div class="page-title-area" data-aos="fade-down">
            <h1><?php echo $words[$lang]['header_title']; ?></h1>
            <p><?php echo $words[$lang]['header_subtitle']; ?></p>
        </div>

        <div class="steps-container" data-aos="fade-up">
            <div class="step-item active"><div class="step-icon">1</div><div class="step-title"><?php echo $words[$lang]['step1']; ?></div></div>
            <div class="step-item active"><div class="step-icon">2</div><div class="step-title"><?php echo $words[$lang]['step2']; ?></div></div>
            <div class="step-item active"><div class="step-icon">3</div><div class="step-title"><?php echo $words[$lang]['step3']; ?></div></div>
            <div class="step-item"><div class="step-icon">4</div><div class="step-title"><?php echo $words[$lang]['step4']; ?></div></div>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $status; ?>" data-aos="zoom-in">
                <i class="fas <?php echo $status == 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                <div><?php echo $message; ?></div>
            </div>
        <?php endif; ?>

        <div class="main-layout">
            
            <div class="form-card" data-aos="fade-right">
                <form method="POST" action="apply.php" enctype="multipart/form-data">
                    
                    <h3 class="majors-header"><i class="fas fa-id-card" style="color:var(--accent);"></i> <?php echo $words[$lang]['sec_basic']; ?></h3>
                    <div class="grid-form" style="margin-bottom: 30px;">
                        <div class="form-group full-width">
                            <label><?php echo $words[$lang]['label_name']; ?></label>
                            <input type="text" name="student_name" placeholder="<?php echo $words[$lang]['p_name']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label><?php echo $words[$lang]['label_gender']; ?></label>
                            <select name="gender" required>
                                <option value="ذكر"><?php echo $words[$lang]['opt_male']; ?></option>
                                <option value="أنثى"><?php echo $words[$lang]['opt_female']; ?></option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><?php echo $words[$lang]['label_percent']; ?></label>
                            <input type="number" name="high_school_percent" step="0.01" min="50" max="100" placeholder="85.50" required>
                        </div>
                        <div class="form-group">
                            <label><?php echo $words[$lang]['label_phone']; ?></label>
                            <input type="tel" name="phone" placeholder="77xxxxxxx" required>
                        </div>
                        <div class="form-group">
                            <label><?php echo $words[$lang]['label_email']; ?></label>
                            <input type="email" name="email" placeholder="student@example.com">
                        </div>
                    </div>

                    <h3 class="majors-header"><i class="fas fa-graduation-cap" style="color:var(--accent);"></i> <?php echo $words[$lang]['sec_major']; ?></h3>
                    <div class="majors-grid">
                        <div class="major-card" onclick="selectMajorCard(this)">
                            <input type="radio" name="major" value="تقنية معلومات (IT)" required checked>
                            <i class="fas fa-laptop-code"></i><h4><?php echo $words[$lang]['it']; ?></h4>
                        </div>
                        <div class="major-card" onclick="selectMajorCard(this)">
                            <input type="radio" name="major" value="صيدلة">
                            <i class="fas fa-capsules"></i><h4><?php echo $words[$lang]['pharmacy']; ?></h4>
                        </div>
                        <div class="major-card" onclick="selectMajorCard(this)">
                            <input type="radio" name="major" value="مساعد طبيب">
                            <i class="fas fa-user-md"></i><h4><?php echo $words[$lang]['doc_assistant']; ?></h4>
                        </div>
                        <div class="major-card" onclick="selectMajorCard(this)">
                            <input type="radio" name="major" value="قبالة وتوليد">
                            <i class="fas fa-baby"></i><h4><?php echo $words[$lang]['midwife']; ?></h4>
                        </div>
                        <div class="major-card" onclick="selectMajorCard(this)">
                            <input type="radio" name="major" value="محاسبة">
                            <i class="fas fa-calculator"></i><h4><?php echo $words[$lang]['accounting']; ?></h4>
                        </div>
                        <div class="major-card" onclick="selectMajorCard(this)">
                            <input type="radio" name="major" value="تمريض">
                            <i class="fas fa-heartbeat"></i><h4><?php echo $words[$lang]['nursing']; ?></h4>
                        </div>
                    </div>

                    <h3 class="majors-header"><i class="fas fa-cloud-upload-alt" style="color:var(--accent);"></i> <?php echo $words[$lang]['sec_upload']; ?></h3>
                    <div class="file-upload-box" onclick="document.getElementById('file-input').click()">
                        <i class="fas fa-file-pdf"></i>
                        <span id="file-status-text"><?php echo $words[$lang]['upload_hint']; ?></span>
                        <input type="file" id="file-input" name="student_docs" accept=".pdf, .png, .jpg, .jpeg" required onchange="updateFileLabel()">
                    </div>

                    <button type="submit" name="submit_registration" class="submit-btn"><i class="fas fa-user-plus"></i> <?php echo $words[$lang]['btn_submit']; ?></button>
                </form>
            </div>

            <div class="track-card" data-aos="fade-left">
                <h3 class="majors-header"><i class="fas fa-search-location" style="color:var(--accent);"></i> <?php echo $words[$lang]['sec_track']; ?></h3>
                <p style="font-size:0.85rem; opacity:0.7; margin-bottom:15px; font-weight:600;"><?php echo $words[$lang]['track_hint']; ?></p>
                
                <form method="POST" action="apply.php" style="display:flex; flex-direction:column; gap:12px; margin-bottom:25px;">
                    <input type="text" name="track_order_num" placeholder="EX: NIST-2026-1234" style="text-align:center; font-family:'Orbitron', sans-serif;" required>
                    <button type="submit" name="track_submit" class="submit-btn" style="background:var(--primary); box-shadow:none; margin:0;"><i class="fas fa-binoculars"></i> <?php echo $words[$lang]['btn_track']; ?></button>
                </form>

                <?php if ($tracking_result !== null): ?>
                    <div style="background:var(--bg-light); border:1px solid var(--border-color); padding:18px; border-radius:15px;" data-aos="zoom-in">
                        <h4 style="font-weight:900; font-size:0.95rem; margin-bottom:10px;"><i class="far fa-user" style="color:var(--accent);"></i> <?php echo $words[$lang]['track_student']; ?> <?php echo htmlspecialchars($tracking_result['student_name']); ?></h4>
                        <p style="font-size:0.85rem; font-weight:700;"><?php echo $words[$lang]['track_major']; ?> <?php echo htmlspecialchars($tracking_result['major']); ?></p>
                        <p style="font-size:0.85rem; font-weight:700; margin-top:5px;"><?php echo $words[$lang]['track_status']; ?>
                            <span class="status-pill status-<?php echo htmlspecialchars($tracking_result['status']); ?>">
                                <i class="fas fa-circle-notch fa-spin"></i> <?php echo htmlspecialchars($tracking_result['status']); ?>
                            </span>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 500, once: true });
        
        function selectMajorCard(card) {
            document.querySelectorAll('.major-card').forEach(c => c.classList.remove('selected'));
            card.classList.add('selected');
            const radio = card.querySelector('input[type="radio"]');
            if(radio) radio.checked = true;
        }

        function updateFileLabel() {
            const input = document.getElementById('file-input');
            const statusText = document.getElementById('file-status-text');
            if (input.files.length > 0) {
                statusText.innerText = "📄 Selected: " + input.files[0].name;
                statusText.style.color = "var(--success)";
            }
        }
    </script>
</body>
</html>
<?php if (isset($conn)) { $conn->close(); } ?>