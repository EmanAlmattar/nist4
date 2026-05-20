<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N.I.S.T | نبذة عن المعهد</title>
    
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

        .overview-section {
            background: var(--card-bg); backdrop-filter: blur(15px);
            padding: 50px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 40px; line-height: 1.8;
        }
        .overview-section h2 { color: var(--accent); margin-bottom: 20px; display: flex; align-items: center; gap: 15px; }
        .overview-section p { font-size: 1.05rem; margin-bottom: 20px; opacity: 0.9; }

        .highlight-box {
            background: var(--glass); padding: 30px; border-radius: 20px;
            border-right: 4px solid var(--accent); margin: 30px 0;
        }

        .back-btn {
            display: inline-flex; align-items: center; gap: 10px; margin-top: 30px;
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
<body id="overviewBody">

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
            <h1 data-lang-ar="نبذة عن المعهد" data-lang-en="Overview of N.I.S.T">نبذة عن المعهد</h1>
            <hr>
            <p data-lang-ar="مسيرة من العطاء التقني والريادة" data-lang-en="A journey of technical giving and leadership">مسيرة من العطاء التقني والريادة</p>
        </div>

        <div class="overview-section" data-aos="fade-up">
            <h2><i class="fas fa-building"></i> <span data-lang-ar="المعهد الوطني للعلوم والتكنولوجيا" data-lang-en="National Institute of Science & Technology">المعهد الوطني للعلوم والتكنولوجيا</span></h2>
            <p data-lang-ar="تأسس المعهد الوطني للعلوم والتكنولوجيا (NIST) ليكون صرحاً علمياً وتقنياً يهدف إلى سد الفجوة بين المعرفة الأكاديمية النظرية ومتطلبات سوق العمل الحديث. نحن نؤمن بأن التكنولوجيا هي لغة العصر، ومن هذا المنطلق نسعى لتقديم برامج تدريبية ومناهج دراسية تواكب أحدث التطورات العالمية في مجالات البرمجة، إدارة قواعد البيانات، وتطوير الأنظمة الذكية." 
               data-lang-en="The National Institute of Science and Technology (NIST) was established to be an academic and technical edifice aiming to bridge the gap between theoretical knowledge and modern market requirements.">
               تأسس المعهد الوطني للعلوم والتكنولوجيا (NIST) ليكون صرحاً علمياً وتقنياً يهدف إلى سد الفجوة بين المعرفة الأكاديمية النظرية ومتطلبات سوق العمل الحديث. نحن نؤمن بأن التكنولوجيا هي لغة العصر، ومن هذا المنطلق نسعى لتقديم برامج تدريبية ومناهج دراسية تواكب أحدث التطورات العالمية في مجالات البرمجة، إدارة قواعد البيانات، وتطوير الأنظمة الذكية.
            </p>
            
            <div class="highlight-box">
                <p data-lang-ar="تتضمن مسيرتنا تحويل العمليات الورقية التقليدية إلى بيئات عمل رقمية وأتمتة شاملة، بدءاً من المنظومة الأكاديمية التي تربط الطلاب وأعضاء هيئة التدريس، وصولاً إلى مركز الإبداع الذي يدعم مشاريع التخرج الابتكارية."
                   data-lang-en="Our journey includes transforming traditional paper-based processes into digital environments and comprehensive automation, ranging from the academic system to the innovation center.">
                   تتضمن مسيرتنا تحويل العمليات الورقية التقليدية إلى بيئات عمل رقمية وأتمتة شاملة، بدءاً من المنظومة الأكاديمية التي تربط الطلاب وأعضاء هيئة التدريس، وصولاً إلى مركز الإبداع الذي يدعم مشاريع التخرج الابتكارية.
                </p>
            </div>

            <p data-lang-ar="نعمل كفريق واحد، وبإشراف نخبة من المهندسين، لتقديم بيئة تعليمية محفزة تمنح الطالب الأدوات والمهارات التي يحتاجها لبناء مستقبله والمساهمة الفعالة في المجتمع."
               data-lang-en="We work as one team, under the supervision of an elite group of engineers, to provide a stimulating educational environment that gives students the tools and skills needed to build their future.">
               نعمل كفريق واحد، وبإشراف نخبة من المهندسين، لتقديم بيئة تعليمية محفزة تمنح الطالب الأدوات والمهارات التي يحتاجها لبناء مستقبله والمساهمة الفعالة في المجتمع.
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