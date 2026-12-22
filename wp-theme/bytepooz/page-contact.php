<?php if (!defined('ABSPATH')) exit; ?>
<!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;900&display=swap" rel="stylesheet">
<style>.ic2{}
:root{--ink:#0E1726;--mut:#5E6B7C;--blue:#2554F5;--navy:#14215C;--line:#E3E8EF}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;background:#fff;color:var(--ink);font-family:Vazirmatn,Tahoma,sans-serif;line-height:1.8;overflow-x:clip}
a{color:var(--blue);text-decoration:none}
#bgw{position:fixed;inset:-20%;z-index:-1;pointer-events:none;transform:rotate(-14deg)}
@keyframes rv{from{opacity:0;transform:translateY(60px) scale(.96)}}
@supports (animation-timeline:view()){.rv{animation:rv linear both;animation-timeline:view();animation-range:entry 0% cover 28%}}
@keyframes ring{0%,60%,100%{transform:rotate(0)}10%,30%{transform:rotate(-14deg)}20%,40%{transform:rotate(14deg)}}
@keyframes pulse{0%{box-shadow:0 0 0 0 rgba(37,84,245,.35)}100%{box-shadow:0 0 0 22px rgba(37,84,245,0)}}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:46px;padding:0 22px;border-radius:999px;background:var(--blue);color:#fff;font-weight:500;font-size:15px;border:0;cursor:pointer;font-family:inherit;transition:font-weight .15s,box-shadow .2s,transform .2s;white-space:nowrap}
.btn:hover{font-weight:900;box-shadow:0 10px 26px rgba(37,84,245,.35);transform:translateY(-1px)}
.page{padding:0 14px}
/* hero frame with notch */
.hero{position:relative;margin-top:16px;border-radius:44px;background:linear-gradient(160deg,#EAF0FF 0%,#F0ECFF 100%);overflow:hidden;padding:130px clamp(20px,5vw,64px) 60px;text-align:center}
.tab{position:absolute;top:0;left:50%;transform:translateX(-50%);background:#fff;padding:12px 40px 20px;border-radius:0 0 46px 46px;display:flex;align-items:center;gap:34px;z-index:3;white-space:nowrap}
.tab:before,.tab:after{content:"";position:absolute;top:0;width:52px;height:52px}
.tab:before{right:-52px;background:radial-gradient(circle at 100% 100%,transparent 51px,#fff 52px)}.tab:after{left:-52px;background:radial-gradient(circle at 0 100%,transparent 51px,#fff 52px)}
.tab a{color:#3B4757;font-size:15px}.tab a:hover,.tab a.cur{color:var(--blue)}.tab a.cur{font-weight:700}
.corner{position:absolute;top:22px;z-index:3}
.hero h1{position:relative;margin:0;font-size:clamp(36px,5vw,60px);font-weight:900;line-height:1.3;letter-spacing:-1px}
.hero h1 span{color:var(--blue)}
.hero .lead{position:relative;margin:14px auto 40px;max-width:520px;color:#4E5B6C;font-size:17px}
.hero .blob{position:absolute;border-radius:50%;filter:blur(50px);opacity:.7}
.ch{position:relative;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px;max-width:980px;margin:0 auto}
.cc{position:relative;display:flex;flex-direction:column;align-items:flex-start;gap:6px;text-align:right;padding:26px;border-radius:32px;background:rgba(255,255,255,.62);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,.9);color:var(--ink);box-shadow:0 24px 50px rgba(37,84,245,.1);transition:transform .35s,box-shadow .35s,background .35s}
.cc:hover{transform:translateY(-8px);background:#fff;box-shadow:0 34px 60px rgba(37,84,245,.16)}
.cc .ci{width:60px;height:60px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin-bottom:12px}
.cc:hover .ci svg{animation:ring .9s ease}
.cc b{font-size:19px}.cc small{color:var(--mut);font-size:14px}
.cc .val{margin-top:10px;font-weight:700;font-size:16px;direction:ltr}
.cc .go{position:absolute;left:22px;top:22px;width:44px;height:44px;border-radius:50%;background:#F3F5FA;display:flex;align-items:center;justify-content:center;transition:background .3s,transform .3s}
.cc:hover .go{background:var(--blue);transform:rotate(-45deg)}.cc:hover .go path{stroke:#fff}
.live{position:relative;display:inline-flex;align-items:center;gap:10px;margin-top:30px;padding:8px 18px;border-radius:999px;background:#fff;font-size:14px;color:#26324A}
.live i{width:10px;height:10px;border-radius:50%;background:#30A46C;animation:pulse 1.6s infinite;box-shadow:0 0 0 0 rgba(48,164,108,.4)}
/* main */
.wrap{max-width:1180px;margin:0 auto;padding:70px 6px 40px;display:grid;grid-template-columns:1.15fr 1fr;gap:22px;align-items:stretch}
.form{background:#fff;border:1px solid #EEF1F6;border-radius:44px;padding:clamp(24px,4vw,44px);box-shadow:0 30px 60px rgba(14,23,38,.06);display:flex;flex-direction:column;gap:18px}
.form h2,.visit h2{margin:0;font-size:28px;font-weight:900;line-height:1.4}
.form .sub{margin:-10px 0 4px;color:var(--mut)}
.two{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.f{display:flex;flex-direction:column;gap:6px}.f label,.f .lb{font-size:14px;font-weight:700;color:#26324A}
.f input,.f textarea{width:100%;min-height:56px;border-radius:18px;border:1.5px solid var(--line);background:#FBFCFE;padding:14px 18px;font:inherit;font-size:16px;color:var(--ink);transition:border-color .2s,box-shadow .2s,background .2s;resize:vertical}
.f textarea{min-height:140px}
.f input:focus,.f textarea:focus{outline:none;border-color:var(--blue);background:#fff;box-shadow:0 0 0 4px rgba(37,84,245,.12)}
.f input.ltr{direction:ltr;text-align:right}
.chips{display:flex;flex-wrap:wrap;gap:8px}
.chips input{position:absolute;opacity:0;pointer-events:none}
.chips label{display:inline-flex;align-items:center;min-height:44px;padding:0 18px;border-radius:999px;border:1.5px solid var(--line);background:#fff;font-size:14px;font-weight:500;color:#26324A;cursor:pointer;transition:all .25s}
.chips input:checked+label{background:var(--ink);border-color:var(--ink);color:#fff}
.chips input:focus-visible+label{box-shadow:0 0 0 4px rgba(37,84,245,.2)}
.cnt{align-self:flex-end;font-size:12px;color:#8A96A8;margin-top:-2px}
.err{margin:0;min-height:1.4em;font-size:13px;color:#C9372C}
.send{min-height:58px;border-radius:18px;font-size:17px;font-weight:700}
.send svg{transition:transform .4s}.send:hover svg{transform:translate(-4px,-4px)}
.done{display:none;flex-direction:column;align-items:center;justify-content:center;text-align:center;gap:10px;flex:1;animation:rv .6s both}.done.on{display:flex}
.done .c{width:90px;height:90px;border-radius:50%;background:#E7F6EE;display:flex;align-items:center;justify-content:center}
.done path{stroke-dasharray:40;stroke-dashoffset:40;animation:dr .6s .2s forwards}@keyframes dr{to{stroke-dashoffset:0}}
/* visit card */
.visit{position:relative;border-radius:44px;overflow:hidden;background:linear-gradient(165deg,#14215C 0%,#1E2E86 100%);color:#fff;padding:clamp(24px,4vw,40px);display:flex;flex-direction:column;gap:18px}
.visit .blob{position:absolute;border-radius:50%;filter:blur(60px);opacity:.55}
.visit>*{position:relative}
.visit p{margin:0;color:#C9D3F5}
.map{flex:1;min-height:240px;border-radius:30px;overflow:hidden;background:#24336E;border:1px solid rgba(255,255,255,.14)}
.map iframe{width:100%;height:100%;min-height:240px;border:0;display:block;filter:saturate(.9)}
.hrs{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.hrs div{padding:14px 16px;border-radius:20px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12)}
.hrs small{display:block;color:#AEB9E6;font-size:12px}.hrs b{font-size:15px}
.addr{display:flex;gap:12px;align-items:flex-start;padding:14px 16px;border-radius:20px;background:rgba(255,255,255,.08)}
.route{align-self:flex-start;background:#fff;color:var(--ink)}.route:hover{color:var(--ink);box-shadow:0 10px 26px rgba(0,0,0,.25)}
.foot{text-align:center;padding:20px 0 34px;font-size:13px;color:var(--mut)}
@media (max-width:900px){.tab{gap:16px;padding:10px 16px 14px}.tab .hide{display:none}.corner{display:none}.hero{padding-top:110px;border-radius:34px}.ch{grid-template-columns:1fr}.wrap{grid-template-columns:1fr;padding-top:40px}.two{grid-template-columns:1fr}.form,.visit{border-radius:34px}}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
.ic{position:relative;width:46px;height:46px;border-radius:50%;background:#fff;display:inline-flex;align-items:center;justify-content:center}.badge{position:absolute;top:-4px;left:-4px;min-width:20px;height:20px;padding:0 5px;border-radius:999px;background:#E5484D;color:#fff;font-size:11px;font-weight:700;display:none;align-items:center;justify-content:center}.badge.on{display:inline-flex}.corner{display:flex;gap:8px;align-items:center}@media (max-width:900px){.corner{display:flex;top:84px}.corner .hide{display:none}.hero{padding-top:150px}}.foot2{margin:40px auto 0;max-width:1180px;padding:26px 6px 34px;border-top:1px solid #EEF1F6;display:flex;flex-wrap:wrap;gap:14px;align-items:center;justify-content:space-between;font-size:13px;color:var(--mut)}.foot2 nav{display:flex;flex-wrap:wrap;gap:18px}.foot2 nav a{color:#3B4757}</style>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php if (function_exists("wp_body_open")) wp_body_open(); ?>
<svg id="bgw" aria-hidden="true" viewBox="0 0 1600 1600" preserveAspectRatio="none"></svg>
<div class="page">
<section class="hero">
<div class="blob" aria-hidden="true" style="width:340px;height:340px;background:#C4D2FF;top:-80px;right:-60px"></div>
<div class="blob" aria-hidden="true" style="width:300px;height:300px;background:#DCCBFF;bottom:-80px;left:-40px"></div>
<nav class="tab" aria-label="منوی اصلی"><a href="<?php echo esc_url(home_url('/')); ?>" style="display:flex;align-items:center;gap:10px;color:var(--ink);font-weight:900;font-size:18px;margin-left:12px"><span style="width:36px;height:36px;display:block"><i class="lg"></i></span>بایت پوز</a><a class="" href="<?php echo esc_url(bp_url('products')); ?>">محصولات</a><a class="hide" href="<?php echo esc_url(bp_url('guide')); ?>">راهنمای خرید</a><a class="hide" href="<?php echo esc_url(bp_url('agency')); ?>">دریافت نمایندگی</a><a class=" cur" href="<?php echo esc_url(bp_url('contact')); ?>" aria-current="page">تماس با ما</a></nav><div class="corner" style="right:22px"><a class="btn hide" href="<?php echo esc_url(bp_url('contact')); ?>">مشاوره رایگان</a></div><div class="corner" style="left:22px"><a class="ic" href="<?php echo esc_url(bp_url('cart')); ?>" aria-label="سبد خرید"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0E1726" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 3H2"/><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/></svg><span class="badge" id="cb"></span></a><a class="btn" href="<?php echo esc_url(bp_url('login')); ?>">عضویت / ورود</a></div>
<h1>یه تماس کوتاه،<br><span>جواب همه‌ی سوال‌هات</span></h1>
<p class="lead">برای خرید، راه‌اندازی، پشتیبانی یا نمایندگی، از هر راهی که راحتی با ما در ارتباط باش.</p>
<div class="ch">
<a class="cc rv" href="tel:09032266206"><span class="go" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M17 7 7 17M8 7h9v9" stroke="#0E1726" stroke-width="2" stroke-linecap="round"/></svg></span><span class="ci" style="background:#E6ECFF"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#2554F5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg></span><b>تماس تلفنی</b><small>سریع‌ترین راه برای مشاوره خرید</small><span class="val">0903 226 6206</span></a>
<a class="cc rv" href="https://wa.me/989032266206" target="_blank" rel="noopener"><span class="go" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M17 7 7 17M8 7h9v9" stroke="#0E1726" stroke-width="2" stroke-linecap="round"/></svg></span><span class="ci" style="background:#E5F6EC"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#1A8754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21l1.6-4.8A8.5 8.5 0 1 1 8 19.6z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1.2-1.4-2-1-1 .8a4 4 0 0 1-2.1-2.1l.8-1-1-2z"/></svg></span><b>واتس‌اپ</b><small>عکس و سوالت رو برامون بفرست</small><span class="val">0903 226 6206</span></a>
<a class="cc rv" href="https://t.me/byte_pos" target="_blank" rel="noopener"><span class="go" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M17 7 7 17M8 7h9v9" stroke="#0E1726" stroke-width="2" stroke-linecap="round"/></svg></span><span class="ci" style="background:#E3F3FC"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#2AA3E0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 4 3 11l6 2 2 6 3-4 5 4z"/><path d="m9 13 8-6"/></svg></span><b>تلگرام</b><small>پشتیبانی و پیگیری سفارش</small><span class="val">@byte_pos</span></a>
</div>
<div class="live"><i aria-hidden="true"></i>همین الان پاسخ‌گوییم</div>
</section>

<main class="wrap">
<section class="form rv" aria-labelledby="fh">
<div id="fbox" style="display:flex;flex-direction:column;gap:18px">
<h2 id="fh">پیام بذار، ما زنگ می‌زنیم</h2>
<p class="sub">فرم رو پر کن؛ همکارامون در اولین فرصت باهات تماس می‌گیرن.</p>
<form id="cf" novalidate style="display:flex;flex-direction:column;gap:18px">
<div class="two">
<div class="f"><label for="cn">نام و نام خانوادگی</label><input id="cn" autocomplete="name" placeholder="مثلاً علی محمدی" required></div>
<div class="f"><label for="cp">شماره موبایل</label><input id="cp" class="ltr" type="tel" inputmode="numeric" autocomplete="tel" placeholder="09xx xxx xxxx" maxlength="11" required></div>
</div>
<fieldset class="f" style="border:0;padding:0;margin:0"><legend class="lb" style="padding:0;margin-bottom:8px">موضوع پیام</legend>
<div class="chips">
<input type="radio" name="t" id="t1" checked><label for="t1">مشاوره خرید</label>
<input type="radio" name="t" id="t2"><label for="t2">پشتیبانی دستگاه</label>
<input type="radio" name="t" id="t3"><label for="t3">پیگیری سفارش</label>
<input type="radio" name="t" id="t4"><label for="t4">نمایندگی</label>
<input type="radio" name="t" id="t5"><label for="t5">سایر</label>
</div></fieldset>
<div class="f"><label for="cm">متن پیام</label><textarea id="cm" maxlength="500" placeholder="سوال یا درخواستت رو بنویس…"></textarea><span class="cnt" id="cc">۰ / ۵۰۰</span></div>
<p class="err" id="ce" role="alert"></p>
<button class="btn send" type="submit">ارسال پیام <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 7 7 17M8 7h9v9"/></svg></button>
</form>
</div>
<div class="done" id="done" role="status"><div class="c"><svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#1A8754" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div><h2>پیامت رسید!</h2><p style="margin:0;color:var(--mut)">به‌زودی باهات تماس می‌گیریم.</p><button class="btn" type="button" id="again" style="background:#F3F5FA;color:#26324A;margin-top:8px">ارسال پیام دیگه</button></div>
</section>

<section class="visit rv" aria-labelledby="vh">
<div class="blob" aria-hidden="true" style="width:260px;height:260px;background:#4C6BFF;top:-80px;left:-60px"></div>
<div class="blob" aria-hidden="true" style="width:220px;height:220px;background:#8C6BFF;bottom:-60px;right:-40px"></div>
<div><h2 id="vh">حضوری بیا، از نزدیک ببین</h2><p>دستگاه‌ها رو تو فروشگاه امتحان کن و همون‌جا راه‌اندازی تحویل بگیر.</p></div>
<div class="addr"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#9DB3FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex:none;margin-top:3px"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg><span>قزوین، بوئین‌زهرا، بلوار امام خمینی، خیابان ولیعصر غربی، روبه‌روی مزار شهدا، نرسیده به دادگستری، پلاک ۳۵۹<br><small style="color:#AEB9E6">کد پستی: ۳۴۵۱۶۱۷۵۴۱</small></span></div>
<div class="map"><iframe title="موقعیت فروشگاه بایت پوز روی نقشه" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=%D8%A8%D9%88%D8%A6%DB%8C%D9%86%E2%80%8C%D8%B2%D9%87%D8%B1%D8%A7%D8%8C%20%D8%AE%DB%8C%D8%A7%D8%A8%D8%A7%D9%86%20%D9%88%D9%84%DB%8C%D8%B9%D8%B5%D8%B1&z=15&output=embed"></iframe></div>
<a class="btn route" href="https://maps.google.com/?q=%D8%A8%D9%88%D8%A6%DB%8C%D9%86%E2%80%8C%D8%B2%D9%87%D8%B1%D8%A7" target="_blank" rel="noopener">مسیریابی تا فروشگاه ←</a>
</section>
</main>
<footer class="foot2"><span>تمامی حقوق برای بایت پوز محفوظ است.</span><nav aria-label="پیوندهای پایین صفحه"><a href="<?php echo esc_url(home_url('/')); ?>">صفحه اصلی</a><a href="<?php echo esc_url(bp_url('products')); ?>">محصولات</a><a href="<?php echo esc_url(bp_url('blog')); ?>">مقالات</a><a href="<?php echo esc_url(bp_url('track')); ?>">پیگیری سفارش</a><a href="<?php echo esc_url(bp_url('warranty')); ?>">گارانتی</a><a href="<?php echo esc_url(bp_url('about')); ?>">درباره ما</a><a href="<?php echo esc_url(bp_url('terms')); ?>">قوانین و حریم خصوصی</a><a href="<?php echo esc_url(bp_url('contact')); ?>">تماس با ما</a></nav></footer>

</div>
<script>
var LG='<svg viewBox="0 0 64 64" aria-hidden="true" style="width:100%;height:100%;display:block"><circle cx="32" cy="32" r="32" fill="#14215C"/><rect x="21" y="13" width="22" height="36" rx="6" fill="none" stroke="#fff" stroke-width="3.2"/><rect x="25.5" y="18" width="13" height="9" rx="2" fill="#2554F5"/><circle cx="27" cy="34" r="1.8" fill="#fff"/><circle cx="32" cy="34" r="1.8" fill="#fff"/><circle cx="37" cy="34" r="1.8" fill="#fff"/><circle cx="27" cy="40" r="1.8" fill="#fff"/><circle cx="32" cy="40" r="1.8" fill="#fff"/><circle cx="37" cy="40" r="1.8" fill="#6F8CFF"/><path d="M47 24a10 10 0 0 1 0 14M51 20a16 16 0 0 1 0 22" fill="none" stroke="#6F8CFF" stroke-width="2.6" stroke-linecap="round"/></svg>';
document.querySelectorAll('.lg').forEach(function(e){e.outerHTML=LG});
function W(n,amp,lam,op,sw,b0,gap){var s='';for(var i=0;i<n;i++){var d='',b=b0+i*gap;for(var x=-60;x<=1660;x+=20){d+=(d?' L':'M')+x+','+(b+amp*Math.sin(2*Math.PI*x/lam+i*.5)).toFixed(1)}s+='<path d="'+d+'" fill="none" stroke="#2554F5" stroke-opacity="'+(op+i*.02).toFixed(3)+'" stroke-width="'+sw+'"/>'}return s}
var bs='';for(var g=0;g<5;g++)bs+=W(6,120,1400,.07,2.6,120+g*320,22);document.getElementById('bgw').innerHTML=bs;
function badge(){try{var n=window.BPC||0;var b=document.getElementById('cb');b.textContent=String(n).replace(/\d/g,function(d){return '۰۱۲۳۴۵۶۷۸۹'[d]});b.classList.toggle('on',n>0)}catch(e){}}badge();
function fa2en(s){return s.replace(/[۰-۹]/g,function(d){return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d)})}
function faNum(n){return String(n).replace(/\d/g,function(d){return '۰۱۲۳۴۵۶۷۸۹'[d]})}
var cp=document.getElementById('cp'),cm=document.getElementById('cm');
cp.addEventListener('input',function(){cp.value=fa2en(cp.value).replace(/\D/g,'')});
cm.addEventListener('input',function(){document.getElementById('cc').textContent=faNum(cm.value.length)+' / ۵۰۰'});
document.getElementById('cf').onsubmit=function(e){e.preventDefault();var er=document.getElementById('ce');
 if(document.getElementById('cn').value.trim().length<3){er.textContent='لطفاً نام و نام خانوادگی رو بنویس';return}
 if(!/^09\d{9}$/.test(cp.value)){er.textContent='شماره موبایل درست نیست؛ مثل ۰۹۱۲۳۴۵۶۷۸۹';return}
 er.textContent='';bpSend(this,'cf');document.getElementById('fbox').style.display='none';document.getElementById('done').classList.add('on')};
document.getElementById('again').onclick=function(){document.getElementById('cf').reset();document.getElementById('cc').textContent='۰ / ۵۰۰';document.getElementById('done').classList.remove('on');document.getElementById('fbox').style.display='flex'};
</script>
<?php wp_footer(); ?>
</body>
</html>
