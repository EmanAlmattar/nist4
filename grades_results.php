<?php
// بدء الجلسة
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// الاتصال بقاعدة البيانات
$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'institute_final'; 

$conn = new mysqli($host, $db_user, $db_pass, $db_name);
$conn->set_charset("utf8mb4");

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$logged_in = false;
$login_error = '';
$db_error = ''; 
$student = [];
$subjects = [];
$summary = ['average' => 0, 'grade' => 'N/A'];

// 1. معالجة تسجيل الخروج لإعادة إظهار صفحة تسجيل الدخول
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    unset($_SESSION['student_logged_in']);
    unset($_SESSION['student_data']);
    header("Location: grades_results.php");
    exit();
}

// دالة جلب الدرجات والمواد المحدثة باستخدام LEFT JOIN لحل مشكلة اختفاء البيانات
function getStudentGrades($conn, $student_id, &$subjects, &$db_error) {
    try {
        /* تم الاعتماد على LEFT JOIN لضمان ظهور الدرجات الحالية (1، 2، 3...) 
           حتى لو كان هناك نقص في ربط جداول الاختبارات أو المواد وبناءً على حقل course_id الصحيح لديكِ */
        $query = "
            SELECT IFNULL(s.subject_name, CONCAT('اختبار رقم ', g.exam_id)) AS subject_name, 
                   g.marks, 
                   g.exam_id 
            FROM grades g
            LEFT JOIN exams e ON g.exam_id = e.exam_id
            LEFT JOIN subjects s ON e.course_id = s.subject_id
            WHERE g.student_id = ?
        ";
        
        $stmt_grades = $conn->prepare($query);
        if ($stmt_grades) {
            $stmt_grades->bind_param("s", $student_id);
            $stmt_grades->execute();
            $grades_result = $stmt_grades->get_result();
            while ($row = $grades_result->fetch_assoc()) {
                $subjects[] = $row;
            }
            $stmt_grades->close();
        }
    } catch (mysqli_sql_exception $e) {
        $db_error = "تنبيه في قاعدة البيانات: " . $e->getMessage();
    }
}

// دالة مساعدة لحساب المعدل العام والتقدير
function calculateSummary($subjects, &$summary) {
    if (count($subjects) > 0) {
        $total_grade = 0;
        foreach ($subjects as $sub) {
            $total_grade += $sub['marks'] ?? 0;
        }
        $avg = $total_grade / count($subjects);
        $summary['average'] = round($avg, 2);

        if ($avg >= 85) { $summary['grade'] = 'ممتاز'; }
        elseif ($avg >= 75) { $summary['grade'] = 'جيد جداً'; }
        elseif ($avg >= 65) { $summary['grade'] = 'جيد'; }
        elseif ($avg >= 50) { $summary['grade'] = 'مقبول'; }
        else { $summary['grade'] = 'ضعيف'; }
    }
}

// 2. معالجة تسجيل الدخول والبحث (مطابق لجدول الطلاب)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stu_name = trim($_POST['stu_name'] ?? '');
    $stu_id = trim($_POST['student_id'] ?? ''); 

    if (!empty($stu_name) && !empty($stu_id)) {
        try {
            $stmt = $conn->prepare("SELECT * FROM students WHERE full_name = ? AND student_id = ?");
            if ($stmt) {
                $stmt->bind_param("ss", $stu_name, $stu_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $student = $result->fetch_assoc();
                    $_SESSION['student_logged_in'] = true;
                    $_SESSION['student_data'] = $student;
                    $logged_in = true;
                    
                    getStudentGrades($conn, $student['student_id'], $subjects, $db_error);
                    calculateSummary($subjects, $summary);
                } else {
                    $login_error = "اسم الطالبة أو رقم القيد غير مطابق للسجلات المعتمدة.";
                }
                $stmt->close();
            }
        } catch (mysqli_sql_exception $e) {
            $login_error = "خطأ في استعلام الطلاب: " . $e->getMessage();
        }
    } else {
        $login_error = "يرجى كتابة اسم الطالبة ورقم القيد كاملاً.";
    }
} elseif (isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true) {
    $logged_in = true;
    $student = $_SESSION['student_data'];
    getStudentGrades($conn, $student['student_id'], $subjects, $db_error);
    calculateSummary($subjects, $summary);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N.I.S.T | بوابة كشف الدرجات</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        :root {
            --primary: #1c2b59; 
            --accent: #f26b21;  
            --bg-light: #f4f7fe;
            --text-dark: #1c2b59;
            --card-bg: #ffffff;
            --success-color: #10b981;
            --warning-color: #f59e0b;
        }

        .dark-mode {
            --primary: #3b82f6; 
            --bg-light: #050810; 
            --text-dark: #f1f5f9;
            --card-bg: rgba(42, 77, 157, 0.8);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; transition: all 0.3s ease; }
        body { background-color: var(--bg-light); color: var(--text-dark); min-height: 100vh; overflow-x: hidden; }
        #tech-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; opacity: 0.15; pointer-events: none; }

        /* التحكم في إظهار وإخفاء الأقسام برمجياً بناءً على تسجيل الدخول */
        .gateway-section { display: <?php echo !$logged_in ? 'flex' : 'none'; ?>; min-height: 100vh; align-items: center; justify-content: center; background: radial-gradient(circle at center, var(--primary) 0%, #050810 100%); }
        .dashboard-section { display: <?php echo $logged_in ? 'block' : 'none'; ?>; padding-top: 130px; }

        .login-container { width: 100%; max-width: 450px; padding: 20px; z-index: 10; }
        .login-card { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(25px); border-radius: 40px; padding: 50px 40px; border: 1px solid rgba(255, 255, 255, 0.15); box-shadow: 0 25px 50px rgba(0,0,0,0.4); text-align: center; position: relative; }
        .home-btn-container { position: absolute; top: 25px; left: 30px; }
        .home-btn { background: rgba(255, 255, 255, 0.15); color: #ffffff; text-decoration: none; padding: 8px 14px; border-radius: 12px; font-size: 0.8rem; display: flex; align-items: center; gap: 6px; border: 1px solid rgba(255, 255, 255, 0.2); }
        .home-btn:hover { background: var(--accent); border-color: var(--accent); transform: translateY(-2px); }

        .login-card .logo-area { margin-bottom: 35px; }
        .login-card i.main-icon { font-size: 4rem; color: var(--accent); margin-bottom: 15px; filter: drop-shadow(0 0 10px rgba(242, 107, 33, 0.4)); }
        .login-card h2 { font-family: 'Orbitron', sans-serif; color: #fff; letter-spacing: 2px; margin-bottom: 5px; }
        .login-card p.subtitle { color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 30px; }

        .input-box { position: relative; margin-bottom: 25px; }
        .input-box i { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: var(--accent); font-size: 1.2rem; }
        .input-box input { width: 100%; padding: 15px 50px 15px 15px; border-radius: 18px; border: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.2); color: #fff; font-size: 1rem; outline: none; }
        .input-box input:focus { border-color: var(--accent); background: rgba(0,0,0,0.4); }

        .login-card button { width: 100%; padding: 16px; border-radius: 18px; border: none; background: var(--accent); color: #fff; font-size: 1.2rem; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .login-card button:hover { transform: translateY(-3px); }

        .error-alert { background: rgba(255, 50, 50, 0.15); color: #ff8080; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 0.85rem; border: 1px solid rgba(255, 50, 50, 0.3); text-align: right; }
        .db-alert { background: rgba(245, 158, 11, 0.1); color: #d97706; padding: 15px; border-radius: 15px; margin-bottom: 20px; font-size: 0.9rem; border: 1px solid rgba(245, 158, 11, 0.3); text-align: right; }

        header { position: fixed; top: 20px; left: 50%; transform: translateX(-50%); width: 95%; background: rgba(255,255,255,0.8); backdrop-filter: blur(15px); border-radius: 25px; border: 1px solid rgba(0,0,0,0.05); padding: 12px 30px; display: flex; justify-content: space-between; align-items: center; z-index: 1000; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .logo-box h2 { font-family: 'Orbitron', sans-serif; color: var(--primary); font-size: 1.5rem; }
        .logo-box span { color: var(--accent); }

        .dash-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
        .content-section { background-color: var(--card-bg); padding: 40px; border-radius: 35px; box-shadow: 0 15px 35px rgba(0,0,0,0.03); border: 1px solid rgba(0,0,0,0.02); margin-bottom: 40px; }

        .header-section { display: flex; justify-content: space-between; align-items: center; padding-bottom: 30px; border-bottom: 2px solid var(--bg-light); margin-bottom: 30px; flex-wrap: wrap; gap: 20px; }
        .logo-container { width: 90px; height: 90px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .logo-container img { width: 70%; height: 70%; object-fit: contain; }
        .institute-title { text-align: center; color: var(--primary); }
        .institute-title h1 { font-size: 1.8rem; font-weight: 900; }
        .institute-title p { font-size: 0.9rem; opacity: 0.6; margin-top: 5px; }

        .student-info { display: flex; justify-content: space-between; font-size: 1rem; margin-bottom: 30px; background: var(--bg-light); padding: 20px; border-radius: 20px; flex-wrap: wrap; gap: 15px; }
        .student-info span { font-weight: 700; color: var(--primary); }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 0.9rem; }
        th, td { padding: 14px 16px; text-align: right; border-bottom: 1px solid rgba(0,0,0,0.05); }
        th { background-color: var(--primary); color: #fff; font-weight: 600; }
        tr:nth-child(even) { background-color: var(--bg-light); }

        .status-pass { color: var(--success-color); font-weight: bold; }
        .status-fail { color: #dc3545; font-weight: bold; }

        .result-summary { margin-top: 35px; display: flex; justify-content: space-between; align-items: center; background: var(--bg-light); padding: 15px 25px; border-radius: 20px; font-weight: 600; font-size: 1rem; flex-wrap: wrap; gap: 15px; }
        
        .btn-group { display: flex; gap: 10px; }
        .btn-print { background-color: var(--accent); color: #fff; border: none; padding: 12px 24px; border-radius: 12px; cursor: pointer; font-family: inherit; font-weight: bold; display: flex; align-items: center; gap: 8px; }
        .btn-pdf { background-color: #10b981; color: #fff; border: none; padding: 12px 24px; border-radius: 12px; cursor: pointer; font-family: inherit; font-weight: bold; display: flex; align-items: center; gap: 8px; }
        .btn-print:hover, .btn-pdf:hover { transform: translateY(-2px); opacity: 0.9; }

        .btn-logout { background: var(--accent); color: #fff; padding: 10px 20px; border-radius: 12px; text-decoration: none; font-weight: bold; font-size: 0.9rem; }
        .alert { padding: 20px; background: rgba(255, 50, 50, 0.1); color: #dc3545; border-radius: 20px; text-align: center; font-weight: bold; border: 1px solid rgba(255, 50, 50, 0.2); }

        @media print {
            body { background-color: #FFFFFF; }
            header, .btn-group, .home-btn-container, .error-alert, .db-alert { display: none !important; }
            .dash-container, .content-section { margin: 0; padding: 0; width: 100%; box-shadow: none; border: none; }
        }

        @media (max-width: 992px) {
            .header-section { flex-direction: column; text-align: center; }
            .student-info { flex-direction: column; text-align: right; }
        }
    </style>
</head>
<body>

    <canvas id="tech-bg"></canvas>

    <section class="gateway-section">
        <div class="login-container">
            <div class="login-card" data-aos="fade-up">
                <div class="home-btn-container">
                    <a href="index.php" class="home-btn">
                        <i class="fas fa-home"></i> الرئيسية
                    </a>
                </div>

                <div class="logo-area">
                    <i class="fas fa-user-shield main-icon"></i>
                    <h2>N.I.S.T <span>PORTAL</span></h2>
                    <p class="subtitle">بوابة كشف الدرجات - المعهد الوطني</p>
                </div>

                <?php if ($login_error): ?>
                    <div class="error-alert">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($login_error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="input-box">
                        <i class="fas fa-user"></i>
                        <input type="text" name="stu_name" placeholder="اسم الطالبة الكامل" value="<?php echo isset($_POST['stu_name']) ? htmlspecialchars($_POST['stu_name']) : ''; ?>" required>
                    </div>

                    <div class="input-box">
                        <i class="fas fa-key"></i>
                        <input type="password" name="student_id" placeholder="رقم القيد الأكاديمي" required>
                    </div>

                    <button type="submit">
                        <span>تسجيل الدخول</span>
                        <i class="fas fa-arrow-left"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="dashboard-section">
        <header>
            <div class="logo-box">
                <h2>N.I.S.T <span>PORTAL</span></h2>
            </div>
            <div style="display: flex; gap: 15px; align-items: center;">
                <button onclick="document.body.classList.toggle('dark-mode')" style="background:none; border:none; cursor:pointer; font-size:1.2rem; color:var(--primary);">
                    <i class="fas fa-adjust"></i>
                </button>
                <a href="?action=logout" class="btn-logout"><i class="fas fa-sign-out-alt"></i> خروج</a>
            </div>
        </header>

        <div class="dash-container">
            <div class="content-section" id="invoice-card">
                
                <div class="header-section">
                    <div class="logo-container">
                        <img src="logo.jpg.jpg" alt="شعار المعهد">
                    </div>
                    <div class="institute-title">
                        <h1>المعهد الوطني للعلوم والتكنولوجيا</h1>
                        <p>النظام الإلكتروني للإدارة - كشف الدرجات الأكاديمي</p>
                    </div>
                    <div></div>
                </div>

                <?php if ($db_error): ?>
                    <div class="db-alert">
                        <i class="fas fa-tools"></i> <?php echo htmlspecialchars($db_error); ?>
                    </div>
                <?php endif; ?>

                <?php if ($logged_in && !empty($student)): ?>
                    <div class="student-info">
                        <div>اسم الطالب/ة: <span><?php echo htmlspecialchars($student['full_name'] ?? ''); ?></span></div>
                        <div>رقم القيد: <span><?php echo htmlspecialchars($student['student_id'] ?? ''); ?></span></div>
                        <div>العنوان: <span><?php echo htmlspecialchars($student['address'] ?? 'غير مسجل'); ?></span></div>
                        <div>رقم الهاتف: <span><?php echo htmlspecialchars($student['phone'] ?? '---'); ?></span></div>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>م</th>
                                <th>اسم المادة</th>
                                <th>الدرجة الحاصل عليها</th>
                                <th>درجة النجاح</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($subjects) > 0): ?>
                                <?php $i = 1; foreach ($subjects as $sub): ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo htmlspecialchars($sub['subject_name'] ?? 'غير معروف'); ?></td>
                                        <td><?php echo htmlspecialchars($sub['marks'] ?? '0'); ?> / 100</td>
                                        <td>50</td>
                                        <td>
                                            <?php if (($sub['marks'] ?? 0) >= 50): ?>
                                                <span class="status-pass">ناجح</span>
                                            <?php else: ?>
                                                <span class="status-fail">راسب</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">لا توجد درجات مسجلة لهذا الطالب، يرجى التأكد من ربط الـ exam_id في جدول الدرجات.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <div class="result-summary">
                        <div>المعدل العام: <span><?php echo $summary['average']; ?>%</span> | التقدير: <span><?php echo $summary['grade']; ?></span></div>
                        
                        <div class="btn-group">
                            <button class="btn-pdf" onclick="downloadPDF('<?php echo $student['student_id']; ?>')">
                                <i class="fas fa-file-pdf"></i> تحميل PDF
                            </button>
                            <button class="btn-print" onclick="window.print()">
                                <i class="fas fa-print"></i> طباعة الكشف
                            </button>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert">
                        لم يتم العثور على بيانات الطالب. يرجى تسجيل الدخول أولاً.
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();

        function downloadPDF(studentId) {
            const element = document.getElementById('invoice-card');
            const opt = {
                margin:       [10, 10, 10, 10],
                filename:     'Grades_Report_' + studentId + '.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true }, 
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }

        const canvas = document.getElementById('tech-bg');
        if(canvas) {
            const ctxBg = canvas.getContext('2d');
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            ctxBg.strokeStyle = '#f26b21'; 
            ctxBg.lineWidth = 0.3;
            for (let i = 0; i < canvas.width; i += 50) {
                ctxBg.beginPath(); ctxBg.moveTo(i, 0); ctxBg.lineTo(i, canvas.height); ctxBg.stroke();
            }
            for (let i = 0; i < canvas.height; i += 50) {
                ctxBg.beginPath(); ctxBg.moveTo(0, i); ctxBg.lineTo(canvas.width, i); ctxBg.stroke();
            }
        }
    </script>
</body>
</html>
<?php 
if (isset($conn)) {
    $conn->close(); 
}
?>