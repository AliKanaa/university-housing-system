{{-- <x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}


<x-guest-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap');
        * { box-sizing: border-box; }
        body, html { margin: 0; min-height: 100vh; font-family: 'Tajawal', sans-serif; direction: rtl; }

        .otp-bg {
            position: fixed; inset: 0; z-index: 0;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            overflow: hidden;
        }
        .otp-bg::before {
            content: ''; position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(99,102,241,0.32) 0%, transparent 70%);
            top: -180px; right: -150px; border-radius: 50%;
            animation: blob 9s ease-in-out infinite;
        }
        .otp-bg::after {
            content: ''; position: absolute;
            width: 480px; height: 480px;
            background: radial-gradient(circle, rgba(139,92,246,0.22) 0%, transparent 70%);
            bottom: -120px; left: -100px; border-radius: 50%;
            animation: blob 12s ease-in-out infinite reverse;
        }
        .blob-mid {
            position: absolute; width: 320px; height: 320px;
            background: radial-gradient(circle, rgba(79,70,229,0.18) 0%, transparent 70%);
            top: 45%; left: 40%; border-radius: 50%;
            animation: blob 15s ease-in-out infinite 3s;
        }
        @keyframes blob {
            0%,100% { transform: translate(0,0) scale(1); }
            33%      { transform: translate(28px,-18px) scale(1.1); }
            66%      { transform: translate(-18px,25px) scale(0.93); }
        }
        .particles { position: absolute; inset: 0; pointer-events: none; }
        .particle { position: absolute; border-radius: 50%; background: rgba(165,150,255,0.55); animation: float-up linear infinite; }
        .particle:nth-child(1){width:3px;height:3px;left:8%;animation-duration:13s;animation-delay:0s}
        .particle:nth-child(2){width:5px;height:5px;left:22%;background:rgba(199,180,255,0.45);animation-duration:16s;animation-delay:2s}
        .particle:nth-child(3){width:3px;height:3px;left:38%;animation-duration:11s;animation-delay:5s}
        .particle:nth-child(4){width:2px;height:2px;left:55%;animation-duration:14s;animation-delay:1s}
        .particle:nth-child(5){width:5px;height:5px;left:70%;background:rgba(129,140,248,0.4);animation-duration:10s;animation-delay:3s}
        .particle:nth-child(6){width:3px;height:3px;left:85%;animation-duration:12s;animation-delay:4s}
        @keyframes float-up {
            0%   { transform: translateY(110vh) rotate(0deg); opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 1; }
            100% { transform: translateY(-10vh) rotate(360deg); opacity: 0; }
        }

        .page-wrapper {
            min-height: 100vh; display: flex; align-items: center;
            justify-content: center; padding: 32px 16px;
            position: relative; z-index: 1;
        }

        .glass-card {
            width: 100%; max-width: 440px;
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 28px; overflow: hidden;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4),
                        0 0 0 1px rgba(99,102,241,0.15) inset,
                        0 1px 0 rgba(255,255,255,0.15) inset;
            animation: card-in .7s cubic-bezier(0.22,1,0.36,1) both;
        }
        @keyframes card-in {
            from { opacity:0; transform: translateY(40px) scale(0.96); }
            to   { opacity:1; transform: translateY(0) scale(1); }
        }

        /* header band */
        .card-header {
            background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
            padding: 30px 36px 26px; text-align: center;
            position: relative; overflow: hidden;
        }
        .card-header::before {
            content: ''; position: absolute;
            width: 260px; height: 260px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            top: -90px; right: -70px; border-radius: 50%;
        }
        .card-header::after {
            content: ''; position: absolute;
            width: 180px; height: 180px;
            background: radial-gradient(circle, rgba(139,92,246,0.3) 0%, transparent 70%);
            bottom: -50px; left: -30px; border-radius: 50%;
        }
        .header-icon {
            display: inline-flex; align-items: center; justify-content: center;
            width: 58px; height: 58px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 18px; margin-bottom: 14px;
            position: relative; z-index: 1;
        }
        .header-icon svg { width: 30px; height: 30px; fill: none; stroke: white; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .card-header h2 { font-size: 1.25rem; font-weight: 800; color: #fff; margin: 0 0 5px; position: relative; z-index: 1; }
        .card-header p  { font-size: 0.82rem; color: rgba(220,215,255,0.8); position: relative; z-index: 1; }

        /* body */
        .card-body { padding: 28px 32px 8px; }

        /* session status */
        .session-status {
            background: rgba(52,211,153,0.1); border: 1px solid rgba(52,211,153,0.25);
            border-radius: 10px; padding: 10px 14px;
            font-size: 0.8rem; color: #6ee7b7; margin-bottom: 18px; text-align: center;
        }

        /* field */
        .field { display: flex; flex-direction: column; gap: 7px; margin-bottom: 18px; }
        .field label { font-size: 0.8rem; font-weight: 700; color: rgba(200,195,255,0.88); letter-spacing: 0.025em; }

        .pc-input {
            padding: 12px 15px;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 11px; color: #fff;
            font-family: 'Tajawal', sans-serif; font-size: 0.92rem;
            outline: none; transition: border-color .22s, background .22s, box-shadow .22s;
            direction: rtl; width: 100%;
        }
        .pc-input::placeholder { color: rgba(155,150,205,0.38); }
        .pc-input:focus {
            border-color: rgba(99,102,241,0.65);
            background: rgba(99,102,241,0.09);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
        }

        /* password wrapper */
        .pw-wrap { position: relative; }
        .pw-wrap .pc-input { padding-left: 44px; }
        .pw-toggle {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer; padding: 4px;
            color: rgba(165,160,220,0.5); transition: color .2s;
        }
        .pw-toggle:hover { color: rgba(165,160,220,0.9); }
        .pw-toggle svg { width: 17px; height: 17px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        .field-error { font-size: 0.73rem; color: #f87171; margin-top: 2px; }

        /* remember row */
        .remember-row {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 22px; flex-wrap: wrap; gap: 8px;
        }
        .remember-label { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .remember-label input[type="checkbox"] {
            width: 16px; height: 16px; accent-color: #6366f1;
            border-radius: 4px; cursor: pointer;
        }
        .remember-label span { font-size: 0.82rem; color: rgba(180,170,240,0.75); }
        .forgot-link {
            font-size: 0.8rem; color: rgba(165,160,220,0.65);
            text-decoration: underline; text-underline-offset: 3px;
            transition: color .2s;
        }
        .forgot-link:hover { color: #a5b4fc; }

        /* submit */
        .btn-submit {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border: none; border-radius: 12px; color: #fff;
            font-family: 'Tajawal', sans-serif; font-size: 1rem; font-weight: 800;
            cursor: pointer; letter-spacing: 0.03em;
            box-shadow: 0 4px 20px rgba(99,102,241,0.45);
            transition: transform .22s, box-shadow .22s;
            position: relative; overflow: hidden; margin-bottom: 20px;
        }
        .btn-submit::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 60%);
            opacity: 0; transition: opacity .22s;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(99,102,241,0.6); }
        .btn-submit:hover::before { opacity: 1; }
        .btn-submit:active { transform: translateY(0); }

        /* footer */
        .card-footer {
            background: rgba(0,0,0,0.15); border-top: 1px solid rgba(255,255,255,0.06);
            padding: 14px 32px; text-align: center;
            font-size: 0.68rem; color: rgba(120,115,170,0.5); line-height: 1.6;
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
                <div class="header-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                    </svg>
                </div>
                <h2>تسجيل الدخول</h2>
                <p>أدخل بياناتك للوصول إلى حسابك</p>
            </div>

            {{-- Body --}}
            <div class="card-body">

                {{-- Session Status --}}
                @if(session('status'))
                    <div class="session-status">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="field">
                        <label for="email">البريد الإلكتروني</label>
                        <input
                            id="email" type="email" name="email"
                            class="pc-input"
                            value="{{ old('email') }}"
                            placeholder="example@university.edu"
                            required autofocus autocomplete="username"
                        />
                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="field">
                        <label for="password">كلمة المرور</label>
                        <div class="pw-wrap">
                            <input
                                id="password" type="password" name="password"
                                class="pc-input"
                                placeholder="••••••••"
                                required autocomplete="current-password"
                            />
                            <button type="button" class="pw-toggle" onclick="togglePw()" id="pw-btn">
                                <svg id="eye-icon" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember + Forgot --}}
                    <div class="remember-row">
                        <label class="remember-label" for="remember_me">
                            <input id="remember_me" type="checkbox" name="remember">
                            <span>تذكرني</span>
                        </label>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">نسيت كلمة المرور؟</a>
                        @endif
                    </div>

                    <button type="submit" class="btn-submit">تسجيل الدخول</button>

                </form>
            </div>

            {{-- Footer --}}
            <div class="card-footer">
                &copy; {{ date('Y') }} نظام إدارة السكن الجامعي الذكي. جميع الحقوق محفوظة.
            </div>

        </div>
    </div>

    <script>
        function togglePw() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
            }
        }
    </script>

</x-guest-layout>
