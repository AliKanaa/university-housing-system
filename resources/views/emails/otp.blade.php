<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رمز التحقق</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Tajawal', 'Segoe UI', Tahoma, sans-serif;
            background-color: #0f0c29;
            background-image: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            padding: 40px 16px;
            min-height: 100vh;
            direction: rtl;
        }

        .email-wrapper {
            max-width: 560px;
            margin: 0 auto;
        }

        /* ---- Top Logo Bar ---- */
        .logo-bar {
            text-align: center;
            margin-bottom: 24px;
        }

        .logo-bar .logo-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(99,102,241,0.5);
            margin-bottom: 10px;
        }

        .logo-bar .logo-icon svg {
            width: 30px; height: 30px;
            fill: none;
            stroke: white;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .logo-bar .site-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: rgba(200,195,255,0.9);
            letter-spacing: 0.04em;
        }

        /* ---- Glass Card ---- */
        .glass-card {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 28px;
            overflow: hidden;
            box-shadow:
                0 20px 60px rgba(0,0,0,0.5),
                0 0 0 1px rgba(99,102,241,0.15) inset,
                0 1px 0 rgba(255,255,255,0.12) inset;
        }

        /* ---- Card Header gradient band ---- */
        .card-header {
            background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
            padding: 36px 40px 32px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            top: -100px; right: -80px;
            border-radius: 50%;
        }

        .card-header::after {
            content: '';
            position: absolute;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(139,92,246,0.3) 0%, transparent 70%);
            bottom: -60px; left: -40px;
            border-radius: 50%;
        }

        .shield-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px; height: 64px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 20px;
            margin-bottom: 16px;
            position: relative;
            z-index: 1;
        }

        .shield-icon svg {
            width: 34px; height: 34px;
            fill: none;
            stroke: white;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .card-header h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #fff;
            position: relative;
            z-index: 1;
            margin-bottom: 6px;
        }

        .card-header p {
            font-size: 0.9rem;
            color: rgba(220,215,255,0.8);
            position: relative;
            z-index: 1;
        }

        /* ---- Card Body ---- */
        .card-body {
            padding: 36px 40px;
        }

        .greeting {
            font-size: 1rem;
            color: rgba(200,195,255,0.9);
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .greeting strong {
            color: #a5b4fc;
            font-weight: 700;
        }

        /* ---- OTP Box ---- */
        .otp-container {
            margin: 28px 0;
            text-align: center;
        }

        .otp-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: rgba(165,160,220,0.7);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .otp-box {
            display: inline-block;
            background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(139,92,246,0.2));
            border: 1px solid rgba(99,102,241,0.4);
            border-radius: 18px;
            padding: 22px 40px;
            position: relative;
            box-shadow:
                0 0 30px rgba(99,102,241,0.2),
                0 0 60px rgba(99,102,241,0.1);
        }

        .otp-box::before {
            content: '';
            position: absolute;
            inset: 1px;
            border-radius: 17px;
            background: linear-gradient(135deg, rgba(255,255,255,0.05), transparent);
            pointer-events: none;
        }

        .otp-digits {
            font-size: 38px;
            font-weight: 800;
            color: #fff;
            letter-spacing: 16px;
            text-shadow:
                0 0 20px rgba(165,150,255,0.6),
                0 0 40px rgba(99,102,241,0.4);
            padding-right: 16px; /* compensate letter-spacing on last char */
        }

        /* ---- Timer Badge ---- */
        .timer-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(245,158,11,0.12);
            border: 1px solid rgba(245,158,11,0.3);
            border-radius: 30px;
            padding: 6px 16px;
            margin-top: 14px;
        }

        .timer-badge svg {
            width: 14px; height: 14px;
            fill: none;
            stroke: #fbbf24;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .timer-badge span {
            font-size: 0.8rem;
            color: #fbbf24;
            font-weight: 600;
        }

        /* ---- Divider ---- */
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(99,102,241,0.35), transparent);
            margin: 28px 0;
        }

        /* ---- Warning Box ---- */
        .warning-box {
            background: rgba(245,158,11,0.08);
            border: 1px solid rgba(245,158,11,0.25);
            border-right: 3px solid #f59e0b;
            border-radius: 12px;
            padding: 16px 18px;
            margin-bottom: 20px;
        }

        .warning-box .w-title {
            font-size: 0.85rem;
            font-weight: 700;
            color: #fbbf24;
            margin-bottom: 4px;
        }

        .warning-box p {
            font-size: 0.82rem;
            color: rgba(251,191,36,0.75);
            line-height: 1.5;
        }

        /* ---- Info notes ---- */
        .info-notes {
            list-style: none;
        }

        .info-notes li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 0.82rem;
            color: rgba(160,155,210,0.7);
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .info-notes li .dot {
            width: 6px; height: 6px;
            background: rgba(99,102,241,0.6);
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 6px;
        }

        /* ---- Footer ---- */
        .card-footer {
            background: rgba(0,0,0,0.2);
            border-top: 1px solid rgba(255,255,255,0.06);
            padding: 20px 40px;
            text-align: center;
        }

        .card-footer p {
            font-size: 0.72rem;
            color: rgba(120,115,170,0.6);
            line-height: 1.6;
        }

        /* ---- Bottom note ---- */
        .bottom-note {
            text-align: center;
            margin-top: 20px;
            font-size: 0.72rem;
            color: rgba(100,95,150,0.5);
        }
    </style>
</head>
<body>
    <div class="email-wrapper">

        <!-- Logo Bar -->
        <div class="logo-bar">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2m-2 0h-2M9 7h1m-1 4h1m4-4h1m-1 4h1M9 15h6"/>
                </svg>
            </div>
            <div class="site-name">نظام إدارة السكن الجامعي</div>
        </div>

        <!-- Main Glass Card -->
        <div class="glass-card">

            <!-- Header -->
            <div class="card-header">
                <div class="shield-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h2>التحقق من الهوية</h2>
                <p>رمز التحقق الخاص بحسابك</p>
            </div>

            <!-- Body -->
            <div class="card-body">

                <p class="greeting">
                    مرحباً <strong>{{ $userName }}</strong>،<br>
                    شكراً لتسجيلك معنا! لإتمام عملية التسجيل، يرجى استخدام رمز التحقق التالي:
                </p>

                <!-- OTP -->
                <div class="otp-container">
                    <div class="otp-label">رمز التحقق الخاص بك</div>
                    <div class="otp-box">
                        <div class="otp-digits">{{ $otp }}</div>
                    </div>
                    <div style="margin-top: 12px;">
                        <div class="timer-badge">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 6v6l4 2"/>
                            </svg>
                            <span>صالح لمدة <strong>10 دقائق</strong> فقط</span>
                        </div>
                    </div>
                </div>

                <div class="divider"></div>

                <!-- Warning -->
                <div class="warning-box">
                    <div class="w-title">⚠️ تنبيه أمني</div>
                    <p>لا تشارك هذا الرمز مع أي شخص آخر. لن يطلب منك فريقنا هذا الرمز أبداً.</p>
                </div>

                <!-- Info Notes -->
                <ul class="info-notes">
                    <li>
                        <span class="dot"></span>
                        <span>إذا لم تقم بإنشاء حساب، يرجى تجاهل هذا البريد الإلكتروني بشكل كامل.</span>
                    </li>
                    <li>
                        <span class="dot"></span>
                        <span>في حال واجهت أي مشكلة، تواصل مع الدعم الفني لمساعدتك.</span>
                    </li>
                </ul>

            </div>

            <!-- Footer -->
            <div class="card-footer">
                <p>
                    هذا البريد الإلكتروني أُرسل تلقائياً، يرجى عدم الرد عليه.<br>
                    &copy; {{ date('Y') }} نظام إدارة السكن الجامعي الذكي. جميع الحقوق محفوظة.
                </p>
            </div>

        </div>

        <div class="bottom-note">تم إرسال هذا البريد إلى عنوانك المسجل في المنظومة</div>

    </div>
</body>
</html>
