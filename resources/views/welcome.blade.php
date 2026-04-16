
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام السكن الجامعي | الرئيسية</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <style>
:root{--indigo:#6366f1;--indigo-d:#4f46e5;--violet:#8b5cf6;--indigo-l:#818cf8;--bg:#f5f6ff;--bg2:#eef0ff;--white:#fff;--text:#1e1b4b;--text-s:#6b7280;--border:rgba(99,102,241,.15)}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Tajawal',sans-serif;background:var(--bg);color:var(--text);padding-top:70px;overflow-x:hidden}

/* ── SCROLL PROGRESS ── */
#scroll-progress{position:fixed;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--indigo),var(--violet));transform-origin:left;transform:scaleX(0);z-index:9999;transition:transform .1s linear}

/* ── NAVBAR ── */
.navbar-glass{background:rgba(255,255,255,.93)!important;backdrop-filter:blur(20px);border-bottom:1px solid var(--border);box-shadow:0 2px 24px rgba(99,102,241,.07);transition:box-shadow .3s}
.brand-icon{width:40px;height:40px;background:linear-gradient(135deg,var(--indigo),var(--violet));border-radius:11px;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 14px rgba(99,102,241,.35)}
.brand-icon svg{width:22px;height:22px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.brand-name{font-size:1.1rem;font-weight:900;color:var(--text);line-height:1.2}
.brand-sub{font-size:.65rem;color:var(--text-s)}
.nav-link-custom{font-size:.88rem!important;font-weight:700!important;color:#4b5563!important;padding:.42rem .9rem!important;border-radius:8px;transition:all .2s}
.nav-link-custom:hover,.nav-link-custom.active{color:var(--indigo)!important;background:rgba(99,102,241,.07)}
.btn-nav-login{font-size:.86rem;font-weight:700;color:var(--indigo)!important;text-decoration:none;padding:7px 18px;border-radius:10px;border:1.5px solid rgba(99,102,241,.3);transition:all .22s}
.btn-nav-login:hover{background:rgba(99,102,241,.08);border-color:var(--indigo)}
.btn-nav-reg{font-size:.86rem;font-weight:700;color:#fff!important;text-decoration:none;padding:8px 22px;border-radius:10px;background:linear-gradient(135deg,var(--indigo),var(--violet));box-shadow:0 3px 14px rgba(99,102,241,.32);transition:all .22s;display:inline-block}
.btn-nav-reg:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(99,102,241,.45);color:#fff!important}

/* ── HERO ── */
.hero{background:linear-gradient(135deg,#eef0ff 0%,#f0edff 50%,#e8eeff 100%);padding:92px 0 80px;position:relative;overflow:hidden;border-bottom:1px solid var(--border)}
.hero-dots{position:absolute;inset:0;background-image:radial-gradient(rgba(99,102,241,.13) 1px,transparent 1px);background-size:28px 28px;pointer-events:none}
.hero-blob{position:absolute;border-radius:50%;pointer-events:none;animation:bd 12s ease-in-out infinite}
.hero-blob-1{width:560px;height:560px;background:radial-gradient(circle,rgba(99,102,241,.13) 0%,transparent 70%);top:-170px;right:-140px;animation-duration:10s}
.hero-blob-2{width:400px;height:400px;background:radial-gradient(circle,rgba(139,92,246,.10) 0%,transparent 70%);bottom:-110px;left:-90px;animation-duration:13s;animation-direction:reverse}
.hero-blob-3{width:220px;height:220px;background:radial-gradient(circle,rgba(99,102,241,.09) 0%,transparent 70%);top:40%;right:20%;animation-duration:8s;animation-delay:2s}
@keyframes bd{0%,100%{transform:translate(0,0) scale(1)}33%{transform:translate(22px,-18px) scale(1.07)}66%{transform:translate(-16px,22px) scale(.94)}}

/* particles canvas */
#particles-canvas{position:absolute;inset:0;pointer-events:none;z-index:1}

.hero-content{position:relative;z-index:2}
.hero-badge{display:inline-flex;align-items:center;gap:7px;background:rgba(99,102,241,.1);border:1px solid rgba(99,102,241,.22);border-radius:30px;padding:6px 16px;font-size:.8rem;font-weight:700;color:var(--indigo);margin-bottom:22px}
.hero-badge .dot{width:7px;height:7px;background:var(--indigo);border-radius:50%;animation:blink 2s ease-in-out infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.25}}
.hero-title{font-size:3rem;font-weight:900;line-height:1.18;color:var(--text);margin-bottom:18px}
.hero-title .grad{background:linear-gradient(135deg,var(--indigo),var(--violet));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
#typed-text{border-left:3px solid var(--indigo);padding-left:6px}
.hero-desc{font-size:1rem;color:#6b7280;line-height:1.75;max-width:520px;margin-bottom:34px}
.btn-primary-hero{display:inline-flex;align-items:center;gap:8px;padding:14px 32px;background:linear-gradient(135deg,var(--indigo),var(--violet));color:#fff;border-radius:12px;font-weight:700;font-size:.95rem;text-decoration:none;box-shadow:0 4px 20px rgba(99,102,241,.38);transition:all .25s}
.btn-primary-hero:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(99,102,241,.52);color:#fff}
.btn-secondary-hero{display:inline-flex;align-items:center;gap:8px;padding:14px 26px;background:#fff;color:var(--indigo);border:1.5px solid rgba(99,102,241,.25);border-radius:12px;font-weight:700;font-size:.95rem;text-decoration:none;transition:all .25s}
.btn-secondary-hero:hover{border-color:var(--indigo);background:rgba(99,102,241,.04);color:var(--indigo-d)}
.hero-card{background:rgba(255,255,255,.88);backdrop-filter:blur(16px);border:1px solid rgba(99,102,241,.14);border-radius:24px;padding:28px;box-shadow:0 12px 40px rgba(99,102,241,.1)}
.hero-card-icon{width:60px;height:60px;background:linear-gradient(135deg,var(--indigo),var(--violet));border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;box-shadow:0 4px 16px rgba(99,102,241,.35)}
.hero-card-icon svg{width:30px;height:30px;stroke:#fff;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.hero-stat-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:18px}
.hero-stat{background:linear-gradient(135deg,rgba(99,102,241,.07),rgba(139,92,246,.05));border:1px solid rgba(99,102,241,.12);border-radius:14px;padding:16px;text-align:center}
.hero-stat .n{font-size:1.5rem;font-weight:900;color:var(--indigo)}
.hero-stat .l{font-size:.73rem;color:var(--text-s);margin-top:2px}

/* floating cards */
.float-badge{position:absolute;display:flex;align-items:center;gap:9px;background:rgba(255,255,255,.95);border:1px solid rgba(99,102,241,.15);border-radius:14px;padding:10px 16px;box-shadow:0 8px 24px rgba(0,0,0,.08);font-size:.78rem;font-weight:700;color:var(--text);z-index:3;backdrop-filter:blur(8px)}
.float-badge .fb-icon{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0}
.float-badge-1{top:14%;left:5%;animation:fb1 4s ease-in-out infinite}
.float-badge-2{bottom:16%;right:3%;animation:fb2 5s ease-in-out infinite}
@keyframes fb1{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
@keyframes fb2{0%,100%{transform:translateY(0)}50%{transform:translateY(10px)}}

/* ── STATS ── */
.stats-section{background:#fff;padding:60px 0;border-bottom:1px solid rgba(99,102,241,.08)}
.stat-card-s{text-align:center;padding:28px 20px;border-radius:18px;background:var(--bg);border:1px solid var(--border);transition:all .3s;cursor:default}
.stat-card-s:hover{transform:translateY(-5px);box-shadow:0 12px 32px rgba(99,102,241,.13);border-color:rgba(99,102,241,.3)}
.stat-num{font-size:2.2rem;font-weight:900;background:linear-gradient(135deg,var(--indigo),var(--violet));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1;margin-bottom:6px}
.stat-lbl{font-size:.85rem;color:var(--text-s);font-weight:600}
.stat-icon{width:44px;height:44px;background:linear-gradient(135deg,rgba(99,102,241,.12),rgba(139,92,246,.08));border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:1.3rem}

/* ── SECTION COMMONS ── */
.eyebrow{display:inline-block;background:rgba(99,102,241,.1);border:1px solid rgba(99,102,241,.2);color:var(--indigo);font-size:.76rem;font-weight:700;padding:5px 16px;border-radius:20px;margin-bottom:14px;letter-spacing:.04em}
.sec-title{font-size:2rem;font-weight:900;color:var(--text);margin-bottom:10px}
.sec-line{width:56px;height:4px;background:linear-gradient(90deg,var(--indigo),var(--violet));border-radius:4px;margin:0 auto}

/* ── NEWS ── */
.news-section{background:var(--bg);padding:80px 0}
.news-card{background:#fff;border:1px solid rgba(99,102,241,.1);border-radius:20px;overflow:hidden;transition:all .35s cubic-bezier(.25,.8,.25,1);height:100%}
.news-card:hover{transform:translateY(-9px);box-shadow:0 22px 52px rgba(99,102,241,.14);border-color:rgba(99,102,241,.25)}
.card-thumb{height:180px;display:flex;align-items:center;justify-content:center}
.th-ind{background:linear-gradient(135deg,#eef0ff,#e8edff)}
.th-blu{background:linear-gradient(135deg,#eff6ff,#dbeafe)}
.th-vio{background:linear-gradient(135deg,#f5f3ff,#ede9fe)}
.thumb-icon{width:72px;height:72px;border-radius:20px;display:flex;align-items:center;justify-content:center;background:#fff;box-shadow:0 6px 20px rgba(0,0,0,.08);transition:transform .3s}
.news-card:hover .thumb-icon{transform:scale(1.12) rotate(5deg)}
.news-body{padding:24px}
.nbadge{display:inline-block;font-size:.71rem;font-weight:700;padding:4px 12px;border-radius:20px;margin-bottom:12px}
.nb-ind{background:rgba(99,102,241,.1);color:var(--indigo)}
.nb-blu{background:rgba(59,130,246,.1);color:#2563eb}
.nb-vio{background:rgba(139,92,246,.1);color:#7c3aed}
.news-title-s{font-size:1rem;font-weight:800;color:var(--text);margin-bottom:10px;line-height:1.4}
.news-desc-s{font-size:.84rem;color:var(--text-s);line-height:1.65;margin-bottom:16px}
.news-link-s{font-size:.82rem;font-weight:700;color:var(--indigo);text-decoration:none;display:inline-flex;align-items:center;gap:5px;transition:gap .2s}
.news-link-s:hover{gap:9px;color:var(--indigo-d)}
.btn-outline-ind{font-size:.81rem;font-weight:700;color:var(--indigo);border:1.5px solid rgba(99,102,241,.3);border-radius:20px;padding:7px 18px;background:transparent;transition:all .2s;cursor:pointer}
.btn-outline-ind:hover{background:rgba(99,102,241,.08);border-color:var(--indigo)}

/* ── HOW IT WORKS ── */
.how-section{background:#fff;padding:84px 0}
.steps-row{display:flex;justify-content:center;gap:0;position:relative;flex-wrap:wrap}
.steps-row::before{content:'';position:absolute;top:36px;right:calc(12.5%);left:calc(12.5%);height:2px;background:linear-gradient(90deg,var(--indigo),var(--violet));z-index:0}
.step-item{flex:1;min-width:160px;max-width:220px;text-align:center;padding:0 12px;position:relative;z-index:1}
.step-circle{width:72px;height:72px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:1.5rem;font-weight:900;background:linear-gradient(135deg,var(--indigo),var(--violet));color:#fff;box-shadow:0 6px 20px rgba(99,102,241,.38);transition:all .3s;position:relative}
.step-circle::after{content:'';position:absolute;inset:-4px;border-radius:50%;border:2px dashed rgba(99,102,241,.3);animation:spin 12s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.step-item:hover .step-circle{transform:scale(1.12);box-shadow:0 10px 28px rgba(99,102,241,.5)}
.step-title{font-size:.92rem;font-weight:800;color:var(--text);margin-bottom:6px}
.step-desc{font-size:.78rem;color:var(--text-s);line-height:1.55}

/* ── FEATURES ── */
.features-section{background:var(--bg);padding:80px 0}
.feat-card{background:#fff;border:1px solid rgba(99,102,241,.1);border-radius:18px;padding:28px 24px;transition:all .3s;height:100%;position:relative;overflow:hidden}
.feat-card::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(99,102,241,.04),transparent);opacity:0;transition:opacity .3s}
.feat-card:hover{transform:translateY(-6px);box-shadow:0 16px 40px rgba(99,102,241,.12);border-color:rgba(99,102,241,.25)}
.feat-card:hover::before{opacity:1}
.feat-icon{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;margin-bottom:16px;background:linear-gradient(135deg,rgba(99,102,241,.1),rgba(139,92,246,.07));border:1px solid rgba(99,102,241,.12)}
.feat-title{font-size:.95rem;font-weight:800;color:var(--text);margin-bottom:8px}
.feat-desc{font-size:.82rem;color:var(--text-s);line-height:1.6}

/* ── ABOUT ── */
.about-section{background:linear-gradient(135deg,#312e81 0%,#4338ca 50%,#5b21b6 100%);padding:88px 0;position:relative;overflow:hidden}
.about-dots{position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,.07) 1px,transparent 1px);background-size:24px 24px;pointer-events:none}
.about-blob{position:absolute;border-radius:50%;pointer-events:none}
.about-blob-1{width:480px;height:480px;background:radial-gradient(circle,rgba(255,255,255,.06) 0%,transparent 70%);top:-160px;right:-120px}
.about-blob-2{width:360px;height:360px;background:radial-gradient(circle,rgba(139,92,246,.2) 0%,transparent 70%);bottom:-100px;left:-80px}
.about-eyebrow{display:inline-block;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:#c7d2fe;font-size:.76rem;font-weight:700;padding:5px 16px;border-radius:20px;margin-bottom:16px}
.about-title{font-size:2.4rem;font-weight:900;color:#fff;line-height:1.2;margin-bottom:18px}
.about-title span{color:#c7d2fe}
.about-desc{font-size:1rem;color:rgba(199,210,254,.85);line-height:1.75;margin-bottom:32px}
.btn-about{display:inline-flex;align-items:center;gap:8px;padding:13px 30px;background:#fff;color:var(--indigo-d);border-radius:12px;font-weight:800;font-size:.95rem;text-decoration:none;box-shadow:0 4px 18px rgba(0,0,0,.15);transition:all .25s}
.btn-about:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,.2);color:var(--indigo-d)}
.feat-card-dark{background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.14);border-radius:18px;padding:24px;text-align:center;transition:background .25s}
.feat-card-dark:hover{background:rgba(255,255,255,.15)}
.fe{font-size:2rem;margin-bottom:10px;display:block}
.ft{font-size:.93rem;font-weight:800;color:#fff;margin-bottom:4px}
.fs{font-size:.76rem;color:rgba(199,210,254,.7)}

/* ── FOOTER ── */
.footer-s{background:#fff;padding:64px 0 28px;border-top:1px solid rgba(99,102,241,.1)}
.f-brand-icon{width:42px;height:42px;background:linear-gradient(135deg,var(--indigo),var(--violet));border-radius:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 12px rgba(99,102,241,.3)}
.f-brand-icon svg{width:22px;height:22px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.f-desc{font-size:.86rem;color:var(--text-s);line-height:1.75;margin:14px 0 20px}
.social-btn{width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;background:var(--bg);border:1px solid var(--border);border-radius:10px;color:var(--text-s);transition:all .22s;text-decoration:none}
.social-btn:hover{background:rgba(99,102,241,.1);border-color:rgba(99,102,241,.3);color:var(--indigo)}
.f-heading{font-size:.9rem;font-weight:800;color:var(--text);margin-bottom:16px}
.f-link{display:block;font-size:.83rem;color:var(--text-s);text-decoration:none;margin-bottom:10px;transition:color .2s}
.f-link:hover{color:var(--indigo)}
.f-input{background:var(--bg);border:1.5px solid var(--border);border-radius:10px;padding:10px 16px;font-family:'Tajawal',sans-serif;font-size:.86rem;color:var(--text);width:100%;outline:none;transition:border-color .2s;margin-bottom:10px}
.f-input:focus{border-color:var(--indigo)}
.btn-f-sub{width:100%;padding:10px;background:linear-gradient(135deg,var(--indigo),var(--violet));color:#fff;border:none;border-radius:10px;font-family:'Tajawal',sans-serif;font-size:.88rem;font-weight:700;cursor:pointer;transition:all .22s}
.btn-f-sub:hover{box-shadow:0 4px 16px rgba(99,102,241,.4);transform:translateY(-1px)}
.f-bottom{border-top:1px solid rgba(99,102,241,.1);margin-top:48px;padding-top:24px}

/* ── MODAL ── */
.modal-content{border-radius:20px!important;border:1px solid rgba(99,102,241,.15)!important;box-shadow:0 24px 64px rgba(0,0,0,.15)!important}
.modal-hdr{background:linear-gradient(135deg,var(--indigo),var(--violet));border-radius:20px 20px 0 0;padding:20px 24px;display:flex;align-items:center;justify-content:space-between}
.modal-hdr .modal-title{color:#fff;font-weight:800;font-size:1rem}
.modal-hdr .btn-close{filter:brightness(0) invert(1)}
.nav-pills .nav-link{font-size:.83rem;font-weight:700;color:var(--text-s);border-radius:8px;padding:8px 14px}
.nav-pills .nav-link.active{background:linear-gradient(135deg,var(--indigo),var(--violet));color:#fff}
.doc-item{display:flex;align-items:flex-start;gap:12px;padding:12px 16px;border-radius:10px;margin-bottom:6px;background:rgba(99,102,241,.04);border:1px solid rgba(99,102,241,.08)}
.doc-chk{width:24px;height:24px;background:rgba(99,102,241,.1);border:1px solid rgba(99,102,241,.2);border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--indigo);font-size:.73rem;font-weight:800}
.doc-txt{font-size:.87rem;color:var(--text);line-height:1.5}
.btn-m-p{background:linear-gradient(135deg,var(--indigo),var(--violet));color:#fff;border:none;border-radius:10px;padding:9px 22px;font-family:'Tajawal',sans-serif;font-size:.86rem;font-weight:700;text-decoration:none;transition:all .22s;display:inline-block}
.btn-m-p:hover{box-shadow:0 4px 16px rgba(99,102,241,.4);color:#fff;transform:translateY(-1px)}

/* ── AOS-LIKE REVEALS ── */
[data-reveal]{opacity:0;transform:translateY(40px);transition:opacity .7s ease,transform .7s ease}
[data-reveal="left"]{transform:translateX(-50px)}
[data-reveal="right"]{transform:translateX(50px)}
[data-reveal="scale"]{transform:scale(.92)}
[data-reveal].revealed{opacity:1;transform:none}

@media(max-width:768px){.hero-title{font-size:2rem}.about-title{font-size:1.8rem}.steps-row::before{display:none}}
    </style>
</head>
<body>

<!-- SCROLL PROGRESS -->
<div id="scroll-progress"></div>

<!-- ================================================================ NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-glass fixed-top py-2">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="/">
      <div class="brand-icon"><svg viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2m-2 0h-2M9 7h1m-1 4h1m4-4h1m-1 4h1M9 15h6"/></svg></div>
      <div><div class="brand-name">سكن الجامعة</div><div class="brand-sub">نحو مستقبل أفضل</div></div>
    </a>
    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#nb"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nb">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item px-1"><a class="nav-link-custom active" href="#">الرئيسية</a></li>
        <li class="nav-item px-1"><a class="nav-link-custom" href="#news">آخر الأخبار</a></li>
        <li class="nav-item px-1"><a class="nav-link-custom" href="#how">كيف يعمل</a></li>
        <li class="nav-item px-1"><a class="nav-link-custom" href="#about">عن النظام</a></li>
        <li class="nav-item px-1"><a class="nav-link-custom" href="#stats">الإحصائيات</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
        @if (Route::has('login'))
          @auth
            <a href="{{ url('/dashboard') }}" class="btn-nav-reg">لوحة التحكم</a>
          @else
            <a href="{{ route('login') }}" class="btn-nav-login">تسجيل الدخول</a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="btn-nav-reg">حساب جديد ✨</a>
            @endif
          @endauth
        @endif
      </div>
    </div>
  </div>
</nav>

<!-- ================================================================ HERO -->
<section class="hero">
  <div class="hero-dots"></div>
  <div class="hero-blob hero-blob-1"></div>
  <div class="hero-blob hero-blob-2"></div>
  <div class="hero-blob hero-blob-3"></div>
  <canvas id="particles-canvas"></canvas>

  <!-- floating badges -->
  <div class="float-badge float-badge-1 d-none d-lg-flex">
    <div class="fb-icon" style="background:rgba(99,102,241,.12)">🎓</div>
    <div><div style="font-size:.72rem;color:var(--text-s)">طلاب مسجلون</div><div style="color:var(--indigo)">+١٢٠٠ هذا العام</div></div>
  </div>
  <div class="float-badge float-badge-2 d-none d-lg-flex">
    <div class="fb-icon" style="background:rgba(52,211,153,.12)">✅</div>
    <div><div style="font-size:.72rem;color:var(--text-s)">معدل القبول</div><div style="color:#059669">٩٢٪ رضا</div></div>
  </div>

  <div class="container hero-content">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <div class="hero-badge"><div class="dot"></div>🎓 العام الدراسي 2025–2026</div>
        <h1 class="hero-title">
          مرحباً بك في<br>
          <span class="grad" id="typed-text"></span>
        </h1>
        <p class="hero-desc">نظام إلكتروني متكامل لإدارة السكن الجامعي. قدّم طلبك، تابع حالته، واحصل على سكن مريح بنقرة واحدة.</p>
        <div class="d-flex flex-wrap gap-3">
          <a href="{{ route('register') }}" class="btn-primary-hero">
            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
            ابدأ التسجيل الآن
          </a>
          <a href="#how" class="btn-secondary-hero">كيف يعمل؟ <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg></a>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="hero-card">
          <div class="hero-card-icon"><svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div>
          <div class="text-center"><div style="font-size:1.05rem;font-weight:800;color:var(--text);margin-bottom:4px">سريع وآمن</div><div style="font-size:.81rem;color:var(--text-s)">نظام محمي بأعلى معايير الأمان</div></div>
          <div class="hero-stat-grid">
            <div class="hero-stat"><div class="n">252</div><div class="l">غرفة</div></div>
            <div class="hero-stat"><div class="n">21</div><div class="l">مبنى</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================================================================ STATS -->
<section id="stats" class="stats-section">
  <div class="container">
    <div class="row g-4">
      <div class="col-6 col-lg-3" data-reveal><div class="stat-card-s"><div class="stat-icon">👥</div><div class="stat-num" data-target="20000">0</div><div class="stat-lbl">طالب وطالبة</div></div></div>
      <div class="col-6 col-lg-3" data-reveal style="transition-delay:.1s"><div class="stat-card-s"><div class="stat-icon">🏢</div><div class="stat-num" data-target="21">0</div><div class="stat-lbl">مبنى سكني</div></div></div>
      <div class="col-6 col-lg-3" data-reveal style="transition-delay:.2s"><div class="stat-card-s"><div class="stat-icon">🛏️</div><div class="stat-num" data-target="5292">0</div><div class="stat-lbl">غرفة مجهزة</div></div></div>
      <div class="col-6 col-lg-3" data-reveal style="transition-delay:.3s"><div class="stat-card-s"><div class="stat-icon">⏰</div><div class="stat-num" data-target="24">0</div><div class="stat-lbl">ساعة خدمة يومياً</div></div></div>
    </div>
  </div>
</section>

<!-- ================================================================ NEWS -->
<section id="news" class="news-section">
  <div class="container">
    <div class="text-center mb-5" data-reveal>
      <div class="eyebrow">آخر التحديثات</div>
      <h2 class="sec-title">مركز الأخبار والخدمات</h2>
      <div class="sec-line mx-auto mt-3"></div>
    </div>
    <div class="row g-4">
      <div class="col-lg-4" data-reveal><div class="news-card"><div class="card-thumb th-ind"><div class="thumb-icon"><svg width="34" height="34" fill="#6366f1" viewBox="0 0 20 20"><path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/></svg></div></div><div class="news-body"><div class="nbadge nb-ind">🔔 تنبيه هام</div><div class="news-title-s">بدء التسجيل للعام 2025-2026</div><p class="news-desc-s">انطلاق استقبال طلبات السكن الجامعي للطلاب الجدد والقدامى عبر المنصة الإلكترونية...</p><a href="{{ route('register') }}" class="news-link-s">سجل الآن ←</a></div></div></div>
      <div class="col-lg-4" data-reveal style="transition-delay:.12s"><div class="news-card"><div class="card-thumb th-blu"><div class="thumb-icon"><svg width="34" height="34" fill="#3b82f6" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/></svg></div></div><div class="news-body"><div class="nbadge nb-blu">📋 دليل القبول</div><div class="news-title-s">الوثائق المطلوبة</div><p class="news-desc-s">تعرف على المستندات اللازمة لإتمام التسجيل حسب فئتك (طالب/دكتور/موظف)...</p><button class="btn-outline-ind" data-bs-toggle="modal" data-bs-target="#documentsModal">عرض القائمة</button></div></div></div>
      <div class="col-lg-4" data-reveal style="transition-delay:.24s"><div class="news-card"><div class="card-thumb th-vio"><div class="thumb-icon"><svg width="34" height="34" fill="#8b5cf6" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg></div></div><div class="news-body"><div class="nbadge nb-vio">✨ الشروط</div><div class="news-title-s">الشروط الواجب تحقيقها للتسجيل على السكن الجامعي</div><p class="news-desc-s">أن لا يكون لديه سكن في المدينة نفسها، وأن يبعد مسكنه أكثر من 40 كم...</p><button class="btn-outline-ind" data-bs-toggle="modal" data-bs-target="#documentsModal123">عرض القائمة</button></div></div></div>
    </div>
  </div>
</section>

<!-- ================================================================ HOW IT WORKS -->
<section id="how" class="how-section">
  <div class="container">
    <div class="text-center mb-5" data-reveal>
      <div class="eyebrow">خطوات بسيطة</div>
      <h2 class="sec-title">كيف يعمل النظام؟</h2>
      <div class="sec-line mx-auto mt-3"></div>
    </div>
    <div class="steps-row">
      <div class="step-item" data-reveal style="transition-delay:.05s">
        <div class="step-circle">1</div>
        <div class="step-title">أنشئ حساباً</div>
        <p class="step-desc">سجّل بياناتك الأساسية وفعّل حسابك عبر البريد</p>
      </div>
      <div class="step-item" data-reveal style="transition-delay:.15s">
        <div class="step-circle">2</div>
        <div class="step-title">أكمل ملفك</div>
        <p class="step-desc">أدخل بياناتك الأكاديمية والشخصية</p>
      </div>
      <div class="step-item" data-reveal style="transition-delay:.25s">
        <div class="step-circle">3</div>
        <div class="step-title">قدّم الطلب</div>
        <p class="step-desc">اختر المبنى المناسب وارفع الوثائق المطلوبة</p>
      </div>
      <div class="step-item" data-reveal style="transition-delay:.35s">
        <div class="step-circle">4</div>
        <div class="step-title">تابع الحالة</div>
        <p class="step-desc">راقب طلبك لحظياً واستلم إشعار القبول</p>
      </div>
    </div>
  </div>
</section>

<!-- ================================================================ FEATURES -->
<section id="features" class="features-section">
  <div class="container">
    <div class="text-center mb-5" data-reveal>
      <div class="eyebrow">ميزات السكن</div>
      <h2 class="sec-title">ما يميّز سكننا الجامعي</h2>
      <div class="sec-line mx-auto mt-3"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3" data-reveal style="transition-delay:.05s"><div class="feat-card"><div class="feat-icon">🛡️</div><div class="feat-title">أمان على مدار الساعة</div><p class="feat-desc">حراسة وكاميرات مراقبة في جميع المباني لضمان سلامة السكان</p></div></div>
      <div class="col-md-6 col-lg-3" data-reveal style="transition-delay:.12s"><div class="feat-card"><div class="feat-icon">🌐</div><div class="feat-title">إنترنت فائق السرعة</div><p class="feat-desc">شبكة واي فاي عالية السرعة في جميع الغرف والمناطق المشتركة</p></div></div>
      <div class="col-md-6 col-lg-3" data-reveal style="transition-delay:.2s"><div class="feat-card"><div class="feat-icon">🍽️</div><div class="feat-title">مطعم جامعي</div><p class="feat-desc">وجبات متنوعة ومغذية بأسعار مناسبة داخل حرم السكن</p></div></div>
      <div class="col-md-6 col-lg-3" data-reveal style="transition-delay:.28s"><div class="feat-card"><div class="feat-icon">📚</div><div class="feat-title">قاعات المذاكرة</div><p class="feat-desc">مكتبة وقاعات دراسة هادئة متاحة طوال اليوم</p></div></div>
      <div class="col-md-6 col-lg-3" data-reveal style="transition-delay:.05s"><div class="feat-card"><div class="feat-icon">⚕️</div><div class="feat-title">رعاية صحية</div><p class="feat-desc">عيادة طبية داخل السكن لخدمة الطلاب في أي وقت</p></div></div>
      <div class="col-md-6 col-lg-3" data-reveal style="transition-delay:.12s"><div class="feat-card"><div class="feat-icon">🏋️</div><div class="feat-title">نادٍ رياضي</div><p class="feat-desc">صالة رياضية مجهزة بأحدث المعدات لممارسة الرياضة</p></div></div>
      <div class="col-md-6 col-lg-3" data-reveal style="transition-delay:.2s"><div class="feat-card"><div class="feat-icon">🚌</div><div class="feat-title">مواصلات مجانية</div><p class="feat-desc">حافلات تربط السكن بمباني الكليات خلال أوقات الدراسة</p></div></div>
      <div class="col-md-6 col-lg-3" data-reveal style="transition-delay:.28s"><div class="feat-card"><div class="feat-icon">♿</div><div class="feat-title">إمكانية الوصول</div><p class="feat-desc">تصميم يراعي احتياجات ذوي الاحتياجات الخاصة في كل مكان</p></div></div>
    </div>
  </div>
</section>

<!-- ================================================================ ABOUT -->
<section id="about" class="about-section">
  <div class="about-dots"></div>
  <div class="about-blob about-blob-1"></div>
  <div class="about-blob about-blob-2"></div>
  <div class="container position-relative" style="z-index:2">
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-reveal="left">
        <div class="about-eyebrow">لماذا نظامنا؟</div>
        <h2 class="about-title">إدارة متكاملة<br><span>للسكن الجامعي</span></h2>
        <p class="about-desc">منصة رقمية متكاملة تهدف إلى تبسيط إجراءات الحجز والتسكين، مع توفير قناة تواصل مباشرة بين الإدارة والمستفيدين لضمان تجربة سكنية استثنائية.</p>
        <a href="{{ route('register') }}" class="btn-about">ابدأ الآن →</a>
      </div>
      <div class="col-lg-6" data-reveal="right">
        <div class="row g-3">
          <div class="col-6"><div class="feat-card-dark"><span class="fe">🚀</span><div class="ft">سريع وسهل</div><div class="fs">تسجيل في دقائق</div></div></div>
          <div class="col-6"><div class="feat-card-dark"><span class="fe">🔒</span><div class="ft">آمن تماماً</div><div class="fs">حماية بياناتك</div></div></div>
          <div class="col-6"><div class="feat-card-dark"><span class="fe">📱</span><div class="ft">متابعة فورية</div><div class="fs">تابع طلبك لحظياً</div></div></div>
          <div class="col-6"><div class="feat-card-dark"><span class="fe">💬</span><div class="ft">لا يوجد اختلاط</div><div class="fs">مباني مخصصة ذكور/إناث</div></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================================================================ FOOTER -->
<footer class="footer-s">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4" data-reveal>
        <div class="d-flex align-items-center gap-3 mb-3"><div class="f-brand-icon"><svg viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2m-2 0h-2M9 7h1m-1 4h1m4-4h1m-1 4h1M9 15h6"/></svg></div><span style="font-size:1.2rem;font-weight:900;color:var(--text)">سكن الجامعة</span></div>
        <p class="f-desc">نسعى لتوفير بيئة سكنية مثالية تدعم التفوق الأكاديمي وتنمي الروابط الاجتماعية بين أفراد المجتمع الجامعي.</p>
        <div class="d-flex gap-2">
          <a href="#" class="social-btn"><svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
          <a href="#" class="social-btn"><svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg></a>
          <a href="#" class="social-btn"><svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a>
        </div>
      </div>
      <div class="col-6 col-lg-2" data-reveal style="transition-delay:.1s">
        <div class="f-heading">روابط سريعة</div>
        <a href="#" class="f-link">الرئيسية</a>
        <a href="#about" class="f-link">من نحن</a>
        <a href="#news" class="f-link">الأخبار</a>
        <a href="{{ route('register') }}" class="f-link">التسجيل</a>
      </div>
      <div class="col-6 col-lg-2" data-reveal style="transition-delay:.2s">
        <div class="f-heading">الخدمات</div>
        <a href="{{ route('login') }}" class="f-link">تسجيل الدخول</a>
        <a href="#" class="f-link">الدعم الفني</a>
        <a href="#" class="f-link">الأسئلة الشائعة</a>
        <a href="#" class="f-link">تواصل معنا</a>
      </div>
      <div class="col-lg-4" data-reveal style="transition-delay:.3s">
        <div class="f-heading">ابقَ على اتصال</div>
        <p style="font-size:.83rem;color:var(--text-s);margin-bottom:12px">اشترك في نشرتنا البريدية لتصلك آخر الأخبار</p>
        <input type="email" class="f-input" placeholder="بريدك الإلكتروني...">
        <button class="btn-f-sub">اشتراك</button>
      </div>
    </div>
    <div class="f-bottom d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
      <p style="font-size:.81rem;color:var(--text-s);margin:0">&copy; 2025 نظام السكن الجامعي. جميع الحقوق محفوظة.</p>
      <div>
        <a href="#" class="f-link d-inline" style="margin:0 8px">الشروط والأحكام</a>
        <a href="#" class="f-link d-inline" style="margin:0 8px">سياسة الخصوصية</a>
      </div>
    </div>
  </div>
</footer>

<!-- ================================================================ MODAL 1 -->
<div class="modal fade" id="documentsModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-hdr"><h5 class="modal-title">📋 الوثائق المطلوبة للتسجيل</h5><button type="button" class="btn-close" data-bs-dismiss="modal" style="filter:brightness(0) invert(1)"></button></div>
      <div class="modal-body p-0">
        <ul class="nav nav-pills nav-fill p-3" style="background:#f8f9ff">
          <li class="nav-item"><button class="nav-link active fw-bold" data-bs-toggle="pill" data-bs-target="#ps">👨‍🎓 الطلاب</button></li>
          <li class="nav-item"><button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#pd">👨‍🏫 الدكاترة</button></li>
          <li class="nav-item"><button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#pe">💼 الموظفين</button></li>
        </ul>
        <div class="tab-content p-4">
          <div class="tab-pane fade show active" id="ps">
            <h5 style="color:var(--indigo-d);font-weight:800;margin-bottom:16px">📚 مستندات الطلاب</h5>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">صورتين عن الهوية الشخصية للوجهين</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">وثيقة القبول الجامعي (للمستجدين) شهادة البكالوريا</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">كشف علامات آخر فصل دراسي (للقدامى) أو وصل الجامعي</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">صورة شخصية حديثة</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">سند إقامة</div></div>
          </div>
          <div class="tab-pane fade" id="pd">
            <h5 style="color:var(--indigo-d);font-weight:800;margin-bottom:16px">👨‍🏫 مستندات الدكاترة</h5>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">صورتين عن الهوية الشخصية للوجهين</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">البطاقة الوظيفية الجامعية</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">قرار التعيين أو المباشرة</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">بيان عائلي</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">سند إقامة</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">صورة عن الكتاب المرفوع للإدارة</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">صورة عن بطاقة المعلمين</div></div>
          </div>
          <div class="tab-pane fade" id="pe">
            <h5 style="color:var(--indigo-d);font-weight:800;margin-bottom:16px">💼 مستندات الموظفين</h5>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">صورة شخصية حديثة</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">بيان عائلي</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">سند إقامة</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">صورة عن الكتاب المرفوع للإدارة</div></div>
            <div class="doc-item"><div class="doc-chk">✓</div><div class="doc-txt">صورة عن بطاقة المعلمين</div></div>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="background:#f8f9ff;border:none;border-radius:0 0 20px 20px">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إغلاق</button>
        <a href="{{ route('register') }}" class="btn-m-p">ابدأ التسجيل</a>
      </div>
    </div>
  </div>
</div>

<!-- ================================================================ MODAL 2 -->
<div class="modal fade" id="documentsModal123" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-hdr"><h5 class="modal-title">📋 الشروط الواجب تحقيقها للتسجيل</h5><button type="button" class="btn-close" data-bs-dismiss="modal" style="filter:brightness(0) invert(1)"></button></div>
      <div class="modal-body p-4">
        <div class="doc-item"><div class="doc-chk">1</div><div class="doc-txt">أن لا يكون لديه سكن في المدينة نفسها.</div></div>
        <div class="doc-item"><div class="doc-chk">2</div><div class="doc-txt">أن لا يكون قد تم فصله من السكن الجامعي في السنوات السابقة.</div></div>
        <div class="doc-item"><div class="doc-chk">3</div><div class="doc-txt">أن لا يكون قد تم فصله من الجامعة في السنوات السابقة.</div></div>
        <div class="doc-item"><div class="doc-chk">4</div><div class="doc-txt">أن يبعد مسكنه أكثر من 40 كم عن الجامعة.</div></div>
        <div class="doc-item"><div class="doc-chk">5</div><div class="doc-txt">الأولوية للطلاب ذوي الكليات التطبيقية.</div></div>
      </div>
      <div class="modal-footer" style="background:#f8f9ff;border:none;border-radius:0 0 20px 20px">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إغلاق</button>
        <a href="{{ route('register') }}" class="btn-m-p">ابدأ التسجيل</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* ── SCROLL PROGRESS ── */
const prog = document.getElementById('scroll-progress');
window.addEventListener('scroll', () => {
  const pct = window.scrollY / (document.documentElement.scrollHeight - window.innerHeight);
  prog.style.transform = `scaleX(${pct})`;
});

/* ── PARTICLES ── */
const canvas = document.getElementById('particles-canvas');
const ctx = canvas.getContext('2d');
let W, H, particles = [];

function resizeCanvas() {
  W = canvas.width = canvas.offsetWidth;
  H = canvas.height = canvas.offsetHeight;
}

class Particle {
  constructor() { this.reset(); }
  reset() {
    this.x = Math.random() * W;
    this.y = Math.random() * H;
    this.r = Math.random() * 2.5 + .5;
    this.vx = (Math.random() - .5) * .4;
    this.vy = (Math.random() - .5) * .4;
    this.alpha = Math.random() * .35 + .08;
    this.color = Math.random() > .5 ? '99,102,241' : '139,92,246';
  }
  update() {
    this.x += this.vx; this.y += this.vy;
    if (this.x < 0 || this.x > W || this.y < 0 || this.y > H) this.reset();
  }
  draw() {
    ctx.beginPath();
    ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
    ctx.fillStyle = `rgba(${this.color},${this.alpha})`;
    ctx.fill();
  }
}

function initParticles() {
  resizeCanvas();
  particles = Array.from({length: 60}, () => new Particle());
}

function drawConnections() {
  for (let i = 0; i < particles.length; i++) {
    for (let j = i + 1; j < particles.length; j++) {
      const dx = particles[i].x - particles[j].x;
      const dy = particles[i].y - particles[j].y;
      const dist = Math.sqrt(dx * dx + dy * dy);
      if (dist < 100) {
        ctx.beginPath();
        ctx.moveTo(particles[i].x, particles[i].y);
        ctx.lineTo(particles[j].x, particles[j].y);
        ctx.strokeStyle = `rgba(99,102,241,${.07 * (1 - dist/100)})`;
        ctx.lineWidth = .7;
        ctx.stroke();
      }
    }
  }
}

function animateParticles() {
  ctx.clearRect(0, 0, W, H);
  particles.forEach(p => { p.update(); p.draw(); });
  drawConnections();
  requestAnimationFrame(animateParticles);
}

initParticles();
animateParticles();
window.addEventListener('resize', initParticles);

/* ── TYPING ANIMATION ── */
const words = ['بيتك الجامعي', 'مستقبلك الأكاديمي', 'مجتمعك الجامعي'];
let wi = 0, ci = 0, deleting = false;
const typed = document.getElementById('typed-text');

function typeLoop() {
  const w = words[wi];
  if (!deleting) {
    typed.textContent = w.slice(0, ++ci);
    if (ci === w.length) { deleting = true; setTimeout(typeLoop, 1800); return; }
  } else {
    typed.textContent = w.slice(0, --ci);
    if (ci === 0) { deleting = false; wi = (wi + 1) % words.length; setTimeout(typeLoop, 400); return; }
  }
  setTimeout(typeLoop, deleting ? 60 : 90);
}
typeLoop();

/* ── SCROLL REVEAL ── */
const revealEls = document.querySelectorAll('[data-reveal]');
const revealObs = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('revealed'); revealObs.unobserve(e.target); } });
}, { threshold: .12 });
revealEls.forEach(el => revealObs.observe(el));

/* ── COUNTER ── */
const counterObs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (!e.isIntersecting) return;
    const el = e.target, target = +el.dataset.target, dur = 2000;
    let t0 = null;
    const step = ts => {
      if (!t0) t0 = ts;
      const p = Math.min((ts - t0) / dur, 1);
      el.textContent = Math.floor(p * target).toLocaleString('ar-SA');
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
    counterObs.unobserve(el);
  });
}, { threshold: .5 });
document.querySelectorAll('.stat-num').forEach(el => counterObs.observe(el));

/* ── SMOOTH SCROLL ── */
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const id = a.getAttribute('href');
    if (['#','#ps','#pd','#pe'].includes(id)) return;
    e.preventDefault();
    const el = document.querySelector(id);
    if (el) window.scrollTo({ top: el.getBoundingClientRect().top + pageYOffset - 76, behavior: 'smooth' });
  });
});

/* ── NAVBAR SHADOW on SCROLL ── */
window.addEventListener('scroll', () => {
  document.querySelector('.navbar-glass').style.boxShadow =
    window.scrollY > 40 ? '0 4px 32px rgba(99,102,241,.13)' : '0 2px 24px rgba(99,102,241,.07)';
});
</script>
</body>
</html>
