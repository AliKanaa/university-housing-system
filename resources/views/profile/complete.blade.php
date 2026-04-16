<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap');

        /* ============================================================
           CSS VARIABLES — change here to retheme everything at once
        ============================================================ */
        :root {
            --primary:       #6366f1;
            --primary-dark:  #4f46e5;
            --primary-light: #818cf8;
            --accent:        #8b5cf6;
            --bg-deep:       #0f0c29;
            --bg-mid:        #302b63;
            --bg-low:        #24243e;
            --glass-bg:      rgba(255,255,255,0.055);
            --glass-border:  rgba(255,255,255,0.11);
            --text-primary:  #ffffff;
            --text-muted:    rgba(180,170,240,0.75);
            --text-dim:      rgba(150,140,210,0.5);
            --error:         #f87171;
        }

        /* ---- Reset scoped to our page ---- */
        .pc-page * { box-sizing: border-box; }

        /* ---- Full-page painted background ---- */
        .pc-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background: linear-gradient(135deg, var(--bg-deep) 0%, var(--bg-mid) 55%, var(--bg-low) 100%);
            overflow: hidden;
        }

        /* Ambient blobs */
        .pc-blob {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .pc-blob-1 {
            width: 640px; height: 640px;
            background: radial-gradient(circle, rgba(99,102,241,.30) 0%, transparent 70%);
            top: -200px; right: -180px;
            animation: blob-drift 9s ease-in-out infinite;
        }

        .pc-blob-2 {
            width: 480px; height: 480px;
            background: radial-gradient(circle, rgba(139,92,246,.22) 0%, transparent 70%);
            bottom: -120px; left: -100px;
            animation: blob-drift 12s ease-in-out infinite reverse;
        }

        .pc-blob-3 {
            width: 320px; height: 320px;
            background: radial-gradient(circle, rgba(79,70,229,.18) 0%, transparent 70%);
            top: 45%; left: 38%;
            animation: blob-drift 15s ease-in-out infinite 3s;
        }

        @keyframes blob-drift {
            0%,100% { transform: translate(0,0) scale(1); }
            33%      { transform: translate(30px,-25px) scale(1.12); }
            66%      { transform: translate(-20px,30px) scale(.92); }
        }

        /* Floating particles */
        .pc-particles { position: absolute; inset: 0; pointer-events: none; }
        .pc-p {
            position: absolute;
            border-radius: 50%;
            background: rgba(165,150,255,.55);
            animation: pc-float linear infinite;
        }
        .pc-p:nth-child(1){width:3px;height:3px;left:8%; animation-duration:13s;animation-delay:0s}
        .pc-p:nth-child(2){width:5px;height:5px;left:22%;background:rgba(199,180,255,.45);animation-duration:16s;animation-delay:2s}
        .pc-p:nth-child(3){width:3px;height:3px;left:38%;animation-duration:11s;animation-delay:5s}
        .pc-p:nth-child(4){width:2px;height:2px;left:55%;animation-duration:14s;animation-delay:1s}
        .pc-p:nth-child(5){width:5px;height:5px;left:70%;background:rgba(129,140,248,.4);animation-duration:10s;animation-delay:3s}
        .pc-p:nth-child(6){width:3px;height:3px;left:85%;animation-duration:12s;animation-delay:4s}
        .pc-p:nth-child(7){width:4px;height:4px;left:93%;animation-duration:17s;animation-delay:6s}

        @keyframes pc-float {
            0%   { transform:translateY(105vh) rotate(0);   opacity:0 }
            8%   { opacity:1 }
            92%  { opacity:1 }
            100% { transform:translateY(-8vh)  rotate(360deg); opacity:0 }
        }

        /* ---- Scrollable content layer ---- */
        .pc-page {
            position: relative;
            z-index: 10;
            font-family: 'Tajawal', sans-serif;
            direction: rtl;
            min-height: 100vh;
            padding: 48px 20px 60px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* ---- Page title area ---- */
        .pc-header {
            width: 100%;
            max-width: 760px;
            margin-bottom: 24px;
            animation: slide-down .6s cubic-bezier(.22,1,.36,1) both;
        }

        .pc-header .eyebrow {
            font-size: .75rem;
            font-weight: 600;
            color: var(--primary-light);
            letter-spacing: .1em;
            text-transform: uppercase;
            margin-bottom: 6px;
            opacity: .8;
        }

        .pc-header h1 {
            font-size: 1.65rem;
            font-weight: 800;
            color: var(--text-primary);
            margin: 0;
        }

        .pc-header p {
            font-size: .85rem;
            color: var(--text-muted);
            margin-top: 5px;
        }

        @keyframes slide-down {
            from { opacity:0; transform:translateY(-18px) }
            to   { opacity:1; transform:translateY(0) }
        }

        /* ---- Main glass card ---- */
        .pc-card {
            width: 100%;
            max-width: 760px;
            background: var(--glass-bg);
            backdrop-filter: blur(26px) saturate(160%);
            -webkit-backdrop-filter: blur(26px) saturate(160%);
            border: 1px solid var(--glass-border);
            border-radius: 26px;
            overflow: hidden;
            box-shadow:
                0 24px 64px rgba(0,0,0,.45),
                0 0 0 1px rgba(99,102,241,.13) inset,
                0 1px 0   rgba(255,255,255,.12) inset;
            animation: card-rise .7s cubic-bezier(.22,1,.36,1) .1s both;
        }

        @keyframes card-rise {
            from { opacity:0; transform:translateY(36px) scale(.97) }
            to   { opacity:1; transform:translateY(0)    scale(1) }
        }

        /* ---- Steps header ---- */
        .pc-steps {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            padding: 24px 36px 0;
            background: rgba(0,0,0,.12);
            border-bottom: 1px solid rgba(255,255,255,.06);
            padding-bottom: 20px;
            gap: 0;
        }

        .pc-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 7px;
            flex: 1;
            position: relative;
        }

        /* connector line between steps */
        .pc-step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 18px;
            left: calc(-50% + 14px);
            right: calc(50% + 14px);
            height: 1px;
            background: rgba(255,255,255,.08);
        }

        .pc-step.active:not(:last-child)::after {
            background: linear-gradient(90deg, rgba(99,102,241,.5), rgba(255,255,255,.06));
        }

        .pc-step-num {
            width: 36px; height: 36px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .8rem;
            font-weight: 800;
            position: relative;
            z-index: 1;
            transition: all .3s ease;
        }

        .pc-step.active .pc-step-num {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: #fff;
            box-shadow: 0 0 0 4px rgba(99,102,241,.2), 0 4px 14px rgba(99,102,241,.45);
        }

        .pc-step.pending .pc-step-num {
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            color: rgba(165,160,220,.35);
        }

        .pc-step-label {
            font-size: .68rem;
            font-weight: 600;
            white-space: nowrap;
            color: var(--text-dim);
        }

        .pc-step.active .pc-step-label {
            color: var(--primary-light);
        }

        /* ---- Progress bar band ---- */
        .pc-progress-band {
            padding: 14px 36px 16px;
            background: rgba(0,0,0,.08);
            border-bottom: 1px solid rgba(255,255,255,.05);
        }

        .pc-progress-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .pc-badge {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: #fff;
            font-size: .7rem;
            font-weight: 700;
            padding: 3px 12px;
            border-radius: 20px;
            letter-spacing: .03em;
        }

        .pc-pct {
            font-size: .75rem;
            color: var(--text-dim);
        }

        .pc-track {
            width: 100%;
            height: 5px;
            background: rgba(255,255,255,.07);
            border-radius: 10px;
            overflow: hidden;
        }

        .pc-fill {
            height: 100%;
            width: 25%;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(99,102,241,.5);
            position: relative;
            overflow: hidden;
        }

        .pc-fill::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
            animation: shimmer 2.2s linear infinite;
        }

        @keyframes shimmer {
            from { transform:translateX(-100%) }
            to   { transform:translateX(200%) }
        }

        /* ---- Form body ---- */
        .pc-form-body {
            padding: 32px 36px 24px;
        }

        .pc-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 28px;
        }

        .pc-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .pc-field.full { grid-column: 1 / -1; }

        .pc-field label {
            font-size: .8rem;
            font-weight: 600;
            color: rgba(200,195,255,.88);
            letter-spacing: .025em;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .pc-field label .req { color: var(--error); font-size: .85em; }

        /* shared input/select style */
        .pc-input,
        .pc-select {
            padding: 11px 15px;
            background: rgba(255,255,255,.065);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 11px;
            color: var(--text-primary);
            font-family: 'Tajawal', sans-serif;
            font-size: .9rem;
            outline: none;
            transition: border-color .22s, background .22s, box-shadow .22s;
            direction: rtl;
            width: 100%;
        }

        .pc-input::placeholder { color: rgba(155,150,205,.38); }

        .pc-input:focus,
        .pc-select:focus {
            border-color: rgba(99,102,241,.65);
            background: rgba(99,102,241,.09);
            box-shadow: 0 0 0 3px rgba(99,102,241,.14);
        }

        /* Select: remove native arrow, add custom */
        .pc-select-wrap { position: relative; }

        .pc-select {
            appearance: none;
            -webkit-appearance: none;
            padding-left: 36px; /* room for arrow */
        }

        .pc-select-wrap::after {
            content: '';
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 0; height: 0;
            border-right: 5px solid transparent;
            border-left:  5px solid transparent;
            border-top:   5px solid rgba(165,160,220,.5);
            pointer-events: none;
        }

        .pc-select option {
            background: #1e1b4b;
            color: #e0e0ff;
        }

        /* Error text */
        .pc-error {
            font-size: .74rem;
            color: var(--error);
            margin-top: 3px;
        }

        /* ---- Form footer / actions ---- */
        .pc-form-footer {
            padding: 18px 36px 28px;
            border-top: 1px solid rgba(255,255,255,.055);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .pc-hint {
            font-size: .73rem;
            color: var(--text-dim);
        }

        .pc-hint .req { color: var(--error); }

        .pc-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 12px 34px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-family: 'Tajawal', sans-serif;
            font-size: .95rem;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: .03em;
            box-shadow: 0 4px 20px rgba(99,102,241,.42);
            transition: transform .22s, box-shadow .22s;
            position: relative;
            overflow: hidden;
        }

        .pc-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,.14) 0%, transparent 60%);
            opacity: 0;
            transition: opacity .22s;
        }

        .pc-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(99,102,241,.58);
        }

        .pc-btn:hover::before { opacity: 1; }
        .pc-btn:active { transform: translateY(0); }

        .pc-btn svg {
            width: 16px; height: 16px;
            stroke: #fff; fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            transform: rotate(180deg); /* flip arrow to point left (RTL) */
        }
    </style>

    {{-- ===== Animated Background (outside card flow) ===== --}}
    <div class="pc-bg">
        <div class="pc-blob pc-blob-1"></div>
        <div class="pc-blob pc-blob-2"></div>
        <div class="pc-blob pc-blob-3"></div>
        <div class="pc-particles">
            <div class="pc-p"></div><div class="pc-p"></div><div class="pc-p"></div>
            <div class="pc-p"></div><div class="pc-p"></div><div class="pc-p"></div>
            <div class="pc-p"></div>
        </div>
    </div>

    {{-- ===== Page content ===== --}}
    <div class="pc-page">

        {{-- Page heading --}}
        <div class="pc-header">
            <div class="eyebrow">إعداد الملف الشخصي</div>
            <h1>أدخال البيانات الشخصية</h1>
            <p>يرجى تعبئة جميع الحقول لإتمام التسجيل في منظومة السكن الجامعي</p>
        </div>

        {{-- Card --}}
        <div class="pc-card">

            {{-- Steps --}}
            <div class="pc-steps">
                <div class="pc-step active">
                    <div class="pc-step-num">1</div>
                    <span class="pc-step-label">البيانات الشخصية</span>
                </div>
                <div class="pc-step pending">
                    <div class="pc-step-num">2</div>
                    <span class="pc-step-label">بيانات السكن</span>
                </div>
                <div class="pc-step pending">
                    <div class="pc-step-num">3</div>
                    <span class="pc-step-label">المستندات</span>
                </div>
                <div class="pc-step pending">
                    <div class="pc-step-num">4</div>
                    <span class="pc-step-label">المراجعة</span>
                </div>
            </div>

            {{-- Progress --}}
            <div class="pc-progress-band">
                <div class="pc-progress-meta">
                    <span class="pc-badge">الخطوة 1 من 4</span>
                    <span class="pc-pct">25% مكتمل</span>
                </div>
                <div class="pc-track"><div class="pc-fill"></div></div>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('profile.complete.store') }}">
                @csrf

                <div class="pc-form-body">
                    <div class="pc-grid">

                        {{-- الرقم الوطني --}}
                        <div class="pc-field">
                            <label for="nationalityID">
                                الرقم الوطني / رقم الهوية <span class="req">*</span>
                            </label>
                            <input
                                id="nationalityID"
                                class="pc-input"
                                type="text"
                                name="nationalityID"
                                value="{{ old('nationalityID') }}"
                                placeholder="أدخل الرقم الوطني"
                                required
                            />
                            @error('nationalityID')
                                <p class="pc-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- رقم الهاتف --}}
                        <div class="pc-field">
                            <label for="phone">
                                رقم الهاتف <span class="req">*</span>
                            </label>
                            <input
                                id="phone"
                                class="pc-input"
                                type="text"
                                name="phone"
                                value="{{ old('phone') }}"
                                placeholder="مثال: 0912345678"
                                required
                            />
                            @error('phone')
                                <p class="pc-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- الجنس --}}
                        <div class="pc-field">
                            <label for="gender">الجنس <span class="req">*</span></label>
                            <div class="pc-select-wrap">
                                <select id="gender" name="gender" class="pc-select" required>
                                    <option value="">-- اختر الجنس --</option>
                                    <option value="male"   {{ old('gender') == 'male'   ? 'selected' : '' }}>ذكر</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                                </select>
                            </div>
                            @error('gender')
                                <p class="pc-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- الحالة الاجتماعية --}}
                        <div class="pc-field">
                            <label for="maritd_status">الحالة الاجتماعية <span class="req">*</span></label>
                            <div class="pc-select-wrap">
                                <select id="maritd_status" name="maritd_status" class="pc-select" required>
                                    <option value="">-- اختر الحالة --</option>
                                    <option value="single"  {{ old('maritd_status') == 'single'  ? 'selected' : '' }}>أعزب</option>
                                    <option value="married" {{ old('maritd_status') == 'married' ? 'selected' : '' }}>متزوج</option>
                                </select>
                            </div>
                            @error('maritd_status')
                                <p class="pc-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- الكلية --}}
                        <div class="pc-field full">
                            <label for="faculty">الكلية <span class="req">*</span></label>
                            <div class="pc-select-wrap">
                                <select id="faculty" name="faculty" class="pc-select" required>
                                    <option value="">-- اختر الكلية --</option>
                                    <option value="informatics engineering">هندسة المعلوماتية</option>
                                    <option value="technical engineering">الهندسة التقنية</option>
                                    <option value="architecture">الهندسة المعمارية</option>
                                    <option value="electrical and electronic">الهندسة الكهربائية والإلكترونية</option>
                                    <option value="mechanical engineering">الهندسة الميكانيكية</option>
                                    <option value="agricultural engineering">الهندسة الزراعية</option>
                                    <option value="medicine">الطب البشري</option>
                                    <option value="pharmacy">الصيدلة</option>
                                    <option value="dentistry">طب الأسنان</option>
                                    <option value="nursing">التمريض</option>
                                    <option value="chemistry">الكيمياء</option>
                                    <option value="mathematics">الرياضيات</option>
                                    <option value="physics">الفيزياء</option>
                                    <option value="economics">الاقتصاد</option>
                                    <option value="arts">الآداب والعلوم الإنسانية</option>
                                    <option value="tourism">كلية السياحة</option>
                                    <option value="sharia">كلية الشريعة</option>
                                    <option value="fine_arts">كلية الفنون الجميلة</option>
                                    <option value="psychology">الإرشاد النفسي</option>
                                    <option value="arabic_literature">اللغة العربية وآدابها</option>
                                    <option value="english_literature">اللغة الإنجليزية وآدابها</option>
                                    <option value="french_literature">اللغة الفرنسية وآدابها</option>
                                    <option value="other_languages">اللغات الأجنبية الأخرى</option>
                                    <option value="history">التاريخ</option>
                                    <option value="geography">الجغرافيا</option>
                                    <option value="philosophy">الفلسفة</option>
                                    <option value="sociology">علم الاجتماع</option>
                                    <option value="archaeology">علم الآثار والمتاحف</option>
                                </select>
                            </div>
                            @error('faculty')
                                <p class="pc-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- نوع المستخدم --}}
                        <div class="pc-field full">
                            <label for="usertype_id">نوع المستخدم <span class="req">*</span></label>
                            <div class="pc-select-wrap">
                                <select id="usertype_id" name="usertype_id" class="pc-select" required>
                                    <option value="">-- اختر نوع المستخدم --</option>
                                    @foreach($userTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('usertype_id') == $type->id ? 'selected' : '' }}>
                                            @if($type->name == 'student')   طالب
                                            @elseif($type->name == 'employee') موظف
                                            @elseif($type->name == 'doctor')   دكتور
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('usertype_id')
                                <p class="pc-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>{{-- /pc-grid --}}
                </div>{{-- /pc-form-body --}}

                {{-- Actions --}}
                <div class="pc-form-footer">
                    <span class="pc-hint"><span class="req">*</span> الحقول المطلوبة</span>
                    <button type="submit" class="pc-btn">
                        التالي
                        <svg viewBox="0 0 24 24">
                            <polyline points="15 18 9 12 15 6"/>
                        </svg>
                    </button>
                </div>

            </form>

        </div>{{-- /pc-card --}}
    </div>{{-- /pc-page --}}

</x-app-layout>
