<?php
/**
 * N.I.S.T - معرض مشاريع الطلاب المتميزين
 * المهندسة: إيمان العطار
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معرض مشاريع الطلاب | N.I.S.T</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Orbitron:wght@700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1c2b59;
            --accent: #f26b21;
            --bg: #f4f7fc;
            --card-bg: rgba(255, 255, 255, 0.9);
            --text: #1c2b59;
            --shadow: rgba(28, 43, 89, 0.08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; }
        
        body {
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 60px 20px 40px 20px;
            background-image: radial-gradient(circle at 15% 25%, rgba(242, 107, 33, 0.05) 0%, transparent 35%), 
                              radial-gradient(circle at 85% 75%, rgba(28, 43, 89, 0.06) 0%, transparent 40%);
            position: relative;
        }

        /* 🏠 زر العودة للرئيسية التفاعلي الموحد */
        .home-back-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: white;
            border: 1px solid #e2e8f0;
            width: 50px;
            height: 50px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.3rem;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 100;
        }
        .home-back-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px) rotate(-8deg);
            box-shadow: 0 12px 25px rgba(28, 43, 89, 0.2);
        }

        .showcase-container {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
        }

        .logo-header h2 {
            font-family: 'Orbitron', sans-serif;
            font-weight: 900;
            color: var(--accent);
            font-size: 2.4rem;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }
        .logo-header p {
            font-size: 1.1rem;
            font-weight: 700;
            opacity: 0.85;
            margin-bottom: 40px;
            position: relative;
            padding-bottom: 15px;
        }
        .logo-header p::after {
            content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%);
            width: 80px; height: 3px; background: var(--accent); border-radius: 2px;
        }

        /* شبكة عرض المشاريع */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        /* كرت المشروع الاحترافي */
        .project-card {
            background: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 15px 35px var(--shadow);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            text-align: start;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .project-card::before {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 5px; height: 100%;
            background: var(--accent);
        }
        .project-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(28, 43, 89, 0.15);
            border-color: rgba(242, 107, 33, 0.3);
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
            background: rgba(28, 43, 89, 0.04);
            padding: 10px 15px;
            border-radius: 12px;
        }
        .student-info i {
            color: var(--accent);
            font-size: 1.2rem;
        }
        .student-details h3 {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--primary);
        }
        .student-details p {
            font-size: 0.8rem;
            font-weight: 600;
            opacity: 0.7;
        }

        .project-title {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--primary);
            margin: 10px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .project-title i {
            color: var(--primary);
        }

        .project-desc {
            font-size: 0.95rem;
            font-weight: 600;
            color: #556285;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        /* أزرار المعاينة الحية للمشروع */
        .view-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--primary), #2a3e75);
            color: white;
            text-decoration: none;
            padding: 14px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 0.98rem;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(28, 43, 89, 0.2);
        }
        .view-btn:hover {
            background: linear-gradient(135deg, var(--accent), #f37e41);
            box-shadow: 0 8px 20px rgba(242, 107, 33, 0.3);
            transform: scale(1.02);
        }

        /* شارات برمجية إضافية للشياكة */
        .tech-badge {
            display: inline-block;
            background: rgba(242, 107, 33, 0.1);
            color: var(--accent);
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .home-back-btn { top: 12px; right: 12px; width: 44px; height: 44px; font-size: 1.1rem; }
            .showcase-container { margin-top: 20px; }
            .logo-header h2 { font-size: 2rem; }
            .projects-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <a href="index.php" class="home-back-btn" title="العودة للصفحة الرئيسية">
        <i class="fas fa-home"></i>
    </a>

    <div class="showcase-container">
        
        <div class="logo-header">
            <h2>N.I.S.T PROJECTS</h2>
            <p>معرض الإبداع والتميز الرقمي - مخرجات مشاريع الطلاب</p>
        </div>

        <div class="projects-grid">
            
            <div class="project-card">
                <div>
                    <div class="student-info">
                        <i class="fas fa-user-graduate"></i>
                        <div class="student-details">
                            <h3>صابرين عبد السلام حسان</h3>
                            <p>مستوى أول - تقنية معلومات (IT)</p>
                        </div>
                    </div>
                    <div class="project-title">
                        <i class="fas fa-id-card"></i>
                        <span>السيرة الذاتية الاحترافية</span>
                    </div>
                    <div>
                        <span class="tech-badge">HTML5</span>
                        <span class="tech-badge">CSS3</span>
                        <span class="tech-badge">Responsive UI</span>
                    </div>
                    <p class="project-desc">
                        موقع ويب شخصي متكامل ومستجيب يستعرض السيرة الذاتية والمهارات الأكاديمية والتقنية للطالبة بشكل برمي منظم وتصميم عصري يواكب الويب الحديث.
                    </p>
                </div>
                <a href="https://sabreenabdulsalam.github.io/professional/" target="_blank" class="view-btn">
                    <span>معاينة المشروع حياً ومباشرة</span>
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>

            <div class="project-card">
                <div>
                    <div class="student-info">
                        <i class="fas fa-user-graduate"></i>
                        <div class="student-details">
                            <h3>صابرين عبد السلام حسان</h3>
                            <p>مستوى أول - تقنية معلومات (IT)</p>
                        </div>
                    </div>
                    <div class="project-title">
                        <i class="fas fa-palette"></i>
                        <span>متجر ومعرض لوحات Mo0onArt</span>
                    </div>
                    <div>
                        <span class="tech-badge">Frontend Web</span>
                        <span class="tech-badge">Web Store</span>
                        <span class="tech-badge">UI/UX Design</span>
                    </div>
                    <p class="project-desc">
                        مشروع متجر إلكتروني فني فريد من نوعه مخصص لاستعراض اللوحات والمشغولات الفنية، يتميز بتناسق الألوان الجذاب وتوزيع العناصر البرمجية بطريقة ذكية وسلسة للمستخدم.
                    </p>
                </div>
                <a href="https://sabreenabdulsalam.github.io/Mo0onArt/" target="_blank" class="view-btn">
                    <span>معاينة المشروع حياً ومباشرة</span>
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>

        </div>

    </div>

</body>
</html>