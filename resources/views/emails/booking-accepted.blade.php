<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تم قبول طلب الحجز</title>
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
            background: linear-gradient(135deg, #34d399, #10b981);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(52,211,153,0.5);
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
                0 0 0 1px rgba(52,211,153,0.15) inset,
                0 1px 0 rgba(255,255,255,0.12) inset;
        }

        /* Header */
        .card-header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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

        .success-icon {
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

        .success-icon svg {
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
            color: rgba(220,255,240,0.8);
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

        /* Info Box */
        .info-box {
            background: linear-gradient(135deg, rgba(52,211,153,0.12), rgba(16,185,129,0.08));
            border: 1px solid rgba(52,211,153,0.25);
            border-radius: 18px;
            padding: 24px;
            margin: 24px 0;
        }

        .info-box h3 {
            font-size: 0.85rem;
            font-weight: 700;
            color: #34d399;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 16px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(52,211,153,0.15);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-row .label {
            font-size: 0.82rem;
            color: rgba(180,220,200,0.7);
            font-weight: 500;
        }

        .info-row .value {
            font-size: 1.1rem;
            color: #fff;
            font-weight: 800;
        }

        /* Admin Note */
        .admin-note {
            background: rgba(99,102,241,0.08);
            border: 1px solid rgba(99,102,241,0.25);
            border-right: 3px solid #6366f1;
            border-radius: 12px;
            padding: 16px 18px;
            margin: 20px 0;
        }

        .admin-note .note-title {
            font-size: 0.82rem;
            font-weight: 700;
            color: #818cf8;
            margin-bottom: 6px;
        }

        .admin-note p {
            font-size: 0.85rem;
            color: rgba(165,180,220,0.85);
            line-height: 1.6;
        }

        /* Button */
        .btn-container {
            text-align: center;
            margin: 28px 0;
        }

        .btn-primary {
            display: inline-block;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 14px 36px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            box-shadow: 0 4px 20px rgba(16,185,129,0.4);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 28px rgba(16,185,129,0.5);
        }

        /* Divider */
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(52,211,153,0.35), transparent);
            margin: 28px 0;
        }

        /* Tips */
        .tips-box {
            background: rgba(251,191,36,0.08);
            border: 1px solid rgba(251,191,36,0.25);
            border-radius: 12px;
            padding: 16px 18px;
        }

        .tips-box .tips-title {
            font-size: 0.82rem;
            font-weight: 700;
            color: #fbbf24;
            margin-bottom: 8px;
        }

        .tips-box ul {
            list-style: none;
            padding: 0;
        }

        .tips-box li {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 0.8rem;
            color: rgba(251,191,36,0.75);
            line-height: 1.5;
            margin-bottom: 8px;
        }

        .tips-box li:last-child {
            margin-bottom: 0;
        }

        .tips-box li .dot {
            width: 5px; height: 5px;
            background: #fbbf24;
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
                    <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div class="site-name">نظام إدارة السكن الجامعي</div>
        </div>

        <!-- Main Card -->
        <div class="glass-card">

            <!-- Header -->
            <div class="card-header">
                <div class="success-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h2>🎉 مبروك! تم قبول طلبك</h2>
                <p>طلب الحجز الخاص بك تمت الموافقة عليه</p>
            </div>

            <!-- Body -->
            <div class="card-body">

                <p class="greeting">
                    مرحباً <strong>{{ $userName }}</strong>،<br>
                    يسعدنا إبلاغك بأنه تم قبول طلب الحجز الخاص بك! 🎊
                </p>

                <!-- Accommodation Details -->
                <div class="info-box">
                    <h3>📍 تفاصيل السكن المخصص لك</h3>

                    <div class="info-row">
                        <span class="label">🏢 المبنى</span>
                        <span class="value">رقم {{ $buildingNumber }}</span>
                    </div>

                    <div class="info-row">
                        <span class="label">🚪 الغرفة</span>
                        <span class="value">رقم {{ $roomNumber }}</span>
                    </div>

                    <div class="info-row">
                        <span class="label">🛏️ السرير</span>
                        <span class="value">{{ $bedNumber }}</span>
                    </div>
                </div>

                <!-- Admin Note -->
                @if($adminNote)
                <div class="admin-note">
                    <div class="note-title">💬 ملاحظة من الإدارة</div>
                    <p>{{ $adminNote }}</p>
                </div>
                @endif

                <!-- Dashboard Button -->
                <div class="btn-container">
                    <a href="{{ $dashboardUrl }}" class="btn-primary">
                        عرض تفاصيل السكن
                    </a>
                </div>

                <div class="divider"></div>

                <!-- Tips -->
                <div class="tips-box">
                    <div class="tips-title">💡 نصائح مهمة</div>
                    <ul>
                        <li>
                            <span class="dot"></span>
                            <span>يرجى مراجعة تفاصيل السكن في لوحة التحكم الخاصة بك</span>
                        </li>
                        <li>
                            <span class="dot"></span>
                            <span>تأكد من إحضار الوثائق المطلوبة عند الاستلام</span>
                        </li>
                        <li>
                            <span class="dot"></span>
                            <span>في حال أي استفسار، تواصل مع إدارة السكن الجامعي</span>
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
