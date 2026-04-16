{{-- <x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf
         <h2 class="text-3xl font-extrabold text-gray-900">إنشاء حساب جديد</h2>
        <p class="mt-2 text-sm text-gray-600">انضم إلينا الآن لتستفيد من خدمات السكن الجامعي</p>
        <br>
        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
        <br>
           <p class="mt-8 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} نظام إدارة السكن الجامعي الذكي. جميع الحقوق محفوظة.
        </p>
    </form>
</x-guest-layout>

 --}}

<x-guest-layout>
    {{-- ========== INLINE STYLES ========== --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&family=Cairo:wght@300;400;600;700&display=swap');

        * { box-sizing: border-box; }

        body, html {
            margin: 0;
            min-height: 100vh;
            font-family: 'Tajawal', sans-serif;
            direction: rtl;
        }

        /* ---- Animated Background ---- */
        .register-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            overflow: hidden;
        }

        .register-bg::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(99,102,241,0.35) 0%, transparent 70%);
            top: -150px; right: -150px;
            border-radius: 50%;
            animation: pulse-blob 8s ease-in-out infinite;
        }

        .register-bg::after {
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

        /* Floating particles */
        .particles {
            position: absolute;
            inset: 0;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 4px; height: 4px;
            background: rgba(165,150,255,0.6);
            border-radius: 50%;
            animation: float-up linear infinite;
        }

        .particle:nth-child(1)  { left: 10%; animation-duration: 12s; animation-delay: 0s;   width:3px; height:3px; }
        .particle:nth-child(2)  { left: 25%; animation-duration: 15s; animation-delay: 2s;   width:5px; height:5px; background: rgba(199,180,255,0.5); }
        .particle:nth-child(3)  { left: 40%; animation-duration: 10s; animation-delay: 4s; }
        .particle:nth-child(4)  { left: 60%; animation-duration: 14s; animation-delay: 1s;   width:2px; height:2px; }
        .particle:nth-child(5)  { left: 75%; animation-duration: 11s; animation-delay: 3s;   width:6px; height:6px; background: rgba(129,140,248,0.4); }
        .particle:nth-child(6)  { left: 88%; animation-duration: 13s; animation-delay: 5s;   width:3px; height:3px; }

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

        /* ---- Glass Card ---- */
        .glass-card {
            position: relative;
            z-index: 10;
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 28px;
            padding: 44px 40px;
            width: 100%;
            max-width: 460px;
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

        /* ---- Logo / Icon ---- */
        .logo-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
        }

        .logo-icon {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(99,102,241,0.5);
            flex-shrink: 0;
        }

        .logo-icon svg {
            width: 28px; height: 28px;
            color: #fff;
        }

        .logo-text h1 {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
            letter-spacing: 0.01em;
        }

        .logo-text p {
            margin: 0;
            font-size: 0.72rem;
            color: rgba(165,160,220,0.8);
            margin-top: 2px;
        }

        /* ---- Heading ---- */
        .card-heading {
            margin-bottom: 28px;
        }

        .card-heading h2 {
            margin: 0;
            font-size: 1.6rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.01em;
        }

        .card-heading p {
            margin: 6px 0 0;
            font-size: 0.85rem;
            color: rgba(180,170,240,0.75);
        }

        /* ---- Divider line ---- */
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(99,102,241,0.5), transparent);
            margin: 0 0 28px;
        }

        /* ---- Form Fields ---- */
        .field-group {
            margin-bottom: 18px;
        }

        .field-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: rgba(200,195,255,0.9);
            margin-bottom: 7px;
            letter-spacing: 0.03em;
        }

        .field-group input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            color: #fff;
            font-family: 'Tajawal', sans-serif;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.25s ease;
            direction: rtl;
        }

        .field-group input::placeholder {
            color: rgba(160,155,210,0.5);
        }

        .field-group input:focus {
            border-color: rgba(99,102,241,0.7);
            background: rgba(99,102,241,0.1);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15), 0 0 20px rgba(99,102,241,0.1);
        }

        /* ---- Error messages ---- */
        .field-error {
            font-size: 0.75rem;
            color: #f87171;
            margin-top: 5px;
        }

        /* ---- Submit Button ---- */
        .btn-register {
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
            letter-spacing: 0.02em;
            box-shadow: 0 4px 20px rgba(99,102,241,0.45);
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
            margin-top: 8px;
        }

        .btn-register::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.25s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(99,102,241,0.6);
        }

        .btn-register:hover::before { opacity: 1; }

        .btn-register:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px rgba(99,102,241,0.4);
        }

        /* ---- Login link ---- */
        .login-link-wrap {
            text-align: center;
            margin-top: 20px;
        }

        .login-link-wrap a {
            font-size: 0.85rem;
            color: rgba(165,160,220,0.8);
            text-decoration: none;
            transition: color 0.2s;
        }

        .login-link-wrap a:hover {
            color: #a5b4fc;
        }

        .login-link-wrap a span {
            color: #818cf8;
            font-weight: 600;
        }

        /* ---- Footer ---- */
        .card-footer {
            text-align: center;
            margin-top: 28px;
            font-size: 0.7rem;
            color: rgba(130,120,180,0.6);
        }

        /* ---- Page wrapper ---- */
        .page-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
            position: relative;
            z-index: 1;
        }
    </style>

    {{-- Animated Background --}}
    <div class="register-bg">
        <div class="blob-mid"></div>
        <div class="particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
    </div>

    {{-- Page Content --}}
    <div class="page-wrapper">
        <div class="glass-card">

            {{-- Logo --}}
            <div class="logo-wrap">
                <div class="logo-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2m-2 0h-2M9 7h1m-1 4h1m4-4h1m-1 4h1M9 15h6"/>
                    </svg>
                </div>
                <div class="logo-text">
                    <h1>السكن الجامعي</h1>
                    <p>نظام إدارة ذكي ومتكامل</p>
                </div>
            </div>

            {{-- Heading --}}
            <div class="card-heading">
                <h2>إنشاء حساب جديد</h2>
                <p>انضم إلينا لتستفيد من خدمات السكن الجامعي</p>
            </div>

            <div class="divider"></div>

            {{-- Form --}}
            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Name --}}
                <div class="field-group">
                    <label for="name">الاسم الكامل</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="أدخل اسمك الكامل"
                        required
                        autofocus
                        autocomplete="name"
                    />
                    @error('name')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="field-group">
                    <label for="email">البريد الإلكتروني</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="example@university.edu"
                        required
                        autocomplete="username"
                    />
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="field-group">
                    <label for="password">كلمة المرور</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        autocomplete="new-password"
                    />
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="field-group">
                    <label for="password_confirmation">تأكيد كلمة المرور</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="••••••••"
                        required
                        autocomplete="new-password"
                    />
                    @error('password_confirmation')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-register">
                    إنشاء الحساب
                </button>
            </form>

            {{-- Login link --}}
            <div class="login-link-wrap">
                <a href="{{ route('login') }}">
                    لديك حساب بالفعل؟ <span>سجّل الدخول</span>
                </a>
            </div>

            {{-- Footer --}}
            <div class="card-footer">
                &copy; {{ date('Y') }} نظام إدارة السكن الجامعي الذكي. جميع الحقوق محفوظة.
            </div>

        </div>
    </div>
</x-guest-layout>









{{--



<x-guest-layout>
    <div>

        <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-3xl shadow-xl border border-gray-100">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-100 text-emerald-600 rounded-2xl mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-extrabold text-gray-900">إنشاء حساب جديد</h2>
                <p class="mt-2 text-sm text-gray-600">انضم إلينا الآن لتستفيد من خدمات السكن الجامعي</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-6">
                @csrf

                <div>
                    <x-input-label for="name" class="text-gray-700 font-bold mb-1" :value="__('الاسم الكامل')" />
                    <x-text-input id="name" class="block mt-1 w-full border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl shadow-sm transition-all"
                                 type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="أدخل اسمك الثلاثي" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs" />
                </div>

                <div class="mt-4">
                    <x-input-label for="email" class="text-gray-700 font-bold mb-1" :value="__('البريد الإلكتروني')" />
                    <x-text-input id="email" class="block mt-1 w-full border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl shadow-sm transition-all"
                                 type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="name@example.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
                </div>

                <div class="mt-4">
                    <x-input-label for="password" class="text-gray-700 font-bold mb-1" :value="__('كلمة المرور')" />
                    <x-text-input id="password" class="block mt-1 w-full border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl shadow-sm transition-all"
                                    type="password"
                                    name="password"
                                    required autocomplete="new-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
                </div>

                <div class="mt-4">
                    <x-input-label for="password_confirmation" class="text-gray-700 font-bold mb-1" :value="__('تأكيد كلمة المرور')" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl shadow-sm transition-all"
                                    type="password"
                                    name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs" />
                </div>

                <div class="flex flex-col space-y-4 items-center justify-end mt-6">
                    <x-primary-button class="w-full justify-center py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-lg shadow-emerald-200 transition-all active:scale-95 text-lg">
                        {{ __('إنشاء الحساب') }}
                    </x-primary-button>

                    <a class="text-sm text-gray-500 hover:text-emerald-600 transition-colors text-decoration-none" href="{{ route('login') }}">
                        {{ __('لديك حساب بالفعل؟ سجل الدخول الآن') }}
                    </a>
                </div>
            </form>
        </div>

        <p class="mt-8 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} نظام إدارة السكن الجامعي الذكي. جميع الحقوق محفوظة.
        </p>
    </div>
</x-guest-layout> --}}
