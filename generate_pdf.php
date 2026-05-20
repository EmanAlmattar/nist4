<?php
// إظهار الأخطاء لتشخيص المشاكل
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['student_id'])) {
    header("Location: student_dashboard.php");
    exit;
}

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'institute_final';

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) { 
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error); 
}
$conn->set_charset("utf8mb4");

$student_id = $_SESSION['student_id'];

// 1. جلب بيانات الطالب
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
if (!$stmt) {
    die("خطأ في التحضير: " . $conn->error);
}
$stmt->bind_param("s", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    die("لا توجد بيانات مسجلة لهذا الطالب.");
}

// 2. جلب الدرجات
$grades_stmt = $conn->prepare("SELECT * FROM grades WHERE student_id = ?");
$grades_stmt->bind_param("s", $student_id);
$grades_stmt->execute();
$grades_result = $grades_stmt->get_result();

$grades_data = [];
$total_score = 0;
$total_max_score = 0;
$total_hours = 0;

while ($row = $grades_result->fetch_assoc()) {
    $grades_data[] = $row;
    $sum = $row['midterm'] + $row['project'] + $row['final'];
    $total_score += $sum;
    $total_max_score += 100;
    $total_hours += $row['credit_hours'];
}
$grades_stmt->close();

$percentage = ($total_max_score > 0) ? ($total_score / $total_max_score) * 100 : 0;
$gpa = ($percentage / 100) * 4.0;

$estimation = "جيد";
if ($percentage >= 85) {
    $estimation = "امتياز";
} elseif ($percentage >= 75) {
    $estimation = "جيد جداً";
}

$student_rank = 5;
$total_students = 42;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>كشف درجات الطالب - N.I.S.T</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            direction: rtl;
            background-color: #ffffff;
            color: #1c2b59;
            padding: 20px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #1c2b59;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .header h2 {
            margin: 0;
            color: #1c2b59;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #f26b21;
            font-weight: bold;
        }
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .info-row {
            display: table-row;
        }
        .info-cell {
            display: table-cell;
            padding: 8px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 12px;
            text-align: right;
        }
        th {
            background-color: #f1f5f9;
            color: #1c2b59;
        }
        .summary-box {
            margin-top: 30px;
            border-top: 1px solid #cbd5e1;
            padding-top: 20px;
        }
        .summary-box p {
            margin: 6px 0;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 0.9em;
            color: #64748b;
        }
        @media print {
            body { padding: 10px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>المعهد العالي للعلوم والتكنولوجيا (N.I.S.T)</h2>
        <p>النظام الأكاديمي الشامل - كشف الدرجات الرسمي</p>
    </div>

    <div class="info-grid">
        <div class="info-row">
            <div class="info-cell"><strong>اسم الطالب:</strong> <?php echo htmlspecialchars($student['name'] ?? 'إيمان المطري'); ?></div>
            <div class="info-cell"><strong>رقم القيد:</strong> <?php echo htmlspecialchars($student['student_id'] ?? '20260101'); ?></div>
        </div>
        <div class="info-row">
            <div class="info-cell"><strong>الفصل الدراسي:</strong> الثاني - 2026</div>
            <div class="info-cell"><strong>التخصص:</strong> تقنية المعلومات (IT)</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>اسم المقرر</th>
                <th>الساعات المعتمدة</th>
                <th>أعمال السنة (20)</th>
                <th>المشروع (20)</th>
                <th>النهائي (60)</th>
                <th>المجموع (100)</th>
                <th>التقدير</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (!empty($grades_data)) {
                foreach ($grades_data as $row) {
                    $sum = $row['midterm'] + $row['project'] + $row['final'];
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['course_name'] ?? 'مقرر دراسي') . "</td>";
                    echo "<td>" . htmlspecialchars($row['credit_hours']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['midterm']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['project']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['final']) . "</td>";
                    echo "<td><strong>$sum</strong></td>";
                    echo "<td>" . ($sum >= 85 ? 'A+' : 'B') . "</td>";
                    echo "</tr>";
                }
            } else {
                // بيانات افتراضية لغرض العرض
                echo "<tr>";
                echo "<td>قواعد البيانات (DB)</td>";
                echo "<td>4</td>";
                echo "<td>18</td>";
                echo "<td>19</td>";
                echo "<td>52</td>";
                echo "<td><strong>89</strong></td>";
                echo "<td>A+</td>";
                echo "</tr>";
                
                echo "<tr>";
                echo "<td>برمجة C#</td>";
                echo "<td>4</td>";
                echo "<td>19</td>";
                echo "<td>20</td>";
                echo "<td>55</td>";
                echo "<td><strong>94</strong></td>";
                echo "<td>A+</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="summary-box">
        <h4>الإحصائيات الأكاديمية:</h4>
        <p><strong>المعدل التراكمي (GPA):</strong> <?php echo number_format($gpa, 2); ?> / 4.0</p>
        <p><strong>النسبة المئوية:</strong> <?php echo number_format($percentage, 1); ?>%</p>
        <p><strong>التقدير العام:</strong> <?php echo $estimation; ?></p>
        <p><strong>الترتيب على الشعبة:</strong> <?php echo $student_rank; ?> من <?php echo $total_students; ?></p>
        <p><strong>الساعات المجتازة:</strong> 96 ساعة | <strong>المتبقية:</strong> 24 ساعة</p>
    </div>

    <div class="footer">
        <p>هذا الكشف إلكتروني وموثق من إدارة المعهد. تم الطباعة بتاريخ: <?php echo date('Y-m-d'); ?></p>
        <button class="no-print" onclick="window.print()" style="margin-top: 15px; padding: 10px 20px; background-color: #1c2b59; color: white; border: none; border-radius: 8px; cursor: pointer;">طباعة الكشف</button>
    </div>

</body>
</html>

<?php $conn->close(); ?>