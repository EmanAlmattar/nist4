<?php
// بدء الجلسة
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'institute_final';

$conn = new mysqli($host, $db_user, $db_pass, $db_name);
$conn->set_charset("utf8mb4");

$logged_in = false;
$login_error = '';
$student = [];

// تسجيل الخروج
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: student_dashboard.php");
    exit();
}

// معالجة تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stu_name = trim($_POST['stu_name'] ?? '');
    $stu_code = trim($_POST['stu_code'] ?? '');

    if (!empty($stu_name) && !empty($stu_code)) {
        $stmt = $conn->prepare("SELECT * FROM students WHERE full_name = ? AND student_id = ?");
        $stmt->bind_param("ss", $stu_name, $stu_code);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $student = $result->fetch_assoc();
            $_SESSION['student_logged_in'] = true;
            $_SESSION['student_data'] = $student;
            $logged_in = true;
        } else {
            $login_error = "اسم الطالبة أو رقم القيد غير مطابق للسجلات.";
        }
        $stmt->close();
    } else {
        $login_error = "يرجى تعبئة جميع الحقول.";
    }
} elseif (isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true) {
    $logged_in = true;
    $student = $_SESSION['student_data'];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N.I.S.T | بوابة الطالب</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary: #1c2b59; 
            --accent: #f26b21;  
            --glass-bg: rgba(255, 255, 255, 0.08);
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

        <?php if (!$logged_in): ?>
        #gateway {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at center, var(--primary) 0%, #050810 100%);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
        }
        #dashboard { display: none; }
        <?php else: ?>
        #gateway { display: none; }
        #dashboard { display: block; padding-top: 130px; }
        <?php endif; ?>

        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
            z-index: 10;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(25px);
            border-radius: 40px;
            padding: 50px 40px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
            text-align: center;
            position: relative;
        }

        .home-btn-container {
            position: absolute;
            top: 25px;
            left: 30px;
        }

        .home-btn {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 12px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 6px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .home-btn:hover {
            background: var(--accent);
            border-color: var(--accent);
            box-shadow: 0 0 10px rgba(242, 107, 33, 0.5);
            transform: translateY(-2px);
        }

        .login-card .logo-area {
            margin-bottom: 35px;
        }

        .login-card i.main-icon {
            font-size: 4rem;
            color: var(--accent);
            margin-bottom: 15px;
            filter: drop-shadow(0 0 10px rgba(242, 107, 33, 0.4));
        }

        .login-card h2 {
            font-family: 'Orbitron', sans-serif;
            color: #fff;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .login-card p.subtitle {
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
            margin-bottom: 30px;
        }

        .input-box {
            position: relative;
            margin-bottom: 25px;
        }

        .input-box i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent);
            font-size: 1.2rem;
        }

        .input-box input {
            width: 100%;
            padding: 15px 50px 15px 15px;
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.2);
            color: #fff;
            font-size: 1rem;
            outline: none;
        }

        .input-box input:focus {
            border-color: var(--accent);
            background: rgba(0,0,0,0.4);
            box-shadow: 0 0 15px rgba(242, 107, 33, 0.2);
        }

        .login-card button {
            width: 100%;
            padding: 16px;
            border-radius: 18px;
            border: none;
            background: var(--accent);
            color: #fff;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(242, 107, 33, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .login-card button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(242, 107, 33, 0.4);
        }

        .error-alert {
            background: rgba(255, 50, 50, 0.15);
            color: #ff8080;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            border: 1px solid rgba(255, 50, 50, 0.3);
            text-align: right;
            direction: rtl;
        }

        header {
            position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
            width: 95%; background: rgba(255,255,255,0.8); backdrop-filter: blur(15px);
            border-radius: 25px; border: 1px solid rgba(0,0,0,0.05);
            padding: 12px 30px; display: flex; justify-content: space-between;
            align-items: center; z-index: 1000; box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        
        .logo-box h2 { font-family: 'Orbitron', sans-serif; color: var(--primary); font-size: 1.5rem; }
        .logo-box span { color: var(--accent); }

        .dash-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .dash-grid { display: grid; grid-template-columns: 1fr 3fr; gap: 30px; }

        .profile-side {
            background: var(--card-bg); padding: 40px 30px; border-radius: 35px;
            text-align: center; box-shadow: 0 15px 35px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.02); height: fit-content;
        }

        .profile-side .avatar-circle {
            width: 110px; height: 110px; border-radius: 50%; background: var(--primary);
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-size: 3.5rem; margin: 0 auto 20px; border: 5px solid var(--bg-light);
        }

        .profile-side h3 { color: var(--primary); margin-bottom: 5px; }
        .profile-side .major-tag { color: var(--accent); font-weight: bold; font-size: 0.9rem; margin-bottom: 20px; display: block; }

        .info-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px dotted #ccc; font-size: 0.9rem; }
        .info-row label { opacity: 0.6; font-weight: bold; }

        .main-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card {
            background: var(--card-bg); padding: 25px; border-radius: 25px; text-align: center;
            border-bottom: 4px solid var(--accent); box-shadow: 0 10px 25px rgba(0,0,0,0.02);
        }
        .stat-card i { color: var(--accent); font-size: 1.8rem; margin-bottom: 10px; }
        .stat-card h4 { font-family: 'Orbitron', sans-serif; font-size: 1.6rem; color: var(--primary); }

        .glass-panel {
            background: var(--card-bg); backdrop-filter: blur(10px);
            padding: 30px; border-radius: 30px; border: 1px solid rgba(0,0,0,0.02);
            box-shadow: 0 15px 35px rgba(0,0,0,0.03); margin-bottom: 30px;
        }

        .panel-header { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; color: var(--primary); font-weight: 900; }
        .panel-header i { color: var(--accent); }

        .btn-logout { 
            background: var(--accent); color: #fff; padding: 10px 20px; border-radius: 12px;
            text-decoration: none; font-weight: bold; font-size: 0.9rem;
        }

        .notification-bar { display: flex; gap: 15px; margin-bottom: 25px; overflow-x: auto; padding-bottom: 5px; }
        .notify-card { background: var(--card-bg); border-right: 4px solid var(--accent); padding: 12px 20px; border-radius: 12px; min-width: 250px; box-shadow: 0 4px 10px rgba(0,0,0,0.02); font-size: 0.85rem; }
        .notify-card span { display: block; color: var(--accent); font-weight: bold; }

        .tables-section { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .table-responsive { overflow-x: auto; background: var(--card-bg); padding: 20px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.02); }
        table { width: 100%; border-collapse: collapse; text-align: right; font-size: 0.85rem; }
        th, td { padding: 10px 12px; border-bottom: 1px solid rgba(0,0,0,0.05); }
        th { color: var(--primary); font-weight: bold; }

        .progress-container { background: #e2e8f0; border-radius: 10px; height: 12px; width: 100%; margin-top: 5px; overflow: hidden; }
        .progress-bar { height: 100%; border-radius: 10px; background: var(--accent); }

        .dashboard-widgets { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 30px; }
        .widget-card { background: var(--card-bg); padding: 25px; border-radius: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.02); }
        .timer-box { font-size: 1.8rem; font-weight: 900; color: var(--accent); font-family: 'Orbitron', sans-serif; }
        .gpa-card { text-align: center; background: var(--card-bg); padding: 30px; border-radius: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.02); }

        @media (max-width: 992px) {
            .dash-grid { grid-template-columns: 1fr; }
            .main-stats { grid-template-columns: 1fr 1fr; }
            .tables-section { grid-template-columns: 1fr; }
            .dashboard-widgets { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <canvas id="tech-bg"></canvas>

    <section id="gateway">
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
                    <p class="subtitle">النظام الأكاديمي - المعهد الوطني</p>
                </div>

                <?php if ($login_error): ?>
                    <div class="error-alert">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $login_error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="input-box">
                        <i class="fas fa-user"></i>
                        <input type="text" name="stu_name" placeholder="اسم الطالب الكامل" required>
                    </div>

                    <div class="input-box">
                        <i class="fas fa-key"></i>
                        <input type="password" name="stu_code" placeholder="رقم القيد الأكاديمي" required>
                    </div>

                    <button type="submit">
                        <span>تسجيل الدخول</span>
                        <i class="fas fa-arrow-left"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section id="dashboard">
        <header>
            <div class="logo-box">
                <h2>N.I.S.T <span>PORTAL</span></h2>
            </div>
            <div style="display: flex; gap: 15px; align-items: center;">
                <button onclick="document.body.classList.toggle('dark-mode')" style="background:none; border:none; cursor:pointer; font-size:1.2rem; color:var(--primary);">
                    <i class="fas fa-adjust"></i>
                </button>
                <a href="?action=logout" class="btn-logout">خروج</a>
            </div>
        </header>

        <div class="dash-container">
            <div style="margin-bottom: 25px; padding: 20px; background: var(--card-bg); border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2 style="color: var(--primary);">مساء الخير، <?php echo htmlspecialchars(!empty($student['name']) ? explode(' ', $student['name'])[0] : (!empty($student['full_name']) ? explode(' ', $student['full_name'])[0] : 'طالب')); ?> 👋</h2>
                    <p style="opacity: 0.6; font-size: 0.85rem;">لديك إشعارين جديدين في النظام الأكاديمي.</p>
                </div>
                <div style="font-size: 0.9rem; background: var(--bg-light); padding: 8px 16px; border-radius: 12px;">
                    <i class="fas fa-calendar-alt" style="color: var(--accent);"></i> الفصل الدراسي الثاني - 2026
                </div>
            </div>

            <div class="notification-bar">
                <div class="notify-card">
                    <span><i class="fas fa-clock"></i> إشعار أكاديمي:</span>
                    موعد الاختبارات النهائية بعد 18 يومًا.
                </div>
                <div class="notify-card">
                    <span><i class="fas fa-bell"></i> تنبيه مالي:</span>
                    الرجاء تأكيد سداد رسوم الفصل الحالي.
                </div>
                <div class="notify-card">
                    <span><i class="fas fa-pen"></i> تحديث الجدول:</span>
                    تعديل موعد محاضرة قواعد البيانات إلى الأحد 8:00 صباحاً.
                </div>
            </div>

            <div class="dash-grid">
                <aside class="profile-side" data-aos="fade-left">
                    <div class="avatar-circle">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($student['name'] ?? $student['full_name'] ?? 'طالب جديد'); ?></h3>
                    <span class="major-tag">
                        <?php 
                            if (!empty($student['major_id'])) {
                                if ($student['major_id'] == 1) echo "تكنولوجيا المعلومات";
                                elseif ($student['major_id'] == 2) echo "إدارة نظم";
                                else echo "تخصص آخر";
                            } else {
                                echo "تكنولوجيا المعلومات";
                            }
                        ?>
                    </span>
                    
                    <div class="info-row">
                        <label>رقم القيد:</label>
                        <span><b><?php echo htmlspecialchars($student['student_id'] ?? '---'); ?></b></span>
                    </div>
                    <div class="info-row">
                        <label>تاريخ الميلاد:</label>
                        <span><b><?php echo htmlspecialchars($student['birth_date'] ?? 'غير محدد'); ?></b></span>
                    </div>
                    <div class="info-row">
                        <label>محل الميلاد:</label>
                        <span><b><?php echo htmlspecialchars($student['birth_place'] ?? 'غير محدد'); ?></b></span>
                    </div>
                    <div class="info-row">
                        <label>العنوان:</label>
                        <span><b><?php echo htmlspecialchars($student['address'] ?? 'غير محدد'); ?></b></span>
                    </div>
                    <div class="info-row">
                        <label>نوع الهوية:</label>
                        <span><b><?php echo htmlspecialchars($student['identity_type'] ?? '---'); ?></b></span>
                    </div>
                    <div class="info-row">
                        <label>رقم الهوية:</label>
                        <span><b><?php echo htmlspecialchars($student['identity_number'] ?? '---'); ?></b></span>
                    </div>
                    <div class="info-row">
                        <label>رقم الهاتف:</label>
                        <span><b><?php echo htmlspecialchars($student['phone'] ?? '---'); ?></b></span>
                    </div>
                    
                    <hr style="margin: 20px 0 10px; border: 0; border-top: 1px solid rgba(0,0,0,0.05)">
                    <div style="text-align: center;">
                        <p style="font-size: 0.8rem; opacity: 0.6; margin-bottom: 10px;">تحميل المستندات</p>
                        <a href="#" style="background: var(--bg-light); color: var(--primary); padding: 5px 10px; border-radius: 8px; font-size: 0.75rem; text-decoration: none; margin: 2px; display: inline-block;"><i class="fas fa-file-invoice"></i> إفادة</a>
                        <a href="#" style="background: var(--bg-light); color: var(--primary); padding: 5px 10px; border-radius: 8px; font-size: 0.75rem; text-decoration: none; margin: 2px; display: inline-block;"><i class="fas fa-file-pdf"></i> كشف درجات</a>
                        <a href="#" style="background: var(--bg-light); color: var(--primary); padding: 5px 10px; border-radius: 8px; font-size: 0.75rem; text-decoration: none; margin: 2px; display: inline-block;"><i class="fas fa-id-card"></i> البطاقة</a>
                    </div>
                </aside>

                <main class="main-content">
                    <div class="main-stats" data-aos="fade-up">
                        <div class="stat-card">
                            <i class="fas fa-id-card"></i>
                            <p>المستوى الدراسي</p>
                            <h4>المستوى 2</h4>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-users"></i>
                            <p>الشعبة</p>
                            <h4>IT 2026</h4>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-book-open"></i>
                            <p>حالة القيد</p>
                            <h4>نشط</h4>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-calendar-check"></i>
                            <p>حالة التسجيل</p>
                            <h4>مكتمل</h4>
                        </div>
                    </div>

                    <div class="tables-section">
                        <div class="table-responsive">
                            <div class="panel-header"><i class="fas fa-book-open"></i> جدول المواد الحالية</div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>اسم المادة</th>
                                        <th>المدرس</th>
                                        <th>الساعات</th>
                                        <th>موعد المحاضرة</th>
                                        <th>القاعة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>قواعد البيانات (DB)</td>
                                        <td>د. محمد الشيباني</td>
                                        <td>4</td>
                                        <td>الإثنين 8:00 - 10:00</td>
                                        <td>المعمل (4)</td>
                                    </tr>
                                    <tr>
                                        <td>هندسة البرمجيات</td>
                                        <td>أ. خالد العبسي</td>
                                        <td>3</td>
                                        <td>الثلاثاء 10:00 - 12:00</td>
                                        <td>القاعة (1)</td>
                                    </tr>
                                    <tr>
                                        <td>برمجة C#</td>
                                        <td>م. أحمد علي</td>
                                        <td>4</td>
                                        <td>الأربعاء 8:00 - 10:00</td>
                                        <td>المعمل (2)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="table-responsive">
                            <div class="panel-header"><i class="fas fa-graduation-cap"></i> كشف الدرجات</div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>المادة</th>
                                        <th>اختبارات</th>
                                        <th>مشاريع</th>
                                        <th>نهائي</th>
                                        <th>التقدير</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>شبكات الحاسوب</td>
                                        <td>18/20</td>
                                        <td>20/20</td>
                                        <td>55/60</td>
                                        <td style="color:var(--success-color); font-weight:bold;">A+</td>
                                    </tr>
                                    <tr>
                                        <td>إدارة نظم</td>
                                        <td>15/20</td>
                                        <td>18/20</td>
                                        <td>48/60</td>
                                        <td style="color:var(--success-color); font-weight:bold;">A</td>
                                    </tr>
                                    <tr>
                                        <td>تطوير الويب</td>
                                        <td>12/20</td>
                                        <td>15/20</td>
                                        <td>40/60</td>
                                        <td style="color:var(--warning-color); font-weight:bold;">B</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="dashboard-widgets">
                        <div class="widget-card">
                            <div class="panel-header"><i class="fas fa-money-check-alt"></i> حالة الرسوم الدراسية</div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.9rem;">
                                <span>إجمالي الرسوم: <b>$1,200</b></span>
                                <span>المتبقي: <b>$300</b></span>
                            </div>
                            <div class="progress-container">
                                <div class="progress-bar" style="width: 75%;"></div>
                            </div>
                            <div style="margin-top: 10px; font-size: 0.8rem; color: var(--accent);">تم دفع 75% من إجمالي الرسوم</div>
                        </div>

                        <div class="gpa-card">
                            <div style="font-size: 0.85rem; opacity: 0.7;">المعدل التراكمي (GPA)</div>
                            <div style="font-size: 2.2rem; font-weight: 900; color: var(--accent); margin: 5px 0 15px;">3.4 / 4.0</div>
                            <div style="font-size: 0.85rem;">نسبة الإنجاز: <b>88%</b></div>
                        </div>
                    </div>

                    <div class="tables-section">
                        <div class="widget-card">
                            <div class="panel-header"><i class="fas fa-chart-line"></i> مؤشر الأداء الأكاديمي</div>
                            <div style="height: 180px;">
                                <canvas id="performanceChart"></canvas>
                            </div>
                        </div>
                        
                        <div class="widget-card">
                            <div class="panel-header"><i class="fas fa-calendar-alt"></i> تقويم المعهد (Calendar)</div>
                            <div style="font-size: 0.85rem; line-height: 1.8;">
                                <p><i class="fas fa-circle" style="font-size: 0.6rem; color: #f26b21;"></i> 15 مايو: بداية اختبارات الفصل</p>
                                <p><i class="fas fa-circle" style="font-size: 0.6rem; color: #10b981;"></i> 20 مايو: إجازة رسمية</p>
                                <p><i class="fas fa-circle" style="font-size: 0.6rem; color: #3b82f6;"></i> 1 يونيو: نهاية الفصل الأكاديمي</p>
                            </div>
                        </div>
                    </div>

                    <div class="glass-panel" data-aos="fade-up">
                        <div class="panel-header"><i class="fas fa-info-circle"></i> سجل الطالب الأكاديمي</div>
                        <p style="font-size: 0.9rem; line-height: 1.8; opacity: 0.8;">
                            مرحباً بك في لوحة تحكم الطالب، كافة البيانات الشخصية مستقرة وتطابق السجلات الأكاديمية للمعهد الوطني (N.I.S.T).
                        </p>
                    </div>
                </main>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();

        const ctx = document.getElementById('performanceChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['الفصل الأول', 'الفصل الثاني', 'الفصل الثالث', 'الفصل الرابع'],
                datasets: [{
                    label: 'درجة المعدل الفصلي',
                    data: [3.1, 3.3, 3.2, 3.4],
                    borderColor: '#f26b21',
                    backgroundColor: 'rgba(242, 107, 33, 0.1)',
                    borderWidth: 2,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: false,
                        min: 2.5,
                        max: 4.0
                    }
                }
            }
        });

        const canvas = document.getElementById('tech-bg');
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
    </script>
</body>
</html>
<?php 
if (isset($conn)) {
    $conn->close(); 
}
?>