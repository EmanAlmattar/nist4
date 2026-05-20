
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N.I.S.T | التوجيهات الاستراتيجية</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        :root {
            --primary: #1c2b59; --accent: #f26b21; --glass: rgba(255, 255, 255, 0.1);
            --text: #1c2b59; --bg: #f8fafc; --card-bg: rgba(255, 255, 255, 0.7);
        }

        .dark-mode {
            --primary: #3b82f6; --bg: #050810; --text: #f1f5f9; --glass: rgba(255, 255, 255, 0.05);
            --card-bg: rgba(15, 23, 42, 0.8);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; transition: all 0.3s ease; }
        body { background-color: var(--bg); color: var(--text); overflow-x: hidden; }

        #tech-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; opacity: 0.12; pointer-events: none; }

        header {
            position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
            width: 90%; background: var(--glass); backdrop-filter: blur(20px);
            border-radius: 20px; border: 1px solid rgba(255,255,255,0.2);
            padding: 10px 25px; display: flex; justify-content: space-between;
            align-items: center; z-index: 1000; box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .logo-box { display: flex; align-items: center; gap: 15px; text-decoration: none; }
        .logo-box img { height: 50px; border-radius: 8px; }
        .logo-text h2 { font-family: 'Orbitron'; color: var(--accent); font-size: 1.2rem; margin: 0; }

        .nav-controls { display: flex; gap: 10px; }
        .control-btn { 
            background: none; border: 1px solid var(--accent); color: var(--text);
            padding: 8px 12px; border-radius: 12px; cursor: pointer; font-weight: bold; font-size: 0.85rem;
        }

        .content-wrapper { padding: 150px 10% 80px; }

        .page-title { text-align: center; margin-bottom: 60px; }
        .page-title h1 { font-size: clamp(1.5rem, 5vw, 3rem); font-family: 'Orbitron', 'Cairo'; font-weight: 900; color: var(--accent); }
        .page-title hr { width: 80px; height: 5px; background: var(--accent); border: none; margin: 20px auto; border-radius: 5px; }

        .strategy-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        
        .strategy-card {
            background: var(--card-bg); backdrop-filter: blur(15px);
            padding: 40px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.1);
            text-align: center; height: 100%;
        }
        .strategy-card:hover { border-color: var(--accent); transform: translateY(-10px); }
        .strategy-card i { font-size: 3rem; color: var(--accent); margin-bottom: 25px; }
        .strategy-card h3 { font-size: 1.5rem; margin-bottom: 15px; font-weight: 900; }
        .strategy-card p { font-size: 1rem; line-height: 1.8; opacity: 0.85; }

        .objectives-section { margin-top: 80px; padding: 40px; background: var(--glass); border-radius: 30px; border: 1px solid rgba(255,255,255,0.1); }
        .objectives-section h2 { margin-bottom: 30px; color: var(--accent); display: flex; align-items: center; gap: 15px; }

        .obj-list { list-style: none; }
        .obj-item { display: flex; align-items: start; gap: 15px; padding: 15px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .obj-item:last-child { border: none; }
        .obj-item i { color: var(--accent); margin-top: 5px; }
        .obj-item strong { font-size: 1.1rem; }

        .back-btn {
            display: inline-flex; align-items: center; gap: 10px; margin-top: 40px;
            color: var(--text); text-decoration: none; font-weight: bold; padding: 10px 20px;
            border-radius: 12px; background: var(--glass);
        }
        .back-btn:hover { background: var(--accent); color: white; }

        @media (max-width: 768px) {
            .content-wrapper { padding: 120px 5% 50px; }
            header { width: 95%; }
        }
    </style>
</head>
<body id="strategyBody">

    <canvas id="tech-bg"></canvas>

    <header>
        <a href="index.html" class="logo-box">
            <img src="logo.jpg.jpg" alt="NIST Logo">
            <div class="logo-text">
                <h2>N.I.S.T</h2>
            </div>
        </a>
        <div class="nav-controls">
            <button class="control-btn" onclick="toggleLang()" id="langBtn">English</button>
            <button class="control-btn" onclick="toggleDark()"><i class="fas fa-adjust"></i></button>
            <a href="index.php" class="control-btn" style="background: var(--accent); color: white; border: none;">الرئيسية</a>
        </div>
    </header>

    <div class="content-wrapper">
        <div class="page-title" data-aos="zoom-in">
            <h1 data-lang-ar="التوجيهات والاستراتيجيات" data-lang-en="Strategic Directions">التوجيهات والاستراتيجيات</h1>
            <hr>
            <p data-lang-ar="نحو تعليم تقني وابتكاري يواكب المستقبل" data-lang-en="Towards futuristic technical and innovative education">نحو تعليم تقني وابتكاري يواكب المستقبل</p>
        </div>

        <div class="strategy-grid">
            <div class="strategy-card" data-aos="fade-up">
                <i class="fas fa-eye"></i>
                <h3 data-lang-ar="الرؤية" data-lang-en="Vision">الرؤية</h3>
                <p data-lang-ar="أن نكون المؤسسة التعليمية التقنية الرائدة محلياً وإقليمياً في بناء الكوادر القادرة على قيادة الابتكار التكنولوجي." 
                   data-lang-en="To be the leading technical institution locally and regionally in building cadres capable of leading innovation.">
                   أن نكون المؤسسة التعليمية التقنية الرائدة محلياً وإقليمياً في بناء الكوادر القادرة على قيادة الابتكار التكنولوجي.
                </p>
            </div>

            <div class="strategy-card" data-aos="fade-up" data-aos-delay="100">
                <i class="fas fa-bullseye"></i>
                <h3 data-lang-ar="الرسالة" data-lang-en="Mission">الرسالة</h3>
                <p data-lang-ar="تقديم تعليم تقني عالي الجودة يجمع بين الجانبين الأكاديمي والتطبيقي لتلبية متطلبات سوق العمل الذكي والمساهمة في التنمية المستدامة." 
                   data-lang-en="Providing high-quality technical education that combines academic and practical aspects to meet market needs.">
                   تقديم تعليم تقني عالي الجودة يجمع بين الجانبين الأكاديمي والتطبيقي لتلبية متطلبات سوق العمل الذكي والمساهمة في التنمية المستدامة.
                </p>
            </div>

            <div class="strategy-card" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-gem"></i>
                <h3 data-lang-ar="القيم الجوهرية" data-lang-en="Core Values">القيم الجوهرية</h3>
                <p data-lang-ar="الابتكار المستمر، الشفافية، التميز الأكاديمي، والمواطنة الصالحة في بيئة تعليمية محفزة للنمو." 
                   data-lang-en="Continuous innovation, transparency, academic excellence, and good citizenship in a stimulating environment.">
                   الابتكار المستمر، الشفافية، التميز الأكاديمي، والمواطنة الصالحة في بيئة تعليمية محفزة للنمو.
                </p>
            </div>
        </div>

        <div class="objectives-section" data-aos="fade-up">
            <h2 data-lang-ar="الأهداف الاستراتيجية" data-lang-en="Strategic Goals">
                <i class="fas fa-tasks"></i> الأهداف الاستراتيجية
            </h2>
            <div class="obj-list">
                <div class="obj-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong data-lang-ar="تطوير المناهج:" data-lang-en="Curriculum Development:">تطوير المناهج:</strong>
                        <span data-lang-ar="تحديث البرامج التعليمية بصفة دورية لتواكب أحدث التطورات التكنولوجية العالمية." 
                              data-lang-en="Regularly update educational programs to match global tech developments.">تحديث البرامج التعليمية بصفة دورية لتواكب أحدث التطورات التكنولوجية العالمية.</span>
                    </div>
                </div>
                <div class="obj-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong data-lang-ar="الشراكات الصناعية:" data-lang-en="Industrial Partnerships:">الشراكات الصناعية:</strong>
                        <span data-lang-ar="بناء جسور تعاون مع المؤسسات الصناعية والتقنية لتوفير فرص تدريب وتوظيف للخريجين." 
                              data-lang-en="Build bridges with industrial institutions to provide training for graduates.">بناء جسور تعاون مع المؤسسات الصناعية والتقنية لتوفير فرص تدريب وتوظيف للخريجين.</span>
                    </div>
                </div>
                <div class="obj-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong data-lang-ar="البيئة الرقمية:" data-lang-en="Digital Environment:">البيئة الرقمية:</strong>
                        <span data-lang-ar="أتمتة كافة العمليات الأكاديمية والإدارية من خلال منظومة ذكية متكاملة (وهو ما نقوم به حالياً)." 
                              data-lang-en="Automating all processes through an integrated smart system.">أتمتة كافة العمليات الأكاديمية والإدارية من خلال منظومة ذكية متكاملة (وهو ما نقوم به حالياً).</span>
                    </div>
                </div>
            </div>
        </div>

        <a href="index.php" class="back-btn">
            <i class="fas fa-arrow-right"></i> <span data-lang-ar="العودة للرئيسية" data-lang-en="Back to Home">العودة للرئيسية</span>
        </a>
    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000 });

        function toggleDark() { 
            document.body.classList.toggle('dark-mode'); 
            const isDark = document.body.classList.contains('dark-mode');
            localStorage.setItem('dark-mode', isDark);
        }

        let currentLang = 'ar';
        function toggleLang() {
            currentLang = currentLang === 'ar' ? 'en' : 'ar';
            document.documentElement.dir = currentLang === 'ar' ? 'rtl' : 'ltr';
            document.documentElement.lang = currentLang;
            
            const elements = document.querySelectorAll('[data-lang-ar]');
            elements.forEach(el => {
                el.innerText = el.getAttribute(`data-lang-${currentLang}`);
            });
            
            document.getElementById('langBtn').innerText = currentLang === 'ar' ? 'English' : 'العربية';
        }

        window.onload = function() {
            if (localStorage.getItem('dark-mode') === 'true') {
                document.body.classList.add('dark-mode');
            }
            
            const canvas = document.getElementById('tech-bg');
            const ctx = canvas.getContext('2d');
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            ctx.strokeStyle = 'rgba(242, 107, 33, 0.08)';
            for (let i = 0; i < canvas.width; i += 40) {
                ctx.beginPath(); ctx.moveTo(i, 0); ctx.lineTo(i, canvas.height); ctx.stroke();
            }
            for (let i = 0; i < canvas.height; i += 40) {
                ctx.beginPath(); ctx.moveTo(0, i); ctx.lineTo(canvas.width, i); ctx.stroke();
            }
        };
    </script>
</body>
</html>