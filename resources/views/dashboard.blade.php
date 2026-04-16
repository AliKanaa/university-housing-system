
<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap');
        :root{--primary:#6366f1;--accent:#8b5cf6;--primary-light:#818cf8;--bg-deep:#0f0c29;--bg-mid:#302b63;--bg-low:#24243e;--glass-bg:rgba(255,255,255,.055);--glass-border:rgba(255,255,255,.11);--text-primary:#ffffff;--text-muted:rgba(180,170,240,.75);--text-dim:rgba(150,140,210,.5);--error:#f87171;--success:#34d399;--warning:#fbbf24}
        .pc-page *{box-sizing:border-box}
        .pc-bg{position:fixed;inset:0;z-index:0;background:linear-gradient(135deg,var(--bg-deep) 0%,var(--bg-mid) 55%,var(--bg-low) 100%);overflow:hidden}
        .pc-blob{position:absolute;border-radius:50%;pointer-events:none}
        .pc-blob-1{width:700px;height:700px;background:radial-gradient(circle,rgba(99,102,241,.28) 0%,transparent 70%);top:-220px;right:-180px;animation:blob-drift 9s ease-in-out infinite}
        .pc-blob-2{width:500px;height:500px;background:radial-gradient(circle,rgba(139,92,246,.20) 0%,transparent 70%);bottom:-140px;left:-100px;animation:blob-drift 12s ease-in-out infinite reverse}
        .pc-blob-3{width:350px;height:350px;background:radial-gradient(circle,rgba(79,70,229,.16) 0%,transparent 70%);top:40%;left:35%;animation:blob-drift 15s ease-in-out infinite 3s}
        @keyframes blob-drift{0%,100%{transform:translate(0,0) scale(1)}33%{transform:translate(30px,-25px) scale(1.1)}66%{transform:translate(-20px,30px) scale(.92)}}
        .pc-particles{position:absolute;inset:0;pointer-events:none}
        .pc-p{position:absolute;border-radius:50%;background:rgba(165,150,255,.5);animation:pc-float linear infinite}
        .pc-p:nth-child(1){width:3px;height:3px;left:6%;animation-duration:14s;animation-delay:0s}
        .pc-p:nth-child(2){width:5px;height:5px;left:18%;background:rgba(199,180,255,.4);animation-duration:17s;animation-delay:2s}
        .pc-p:nth-child(3){width:3px;height:3px;left:33%;animation-duration:11s;animation-delay:5s}
        .pc-p:nth-child(4){width:2px;height:2px;left:50%;animation-duration:13s;animation-delay:1s}
        .pc-p:nth-child(5){width:4px;height:4px;left:65%;background:rgba(129,140,248,.4);animation-duration:10s;animation-delay:3s}
        .pc-p:nth-child(6){width:3px;height:3px;left:80%;animation-duration:16s;animation-delay:4s}
        .pc-p:nth-child(7){width:5px;height:5px;left:92%;animation-duration:12s;animation-delay:6s}
        @keyframes pc-float{0%{transform:translateY(105vh) rotate(0);opacity:0}8%{opacity:1}92%{opacity:1}100%{transform:translateY(-8vh) rotate(360deg);opacity:0}}

        .pc-page{position:relative;z-index:10;font-family:'Tajawal',sans-serif;direction:rtl;min-height:100vh;padding:40px 20px 60px;display:flex;flex-direction:column;align-items:center;gap:20px}

        /* welcome banner */
        .pc-welcome{width:100%;max-width:1000px;background:linear-gradient(135deg,rgba(99,102,241,.2) 0%,rgba(139,92,246,.15) 100%);border:1px solid rgba(99,102,241,.25);border-radius:22px;padding:28px 36px;display:flex;align-items:center;gap:20px;animation:card-rise .6s cubic-bezier(.22,1,.36,1) both}
        .pc-avatar{width:58px;height:58px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:800;color:#fff;flex-shrink:0;box-shadow:0 4px 18px rgba(99,102,241,.45)}
        .pc-welcome-text h2{font-size:1.35rem;font-weight:800;color:#fff;margin:0}
        .pc-welcome-text p{font-size:.82rem;color:var(--text-muted);margin-top:4px}

        /* glass card */
        .pc-card{width:100%;max-width:1000px;background:var(--glass-bg);backdrop-filter:blur(26px) saturate(160%);-webkit-backdrop-filter:blur(26px) saturate(160%);border:1px solid var(--glass-border);border-radius:22px;overflow:hidden;box-shadow:0 20px 56px rgba(0,0,0,.4),0 0 0 1px rgba(99,102,241,.12) inset;animation:card-rise .7s cubic-bezier(.22,1,.36,1) both}
        @keyframes card-rise{from{opacity:0;transform:translateY(30px) scale(.97)}to{opacity:1;transform:translateY(0) scale(1)}}

        .pc-card-header{padding:20px 28px;background:rgba(0,0,0,.15);border-bottom:1px solid rgba(255,255,255,.07);display:flex;align-items:center;gap:12px}
        .pc-card-header .icon{width:36px;height:36px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .pc-card-header .icon svg{width:18px;height:18px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .pc-card-header h3{font-size:1rem;font-weight:700;color:#fff;margin:0}

        /* info grid */
        .pc-info-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1px;background:rgba(255,255,255,.06)}
        .pc-info-cell{padding:18px 24px;background:var(--glass-bg)}
        .pc-info-cell .lbl{font-size:.72rem;font-weight:600;color:var(--text-dim);letter-spacing:.05em;text-transform:uppercase;margin-bottom:5px}
        .pc-info-cell .val{font-size:.95rem;font-weight:700;color:#fff}

        /* status badges */
        .pc-status{display:flex;align-items:flex-start;gap:14px;padding:20px 24px;border-radius:14px;border:1px solid}
        .pc-status.pending{background:rgba(251,191,36,.07);border-color:rgba(251,191,36,.25)}
        .pc-status.accept{background:rgba(52,211,153,.07);border-color:rgba(52,211,153,.25)}
        .pc-status.reject{background:rgba(248,113,113,.07);border-color:rgba(248,113,113,.25)}
        .pc-status .s-icon{width:40px;height:40px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .pending .s-icon{background:rgba(251,191,36,.15)}
        .accept  .s-icon{background:rgba(52,211,153,.15)}
        .reject  .s-icon{background:rgba(248,113,113,.15)}
        .pc-status .s-icon svg{width:20px;height:20px;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .pending .s-icon svg{stroke:var(--warning)}
        .accept  .s-icon svg{stroke:var(--success)}
        .reject  .s-icon svg{stroke:var(--error)}
        .pc-status .s-text .title{font-size:.95rem;font-weight:800;margin-bottom:4px}
        .pending .s-text .title{color:var(--warning)}
        .accept  .s-text .title{color:var(--success)}
        .reject  .s-text .title{color:var(--error)}
        .pc-status .s-text .desc{font-size:.8rem;color:var(--text-muted);line-height:1.55}

        /* assigned bed card */
        .pc-bed-card{background:rgba(52,211,153,.06);border:1px solid rgba(52,211,153,.2);border-radius:14px;overflow:hidden}
        .pc-bed-card-header{padding:14px 20px;background:rgba(52,211,153,.1);border-bottom:1px solid rgba(52,211,153,.15);display:flex;align-items:center;gap:8px}
        .pc-bed-card-header svg{width:16px;height:16px;stroke:var(--success);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .pc-bed-card-header span{font-size:.85rem;font-weight:700;color:var(--success)}
        .pc-bed-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1px;background:rgba(52,211,153,.1)}
        .pc-bed-cell{padding:16px 20px;background:rgba(15,12,41,.4)}
        .pc-bed-cell .lbl{font-size:.7rem;color:rgba(100,220,170,.6);font-weight:600;letter-spacing:.05em;margin-bottom:4px}
        .pc-bed-cell .val{font-size:1.3rem;font-weight:800;color:var(--success)}
        .pc-bed-meta{padding:14px 20px;display:flex;gap:20px}
        .pc-bed-meta span{font-size:.78rem;color:rgba(100,220,170,.65);display:flex;align-items:center;gap:5px}

        /* booking details row */
        .pc-details-row{display:grid;grid-template-columns:1fr 1fr;gap:1px;background:rgba(255,255,255,.06)}
        .pc-details-cell{padding:16px 24px;background:var(--glass-bg)}
        .pc-details-cell .lbl{font-size:.72rem;color:var(--text-dim);font-weight:600;letter-spacing:.05em;margin-bottom:4px}
        .pc-details-cell .val{font-size:.9rem;font-weight:700;color:#fff}

        .pc-divider{height:1px;background:linear-gradient(90deg,transparent,rgba(99,102,241,.25),transparent)}

        /* empty state */
        .pc-empty{text-align:center;padding:52px 32px}
        .pc-empty-icon{width:70px;height:70px;background:rgba(99,102,241,.1);border:1px solid rgba(99,102,241,.2);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px}
        .pc-empty-icon svg{width:32px;height:32px;stroke:var(--primary-light);fill:none;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
        .pc-empty h3{font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:8px}
        .pc-empty p{font-size:.85rem;color:var(--text-muted);margin-bottom:28px}
        .pc-btn-new{display:inline-flex;align-items:center;gap:9px;padding:13px 32px;background:linear-gradient(135deg,var(--primary) 0%,var(--accent) 100%);border:none;border-radius:12px;color:#fff;font-family:'Tajawal',sans-serif;font-size:.95rem;font-weight:700;text-decoration:none;letter-spacing:.02em;box-shadow:0 4px 20px rgba(99,102,241,.42);transition:transform .22s,box-shadow .22s}
        .pc-btn-new:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(99,102,241,.58)}
        .pc-btn-new svg{width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}

        .pc-section-pad{padding:24px}
        .pc-section-pad.gap{display:flex;flex-direction:column;gap:16px}
    </style>

    <div class="pc-bg">
        <div class="pc-blob pc-blob-1"></div>
        <div class="pc-blob pc-blob-2"></div>
        <div class="pc-blob pc-blob-3"></div>
        <div class="pc-particles">
            <div class="pc-p"></div><div class="pc-p"></div><div class="pc-p"></div>
            <div class="pc-p"></div><div class="pc-p"></div><div class="pc-p"></div><div class="pc-p"></div>
        </div>
    </div>

    <div class="pc-page">

        {{-- Welcome Banner --}}
        <div class="pc-welcome">
            <div class="pc-avatar">{{ mb_substr($user->name, 0, 1) }}</div>
            <div class="pc-welcome-text">
                <h2>مرحباً، {{ $user->name }} 👋</h2>
                <p>هذه لوحة التحكم الخاصة بك — يمكنك متابعة حالة طلبك من هنا</p>
            </div>
        </div>

        {{-- User Info Card --}}
        <div class="pc-card">
            <div class="pc-card-header">
                <div class="icon">
                    <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <h3>المعلومات الشخصية</h3>
            </div>

            <div class="pc-info-grid">
                <div class="pc-info-cell">
                    <div class="lbl">البريد الإلكتروني</div>
                    <div class="val">{{ $user->email }}</div>
                </div>
                <div class="pc-info-cell">
                    <div class="lbl">الكلية</div>
                    <div class="val">
                        @if($user->faculty == 'informatics engineering') هندسة المعلوماتية
                        @elseif($user->faculty == 'medicine') الطب البشري
                        @elseif($user->faculty == 'pharmacy') الصيدلة
                        @else {{ $user->faculty }}
                        @endif
                    </div>
                </div>
                <div class="pc-info-cell">
                    <div class="lbl">نوع المستخدم</div>
                    <div class="val">
                        @if($user->usertype->name == 'student') طالب
                        @elseif($user->usertype->name == 'employee') موظف
                        @elseif($user->usertype->name == 'doctor') دكتور
                        @endif
                    </div>
                </div>
            </div>

            @if($user->usertype->name == 'student' && $user->student)
                <div class="pc-divider"></div>
                <div class="pc-info-grid">
                    <div class="pc-info-cell">
                        <div class="lbl">الرقم الجامعي</div>
                        <div class="val">{{ $user->student->unversitynumber }}</div>
                    </div>
                    <div class="pc-info-cell">
                        <div class="lbl">المستوى الدراسي</div>
                        <div class="val">السنة {{ $user->student->studentLevel }}</div>
                    </div>
                    <div class="pc-info-cell">
                        <div class="lbl">الحالة الأكاديمية</div>
                        <div class="val">
                            @if($user->student->academicstatus == 'freshman') مستجد
                            @elseif($user->student->academicstatus == 'passed') قديم (ناجح)
                            @elseif($user->student->academicstatus == 'failed') قديم (راسب)
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Booking Status Card --}}
        @if($bookingRequest)
            <div class="pc-card">
                <div class="pc-card-header">
                    <div class="icon">
                        <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </div>
                    <h3>حالة طلب الحجز</h3>
                </div>

                <div class="pc-section-pad gap">

                    {{-- Status --}}
                    @if($bookingRequest->statusbooking == 'pending')
                        <div class="pc-status pending">
                            <div class="s-icon">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div class="s-text">
                                <div class="title">طلبك قيد المراجعة</div>
                                <div class="desc">سيتم مراجعة طلبك من قِبل الإدارة وإشعارك بالنتيجة قريباً</div>
                            </div>
                        </div>
                    @elseif($bookingRequest->statusbooking == 'accept')
                        <div class="pc-status accept">
                            <div class="s-icon">
                                <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            </div>
                            <div class="s-text">
                                <div class="title">تم قبول طلبك 🎉</div>
                                <div class="desc">تهانينا! تم قبول طلب الحجز الخاص بك. تفاصيل السكن أدناه.</div>
                            </div>
                        </div>
                    @elseif($bookingRequest->statusbooking == 'unacceptable')
                        <div class="pc-status reject">
                            <div class="s-icon">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                            </div>
                            <div class="s-text">
                                <div class="title">تم رفض الطلب</div>
                                @if($bookingRequest->note_admin)
                                    <div class="desc"><strong>السبب:</strong> {{ $bookingRequest->note_admin }}</div>
                                @else
                                    <div class="desc">يمكنك التواصل مع الإدارة لمزيد من التفاصيل.</div>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Booking details --}}
                    <div class="pc-details-row" style="border-radius:12px;overflow:hidden;border:1px solid rgba(255,255,255,.07)">
                        <div class="pc-details-cell">
                            <div class="lbl">السنة الأكاديمية</div>
                            <div class="val">{{ $bookingRequest->academicYear->yearname }}</div>
                        </div>
                        <div class="pc-details-cell">
                            <div class="lbl">المبنى المطلوب</div>
                            <div class="val">مبنى رقم {{ $bookingRequest->building->number }}</div>
                        </div>
                    </div>

                    {{-- Assigned bed --}}
                    @if($bookingRequest->statusbooking == 'accept' && $assignedBed)
                        <div class="pc-bed-card">
                            <div class="pc-bed-card-header">
                                <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                <span>تفاصيل السكن المخصص</span>
                            </div>
                            <div class="pc-bed-grid">
                                <div class="pc-bed-cell">
                                    <div class="lbl">المبنى</div>
                                    <div class="val">{{ $assignedBed->room->building->number }}</div>
                                </div>
                                <div class="pc-bed-cell">
                                    <div class="lbl">الغرفة</div>
                                    <div class="val">{{ $assignedBed->room->room_Number }}</div>
                                </div>
                                <div class="pc-bed-cell">
                                    <div class="lbl">السرير</div>
                                    <div class="val">{{ $assignedBed->bed_number }}</div>
                                </div>
                            </div>
                            <div class="pc-bed-meta">
                                <span>👥 عدد الأسرّة في الغرفة: {{ $assignedBed->room->count_beds }}</span>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

        @else
            {{-- No booking --}}
            <div class="pc-card">
                <div class="pc-empty">
                    <div class="pc-empty-icon">
                        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                    </div>
                    <h3>لا يوجد طلب حجز بعد</h3>
                    <p>ابدأ بإنشاء طلب حجز للحصول على سكن جامعي</p>
                    <a href="{{ route('booking.create') }}" class="pc-btn-new">
                        <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        إنشاء طلب حجز جديد
                    </a>
                </div>
            </div>
        @endif

    </div>

</x-app-layout>
