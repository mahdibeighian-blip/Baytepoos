<?php if (!defined('ABSPATH')) exit; ?>
<!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;900&display=swap" rel="stylesheet">
<style>
:root{--ink:#0E1726;--mut:#5E6B7C;--blue:#2554F5;--navy:#14215C;--line:#E3E8EF}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;background:#fff;color:var(--ink);font-family:Vazirmatn,Tahoma,sans-serif;line-height:1.8;overflow-x:clip}
a{color:var(--blue);text-decoration:none}
#bgw{position:fixed;inset:-20%;z-index:-1;pointer-events:none;transform:rotate(-14deg)}
@keyframes rv{from{opacity:0;transform:translateY(60px) scale(.96)}}
@supports (animation-timeline:view()){.rv{animation:rv linear both;animation-timeline:view();animation-range:entry 0% cover 28%}}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:46px;padding:0 22px;border-radius:999px;background:var(--blue);color:#fff;font-weight:500;font-size:15px;border:0;cursor:pointer;font-family:inherit;transition:font-weight .15s,box-shadow .2s,transform .2s,background .2s;white-space:nowrap}
.btn:hover{font-weight:900;color:#fff;box-shadow:0 10px 26px rgba(37,84,245,.35);transform:translateY(-1px)}
.btn.lt{background:#F3F5FA;color:#26324A}.btn.lt:hover{color:#26324A;box-shadow:0 10px 26px rgba(14,23,38,.1)}
.page{padding:0 14px}
.hero{position:relative;margin-top:16px;border-radius:44px;background:linear-gradient(160deg,#EAF0FF 0%,#F0ECFF 100%);overflow:hidden;padding:130px clamp(20px,5vw,64px) 60px}
.hero .blob,.blob{position:absolute;border-radius:50%;filter:blur(50px);opacity:.7;pointer-events:none}
.tab{position:absolute;top:0;left:50%;transform:translateX(-50%);background:#fff;padding:12px 40px 20px;border-radius:0 0 46px 46px;display:flex;align-items:center;gap:34px;z-index:3;white-space:nowrap}
.tab:before,.tab:after{content:"";position:absolute;top:0;width:52px;height:52px}
.tab:before{right:-52px;background:radial-gradient(circle at 100% 100%,transparent 51px,#fff 52px)}.tab:after{left:-52px;background:radial-gradient(circle at 0 100%,transparent 51px,#fff 52px)}
.tab a{color:#3B4757;font-size:15px}.tab a:hover,.tab a.cur{color:var(--blue)}.tab a.cur{font-weight:700}
.corner{position:absolute;top:22px;z-index:3;display:flex;gap:8px;align-items:center}
.ic{position:relative;width:46px;height:46px;border-radius:50%;background:#fff;display:inline-flex;align-items:center;justify-content:center}
.badge{position:absolute;top:-4px;left:-4px;min-width:20px;height:20px;padding:0 5px;border-radius:999px;background:#E5484D;color:#fff;font-size:11px;font-weight:700;display:none;align-items:center;justify-content:center;line-height:1}
.badge.on{display:inline-flex}
.h1{position:relative;margin:0;font-size:clamp(34px,5vw,56px);font-weight:900;line-height:1.3;letter-spacing:-1px}.h1 span{color:var(--blue)}
.lead{position:relative;margin:14px 0 0;max-width:560px;color:#4E5B6C;font-size:17px}
.kick{position:relative;display:inline-block;padding:5px 14px;border-radius:999px;background:#fff;color:var(--blue);font-size:14px;font-weight:700;margin-bottom:14px}
.h2{margin:0 0 8px;font-size:clamp(26px,3.4vw,38px);font-weight:900;line-height:1.35}
.wrap{max-width:1180px;margin:0 auto;padding:70px 6px 20px}
.card{background:#fff;border:1px solid #EDF0F4;border-radius:32px;transition:transform .35s,box-shadow .35s}
.f{display:flex;flex-direction:column;gap:6px}.f label,.f .lb{font-size:14px;font-weight:700;color:#26324A}
.f input,.f textarea,.f select{width:100%;min-height:56px;border-radius:18px;border:1.5px solid var(--line);background:#FBFCFE;padding:14px 18px;font:inherit;font-size:16px;color:var(--ink);transition:border-color .2s,box-shadow .2s,background .2s;resize:vertical}
.f textarea{min-height:120px}
.f input:focus,.f textarea:focus,.f select:focus{outline:none;border-color:var(--blue);background:#fff;box-shadow:0 0 0 4px rgba(37,84,245,.12)}
.ltr{direction:ltr;text-align:right}
.chips{display:flex;flex-wrap:wrap;gap:8px}
.chips input{position:absolute;opacity:0;pointer-events:none}
.chips label{display:inline-flex;align-items:center;min-height:44px;padding:0 18px;border-radius:999px;border:1.5px solid var(--line);background:#fff;font-size:14px;font-weight:500;color:#26324A;cursor:pointer;transition:all .25s}
.chips input:checked+label{background:var(--ink);border-color:var(--ink);color:#fff}
.chips input:focus-visible+label{box-shadow:0 0 0 4px rgba(37,84,245,.2)}
.err{margin:0;min-height:1.4em;font-size:13px;color:#C9372C}
.done{display:none;flex-direction:column;align-items:center;justify-content:center;text-align:center;gap:10px;padding:30px 0;animation:rv .6s both}.done.on{display:flex}
.done .c{width:90px;height:90px;border-radius:50%;background:#E7F6EE;display:flex;align-items:center;justify-content:center}
.done path{stroke-dasharray:40;stroke-dashoffset:40;animation:dr .6s .2s forwards}@keyframes dr{to{stroke-dashoffset:0}}
.foot{margin:60px auto 0;max-width:1180px;padding:26px 6px 34px;border-top:1px solid #EEF1F6;display:flex;flex-wrap:wrap;gap:14px;align-items:center;justify-content:space-between;font-size:13px;color:var(--mut)}
.plogo{position:absolute;top:14px;left:14px;width:40px;height:40px;border-radius:50%;box-shadow:0 8px 18px rgba(20,33,92,.25);z-index:2;display:block}
.foot nav{display:flex;flex-wrap:wrap;gap:18px}.foot nav a{color:#3B4757}
@media (max-width:900px){.tab{gap:16px;padding:10px 16px 14px}.tab .hide{display:none}.corner .hide{display:none}.corner{top:84px}.hero{padding-top:150px;border-radius:34px}.foot{justify-content:center;text-align:center}}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}

.hg{position:relative;display:grid;grid-template-columns:1.05fr .95fr;gap:30px;align-items:center}
.orb{position:relative;height:380px}
.orb .ring{position:absolute;left:50%;top:50%;border-radius:50%;border:1.5px dashed rgba(37,84,245,.25);transform:translate(-50%,-50%)}
.orb .r1{width:200px;height:200px}.orb .r2{width:300px;height:300px;animation:spin 40s linear infinite}.orb .r3{width:380px;height:380px;animation:spin 60s linear infinite reverse}
@keyframes spin{to{transform:translate(-50%,-50%) rotate(360deg)}}
.orb .pin{position:absolute;width:40px;height:40px;border-radius:50%;background:#fff;box-shadow:0 10px 24px rgba(37,84,245,.2);display:flex;align-items:center;justify-content:center}
.orb .core{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,.7);backdrop-filter:blur(14px);border:1px solid #fff;box-shadow:0 30px 60px rgba(37,84,245,.2);display:flex;align-items:center;justify-content:center}
.orb .core img{height:170px;width:auto;margin-top:-30px;filter:drop-shadow(0 20px 20px rgba(14,23,38,.25))}
.orb .tag{position:absolute;padding:8px 14px;border-radius:16px;background:#fff;box-shadow:0 12px 28px rgba(14,23,38,.1);font-size:13px;font-weight:700;white-space:nowrap;animation:fl 5s ease-in-out infinite}
@keyframes fl{50%{transform:translateY(-10px)}}
.ben{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:26px;margin-top:50px;position:relative}
.ben>div{aspect-ratio:1;padding:26px;border-radius:34px;background:rgba(255,255,255,.7);backdrop-filter:blur(18px);border:1px solid rgba(255,255,255,.95);box-shadow:0 24px 50px rgba(37,84,245,.08);display:flex;flex-direction:column;justify-content:space-between;transition:transform .35s,box-shadow .35s}
.ben>div:hover{transform:translateY(-8px);box-shadow:0 34px 60px rgba(37,84,245,.16)}
.bi{width:72px;height:72px;border-radius:24px;display:flex;align-items:center;justify-content:center;box-shadow:0 14px 28px rgba(37,84,245,.25)}
.ben b{display:block;font-size:19px;margin-bottom:4px}.ben p{margin:0;color:var(--mut);font-size:14px}
.steps{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:28px;counter-reset:s}
.steps div{position:relative;padding:30px 26px;border-radius:30px;background:#fff;border:1px solid #EDF0F4}
.steps div:before{counter-increment:s;content:counter(s,persian);position:absolute;left:22px;top:14px;font-size:64px;font-weight:900;color:#EEF2FC;line-height:1}
.steps b{position:relative;font-size:19px}.steps p{position:relative;margin:6px 0 0;color:var(--mut)}
.ag{display:grid;grid-template-columns:400px 1fr;gap:26px;margin-top:70px;align-items:start}
.gw{position:relative;width:400px;height:560px;position:sticky;top:20px}
.gw .blob{filter:blur(30px);opacity:.8}
.gc{position:absolute;inset:0;filter:drop-shadow(0 30px 45px rgba(37,84,245,.18)) drop-shadow(0 4px 10px rgba(14,23,38,.06))}
.gc .bgl{position:absolute;inset:0;clip-path:path('M44,0 H356 A44,44 0 0 1 400,44 V516 A44,44 0 0 1 356,560 H187.9 A60,60 0 0 1 127.95,501.8 A72,72 0 0 0 53.8,432.05 A60,60 0 0 1 0,372.1 V44 A44,44 0 0 1 44,0 Z');background:linear-gradient(155deg,rgba(255,255,255,.7) 0%,rgba(240,242,255,.52) 50%,rgba(226,230,255,.58) 100%);backdrop-filter:blur(34px) saturate(1.5);-webkit-backdrop-filter:blur(34px) saturate(1.5)}
.gc .edge{position:absolute;inset:0;width:400px;height:560px;pointer-events:none}
.gc .logo{position:absolute;left:0;top:448px;width:112px;height:112px;border-radius:50%;box-shadow:0 16px 34px rgba(20,33,92,.35)}
.gc .in{position:relative;padding:28px 32px 0}
.gc ul{list-style:none;padding:0;margin:16px 0 0;display:flex;flex-direction:column;gap:12px}
.gc li{display:flex;gap:10px;align-items:flex-start;color:#26324A}.gc li:before{content:"✓";flex:none;width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.85);color:var(--blue);font-weight:900;display:flex;align-items:center;justify-content:center;font-size:13px}
.agf{border-radius:40px;background:#fff;border:1px solid #EEF1F6;box-shadow:0 30px 60px rgba(14,23,38,.06);padding:clamp(24px,4vw,44px)}
.two{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.f select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%235E6B7C' stroke-width='2.4'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:left 18px center;padding-left:42px}
.f select:disabled{opacity:.55}
#otherBox{display:none;margin-top:10px}#otherBox.on{display:block;animation:rv .35s both}
@media (max-width:1000px){.hg{grid-template-columns:1fr}.orb{height:300px;transform:scale(.8)}.ben{grid-template-columns:1fr 1fr;gap:16px}.steps,.ag,.two{grid-template-columns:1fr}.gw{width:100%;height:auto;min-height:420px;position:relative;top:0}.gc .bgl{clip-path:none;border-radius:40px}.gc .edge{display:none}.gc .logo{top:auto;bottom:-14px;left:-4px;width:90px;height:90px}.gc .in{padding-bottom:90px}}
@media (max-width:480px){.ben>div{aspect-ratio:auto;min-height:190px}}
</style>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php if (function_exists("wp_body_open")) wp_body_open(); ?>
<svg id="bgw" aria-hidden="true" viewBox="0 0 1600 1600" preserveAspectRatio="none"></svg>
<div class="page">
<section class="hero">
<div class="blob" aria-hidden="true" style="width:340px;height:340px;background:#C4D2FF;top:-80px;right:-60px"></div>
<div class="blob" aria-hidden="true" style="width:300px;height:300px;background:#DCCBFF;bottom:-80px;left:-40px"></div>
<nav class="tab" aria-label="منوی اصلی"><a href="<?php echo esc_url(home_url('/')); ?>" style="display:flex;align-items:center;gap:10px;color:var(--ink);font-weight:900;font-size:18px;margin-left:12px"><span style="width:36px;height:36px;display:block"><i class="lg"></i></span>بایت پوز</a><a class="" href="<?php echo esc_url(bp_url('products')); ?>">محصولات</a><a class="hide" href="<?php echo esc_url(bp_url('guide')); ?>">راهنمای خرید</a><a class="hide cur" href="<?php echo esc_url(bp_url('agency')); ?>" aria-current="page">دریافت نمایندگی</a><a class="" href="<?php echo esc_url(bp_url('contact')); ?>">تماس با ما</a></nav><div class="corner" style="right:22px"><a class="btn hide" href="<?php echo esc_url(bp_url('contact')); ?>">مشاوره رایگان</a></div><div class="corner" style="left:22px"><a class="ic" href="<?php echo esc_url(bp_url('cart')); ?>" aria-label="سبد خرید"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0E1726" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 3H2"/><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/></svg><span class="badge" id="cb"></span></a><a class="btn" href="<?php echo esc_url(bp_url('login')); ?>">عضویت / ورود</a></div>
<div class="hg">
<div>
<span class="kick">همکاری با بایت پوز</span>
<h1 class="h1">نماینده‌ی بایت پوز<br><span>در شهر خودت</span> شو</h1>
<p class="lead">کارتخوان‌های سیار رو با قیمت همکاری بگیر، با پشتیبانی ما بفروش و راه‌اندازی کن.</p>
<a class="btn" href="#af" style="margin-top:24px;min-height:54px;padding:0 28px;font-size:16px;position:relative">ثبت درخواست نمایندگی ←</a>
</div>
<div class="orb" aria-hidden="true">
<span class="ring r1"></span><span class="ring r2"><span class="pin" style="top:-20px;left:130px">📍</span><span class="pin" style="bottom:10px;left:20px">📍</span><span class="pin" style="top:120px;right:-20px">📍</span></span><span class="ring r3"><span class="pin" style="top:40px;left:30px">📍</span><span class="pin" style="bottom:-20px;right:150px">📍</span></span>
<div class="core"><img id="coreImg" alt=""></div>
<span class="tag" style="top:30px;right:0">🤝 شبکه‌ی نماینده‌های بایت پوز</span>
<span class="tag" style="bottom:40px;left:0;animation-delay:1.5s">🚀 فروش در شهر خودت</span>
</div>
</div>
<div class="ben">
<div class="rv"><span class="bi" style="background:linear-gradient(145deg,#5B7CFF,#2554F5)"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.6" fill="#fff"/><path d="M10 15l5-5"/></svg></span><div><b>قیمت همکاری</b><p>تخفیف ویژه روی همه‌ی مدل‌ها</p></div></div>
<div class="rv"><span class="bi" style="background:linear-gradient(145deg,#33C3A1,#14936F)"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="2" fill="rgba(255,255,255,.3)"/><circle cx="17" cy="18" r="2" fill="rgba(255,255,255,.3)"/><path d="M1 4h7"/></svg></span><div><b>تأمین سریع</b><p>ارسال کالا به شهر خودت</p></div></div>
<div class="rv"><span class="bi" style="background:linear-gradient(145deg,#FFB347,#F07C1B)"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a4 4 0 0 0 5 5L12 19a2.1 2.1 0 0 1-3-3z"/><path d="M5 3l2 2M3 5l2 2M2 9h3M9 2v3"/></svg></span><div><b>آموزش راه‌اندازی</b><p>یاد می‌گیری خودت دستگاه رو فعال کنی</p></div></div>
<div class="rv"><span class="bi" style="background:linear-gradient(145deg,#B07CFF,#7A4BEB)"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-8-4.5-8-11a5 5 0 0 1 8-4 5 5 0 0 1 8 4c0 6.5-8 11-8 11z"/><path d="M8.5 11.5l2.2 2.2 4.8-4.8"/></svg></span><div><b>پشتیبانی همیشگی</b><p>هر سوالی داشتی، ما کنارت هستیم</p></div></div>
</div>
</section>
<main class="wrap" style="padding-top:70px">
<h2 class="h2 rv">مسیر نماینده شدن</h2>
<div class="steps">
<div class="rv"><b>درخواستت رو ثبت کن</b><p>فرم پایین رو پر کن؛ چند دقیقه بیشتر وقت نمی‌گیره.</p></div>
<div class="rv"><b>باهات تماس می‌گیریم</b><p>شرایط و قیمت‌ها رو تلفنی برات توضیح می‌دیم.</p></div>
<div class="rv"><b>شروع همکاری</b><p>قرارداد، آموزش و اولین سفارشت.</p></div>
</div>
<div class="ag">
<aside class="gw rv">
<div class="blob" aria-hidden="true" style="width:240px;height:240px;background:#6F8CFF;top:20px;right:20px"></div>
<div class="blob" aria-hidden="true" style="width:210px;height:210px;background:#B79BFF;top:220px;left:90px;opacity:.7"></div>
<div class="blob" aria-hidden="true" style="width:180px;height:180px;background:#7FE3FF;bottom:20px;right:90px;opacity:.75"></div>
<div class="gc">
<div class="bgl"></div>
<svg class="edge" viewBox="0 0 400 560" aria-hidden="true"><defs><linearGradient id="eg2" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff"/><stop offset=".6" stop-color="#fff" stop-opacity=".35"/><stop offset="1" stop-color="#fff" stop-opacity=".9"/></linearGradient></defs><path d="M44,0 H356 A44,44 0 0 1 400,44 V516 A44,44 0 0 1 356,560 H187.9 A60,60 0 0 1 127.95,501.8 A72,72 0 0 0 53.8,432.05 A60,60 0 0 1 0,372.1 V44 A44,44 0 0 1 44,0 Z" fill="none" stroke="url(#eg2)" stroke-width="2"/></svg>
<div class="in">
<h2 style="margin:0;font-size:26px;font-weight:900;color:#0E1726">شرایط نمایندگی</h2>
<ul><li>حداقل ۱۸ سال سن</li><li>کارت ملی و شماره موبایل به نام خودت</li><li>یه گوشی هوشمند برای ثبت درخواست‌ها</li><li>گذروندن یه آموزش کوتاه و رایگان بایت پوز</li></ul>
</div>
<div class="logo" aria-label="لوگوی بایت پوز"><i class="lg"></i></div>
</div>
</aside>
<section class="agf rv" aria-labelledby="afh">
<div id="fbox"><h2 class="h2" id="afh">فرم درخواست نمایندگی</h2>
<form id="af" novalidate style="display:flex;flex-direction:column;gap:16px;margin-top:16px">
<div class="two"><div class="f"><label for="an">نام و نام خانوادگی</label><input id="an" autocomplete="name" placeholder="مثلاً علی محمدی"></div>
<div class="f"><label for="ap">شماره موبایل</label><input id="ap" class="ltr" type="tel" inputmode="numeric" autocomplete="tel" maxlength="11" placeholder="09xx xxx xxxx"></div></div>
<div class="two"><div class="f"><label for="ao">استان</label><select id="ao"><option value="">انتخاب استان</option></select></div>
<div class="f"><label for="ac">شهر</label><select id="ac" disabled><option value="">اول استان رو انتخاب کن</option></select></div></div>
<div class="f" id="cityOther" style="display:none"><label for="aco">نام شهرت</label><input id="aco" placeholder="اسم شهر رو بنویس"></div>
<fieldset class="f" style="border:0;padding:0;margin:0"><legend class="lb" style="padding:0;margin-bottom:8px">نوع فعالیت</legend><div class="chips">
<input type="radio" name="w" id="w1" checked><label for="w1">کافی‌نت</label><input type="radio" name="w" id="w2"><label for="w2">دفتر پیشخوان</label><input type="radio" name="w" id="w3"><label for="w3">دفتر فروش</label><input type="radio" name="w" id="w4"><label for="w4">سایر</label></div>
<div id="otherBox" class="f"><input id="aw" placeholder="نوع فعالیتت رو بنویس"></div></fieldset>
<fieldset class="f" style="border:0;padding:0;margin:0"><legend class="lb" style="padding:0;margin-bottom:8px">سابقه فروش کارتخوان</legend><div class="chips">
<input type="radio" name="x" id="x1" checked><label for="x1">ندارم</label><input type="radio" name="x" id="x2"><label for="x2">کمتر از ۲ سال</label><input type="radio" name="x" id="x3"><label for="x3">بیشتر از ۲ سال</label></div></fieldset>
<div class="f"><label for="am">توضیحات <span style="font-weight:400;color:#8A96A8">(اختیاری)</span></label><textarea id="am" maxlength="500" placeholder="هر چیزی که فکر می‌کنی باید بدونیم…"></textarea></div>
<p class="err" id="ae" role="alert"></p>
<button class="btn" type="submit" style="min-height:58px;border-radius:18px;font-size:17px;font-weight:700">ثبت درخواست نمایندگی</button>
</form></div>
<div class="done" id="done" role="status"><div class="c"><svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#1A8754" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div><h2 class="h2">درخواستت ثبت شد!</h2><p style="margin:0;color:var(--mut)">کارشناس‌های ما به‌زودی باهات تماس می‌گیرن.</p></div>
</section></div>
</main>
<footer class="foot"><span>تمامی حقوق برای بایت پوز محفوظ است.</span><nav aria-label="پیوندهای پایین صفحه"><a href="<?php echo esc_url(home_url('/')); ?>">صفحه اصلی</a><a href="<?php echo esc_url(bp_url('products')); ?>">محصولات</a><a href="<?php echo esc_url(bp_url('blog')); ?>">مقالات</a><a href="<?php echo esc_url(bp_url('track')); ?>">پیگیری سفارش</a><a href="<?php echo esc_url(bp_url('warranty')); ?>">گارانتی</a><a href="<?php echo esc_url(bp_url('about')); ?>">درباره ما</a><a href="<?php echo esc_url(bp_url('terms')); ?>">قوانین و حریم خصوصی</a><a href="<?php echo esc_url(bp_url('contact')); ?>">تماس با ما</a></nav></footer>
</div>
<script>
var IM=<?php echo bp_images_json(); ?>;
var LG='<svg viewBox="0 0 64 64" aria-hidden="true" style="width:100%;height:100%;display:block"><circle cx="32" cy="32" r="32" fill="#14215C"/><rect x="21" y="13" width="22" height="36" rx="6" fill="none" stroke="#fff" stroke-width="3.2"/><rect x="25.5" y="18" width="13" height="9" rx="2" fill="#2554F5"/><circle cx="27" cy="34" r="1.8" fill="#fff"/><circle cx="32" cy="34" r="1.8" fill="#fff"/><circle cx="37" cy="34" r="1.8" fill="#fff"/><circle cx="27" cy="40" r="1.8" fill="#fff"/><circle cx="32" cy="40" r="1.8" fill="#fff"/><circle cx="37" cy="40" r="1.8" fill="#6F8CFF"/><path d="M47 24a10 10 0 0 1 0 14M51 20a16 16 0 0 1 0 22" fill="none" stroke="#6F8CFF" stroke-width="2.6" stroke-linecap="round"/></svg>';
document.querySelectorAll('.lg').forEach(function(e){e.outerHTML=LG});
function Wv(n,amp,lam,op,sw,b0,gap){var s='';for(var i=0;i<n;i++){var d='',b=b0+i*gap;for(var x=-60;x<=1660;x+=20){d+=(d?' L':'M')+x+','+(b+amp*Math.sin(2*Math.PI*x/lam+i*.5)).toFixed(1)}s+='<path d="'+d+'" fill="none" stroke="#2554F5" stroke-opacity="'+(op+i*.02).toFixed(3)+'" stroke-width="'+sw+'"/>'}return s}
(function(){var bs='';for(var g=0;g<5;g++)bs+=Wv(6,120,1400,.07,2.6,120+g*320,22);document.getElementById('bgw').innerHTML=bs})();
function fa2en(s){return String(s).replace(/[۰-۹]/g,function(d){return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d)})}
function faNum(n){return String(n).replace(/\d/g,function(d){return '۰۱۲۳۴۵۶۷۸۹'[d]})}
function money(n){return faNum(String(n).replace(/\B(?=(\d{3})+(?!\d))/g,','))}
function getCart(){try{return JSON.parse(localStorage.getItem('bp_cart')||'{}')}catch(e){return window._cart||{}}}
function setCart(c){window._cart=c;try{localStorage.setItem('bp_cart',JSON.stringify(c))}catch(e){}badge()}
function badge(){var n=window.BPC||0;var b=document.getElementById('cb');if(b){b.textContent=faNum(n);b.classList.toggle('on',n>0)}}
badge();
document.querySelectorAll('input[type=tel]').forEach(function(i){i.addEventListener('input',function(){i.value=fa2en(i.value).replace(/\D/g,'')})});
var P=<?php echo bp_products_json(); ?>;
function lb(){return '<span class="plogo" aria-hidden="true">'+LG+'</span>'}
function img(id,st){return '<img src="'+IM[id]+'" alt="" style="display:block;'+(st||'')+'">'}
function price(p){return p?money(p)+' <span style="font-size:12px;color:#5E6B7C;font-weight:500">تومان</span>':'<span style="color:#5E6B7C">[قیمت]</span>'}

var PROV={"آذربایجان شرقی": ["تبریز", "مراغه", "مرند", "میانه", "اهر", "بناب", "سراب"], "آذربایجان غربی": ["ارومیه", "خوی", "مهاباد", "میاندوآب", "بوکان", "سلماس", "نقده"], "اردبیل": ["اردبیل", "پارس‌آباد", "مشگین‌شهر", "خلخال", "گرمی"], "اصفهان": ["اصفهان", "کاشان", "نجف‌آباد", "خمینی‌شهر", "شاهین‌شهر", "شهرضا", "گلپایگان"], "البرز": ["کرج", "فردیس", "نظرآباد", "هشتگرد", "محمدشهر", "ماهدشت"], "ایلام": ["ایلام", "دهلران", "ایوان", "آبدانان", "مهران"], "بوشهر": ["بوشهر", "برازجان", "گناوه", "کنگان", "دیر"], "تهران": ["تهران", "اسلامشهر", "شهریار", "ری", "ورامین", "قدس", "پاکدشت", "رباط‌کریم"], "چهارمحال و بختیاری": ["شهرکرد", "بروجن", "فارسان", "لردگان"], "خراسان جنوبی": ["بیرجند", "قائن", "فردوس", "طبس"], "خراسان رضوی": ["مشهد", "نیشابور", "سبزوار", "تربت حیدریه", "قوچان", "کاشمر", "تربت جام"], "خراسان شمالی": ["بجنورد", "شیروان", "اسفراین"], "خوزستان": ["اهواز", "دزفول", "آبادان", "خرمشهر", "بهبهان", "ماهشهر", "اندیمشک", "شوشتر"], "زنجان": ["زنجان", "ابهر", "خرمدره", "قیدار"], "سمنان": ["سمنان", "شاهرود", "دامغان", "گرمسار"], "سیستان و بلوچستان": ["زاهدان", "زابل", "چابهار", "ایرانشهر", "سراوان"], "فارس": ["شیراز", "مرودشت", "جهرم", "فسا", "کازرون", "لار", "داراب"], "قزوین": ["قزوین", "بوئین‌زهرا", "تاکستان", "الوند", "آبیک", "محمدیه"], "قم": ["قم"], "کردستان": ["سنندج", "سقز", "مریوان", "بانه", "قروه"], "کرمان": ["کرمان", "رفسنجان", "سیرجان", "جیرفت", "بم", "زرند"], "کرمانشاه": ["کرمانشاه", "اسلام‌آباد غرب", "کنگاور", "هرسین"], "کهگیلویه و بویراحمد": ["یاسوج", "دوگنبدان", "دهدشت"], "گلستان": ["گرگان", "گنبد کاووس", "علی‌آباد کتول", "بندر ترکمن"], "گیلان": ["رشت", "بندر انزلی", "لاهیجان", "لنگرود", "تالش", "آستارا"], "لرستان": ["خرم‌آباد", "بروجرد", "دورود", "الیگودرز", "کوهدشت"], "مازندران": ["ساری", "بابل", "آمل", "قائم‌شهر", "بهشهر", "چالوس", "تنکابن"], "مرکزی": ["اراک", "ساوه", "خمین", "محلات", "دلیجان"], "هرمزگان": ["بندرعباس", "میناب", "قشم", "کیش", "بندر لنگه"], "همدان": ["همدان", "ملایر", "نهاوند", "تویسرکان", "اسدآباد"], "یزد": ["یزد", "میبد", "اردکان", "بافق", "مهریز"]};
document.getElementById('coreImg').src=IM.i90;
var ao=document.getElementById('ao'),ac=document.getElementById('ac'),co=document.getElementById('cityOther');
Object.keys(PROV).forEach(function(p){var o=document.createElement('option');o.value=o.textContent=p;ao.appendChild(o)});
ao.onchange=function(){ac.innerHTML='';co.style.display='none';if(!ao.value){ac.disabled=true;ac.innerHTML='<option value="">اول استان رو انتخاب کن</option>';return}ac.disabled=false;ac.innerHTML='<option value="">انتخاب شهر</option>'+PROV[ao.value].map(function(c){return '<option>'+c+'</option>'}).join('')+'<option value="__o">سایر شهرها…</option>'};
ac.onchange=function(){co.style.display=ac.value=='__o'?'flex':'none'};
document.querySelectorAll('input[name=w]').forEach(function(r){r.onchange=function(){document.getElementById('otherBox').classList.toggle('on',document.getElementById('w4').checked);if(document.getElementById('w4').checked)document.getElementById('aw').focus()}});
document.getElementById('af').onsubmit=function(e){e.preventDefault();var er=document.getElementById('ae');
if(document.getElementById('an').value.trim().length<3){er.textContent='لطفاً نام و نام خانوادگی رو بنویس';return}
if(!/^09\d{9}$/.test(document.getElementById('ap').value)){er.textContent='شماره موبایل درست نیست؛ مثل ۰۹۱۲۳۴۵۶۷۸۹';return}
if(!ao.value){er.textContent='استانت رو انتخاب کن';return}
if(!ac.value||(ac.value=='__o'&&!document.getElementById('aco').value.trim())){er.textContent='شهرت رو انتخاب کن';return}
if(document.getElementById('w4').checked&&!document.getElementById('aw').value.trim()){er.textContent='نوع فعالیتت رو بنویس';return}
er.textContent='';bpSend(this,'af');document.getElementById('fbox').style.display='none';document.getElementById('done').classList.add('on')};
</script>
<?php wp_footer(); ?>
</body>
</html>
