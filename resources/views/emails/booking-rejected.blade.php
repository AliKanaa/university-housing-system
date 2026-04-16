<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إشعار بخصوص طلب الحجز</title>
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

        /* Logo Bar */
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
            background: linear-gradient(135deg, #f87171, #ef4444);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(248,113,113,0.5);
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

        /* Glass Card */
        .glass-card {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 28px;
            overflow: hidden;
            box-shadow:
                0 20px 60px rgba(0,0,0,0.5),
                0 0 0 1px rgba(248,113,113,0.15) inset,
                0 1px 0 rgba(255,255,255,0.12) inset;
        }

        /* Header */
        .card-header {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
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

        .error-icon {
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

        .error-icon svg {
            width: 34px; height: 34px;
            fill: none;
            stroke: white;
            stroke-width: 2.5;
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
            color: rgba(255,220,220,0.8);
            position: relative;
            z-index: 1;
        }

        /* Body */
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

        /* Reason Box */
        .reason-box {
            background: linear-gradient(135deg, rgba(248,113,113,0.12), rgba(239,68,68,0.08));
            border: 1px solid rgba(248,113,113,0.25);
            border-right: 3px solid #f87171;
            border-radius: 18px;
            padding: 20px 24px;
            margin: 24px 0;
        }

        .reason-box h3 {
            font-size: 0.85rem;
            font-weight: 700;
            color: #fca5a5;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 12px;
        }

        .reason-box p {
            font-size: 0.9rem;
            color: rgba(255,180,180,0.85);
            line-height: 1.7;
        }

        /* Button */
        .btn-container {
            text-align: center;
            margin: 28px 0;
        }

        .btn-primary {
            display: inline-block;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 14px 36px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            box-shadow: 0 4px 20px rgba(99,102,241,0.4);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 28px rgba(99,102,241,0.5);
        }

        /* Divider */
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(248,113,113,0.35), transparent);
            margin: 28px 0;
        }

        /* Support Box */
        .support-box {
            background: rgba(99,102,241,0.08);
            border: 1px solid rgba(99,102,241,0.25);
            border-radius: 12px;
            padding: 16px 18px;
        }

        .support-box .support-title {
            font-size: 0.82rem;
            font-weight: 700;
            color: #818cf8;
            margin-bottom: 8px;
        }

        .support-box ul {
            list-style: none;
            padding: 0;
        }

        .support-box li {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 0.8rem;
            color: rgba(165,180,220,0.75);
            line-height: 1.5;
            margin-bottom: 8px;
        }

        .support-box li:last-child {
            margin-bottom: 0;
        }

        .support-box li .dot {
            width: 5px; height: 5px;
            background: #818cf8;
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 6px;
        }

        /* Footer */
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

        <!-- Main Card -->
        <div class="glass-card">

            <!-- Header -->
            <div class="card-header">
                <div class="error-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                </div>
                <h2>إشعار بخصوص طلب الحجز</h2>
                <p>نأسف لعدم إمكانية الموافقة على طلبك</p>
            </div>

            <!-- Body -->
            <div class="card-body">

                <p class="greeting">
                    عزيزي <strong>{{ $userName }}</strong>،<br>
                    نأسف لإبلاغك بأنه لم يتم قبول طلب الحجز الخاص بك في الوقت الحالي.
                </p>

                <!-- Rejection Reason -->
                <div class="reason-box">
                    <h3>📝 سبب عدم القبول</h3>
                    <p>{{ $rejectionReason }}</p>
                </div>

                <!-- Dashboard Button -->
                <div class="btn-container">
                    <a href="{{ $dashboardUrl }}" class="btn-primary">
                        العودة إلى لوحة التحكم
                    </a>
                </div>

                <div class="divider"></div>

                <!-- Support -->
                <div class="support-box">
                    <div class="support-title">💬 هل تحتاج مساعدة؟</div>
                    <ul>
                        <li>
                            <span class="dot"></span>
                            <span>يمكنك التواصل مع إدارة السكن الجامعي لمزيد من التفاصيل</span>
                        </li>
                        <li>
                            <span class="dot"></span>
                            <span>يُسمح بتقديم طلب جديد بعد معالجة الملاحظات المذكورة</span>
                        </li>
                        <li>
                            <span class="dot"></span>
                            <span>نحن هنا لمساعدتك في أي وقت</span>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Footer -->
            <div class="card-footer">
                <p>
                    هذا البريد الإلكتروني أُرسل تلقائياً، يرجى عدم الرد عليه.<br>
                    &copy; {{ date('Y') }} نظام إدارة السكن الجامعي. جميع الحقوق محفوظة.
                </p>
            </div>

        </div>

        <div class="bottom-note">تم إرسال هذا البريد إلى عنوانك المسجل في المنظومة</div>

    </div>
</body>
</html>
