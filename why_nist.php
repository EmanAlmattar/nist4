<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N.I.S.T | لماذا المعهد الوطني؟</title>
    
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

        .nav-controls { display: flex; gap: 10px; align-items: center; }
        .control-btn { 
            background: none; border: 1px solid var(--accent); color: var(--text);
            padding: 8px 12px; border-radius: 12px; cursor: pointer; font-weight: bold; font-size: 0.85rem;
            text-decoration: none; display: inline-flex; align-items: center; justify-content: center;
        }
        .control-btn:hover { background: var(--accent); color: white; transform: translateY(-2px); }

        .content-wrapper { padding: 150px 10% 80px; }

        .page-title { text-align: center; margin-bottom: 60px; }
        .page-title h1 { font-size: clamp(1.5rem, 5vw, 3rem); font-family: 'Orbitron', 'Cairo'; font-weight: 900; color: var(--accent); }
        .page-title hr { width: 80px; height: 5px; background: var(--accent); border: none; margin: 20px auto; border-radius: 5px; }

        .reasons-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 60px; }
        
        .reason-card {
            background: var(--card-bg); backdrop-filter: blur(15px);
            padding: 40px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.1);
            text-align: center; height: 100%;
        }
        .reason-card:hover { border-color: var(--accent); transform: translateY(-10px); }
        .reason-card i { font-size: 3rem; color: var(--accent); margin-bottom: 25px; }
        .reason-card h3 { font-size: 1.4rem; margin-bottom: 15px; font-weight: 900; }
        .reason-card p { font-size: 0.95rem; line-height: 1.8; opacity: 0.85; }

        .why-footer {
            margin-top: 50px; padding: 40px; background: var(--glass); 
            border-radius: 30px; border: 1px solid rgba(255,255,255,0.1); text-align: center;
        }
        .why-footer h2 { color: var(--accent); margin-bottom: 15px; }
        .why-footer p { opacity: 0.85; font-size: 1.1rem; line-height: 1.8; max-width: 800px; margin: 0 auto; }

        .back-btn {
            display: inline-flex; align-items: center; gap: 10px; margin-top: 40px;
            color: var(--text); text-decoration: none; font-weight: bold; padding: 12px 30px;
            border-radius: 15px; background: var(--glass); border: 1px solid rgba(255,255,255,0.1);
        }
        .back-btn:hover { background: var(--accent); color: white; }

        @media (max-width: 768px) {
            .content-wrapper { padding: 120px 5% 50px; }
            header { width: 95%; }
        }
    </style>
</head>
<body id="whyBody">

    <canvas id="tech-bg"></canvas>

    <header>
        <a href="index.php" class="logo-box">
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
            <h1 data-lang-ar="لماذا المعهد الوطني؟" data-lang-en="Why Choose N.I.S.T?">لماذا المعهد الوطني؟</h1>
            <hr>
            <p data-lang-ar="اختيارك الأمثل لبناء مستقبلك التقني" data-lang-en="Your optimal choice to build your technical future">اختيارك الأمثل لبناء مستقبلك التقني</p>
        </div>

        <div class="reasons-grid">
            <div class="reason-card" data-aos="fade-up">
                <i class="fas fa-laptop-code"></i>
                <h3 data-lang-ar="بيئة تعليمية تطبيقية" data-lang-en="Applied Learning Environment">بيئة تعليمية تطبيقية</h3>
                <p data-lang-ar="نجمع بين المعرفة الأكاديمية والتدريب العملي المكثف. مشاريع تخرج تحاكي متطلبات سوق العمل الذكي وتواكب أحدث التقنيات البرمجية." 
                   data-lang-en="We combine academic knowledge with intensive practical training. Graduation projects that simulate the requirements of the smart labor market.">
                   نجمع بين المعرفة الأكاديمية والتدريب العملي المكثف. مشاريع تخرج تحاكي متطلبات سوق العمل الذكي وتواكب أحدث التقنيات البرمجية.
                </p>
            </div>

            <div class="reason-card" data-aos="fade-up" data-aos-delay="100">
                <i class="fas fa-network-wired"></i>
                <h3 data-lang-ar="منظومة أكاديمية ذكية" data-lang-en="Smart Academic System">منظومة أكاديمية ذكية</h3>
                <p data-lang-ar="إدارة متكاملة لبيانات الطلاب والمدرسين، جداول الامتحانات والنتائج متاحة إلكترونياً وبأعلى معايير الدقة والأمان." 
                   data-lang-en="Integrated management for student and teacher data, exam schedules and results are available electronically with the highest standards.">
                   إدارة متكاملة لبيانات الطلاب والمدرسين، جداول الامتحانات والنتائج متاحة إلكترونياً وبأعلى معايير الدقة والأمان.
                </p>
            </div>

            <div class="reason-card" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-user-tie"></i>
                <h3 data-lang-ar="كادر تدريسي متميز" data-lang-en="Distinguished Faculty">كادر تدريسي متميز</h3>
                <p data-lang-ar="نخبة من المهندسين والمختصين في تكنولوجيا المعلومات وإدارة الأعمال، لضمان تلقي أفضل إشراف ومتابعة أكاديمية." 
                   data-lang-en="An elite group of engineers and specialists in information technology and business administration to ensure the best supervision.">
                   نخبة من المهندسين والمختصين في تكنولوجيا المعلومات وإدارة الأعمال، لضمان تلقي أفضل إشراف ومتابعة أكاديمية.
                </p>
            </div>
        </div>

        <div class="why-footer" data-aos="fade-up">
            <h2 data-lang-ar="رؤيتنا للمستقبل" data-lang-en="Our Vision for the Future">
                <i class="fas fa-rocket"></i> رؤيتنا للمستقبل
            </h2>
            <p data-lang-ar="نحن لا نقدم تعليماً تقليدياً؛ بل نمهد لك طريقاً للابتكار والأتمتة. انضم إلينا لتكون جزءاً من ثورة التحول الرقمي التي نلهمها ونبنيها يومياً." 
               data-lang-en="We do not offer traditional education; we pave the way for innovation and automation. Join us to be part of the digital transformation.">
               نحن لا نقدم تعليماً تقليدياً؛ بل نمهد لك طريقاً للابتكار والأتمتة. انضم إلينا لتكون جزءاً من ثورة التحول الرقمي التي نلهمها ونبنيها يومياً.
            </p>
        </div>

        <div style="text-align: center;">
            <a href="index.php" class="back-btn">
                <i class="fas fa-arrow-right"></i> <span data-lang-ar="العودة للرئيسية" data-lang-en="Back to Home">العودة للرئيسية</span>
            </a>
        </div>
    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000 });

        // تفعيل الوضع الليلي مع الحفظ
        function toggleDark() { 
            document.body.classList.toggle('dark-mode'); 
            const isDark = document.body.classList.contains('dark-mode');
            localStorage.setItem('dark-mode', isDark);
        }

        // تفعيل اللغة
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

        // قراءة حالة الوضع الليلي عند التحميل + رسم الشبكة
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