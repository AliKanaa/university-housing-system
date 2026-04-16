<x-guest-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap');

        * { box-sizing: border-box; }

        body, html {
            margin: 0;
            min-height: 100vh;
            font-family: 'Tajawal', sans-serif;
            direction: rtl;
        }

        .otp-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            overflow: hidden;
        }

        .otp-bg::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(99,102,241,0.35) 0%, transparent 70%);
            top: -150px; right: -150px;
            border-radius: 50%;
            animation: pulse-blob 8s ease-in-out infinite;
        }

        .otp-bg::after {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(139,92,246,0.25) 0%, transparent 70%);
            bottom: -100px; left: -100px;
            border-radius: 50%;
            animation: pulse-blob 10s ease-in-out infinite reverse;
        }

        .blob-mid {
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(79,70,229,0.2) 0%, transparent 70%);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            animation: pulse-blob 12s ease-in-out infinite 2s;
        }

        .particles { position: absolute; inset: 0; pointer-events: none; }
        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(165,150,255,0.6);
            animation: float-up linear infinite;
        }
        .particle:nth-child(1){width:3px;height:3px;left:10%;animation-duration:12s;animation-delay:0s}
        .particle:nth-child(2){width:5px;height:5px;left:25%;animation-duration:15s;animation-delay:2s;background:rgba(199,180,255,0.5)}
        .particle:nth-child(3){width:3px;height:3px;left:40%;animation-duration:10s;animation-delay:4s}
        .particle:nth-child(4){width:2px;height:2px;left:60%;animation-duration:14s;animation-delay:1s}
        .particle:nth-child(5){width:6px;height:6px;left:75%;animation-duration:11s;animation-delay:3s;background:rgba(129,140,248,0.4)}
        .particle:nth-child(6){width:3px;height:3px;left:88%;animation-duration:13s;animation-delay:5s}

        @keyframes float-up {
            0%   { transform: translateY(110vh) rotate(0deg); opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 1; }
            100% { transform: translateY(-10vh) rotate(360deg); opacity: 0; }
        }

        @keyframes pulse-blob {
            0%, 100% { transform: scale(1) translate(0,0); }
            33%       { transform: scale(1.15) translate(30px, -20px); }
            66%       { transform: scale(0.9) translate(-20px, 30px); }
        }

        .page-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
            position: relative;
            z-index: 1;
        }

        .glass-card {
            position: relative;
            z-index: 10;
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 28px;
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            box-shadow:
                0 8px 32px rgba(0,0,0,0.4),
                0 0 0 1px rgba(99,102,241,0.15) inset,
                0 1px 0 rgba(255,255,255,0.15) inset;
            animation: card-in 0.7s cubic-bezier(0.22,1,0.36,1) both;
        }

        @keyframes card-in {
            from { opacity: 0; transform: translateY(40px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* Card header band */
        .card-header {
            background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
            padding: 30px 36px 26px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            width: 260px; height: 260px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            top: -90px; right: -70px;
            border-radius: 50%;
        }

        .card-header::after {
            content: '';
            position: absolute;
            width: 180px; height: 180px;
            background: radial-gradient(circle, rgba(139,92,246,0.3) 0%, transparent 70%);
            bottom: -50px; left: -30px;
            border-radius: 50%;
        }

        .shield-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 58px; height: 58px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 18px;
            margin-bottom: 14px;
            position: relative;
            z-index: 1;
        }

        .shield-wrap svg {
            width: 30px; height: 30px;
            fill: none; stroke: white;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        .card-header h2 {
            font-size: 1.25rem;
            font-weight: 800;
            color: #fff;
            margin: 0 0 5px;
            position: relative;
            z-index: 1;
        }

        .card-header p {
            font-size: 0.82rem;
            color: rgba(220,215,255,0.8);
            position: relative;
            z-index: 1;
        }

        /* Card body */
        .card-body { padding: 28px 32px; }

        /* Email info */
        .email-info {
            text-align: center;
            margin-bottom: 24px;
        }

        .email-info .sent-label {
            font-size: 0.8rem;
            color: rgba(180,170,240,0.7);
            margin-bottom: 6px;
        }

        .email-info .email-addr {
            display: inline-block;
            background: rgba(99,102,241,0.12);
            border: 1px solid rgba(99,102,241,0.25);
            border-radius: 20px;
            padding: 5px 16px;
            font-size: 0.85rem;
            font-weight: 700;
            color: #a5b4fc;
            word-break: break-all;
        }

        /* Session status */
        .session-status {
            background: rgba(52,211,153,0.1);
            border: 1px solid rgba(52,211,153,0.25);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.8rem;
            color: #6ee7b7;
            margin-bottom: 18px;
            text-align: center;
        }

        /* OTP input area */
        .otp-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: rgba(200,195,255,0.85);
            margin-bottom: 8px;
            display: block;
            letter-spacing: 0.02em;
        }

        .otp-input-wrap { position: relative; margin-bottom: 6px; }

        .otp-input {
            width: 100%;
            padding: 16px 20px;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 14px;
            color: #fff;
            font-family: 'Tajawal', monospace;
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: 14px;
            text-align: center;
            outline: none;
            transition: border-color .25s, background .25s, box-shadow .25s;
            direction: ltr;
        }

        .otp-input::placeholder { color: rgba(165,160,220,0.25); letter-spacing: 14px; }

        .otp-input:focus {
            border-color: rgba(99,102,241,0.7);
            background: rgba(99,102,241,0.1);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15), 0 0 24px rgba(99,102,241,0.12);
        }

        .otp-error { font-size: 0.74rem; color: #f87171; margin-top: 4px; }

        /* Timer badge */
        .timer-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: rgba(245,158,11,0.08);
            border: 1px solid rgba(245,158,11,0.22);
            border-radius: 10px;
            padding: 10px 16px;
            margin: 16px 0 22px;
        }

        .timer-badge svg {
            width: 15px; height: 15px;
            fill: none; stroke: #fbbf24;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
            flex-shrink: 0;
        }

        .timer-badge span { font-size: 0.82rem; color: #fbbf24; font-weight: 600; }

        /* Submit button */
        .btn-verify {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-family: 'Tajawal', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 0.03em;
            box-shadow: 0 4px 20px rgba(99,102,241,0.45);
            transition: transform .22s, box-shadow .22s;
            position: relative;
            overflow: hidden;
            margin-bottom: 16px;
        }

        .btn-verify::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 60%);
            opacity: 0;
            transition: opacity .22s;
        }

        .btn-verify:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(99,102,241,0.6); }
        .btn-verify:hover::before { opacity: 1; }
        .btn-verify:active { transform: translateY(0); }

        /* Resend link */
        .resend-wrap { text-align: center; }

        .btn-resend {
            background: none;
            border: none;
            font-family: 'Tajawal', sans-serif;
            font-size: 0.82rem;
            color: rgba(165,160,220,0.65);
            cursor: pointer;
            text-decoration: underline;
            text-underline-offset: 3px;
            transition: color .2s;
            padding: 0;
        }

        .btn-resend:hover { color: #a5b4fc; }

        /* Footer */
        .card-footer {
            background: rgba(0,0,0,0.15);
            border-top: 1px solid rgba(255,255,255,0.06);
            padding: 14px 32px;
            text-align: center;
            font-size: 0.68rem;
            color: rgba(120,115,170,0.5);
            line-height: 1.6;
        }
    </style>

    {{-- Background --}}
    <div class="otp-bg">
        <div class="blob-mid"></div>
        <div class="particles">
            <div class="particle"></div><div class="particle"></div><div class="particle"></div>
            <div class="particle"></div><div class="particle"></div><div class="particle"></div>
        </div>
    </div>

    <div class="page-wrapper">
        <div class="glass-card">

            {{-- Header --}}
            <div class="card-header">
                <div class="shield-wrap">
                    <svg viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h2>تم إرسال رمز التحقق</h2>
                <p>أدخل الرمز المكون من 6 أرقام</p>
            </div>

            {{-- Body --}}
            <div class="card-body">

                {{-- Email display --}}
                <div class="email-info">
                    <div class="sent-label">تم الإرسال إلى</div>
                    <div class="email-addr">{{ $user->email }}</div>
                </div>

                {{-- Session status --}}
                @if(session('success'))
                    <div class="session-status">{{ session('success') }}</div>
                @endif

                {{-- Verify form --}}
                <form method="POST" action="{{ route('otp.verify') }}" id="otp-form">
                    @csrf

                    <label class="otp-label" for="otp">رمز التحقق (OTP)</label>
                    <div class="otp-input-wrap">
                        <input
                            id="otp"
                            class="otp-input"
                            type="text"
                            name="otp"
                            maxlength="6"
                            placeholder="000000"
                            value="{{ old('otp') }}"
                            required
                            autofocus
                            autocomplete="off"
                            inputmode="numeric"
                        />
                    </div>
                    @error('otp')
                        <p class="otp-error">{{ $message }}</p>
                    @enderror

                    {{-- Timer --}}
                    <div class="timer-badge">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        <span>الرمز صالح لمدة <strong>10 دقائق</strong> فقط</span>
                    </div>

                    <button type="submit" class="btn-verify">تحقق</button>
                </form>

                {{-- Resend form --}}
                <div class="resend-wrap">
                    <form method="POST" action="{{ route('otp.resend') }}" style="display:inline">
                        @csrf
                        <button type="submit" class="btn-resend">لم يصلك الرمز؟ أعد الإرسال</button>
                    </form>
                </div>

            </div>

            {{-- Footer --}}
            <div class="card-footer">
                &copy; {{ date('Y') }} نظام إدارة السكن الجامعي الذكي. جميع الحقوق محفوظة.
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const otpInput = document.getElementById('otp');

            // أرقام فقط
            otpInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
                // إرسال تلقائي عند 6 أرقام
                if (this.value.length === 6) {
                    document.getElementById('otp-form').submit();
                }
            });
        });
    </script>

</x-guest-layout>
