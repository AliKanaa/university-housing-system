<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap');
        :root{--primary:#6366f1;--accent:#8b5cf6;--primary-light:#818cf8;--bg-deep:#0f0c29;--bg-mid:#302b63;--bg-low:#24243e;--glass-bg:rgba(255,255,255,.055);--glass-border:rgba(255,255,255,.11);--text-primary:#ffffff;--text-muted:rgba(180,170,240,.75);--text-dim:rgba(150,140,210,.5);--error:#f87171;--success:#34d399}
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

        /* header */
        .pc-header{width:100%;max-width:720px;margin-bottom:24px;animation:slide-down .6s cubic-bezier(.22,1,.36,1) both}
        .pc-header .eyebrow{font-size:.75rem;font-weight:600;color:var(--primary-light);letter-spacing:.1em;text-transform:uppercase;margin-bottom:6px;opacity:.8}
        .pc-header h1{font-size:1.65rem;font-weight:800;color:var(--text-primary);margin:0}
        .pc-header p{font-size:.85rem;color:var(--text-muted);margin-top:5px}
        @keyframes slide-down{from{opacity:0;transform:translateY(-18px)}to{opacity:1;transform:translateY(0)}}

        /* error alert */
        .pc-alert-error{width:100%;max-width:720px;background:rgba(248,113,113,.1);border:1px solid rgba(248,113,113,.3);border-right:3px solid var(--error);border-radius:12px;padding:14px 18px;margin-bottom:20px;font-size:.85rem;color:#fca5a5;display:flex;align-items:center;gap:10px;animation:slide-down .5s cubic-bezier(.22,1,.36,1) both}
        .pc-alert-error svg{width:16px;height:16px;stroke:#f87171;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}

        /* uploaded docs card */
        .pc-uploaded-card{width:100%;max-width:720px;background:var(--glass-bg);backdrop-filter:blur(26px) saturate(160%);-webkit-backdrop-filter:blur(26px) saturate(160%);border:1px solid var(--glass-border);border-radius:20px;overflow:hidden;margin-bottom:20px;box-shadow:0 12px 40px rgba(0,0,0,.35);animation:card-rise .6s cubic-bezier(.22,1,.36,1) both}
        .pc-uploaded-header{padding:18px 28px;background:rgba(52,211,153,.07);border-bottom:1px solid rgba(52,211,153,.15);display:flex;align-items:center;gap:10px}
        .pc-uploaded-header svg{width:18px;height:18px;stroke:var(--success);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .pc-uploaded-header span{font-size:.9rem;font-weight:700;color:var(--success)}
        .pc-uploaded-list{padding:16px 28px;display:flex;flex-direction:column;gap:10px}
        .pc-doc-row{display:flex;align-items:center;justify-content:space-between;padding:12px 16px;background:rgba(52,211,153,.06);border:1px solid rgba(52,211,153,.15);border-radius:10px}
        .pc-doc-row-info{display:flex;align-items:center;gap:10px}
        .pc-doc-row-info svg{width:15px;height:15px;stroke:var(--success);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .pc-doc-row-info span{font-size:.85rem;color:rgba(200,240,220,.85)}
        .pc-btn-delete{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;background:rgba(248,113,113,.1);border:1px solid rgba(248,113,113,.25);border-radius:8px;color:#fca5a5;font-family:'Tajawal',sans-serif;font-size:.75rem;font-weight:700;cursor:pointer;transition:background .2s,border-color .2s}
        .pc-btn-delete:hover{background:rgba(248,113,113,.2);border-color:rgba(248,113,113,.45)}
        .pc-btn-delete svg{width:12px;height:12px;stroke:currentColor;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}

        /* main card */
        .pc-card{width:100%;max-width:720px;background:var(--glass-bg);backdrop-filter:blur(26px) saturate(160%);-webkit-backdrop-filter:blur(26px) saturate(160%);border:1px solid var(--glass-border);border-radius:26px;overflow:hidden;box-shadow:0 24px 64px rgba(0,0,0,.45),0 0 0 1px rgba(99,102,241,.13) inset,0 1px 0 rgba(255,255,255,.12) inset;animation:card-rise .7s cubic-bezier(.22,1,.36,1) .1s both}
        @keyframes card-rise{from{opacity:0;transform:translateY(36px) scale(.97)}to{opacity:1;transform:translateY(0) scale(1)}}

        /* steps */
        .pc-steps{display:flex;align-items:flex-start;justify-content:space-between;padding:24px 36px 20px;background:rgba(0,0,0,.12);border-bottom:1px solid rgba(255,255,255,.06)}
        .pc-step{display:flex;flex-direction:column;align-items:center;gap:7px;flex:1;position:relative}
        .pc-step:not(:last-child)::after{content:'';position:absolute;top:18px;left:calc(-50% + 14px);right:calc(50% + 14px);height:1px;background:rgba(255,255,255,.08)}
        .pc-step.done:not(:last-child)::after,.pc-step.active:not(:last-child)::after{background:linear-gradient(90deg,rgba(99,102,241,.6),rgba(99,102,241,.15))}
        .pc-step-num{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:800;position:relative;z-index:1}
        .pc-step.active .pc-step-num{background:linear-gradient(135deg,var(--primary),var(--accent));color:#fff;box-shadow:0 0 0 4px rgba(99,102,241,.2),0 4px 14px rgba(99,102,241,.45)}
        .pc-step.done .pc-step-num{background:rgba(99,102,241,.25);border:1px solid rgba(99,102,241,.4);color:var(--primary-light)}
        .pc-step.pending .pc-step-num{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);color:rgba(165,160,220,.35)}
        .pc-step-label{font-size:.68rem;font-weight:600;white-space:nowrap;color:var(--text-dim)}
        .pc-step.active .pc-step-label{color:var(--primary-light)}
        .pc-step.done  .pc-step-label{color:rgba(129,140,248,.65)}

        /* progress */
        .pc-progress-band{padding:14px 36px 16px;background:rgba(0,0,0,.08);border-bottom:1px solid rgba(255,255,255,.05)}
        .pc-progress-meta{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px}
        .pc-badge{background:linear-gradient(135deg,var(--primary),var(--accent));color:#fff;font-size:.7rem;font-weight:700;padding:3px 12px;border-radius:20px;letter-spacing:.03em}
        .pc-pct{font-size:.75rem;color:var(--text-dim)}
        .pc-track{width:100%;height:5px;background:rgba(255,255,255,.07);border-radius:10px;overflow:hidden}
        .pc-fill{height:100%;width:75%;background:linear-gradient(90deg,var(--primary),var(--accent));border-radius:10px;box-shadow:0 0 12px rgba(99,102,241,.5);position:relative;overflow:hidden}
        .pc-fill::after{content:'';position:absolute;inset:0;background:linear-gradient(90deg,transparent,rgba(255,255,255,.35),transparent);animation:shimmer 2.2s linear infinite}
        @keyframes shimmer{from{transform:translateX(-100%)}to{transform:translateX(200%)}}

        /* form body */
        .pc-form-body{padding:28px 36px 20px;display:flex;flex-direction:column;gap:16px}

        /* document item */
        .pc-doc-item{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.09);border-radius:14px;padding:20px;position:relative;animation:doc-in .3s cubic-bezier(.22,1,.36,1) both}
        @keyframes doc-in{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
        .pc-doc-item .pc-doc-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .pc-doc-item .pc-remove{position:absolute;top:12px;left:14px;width:26px;height:26px;background:rgba(248,113,113,.12);border:1px solid rgba(248,113,113,.25);border-radius:7px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:background .2s;color:#fca5a5;font-size:.8rem;font-weight:700}
        .pc-doc-item .pc-remove:hover{background:rgba(248,113,113,.25)}

        .pc-field{display:flex;flex-direction:column;gap:7px}
        .pc-field label{font-size:.78rem;font-weight:600;color:rgba(200,195,255,.85);letter-spacing:.025em}
        .pc-select-wrap{position:relative}
        .pc-select{width:100%;padding:10px 14px 10px 32px;background:rgba(255,255,255,.065);border:1px solid rgba(255,255,255,.1);border-radius:10px;color:var(--text-primary);font-family:'Tajawal',sans-serif;font-size:.88rem;outline:none;transition:border-color .22s,background .22s,box-shadow .22s;direction:rtl;appearance:none;-webkit-appearance:none}
        .pc-select:focus{border-color:rgba(99,102,241,.65);background:rgba(99,102,241,.09);box-shadow:0 0 0 3px rgba(99,102,241,.14)}
        .pc-select-wrap::after{content:'';position:absolute;left:12px;top:50%;transform:translateY(-50%);width:0;height:0;border-right:4px solid transparent;border-left:4px solid transparent;border-top:4px solid rgba(165,160,220,.5);pointer-events:none}
        .pc-select option{background:#1e1b4b;color:#e0e0ff}

        /* file input */
        .pc-file-label{display:flex;align-items:center;gap:10px;padding:10px 14px;background:rgba(255,255,255,.065);border:1px dashed rgba(255,255,255,.18);border-radius:10px;cursor:pointer;transition:border-color .22s,background .22s;color:rgba(165,160,220,.7);font-size:.82rem}
        .pc-file-label:hover{border-color:rgba(99,102,241,.5);background:rgba(99,102,241,.08);color:var(--primary-light)}
        .pc-file-label svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}
        .pc-file-input{display:none}
        .pc-file-name{font-size:.75rem;color:var(--primary-light);margin-top:4px;min-height:16px}

        /* add button */
        .pc-btn-add{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;background:rgba(99,102,241,.1);border:1px dashed rgba(99,102,241,.35);border-radius:11px;color:var(--primary-light);font-family:'Tajawal',sans-serif;font-size:.88rem;font-weight:700;cursor:pointer;transition:background .22s,border-color .22s;width:100%;justify-content:center}
        .pc-btn-add:hover{background:rgba(99,102,241,.18);border-color:rgba(99,102,241,.6)}
        .pc-btn-add svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}

        /* footer */
        .pc-divider{height:1px;background:linear-gradient(90deg,transparent,rgba(99,102,241,.3),transparent)}
        .pc-form-footer{padding:20px 36px 28px;display:flex;align-items:center;justify-content:space-between}
        .pc-btn-back{display:inline-flex;align-items:center;gap:7px;padding:11px 22px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:11px;color:rgba(180,170,240,.8);font-family:'Tajawal',sans-serif;font-size:.88rem;font-weight:600;text-decoration:none;transition:background .22s,color .22s}
        .pc-btn-back:hover{background:rgba(255,255,255,.12);color:#fff}
        .pc-btn-back svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
        .pc-btn-submit{display:inline-flex;align-items:center;gap:9px;padding:12px 34px;background:linear-gradient(135deg,var(--primary) 0%,var(--accent) 100%);border:none;border-radius:12px;color:#fff;font-family:'Tajawal',sans-serif;font-size:.95rem;font-weight:700;cursor:pointer;letter-spacing:.03em;box-shadow:0 4px 20px rgba(99,102,241,.42);transition:transform .22s,box-shadow .22s;position:relative;overflow:hidden}
        .pc-btn-submit::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,.14) 0%,transparent 60%);opacity:0;transition:opacity .22s}
        .pc-btn-submit:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(99,102,241,.58)}
        .pc-btn-submit:hover::before{opacity:1}
        .pc-btn-submit:active{transform:translateY(0)}
        .pc-btn-submit svg{width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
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
            <div class="eyebrow">إعداد الملف الشخصي</div>
            <h1>رفع الوثائق المطلوبة</h1>
            <p>ارفع الوثائق المطلوبة لإتمام طلب الحجز</p>
        </div>

        {{-- Error alert --}}
        @if ($errors->any())
            <div class="pc-alert-error">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Uploaded docs --}}
        @if($uploadedDocuments->count() > 0)
            <div class="pc-uploaded-card">
                <div class="pc-uploaded-header">
                    <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span>الوثائق المرفوعة مسبقاً ({{ $uploadedDocuments->count() }})</span>
                </div>
                <div class="pc-uploaded-list">
                    @foreach($uploadedDocuments as $doc)
                        <div class="pc-doc-row">
                            <div class="pc-doc-row-info">
                                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                <span>{{ $doc->DocumentType }}</span>
                            </div>
                            <form action="{{ route('documents.delete', $doc->id) }}" method="POST"
                                  onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="pc-btn-delete">
                                    <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                    حذف
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Main card --}}
        <div class="pc-card">

            <div class="pc-steps">
                <div class="pc-step done">
                    <div class="pc-step-num">✓</div>
                    <span class="pc-step-label">البيانات الشخصية</span>
                </div>
                <div class="pc-step done">
                    <div class="pc-step-num">✓</div>
                    <span class="pc-step-label">بيانات الطالب</span>
                </div>
                <div class="pc-step active">
                    <div class="pc-step-num">3</div>
                    <span class="pc-step-label">الوثائق</span>
                </div>
                <div class="pc-step pending">
                    <div class="pc-step-num">4</div>
                    <span class="pc-step-label">المراجعة</span>
                </div>
            </div>

            <div class="pc-progress-band">
                <div class="pc-progress-meta">
                    <span class="pc-badge">الخطوة 3 من 4</span>
                    <span class="pc-pct">75% مكتمل</span>
                </div>
                <div class="pc-track"><div class="pc-fill"></div></div>
            </div>

            <form method="POST" action="{{ route('documents.upload.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="booking_request_id" value="{{ $activeBookingRequest->id }}">

                <div class="pc-form-body">
                    <div id="documents-container"></div>

                    <button type="button" onclick="addDocument()" class="pc-btn-add">
                        <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        إضافة وثيقة أخرى
                    </button>
                </div>

                <div class="pc-divider"></div>

                <div class="pc-form-footer">
                    <a href="{{ route('dashboard') }}" class="pc-btn-back">
                        <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                        رجوع
                    </a>
                    <button type="submit" class="pc-btn-submit">
                        <svg viewBox="0 0 24 24"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0018 9h-1.26A8 8 0 103 16.3"/></svg>
                        رفع الوثائق وإرسالها
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        let documentCount = 0;

        function getDocOptions() {
            return `
                <option value="">-- اختر نوع الوثيقة --</option>
                <option value="national_id1">الوجه الأول - الهوية الوطنية</option>
                <option value="national_id2">الوجه الثاني - الهوية الوطنية</option>
                <option value="personal_photo">صورة شخصية للوجه فقط</option>
                <option value="academic_certificate">شهادة أكاديمية</option>
                <option value="medical_report">وثائق أخرى</option>
            `;
        }

        function addDocument(removable = true) {
            const container = document.getElementById('documents-container');
            const idx = documentCount;
            const div = document.createElement('div');
            div.className = 'pc-doc-item';
            div.innerHTML = `
                ${removable ? `<button type="button" class="pc-remove" onclick="this.closest('.pc-doc-item').remove()" title="حذف">✕</button>` : ''}
                <div class="pc-doc-grid">
                    <div class="pc-field">
                        <label>نوع الوثيقة</label>
                        <div class="pc-select-wrap">
                            <select name="documents[${idx}][type]" class="pc-select" required>
                                ${getDocOptions()}
                            </select>
                        </div>
                    </div>
                    <div class="pc-field">
                        <label>الملف</label>
                        <label class="pc-file-label" for="file-${idx}">
                            <svg viewBox="0 0 24 24"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0018 9h-1.26A8 8 0 103 16.3"/></svg>
                            <span id="fname-${idx}">اختر ملف PDF أو صورة...</span>
                        </label>
                        <input type="file" id="file-${idx}" class="pc-file-input"
                               name="documents[${idx}][file]"
                               accept=".pdf,.jpg,.jpeg,.png" required
                               onchange="document.getElementById('fname-${idx}').textContent = this.files[0]?.name || 'اختر ملف...'">
                    </div>
                </div>
            `;
            container.appendChild(div);
            documentCount++;
        }

        // Add first row on load (not removable)
        addDocument(false);
    </script>

</x-app-layout>






















