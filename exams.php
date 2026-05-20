<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// الاتصال بقاعدة البيانات
$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'institute_final';

$conn = new mysqli($host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// جلب تصفية المستوى المختار للامتحانات (الافتراضي مستوى ثاني IT)
$selected_level = isset($_GET['level']) ? $_GET['level'] : 'مستوى ثاني IT';

// استعلام جلب جدول الامتحانات مرتباً بالتاريخ تصاعدياً
$query = "SELECT * FROM exams_schedule WHERE level_group = ? ORDER BY exam_date ASC";
$stmt = $conn->prepare($query);
$exam_data = [];

if ($stmt) {
    $stmt->bind_param("s", $selected_level);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $exam_data[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N.I.S.T | جدول الامتحانات والمراقبين</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Orbitron:wght@600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <style>
        :root {
            --primary: #1c2b59; 
            --accent: #f26b21;  
            --bg-light: #f5f8ff;
            --text-dark: #121c3a;
            --card-bg: #ffffff;
            --card-shadow: 0 10px 30px rgba(28, 43, 89, 0.04);
            --border-color: rgba(28, 43, 89, 0.06);
        }
        .dark-mode {
            --primary: #4475f6; 
            --bg-light: #080d1a; 
            --text-dark: #e2e8f0;
            --card-bg: #111a33;
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            --border-color: rgba(255, 255, 255, 0.08);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; transition: background-color 0.4s, color 0.4s, border-color 0.4s; }
        body { background-color: var(--bg-light); color: var(--text-dark); min-height: 100vh; overflow-x: hidden; padding-top: 130px; }
        #tech-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; opacity: 0.06; pointer-events: none; }
        
        /* الهيدر المحدث بدون جدول دراسي */
        header { position: fixed; top: 0; left: 0; width: 100%; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); border-bottom: 1px solid var(--border-color); padding: 18px 5%; display: flex; justify-content: space-between; align-items: center; z-index: 1000; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .dark-mode header { background: rgba(17, 26, 51, 0.85); }
        .logo-box h2 { font-family: 'Orbitron', sans-serif; color: var(--primary); font-size: 1.6rem; font-weight: 800; letter-spacing: 1px; }
        .logo-box span { color: var(--accent); }
        
        .nav-links { display: flex; align-items: center; gap: 8px; }
        .nav-links a { text-decoration: none; color: var(--text-dark); font-weight: 700; padding: 10px 20px; border-radius: 12px; font-size: 0.95rem; display: flex; align-items: center; gap: 8px; }
        .nav-links a:hover { background: rgba(242, 107, 33, 0.08); color: var(--accent); }
        .nav-links a.active-nav { background: var(--primary); color: #fff; box-shadow: 0 4px 15px rgba(28, 43, 89, 0.2); }
        .dark-mode .nav-links a.active-nav { background: var(--accent); color: #fff; box-shadow: 0 4px 15px rgba(242, 107, 33, 0.3); }
        
        .container { max-width: 1300px; margin: 0 auto; padding: 0 24px; }
        .page-title-area { text-align: center; margin-bottom: 45px; position: relative; }
        .page-title-area h1 { font-size: 2.4rem; font-weight: 900; color: var(--primary); letter-spacing: -0.5px; }
        .dark-mode .page-title-area h1 { color: #fff; }
        .page-title-area p { font-size: 1.05rem; opacity: 0.65; margin-top: 8px; font-weight: 600; }
        .page-title-area::after { content: ''; display: block; width: 60px; height: 4px; background: var(--accent); margin: 15px auto 0; border-radius: 2px; }
        
        /* أدوات التصفية المخصصة للامتحانات */
        .filter-wrapper { background: var(--card-bg); padding: 30px; border-radius: 24px; box-shadow: var(--card-shadow); border: 1px solid var(--border-color); margin-bottom: 40px; display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 100%)); gap: 20px; }
        .dept-group { display: flex; flex-direction: column; gap: 10px; }
        .dept-title { font-weight: 800; color: var(--primary); font-size: 1rem; display: flex; align-items: center; gap: 8px; padding-bottom: 5px; border-bottom: 2px solid var(--border-color); }
        .dark-mode .dept-title { color: #fff; }
        .dept-title i { color: var(--accent); font-size: 0.9rem; }
        .btn-container { display: flex; gap: 10px; }
        .filter-btn { flex: 1; text-align: center; background: var(--bg-light); color: var(--text-dark); border: 1px solid var(--border-color); padding: 11px; border-radius: 12px; cursor: pointer; font-weight: 700; text-decoration: none; font-size: 0.85rem; }
        .filter-btn:hover { border-color: var(--accent); color: var(--accent); background: rgba(242, 107, 33, 0.02); }
        .filter-btn.active { background: var(--accent); color: #fff; border-color: var(--accent); box-shadow: 0 6px 15px rgba(242, 107, 33, 0.25); }
        
        /* كروت عرض جدول الامتحانات */
        .exams-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 100%)); gap: 25px; margin-bottom: 60px; }
        .exam-card { background: var(--card-bg); border-radius: 24px; padding: 25px; box-shadow: var(--card-shadow); border: 1px solid var(--border-color); position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; }
        .exam-card:hover { transform: translateY(-6px); box-shadow: 0 15px 35px rgba(28, 43, 89, 0.08); border-color: rgba(242, 107, 33, 0.3); }
        .card-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
        .date-badge { background: var(--primary); color: #fff; padding: 6px 16px; border-radius: 10px; font-weight: 700; font-size: 0.85rem; }
        .day-badge { background: rgba(242, 107, 33, 0.1); color: var(--accent); padding: 6px 14px; border-radius: 10px; font-weight: 700; font-size: 0.85rem; }
        .subject-title { font-size: 1.35rem; font-weight: 800; color: var(--primary); margin-bottom: 12px; line-height: 1.4; }
        .dark-mode .subject-title { color: #fff; }
        .info-row { font-size: 0.95rem; color: var(--text-dark); opacity: 0.8; display: flex; align-items: center; gap: 10px; margin-bottom: 10px; font-weight: 600; }
        .info-row i { color: var(--accent); width: 16px; text-align: center; }
        .card-footer-observer { border-top: 1px solid var(--border-color); padding-top: 16px; margin-top: 10px; display: flex; align-items: center; gap: 10px; font-size: 0.9rem; font-weight: 700; color: var(--primary); }
        .dark-mode .card-footer-observer { color: #fff; }
        .card-footer-observer i { color: var(--accent); font-size: 1rem; }
        
        .no-data-alert { text-align: center; padding: 60px; background: var(--card-bg); border-radius: 24px; box-shadow: var(--card-shadow); border: 1px solid var(--border-color); grid-column: 1 / -1; }
        .no-data-alert i { font-size: 3.8rem; color: var(--accent); margin-bottom: 15px; }
        .no-data-alert h3 { font-size: 1.5rem; color: var(--primary); font-weight: 800; }
        .dark-mode .no-data-alert h3 { color: #fff; }
        
        @media (max-width: 768px) {
            body { padding-top: 90px; }
            header { padding: 12px 4%; }
            .logo-box h2 { font-size: 1.3rem; }
            .nav-links a span { display: none; }
            .nav-links a { padding: 10px 14px; }
            .page-title-area h1 { font-size: 1.8rem; }
            .filter-wrapper { grid-template-columns: 100%; padding: 20px; }
        }
    </style>
</head>
<body>
    <canvas id="tech-bg"></canvas>
    <header>
        <div class="logo-box">
            <h2>N.I.S.T <span>PORTAL</span></h2>
        </div>
        <div class="nav-links">
            <a href="index.php"><i class="fas fa-home"></i> <span>الرئيسية</span></a>
            <a href="#" class="active-nav"><i class="fas fa-file-signature"></i> <span>جدول الامتحانات</span></a>
        </div>
        <div>
            <button onclick="document.body.classList.toggle('dark-mode')" style="background: rgba(28, 43, 89, 0.05); border: none; width: 40px; height: 40px; border-radius: 12px; cursor: pointer; font-size: 1.1rem; color: var(--primary); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </header>

    <div class="container">
        <div class="page-title-area" data-aos="fade-down">
            <h1>جدول الامتحانات العملية النهائية والمراقبين</h1>
            <p>المعهد الوطني للعلوم والتكنولوجيا - الترم الثاني للعام الدراسي 2025-2026 م</p>
        </div>

        <div class="filter-wrapper" data-aos="fade-up">
            <div class="dept-group">
                <div class="dept-title"><i class="fas fa-laptop-code"></i> تقنية المعلومات (IT)</div>
                <div class="btn-container">
                    <a href="?level=مستوى أول IT" class="filter-btn <?php echo $selected_level == 'مستوى أول IT' ? 'active' : ''; ?>">مستوى أول IT</a>
                    <a href="?level=مستوى ثاني IT" class="filter-btn <?php echo $selected_level == 'مستوى ثاني IT' ? 'active' : ''; ?>">مستوى ثاني IT</a>
                </div>
            </div>
            <div class="dept-group">
                <div class="dept-title"><i class="fas fa-user-md"></i> قسم مساعد طبيب</div>
                <div class="btn-container">
                    <a href="?level=مستوى أول مساعد طبيب" class="filter-btn <?php echo $selected_level == 'مستوى أول مساعد طبيب' ? 'active' : ''; ?>">مستوى أول</a>
                    <a href="?level=مستوى ثاني مساعد طبيب" class="filter-btn <?php echo $selected_level == 'مستوى ثاني مساعد طبيب' ? 'active' : ''; ?>">مستوى ثاني</a>
                </div>
            </div>
            <div class="dept-group">
                <div class="dept-title"><i class="fas fa-baby"></i> قسم قبالة وتوليد</div>
                <div class="btn-container">
                    <a href="?level=مستوى أول قبالة" class="filter-btn <?php echo $selected_level == 'مستوى أول قبالة' ? 'active' : ''; ?>">مستوى أول</a>
                    <a href="?level=مستوى ثاني قبالة" class="filter-btn <?php echo $selected_level == 'مستوى ثاني قبالة' ? 'active' : ''; ?>">مستوى ثاني</a>
                </div>
            </div>
            <div class="dept-group">
                <div class="dept-title"><i class="fas fa-microscope"></i> المختبرات الطبية</div>
                <div class="btn-container">
                    <a href="?level=مستوى أول مختبرات" class="filter-btn <?php echo $selected_level == 'مستوى أول مختبرات' ? 'active' : ''; ?>">مستوى أول</a>
                    <a href="?level=مستوى ثاني مختبرات" class="filter-btn <?php echo $selected_level == 'مستوى ثاني مختبرات' ? 'active' : ''; ?>">مستوى ثاني</a>
                </div>
            </div>
        </div>

        <div class="exams-grid">
            <?php if (count($exam_data) > 0): ?>
                <?php foreach ($exam_data as $row): ?>
                    <div class="exam-card" data-aos="zoom-in">
                        <div>
                            <div class="card-top">
                                <span class="date-badge"><i class="far fa-calendar-alt"></i> <?php echo htmlspecialchars($row['exam_date']); ?></span>
                                <span class="day-badge"><?php echo htmlspecialchars($row['day_name']); ?></span>
                            </div>
                            <h2 class="subject-title"><?php echo htmlspecialchars($row['subject_name']); ?></h2>
                            <div class="info-row">
                                <i class="fas fa-clock"></i>
                                <span>وقت الامتحان: <?php echo htmlspecialchars($row['exam_time']); ?></span>
                            </div>
                        </div>
                        <div class="card-footer-observer">
                            <i class="fas fa-user-shield"></i>
                            <span>المراقب: <?php echo htmlspecialchars($row['observer_name']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-data-alert" data-aos="fade-up">
                    <i class="fas fa-file-medical-alt"></i>
                    <h3>لا توجد امتحانات مجدولة لهذا القسم حالياً</h3>
                    <p>يرجى إضافة مواضيع الامتحانات وتوزيع المراقبين في جدول `exams_schedule` عبر قاعدة البيانات.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 500, once: true });
        const canvas = document.getElementById('tech-bg');
        if(canvas) {
            const ctxBg = canvas.getContext('2d');
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            ctxBg.strokeStyle = '#f26b21'; 
            ctxBg.lineWidth = 0.2;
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