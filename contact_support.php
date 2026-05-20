<?php
/**
 * N.I.S.T - منظومة الدعم الفني وقنوات التواصل الرسمية
 * المهندسة: إيمان العطار
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// معالجة طلب الـ AJAX في حال إرسال النموذج من الصفحة الرئيسية
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    
    $name    = isset($_POST['name']) ? htmlspecialchars(strip_tags(trim($_POST['name']))) : '';
    $email   = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $type    = isset($_POST['type']) ? htmlspecialchars(strip_tags(trim($_POST['type']))) : 'other';
    $message = isset($_POST['message']) ? htmlspecialchars(strip_tags(trim($_POST['message']))) : '';

    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['status' => 'error', 'message_ar' => 'يرجى ملء جميع الحقول المطلوبة.', 'message_en' => 'Fields required.']);
        exit;
    }

    echo json_encode(['status' => 'success', 'message_ar' => 'تم إرسال تذكرتك بنجاح لفريق الدعم!', 'message_en' => 'Ticket submitted successfully!']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قنوات التواصل والدعم الفني | N.I.S.T</title>
    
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
            --success: #10b981;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; }
        
        body {
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 60px 20px 40px 20px;
            background-image: radial-gradient(circle at 15% 25%, rgba(242, 107, 33, 0.06) 0%, transparent 35%), 
                              radial-gradient(circle at 85% 75%, rgba(28, 43, 89, 0.07) 0%, transparent 40%);
            position: relative;
        }

        /* 🏠 زر العودة للرئيسية العلوي التفاعلي */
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

        .contact-container {
            width: 100%;
            max-width: 680px;
            background: var(--card-bg);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 32px;
            padding: 50px 40px 40px 40px;
            box-shadow: 0 25px 60px var(--shadow);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* 🟢 شريط حالة الدعم المباشر المتصل */
        .live-status-bar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            padding: 8px;
            font-size: 0.8rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border-bottom: 1px solid rgba(16, 185, 129, 0.15);
        }
        .live-status-bar .pulse-dot {
            width: 8px;
            height: 8px;
            background-color: var(--success);
            border-radius: 50%;
            animation: dotPulse 1.5s infinite;
        }
        @keyframes dotPulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.4); opacity: 0.4; }
            100% { transform: scale(1); opacity: 1; }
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
            font-size: 1rem;
            font-weight: 700;
            opacity: 0.85;
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
        }
        .logo-header p::after {
            content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%);
            width: 70px; height: 3px; background: var(--accent); border-radius: 2px;
        }

        .section-title {
            font-size: 1.15rem; font-weight: 800; margin: 30px 0 15px 0;
            text-align: start; color: var(--primary); display: flex; align-items: center; gap: 10px;
        }
        .section-title i { color: var(--accent); }

        /* تصميم كروت الأرقام التفاعلية مع ميزة النسخ */
        .phone-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-bottom: 25px;
        }
        .phone-card {
            background: white; border: 1px solid #e2e8f0; padding: 18px 12px; border-radius: 20px;
            display: flex; flex-direction: column; align-items: center; gap: 8px;
            text-decoration: none; color: var(--text); font-weight: 700; font-size: 1.1rem;
            position: relative; box-shadow: 0 4px 10px rgba(0,0,0,0.01);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
        }
        .phone-card:hover {
            transform: translateY(-5px); border-color: var(--accent);
            box-shadow: 0 12px 22px rgba(242, 107, 33, 0.15);
        }
        .phone-card i { font-size: 1.6rem; }
        .phone-card.tel i { color: var(--primary); }
        .phone-card.whatsapp i { color: #25d366; }
        
        .copy-hint { font-size: 0.72rem; opacity: 0.5; font-weight: 600; margin-top: 2px; }

        /* تصميم أزرار الروابط الرسمية */
        .links-stack { display: flex; flex-direction: column; gap: 14px; }
        .link-btn {
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 25px; border-radius: 18px; text-decoration: none; color: white;
            font-weight: 700; font-size: 1.02rem; transition: all 0.3s ease;
            box-shadow: 0 6px 15px rgba(0,0,0,0.06);
        }
        .link-btn:hover { transform: translateX(-4px) scale(1.015); box-shadow: 0 12px 22px rgba(0,0,0,0.12); }
        
        .btn-wa-channel { background: linear-gradient(135deg, #128c7e, #25d366); }
        .btn-fb { background: linear-gradient(135deg, #3b5998, #4e71ba); }
        .btn-wa-chat { background: linear-gradient(135deg, #075e54, #128c7e); }
        .btn-tg { background: linear-gradient(135deg, #0088cc, #24a1de); }
        .btn-gmail { background: linear-gradient(135deg, #db4437, #e0675c); cursor: pointer; }

        .link-btn i { font-size: 1.35rem; }

        /* رسالة التنبيه العائمة عند النسخ المباشر (Toast) */
        .toast-notification {
            position: fixed; bottom: -100px; left: 50%; transform: translateX(-50%);
            background: var(--primary); color: white; padding: 12px 30px; border-radius: 30px;
            font-weight: 700; font-size: 0.9rem; box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: bottom 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); z-index: 10000;
            display: flex; align-items: center; gap: 8px; border: 1px solid var(--accent);
        }
        .toast-notification.show { bottom: 30px; }

        @media (max-width: 768px) {
            .home-back-btn { top: 12px; right: 12px; width: 44px; height: 44px; font-size: 1.1rem; }
            .contact-container { padding: 40px 20px 30px 20px; margin-top: 20px; }
            .logo-header h2 { font-size: 2rem; }
        }
    </style>
</head>
<body>

    <a href="index.php" class="home-back-btn" title="العودة للصفحة الرئيسية">
        <i class="fas fa-home"></i>
    </a>

    <div class="contact-container">
        
        <div class="live-status-bar">
            <div class="pulse-dot"></div>
            <span>نافذة الدعم متصلة ومتاحة الآن لخدمة طلابنا</span>
        </div>
        
        <div class="logo-header">
            <h2>N.I.S.T</h2>
            <p>المعهد الوطني للعلوم والتكنولوجيا - بوابة الدعم والاتصال</p>
        </div>

        <div class="section-title">
            <i class="fas fa-headset"></i>
            <span>أرقام الاتصال والخدمة المباشرة (انقر للاتصال أو النسخ):</span>
        </div>

        <div class="phone-grid">
            <div class="phone-card tel" onclick="handlePhoneAction('02451679')">
                <i class="fas fa-phone-alt"></i>
                <span>02-451679</span>
                <span class="copy-hint" style="color:var(--primary);"><i class="fas fa-click"></i> نقرة للاتصال</span>
            </div>
            <div class="phone-card tel" onclick="handlePhoneAction('773588583')">
                <i class="fas fa-mobile-alt"></i>
                <span>773588583</span>
                <span class="copy-hint" style="color:var(--primary);"><i class="fas fa-click"></i> نقرة للاتصال</span>
            </div>
            <div class="phone-card whatsapp" onclick="window.open('https://wa.me/967717588583', '_blank')">
                <i class="fab fa-whatsapp"></i>
                <span>717588583</span>
                <span class="copy-hint" style="color:#25d366;"><i class="fab fa-whatsapp"></i> مراسلة فورية</span>
            </div>
        </div>

        <div class="section-title">
            <i class="fas fa-globe"></i>
            <span>مواقع المعهد والروابط الرسمية للانضمام والمتابعة:</span>
        </div>

        <div class="links-stack">
            <a href="https://whatsapp.com/channel/0029VbBAeL29RZAX4652os1Z" target="_blank" class="link-btn btn-wa-channel">
                <span><i class="fab fa-whatsapp"></i> &nbsp; قناة المعهد على واتساب</span>
                <i class="fas fa-chevron-left"></i>
            </a>

            <a href="https://www.facebook.com/100063497663401/posts/757211623072086/?app=fbl" target="_blank" class="link-btn btn-fb">
                <span><i class="fab fa-facebook-f"></i> &nbsp; صفحة الفيسبوك (منشور القبول)</span>
                <i class="fas fa-chevron-left"></i>
            </a>

            <a href="https://chat.whatsapp.com/FPPx9dGH9RVJh30yQR9rmr" target="_blank" class="link-btn btn-wa-chat">
                <span><i class="fab fa-whatsapp"></i> &nbsp; مجموعتنا الرسمية على واتساب</span>
                <i class="fas fa-chevron-left"></i>
            </a>

            <a href="https://www.facebook.com/المعهد-الوطني-للعلوم-والتكنولوجيا-_-الضالع-_-قعطبة-476262859845201/" target="_blank" class="link-btn btn-fb">
                <span><i class="fab fa-facebook"></i> &nbsp; الصفحة الرسمية للمعهد (الضالع - قعطبة)</span>
                <i class="fas fa-chevron-left"></i>
            </a>

            <a href="https://t.me/joinchat/JOdnLhCz05_5hE_3ZtKiig" target="_blank" class="link-btn btn-tg">
                <span><i class="fab fa-telegram-plane"></i> &nbsp; قناة المعهد على تيليجرام</span>
                <i class="fas fa-chevron-left"></i>
            </a>

            <div class="link-btn btn-gmail" onclick="handleEmailAction('alwatani.2020sNatia@gmail.com')">
                <span><i class="fas fa-envelope"></i> &nbsp; البريد الإلكتروني: alwatani.2020sNatia@gmail.com</span>
                <i class="far fa-copy"></i>
            </div>
        </div>

    </div>

    <div id="toastNotification" class="toast-notification">
        <i class="fas fa-check-circle" style="color: var(--accent);"></i>
        <span id="toastText">تم النسخ بنجاح!</span>
    </div>

    <script>
        // دالة فحص البيئة والتحويل للاتصال الفوري أو النسخ عند الحاجة
        function handlePhoneAction(phoneNumber) {
            if (/Mobi|Android|iPhone/i.test(navigator.userAgent)) {
                window.location.href = 'tel:' + phoneNumber;
            } else {
                copyData(phoneNumber, 'تم نسخ رقم الهاتف بنجاح: ' + phoneNumber);
            }
        }

        // دالة فتح البريد أو نسخه حسب نوع الجهاز
        function handleEmailAction(emailAddress) {
            if (/Mobi|Android|iPhone/i.test(navigator.userAgent)) {
                window.location.href = 'mailto:' + emailAddress;
            } else {
                copyData(emailAddress, 'تم نسخ البريد الإلكتروني للمعهد!');
            }
        }

        // دالة المحاكاة المتقدمة للنسخ البرمجي مع إشعار الـ Toast
        function copyData(textToCopy, messageText) {
            navigator.clipboard.writeText(textToCopy).then(() => {
                const toast = document.getElementById('toastNotification');
                document.getElementById('toastText').innerText = messageText;
                toast.classList.add('show');
                
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 3500);
            }).catch(err => {
                console.error('خطأ برمي في عملية النسخ: ', err);
            });
        }
    </script>
</body>
</html>