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

// ضبط الترميز الموحد لمنع تشوه الحروف العربية
$conn->set_charset("utf8mb4");
$conn->query("SET NAMES utf8mb4");

$search_results = [];
$search_error = '';
$searched = false;

if (isset($_POST['search_student'])) {
    $searched = true;
    $student_name = trim($_POST['student_name']);
    
    if (!empty($student_name)) {
        
        // دالة برمجية لتنظيف وتوحيد الحروف في النص المدخل من قِبل المستخدم
        function normalize_arabic($text) {
            $text = str_replace(array('أ', 'إ', 'آ'), 'ا', $text);
            $text = str_replace('ة', 'ه', $text);
            $text = str_replace('ى', 'ي', $text);
            return $text;
        }
        
        $normalized_search = normalize_arabic($student_name);
        $search_param = "%" . $normalized_search . "%";

        /*
          استعلام SQL ذكي جداً:
          يقوم بتحويل كافة الهمزات إلى ألف عادية (ا) والـ (ى) إلى (ي) 
          في قاعدة البيانات وفي مدخلات المستخدم مؤقتاً أثناء البحث ليحدث التطابق التام مهما اختلفت الكتابة!
        */
        $query = "SELECT * FROM student_fees WHERE 
                  REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(student_name, 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ة', 'ه'), 'ى', 'ي') 
                  LIKE ? ORDER BY student_name ASC";
                  
        $stmt = $conn->prepare($query);
        if ($stmt) {
            $stmt->bind_param("s", $search_param);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $search_results[] = $row;
                }
            } else {
                $search_error = "عذراً، لم يتم العثور على أي طالب باسم (<b>".htmlspecialchars($student_name)."</b>).<br> تذكري تنفيذ كود الـ INSERT في قاعدة البيانات أولاً لتظهر لكِ النتائج!";
            }
            $stmt->close();
        }
    } else {
        $search_error = "يرجى كتابة اسم الطالب أولاً للاستعلام.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N.I.S.T | الاستعلام عن الرسوم الدراسية</title>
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
            --success: #10b981;
            --danger: #ef4444;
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
        
        header { position: fixed; top: 0; left: 0; width: 100%; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); border-bottom: 1px solid var(--border-color); padding: 18px 5%; display: flex; justify-content: space-between; align-items: center; z-index: 1000; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .dark-mode header { background: rgba(17, 26, 51, 0.85); }
        .logo-box h2 { font-family: 'Orbitron', sans-serif; color: var(--primary); font-size: 1.6rem; font-weight: 800; letter-spacing: 1px; }
        .logo-box span { color: var(--accent); }
        .nav-links { display: flex; align-items: center; gap: 8px; }
        .nav-links a { text-decoration: none; color: var(--text-dark); font-weight: 700; padding: 10px 20px; border-radius: 12px; font-size: 0.95rem; display: flex; align-items: center; gap: 8px; }
        .nav-links a:hover { background: rgba(242, 107, 33, 0.08); color: var(--accent); }
        .nav-links a.active-nav { background: var(--primary); color: #fff; box-shadow: 0 4px 15px rgba(28, 43, 89, 0.2); }
        .dark-mode .nav-links a.active-nav { background: var(--accent); color: #fff; box-shadow: 0 4px 15px rgba(242, 107, 33, 0.3); }

        .container { max-width: 900px; margin: 0 auto; padding: 0 24px; }
        .page-title-area { text-align: center; margin-bottom: 40px; position: relative; }
        .page-title-area h1 { font-size: 2.2rem; font-weight: 900; color: var(--primary); }
        .dark-mode .page-title-area h1 { color: #fff; }
        .page-title-area p { font-size: 1.05rem; opacity: 0.65; margin-top: 8px; font-weight: 600; }
        .page-title-area::after { content: ''; display: block; width: 60px; height: 4px; background: var(--accent); margin: 15px auto 0; border-radius: 2px; }

        .search-card { background: var(--card-bg); border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid var(--border-color); margin-bottom: 35px; }
        .form-group { display: flex; flex-direction: column; gap: 10px; }
        .form-group label { font-weight: 800; color: var(--primary); font-size: 1rem; }
        .dark-mode .form-group label { color: #fff; }
        
        .search-input-wrapper { display: flex; gap: 12px; }
        .search-input-wrapper input { flex: 1; padding: 14px 20px; border-radius: 14px; border: 2px solid var(--border-color); background: var(--bg-light); color: var(--text-dark); font-size: 1.1rem; font-weight: 700; outline: none; }
        .search-input-wrapper input:focus { border-color: var(--accent); background: var(--card-bg); }
        
        .search-btn { background: var(--accent); color: #fff; border: none; padding: 0 30px; border-radius: 14px; font-weight: 700; cursor: pointer; font-size: 1rem; display: flex; align-items: center; gap: 10px; box-shadow: 0 6px 15px rgba(242, 107, 33, 0.2); }
        .search-btn:hover { background: #d95a16; transform: translateY(-2px); }

        .result-card { background: var(--card-bg); border-radius: 24px; padding: 35px; box-shadow: var(--card-shadow); border: 1px solid var(--border-color); margin-bottom: 25px; position: relative; overflow: hidden; }
        .result-card::before { content: ''; position: absolute; top: 0; right: 0; width: 100%; height: 5px; background: linear-gradient(90deg, var(--primary), var(--accent)); }
        
        .student-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px dashed var(--border-color); padding-bottom: 20px; margin-bottom: 25px; }
        .student-info h3 { font-size: 1.5rem; font-weight: 900; color: var(--primary); }
        .dark-mode .student-info h3 { color: #fff; }
        .student-info p { font-size: 0.95rem; opacity: 0.7; font-weight: 600; margin-top: 4px; }
        
        .status-badge { padding: 6px 16px; border-radius: 12px; font-weight: 800; font-size: 0.85rem; }
        .status-paid { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .status-pending { background: rgba(242, 107, 33, 0.1); color: var(--accent); }

        .fees-summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 25px; }
        .fee-box { background: var(--bg-light); border-radius: 18px; padding: 20px; text-align: center; border: 1px solid var(--border-color); }
        .fee-box span { display: block; font-size: 0.9rem; font-weight: 700; opacity: 0.6; margin-bottom: 5px; }
        .fee-box h4 { font-size: 1.6rem; font-weight: 900; font-family: 'Orbitron', sans-serif; }
        
        .box-total h4 { color: var(--primary); }
        .dark-mode .box-total h4 { color: #fff; }
        .box-paid h4 { color: var(--success); }
        .box-remaining h4 { color: var(--danger); }

        .payment-footer { background: rgba(28, 43, 89, 0.02); border-radius: 14px; padding: 15px; display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem; font-weight: 600; opacity: 0.8; border: 1px solid var(--border-color); }

        .alert-error { background: rgba(239, 68, 110, 0.08); border: 1px solid rgba(239, 68, 110, 0.2); color: var(--danger); padding: 20px; border-radius: 18px; text-align: center; font-weight: 700; line-height: 1.6; }

        @media (max-width: 768px) {
            body { padding-top: 90px; }
            header { padding: 12px 4%; }
            .logo-box h2 { font-size: 1.3rem; }
            .nav-links a span { display: none; }
            .nav-links a { padding: 10px 14px; }
            .search-input-wrapper { flex-direction: column; }
            .search-btn { padding: 14px; justify-content: center; }
            .fees-summary-grid { grid-template-columns: 100%; }
            .student-header { flex-direction: column; align-items: flex-start; gap: 15px; }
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
            <a href="#" class="active-nav"><i class="fas fa-wallet"></i> <span>الاستعلام عن الرسوم</span></a>
        </div>
        <div>
            <button onclick="document.body.classList.toggle('dark-mode')" style="background: rgba(28, 43, 89, 0.05); border: none; width: 40px; height: 40px; border-radius: 12px; cursor: pointer; font-size: 1.1rem; color: var(--primary); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </header>

    <div class="container">
        <div class="page-title-area" data-aos="fade-down">
            <h1>نظام الاستعلام عن الرسوم الدراسية</h1>
            <p>التحقق الفوري من الحساب المالي المعتمد للطلاب عبر الاسم</p>
        </div>

        <div class="search-card" data-aos="fade-up">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="student_name"><i class="fas fa-user" style="color: var(--accent);"></i> أدخلي اسم الطالب للبحث السريع:</label>
                    <div class="search-input-wrapper">
                        <input type="text" id="student_name" name="student_name" placeholder="اكتبي جزءاً من الاسم هنا..." value="<?php echo isset($_POST['student_name']) ? htmlspecialchars($_POST['student_name']) : ''; ?>" required>
                        <button type="submit" name="search_student" class="search-btn">
                            <i class="fas fa-search"></i> استعلام الآن
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <?php if ($searched): ?>
            <div data-aos="zoom-in">
                <?php if (count($search_results) > 0): ?>
                    <?php foreach ($search_results as $student_data): ?>
                        <div class="result-card">
                            <div class="student-header">
                                <div class="student-info">
                                    <h3><?php echo htmlspecialchars($student_data['student_name']); ?></h3>
                                    <p><i class="fas fa-graduation-cap"></i> التخصص: <?php echo htmlspecialchars($student_data['level_group']); ?> | رقم القيد: <?php echo htmlspecialchars($student_data['student_id']); ?></p>
                                </div>
                                <div>
                                    <?php if ($student_data['remaining_fees'] <= 0): ?>
                                        <span class="status-badge status-paid"><i class="fas fa-check-circle"></i> الحساب خالص تماماً</span>
                                    <?php else: ?>
                                        <span class="status-badge status-pending"><i class="fas fa-exclamation-circle"></i> متبقي رسوم</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="fees-summary-grid">
                                <div class="fee-box box-total">
                                    <span>إجمالي الرسوم المطلوبة</span>
                                    <h4>$<?php echo number_format($student_data['total_fees'], 2); ?></h4>
                                </div>
                                <div class="fee-box box-paid">
                                    <span>إجمالي المبالغ المدفوعة</span>
                                    <h4>$<?php echo number_format($student_data['paid_fees'], 2); ?></h4>
                                </div>
                                <div class="fee-box box-remaining">
                                    <span>المبلغ المتبقي للترصيد</span>
                                    <h4>$<?php echo number_format($student_data['remaining_fees'], 2); ?></h4>
                                </div>
                            </div>

                            <div class="payment-footer">
                                <span><i class="far fa-calendar-check" style="color: var(--accent);"></i> تاريخ آخر دفعة مسجلة:</span>
                                <span><?php echo $student_data['last_payment_date'] ? htmlspecialchars($student_data['last_payment_date']) : 'لا توجد دفعات بعد'; ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert-error">
                        <i class="fas fa-database" style="font-size: 2.5rem; margin-bottom: 10px; display: block;"></i>
                        <?php echo $search_error; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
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