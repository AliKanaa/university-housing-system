
<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap');
        :root{--primary:#6366f1;--accent:#8b5cf6;--primary-light:#818cf8;--bg-deep:#0f0c29;--bg-mid:#302b63;--bg-low:#24243e;--glass-bg:rgba(255,255,255,.055);--glass-border:rgba(255,255,255,.11);--text-primary:#ffffff;--text-muted:rgba(180,170,240,.75);--text-dim:rgba(150,140,210,.5);--error:#f87171}
        .pc-page *{box-sizing:border-box}
        .pc-bg{position:fixed;inset:0;z-index:0;background:linear-gradient(135deg,var(--bg-deep) 0%,var(--bg-mid) 55%,var(--bg-low) 100%);overflow:hidden}
        .pc-blob{position:absolute;border-radius:50%;pointer-events:none}
        .pc-blob-1{width:640px;height:640px;background:radial-gradient(circle,rgba(99,102,241,.30) 0%,transparent 70%);top:-200px;right:-180px;animation:blob-drift 9s ease-in-out infinite}
        .pc-blob-2{width:480px;height:480px;background:radial-gradient(circle,rgba(139,92,246,.22) 0%,transparent 70%);bottom:-120px;left:-100px;animation:blob-drift 12s ease-in-out infinite reverse}
        .pc-blob-3{width:320px;height:320px;background:radial-gradient(circle,rgba(79,70,229,.18) 0%,transparent 70%);top:45%;left:38%;animation:blob-drift 15s ease-in-out infinite 3s}
        @keyframes blob-drift{0%,100%{transform:translate(0,0) scale(1)}33%{transform:translate(30px,-25px) scale(1.12)}66%{transform:translate(-20px,30px) scale(.92)}}
        .pc-particles{position:absolute;inset:0;pointer-events:none}
        .pc-p{position:absolute;border-radius:50%;background:rgba(165,150,255,.55);animation:pc-float linear infinite}
        .pc-p:nth-child(1){width:3px;height:3px;left:8%;animation-duration:13s;animation-delay:0s}
        .pc-p:nth-child(2){width:5px;height:5px;left:22%;background:rgba(199,180,255,.45);animation-duration:16s;animation-delay:2s}
        .pc-p:nth-child(3){width:3px;height:3px;left:38%;animation-duration:11s;animation-delay:5s}
        .pc-p:nth-child(4){width:2px;height:2px;left:55%;animation-duration:14s;animation-delay:1s}
        .pc-p:nth-child(5){width:5px;height:5px;left:70%;background:rgba(129,140,248,.4);animation-duration:10s;animation-delay:3s}
        .pc-p:nth-child(6){width:3px;height:3px;left:85%;animation-duration:12s;animation-delay:4s}
        @keyframes pc-float{0%{transform:translateY(105vh) rotate(0);opacity:0}8%{opacity:1}92%{opacity:1}100%{transform:translateY(-8vh) rotate(360deg);opacity:0}}
        .pc-page{position:relative;z-index:10;font-family:'Tajawal',sans-serif;direction:rtl;min-height:100vh;padding:48px 20px 60px;display:flex;flex-direction:column;align-items:center}
        .pc-header{width:100%;max-width:600px;margin-bottom:24px;animation:slide-down .6s cubic-bezier(.22,1,.36,1) both}
        .pc-header .eyebrow{font-size:.75rem;font-weight:600;color:var(--primary-light);letter-spacing:.1em;text-transform:uppercase;margin-bottom:6px;opacity:.8}
        .pc-header h1{font-size:1.65rem;font-weight:800;color:var(--text-primary);margin:0}
        .pc-header p{font-size:.85rem;color:var(--text-muted);margin-top:5px}
        @keyframes slide-down{from{opacity:0;transform:translateY(-18px)}to{opacity:1;transform:translateY(0)}}
        .pc-card{width:100%;max-width:600px;background:var(--glass-bg);backdrop-filter:blur(26px) saturate(160%);-webkit-backdrop-filter:blur(26px) saturate(160%);border:1px solid var(--glass-border);border-radius:26px;overflow:hidden;box-shadow:0 24px 64px rgba(0,0,0,.45),0 0 0 1px rgba(99,102,241,.13) inset,0 1px 0 rgba(255,255,255,.12) inset;animation:card-rise .7s cubic-bezier(.22,1,.36,1) .1s both}
        @keyframes card-rise{from{opacity:0;transform:translateY(36px) scale(.97)}to{opacity:1;transform:translateY(0) scale(1)}}
        .pc-card-header{padding:28px 36px 24px;background:linear-gradient(135deg,rgba(99,102,241,.18) 0%,rgba(139,92,246,.12) 100%);border-bottom:1px solid rgba(255,255,255,.07);display:flex;align-items:center;gap:16px}
        .pc-card-icon{width:52px;height:52px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:14px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 18px rgba(99,102,241,.45);flex-shrink:0}
        .pc-card-icon svg{width:26px;height:26px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .pc-card-title h2{font-size:1.1rem;font-weight:800;color:#fff;margin:0}
        .pc-card-title p{font-size:.78rem;color:var(--text-muted);margin-top:3px}
        .pc-form-body{padding:32px 36px 24px;display:flex;flex-direction:column;gap:24px}
        .pc-field{display:flex;flex-direction:column;gap:8px}
        .pc-field label{font-size:.8rem;font-weight:600;color:rgba(200,195,255,.88);letter-spacing:.025em;display:flex;align-items:center;gap:4px}
        .pc-field label .req{color:var(--error);font-size:.85em}
        .pc-select-wrap{position:relative}
        .pc-select{width:100%;padding:12px 16px 12px 36px;background:rgba(255,255,255,.065);border:1px solid rgba(255,255,255,.1);border-radius:11px;color:var(--text-primary);font-family:'Tajawal',sans-serif;font-size:.92rem;outline:none;transition:border-color .22s,background .22s,box-shadow .22s;direction:rtl;appearance:none;-webkit-appearance:none}
        .pc-select:focus{border-color:rgba(99,102,241,.65);background:rgba(99,102,241,.09);box-shadow:0 0 0 3px rgba(99,102,241,.14)}
        .pc-select-wrap::after{content:'';position:absolute;left:14px;top:50%;transform:translateY(-50%);width:0;height:0;border-right:5px solid transparent;border-left:5px solid transparent;border-top:5px solid rgba(165,160,220,.5);pointer-events:none}
        .pc-select option{background:#1e1b4b;color:#e0e0ff}
        .pc-hint{font-size:.75rem;color:var(--text-dim);display:flex;align-items:center;gap:6px}
        .pc-hint svg{width:13px;height:13px;stroke:var(--primary-light);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}
        .pc-divider{height:1px;background:linear-gradient(90deg,transparent,rgba(99,102,241,.3),transparent)}
        .pc-form-footer{padding:20px 36px 30px;display:flex;justify-content:flex-end}
        .pc-btn{display:inline-flex;align-items:center;gap:9px;padding:13px 38px;background:linear-gradient(135deg,var(--primary) 0%,var(--accent) 100%);border:none;border-radius:12px;color:#fff;font-family:'Tajawal',sans-serif;font-size:1rem;font-weight:700;cursor:pointer;letter-spacing:.03em;box-shadow:0 4px 20px rgba(99,102,241,.42);transition:transform .22s,box-shadow .22s;position:relative;overflow:hidden}
        .pc-btn::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,.14) 0%,transparent 60%);opacity:0;transition:opacity .22s}
        .pc-btn:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(99,102,241,.58)}
        .pc-btn:hover::before{opacity:1}
        .pc-btn:active{transform:translateY(0)}
        .pc-btn svg{width:17px;height:17px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
    </style>

    <div class="pc-bg">
        <div class="pc-blob pc-blob-1"></div>
        <div class="pc-blob pc-blob-2"></div>
        <div class="pc-blob pc-blob-3"></div>
        <div class="pc-particles">
            <div class="pc-p"></div><div class="pc-p"></div><div class="pc-p"></div>
            <div class="pc-p"></div><div class="pc-p"></div><div class="pc-p"></div>
        </div>
    </div>

    <div class="pc-page">

        <div class="pc-header">
            <div class="eyebrow">منظومة السكن الجامعي</div>
            <h1>طلب حجز سكن جامعي</h1>
            <p>اختر المبنى المناسب لتقديم طلب الحجز</p>
        </div>

        <div class="pc-card">

            <div class="pc-card-header">
                <div class="pc-card-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                </div>
                <div class="pc-card-title">
                    <h2>نموذج طلب الحجز</h2>
                    <p>سيتم مراجعة طلبك من قِبل الإدارة</p>
                </div>
            </div>

            <form method="POST" action="{{ route('booking.store') }}">
                @csrf

                <div class="pc-form-body">

                    <div class="pc-field">
                        <label for="building_id">
                            المبنى <span class="req">*</span>
                        </label>
                        <div class="pc-select-wrap">
                            <select id="building_id" name="building_id" class="pc-select" required>
                                <option value="">-- اختر المبنى --</option>
                                @foreach($buildings as $building)
                                    <option value="{{ $building->id }}">
                                        مبنى {{ $building->number }} - {{ $building->description }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <span class="pc-hint">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            اختر المبنى الذي ترغب في السكن فيه
                        </span>
                    </div>

                </div>

                <div class="pc-divider"></div>

                <div class="pc-form-footer">
                    <button type="submit" class="pc-btn">
                        <svg viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        إرسال الطلب
                    </button>
                </div>

            </form>

        </div>
    </div>

</x-app-layout>
