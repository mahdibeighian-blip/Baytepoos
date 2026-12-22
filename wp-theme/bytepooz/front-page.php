<?php if (!defined('ABSPATH')) exit; ?>
<!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;900&display=swap" rel="stylesheet">
<style>
:root{--ink:#0E1726;--mut:#5E6B7C;--blue:#2554F5;--navy:#14215C;--tint:#EAF0FF}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;background:#FFFFFF;color:var(--ink);font-family:Vazirmatn,Tahoma,sans-serif;line-height:1.8;overflow-x:clip}
a{color:var(--blue);text-decoration:none}
.wrap{max-width:1240px;margin:0 auto;padding:0 20px}
#bgw{position:fixed;inset:-20% -20%;z-index:-1;pointer-events:none;transform:rotate(-14deg)}
@keyframes sway{50%{transform:translateY(18px)}}@keyframes float{50%{transform:translateY(-14px) rotate(-2deg)}}
@keyframes marq{from{transform:translateX(-50%)}to{transform:translateX(0)}}@keyframes rv{from{opacity:0;transform:translateY(70px) scale(.95)}}@keyframes bar{from{transform:scaleX(0)}}
.sw{animation:sway 10s ease-in-out infinite}.fl{animation:float 6s ease-in-out infinite}.mq{animation:marq 32s linear infinite}
@supports (animation-timeline:view()){.rv{animation:rv linear both;animation-timeline:view();animation-range:entry 0% cover 30%}.pg{animation:bar linear both;animation-timeline:scroll(root)}}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:46px;padding:0 22px;border-radius:999px;background:var(--blue);color:#fff;font-weight:500;font-size:15px;border:0;cursor:pointer;font-family:inherit;transition:font-weight .15s,box-shadow .2s,transform .2s;white-space:nowrap}
.btn:hover{font-weight:900;color:#fff;box-shadow:0 10px 26px rgba(37,84,245,.35);transform:translateY(-1px)}
.btn.lt{background:#fff;color:var(--ink)}.btn.lt:hover{color:var(--ink);box-shadow:0 10px 26px rgba(14,23,38,.12)}
.ic{width:46px;height:46px;border-radius:50%;background:#fff;display:inline-flex;align-items:center;justify-content:center;border:0;cursor:pointer;position:relative}
.hero{position:relative;margin-top:16px;border-radius:44px;min-height:660px;background:var(--tint);transition:background .8s;overflow:hidden;padding:110px 48px 40px;display:grid;grid-template-columns:1.1fr 1fr .8fr;gap:24px;align-items:center}
.tab{position:absolute;top:0;left:50%;transform:translateX(-50%);background:#fff;padding:12px 40px 20px;border-radius:0 0 46px 46px;display:flex;align-items:center;gap:34px;z-index:3;white-space:nowrap}
.tab:before,.tab:after{content:"";position:absolute;top:0;width:52px;height:52px}
.tab:before{right:-52px;background:radial-gradient(circle at 100% 100%,transparent 51px,#fff 52px)}.tab:after{left:-52px;background:radial-gradient(circle at 0 100%,transparent 51px,#fff 52px)}
.tab a{color:#3B4757;font-size:15px}.tab a:hover{color:var(--blue)}
.corner{position:absolute;top:22px;z-index:3;display:flex;gap:8px;align-items:center}
.stage{position:relative;height:440px;display:flex;align-items:center;justify-content:center}
.dev{position:absolute;opacity:0;transition:opacity .7s,transform .7s;transform:translateX(-60px) scale(.9) rotate(6deg)}
.dev.on{opacity:1;transform:none}.dev img{width:220px!important;filter:drop-shadow(0 40px 40px rgba(14,23,38,.28))}
.dots{display:flex;gap:10px}.dots button{width:14px;height:14px;border-radius:50%;border:2px solid var(--ink);background:transparent;cursor:pointer;padding:0}.dots button.on{background:var(--ink)}
.thumb{position:absolute;left:36px;bottom:30px;width:96px;height:96px;border-radius:24px;background:rgba(255,255,255,.7);display:flex;align-items:center;justify-content:center;cursor:pointer;border:0}
.thumb img{width:40px!important}
.h2{margin:0 0 8px;font-size:clamp(30px,4vw,42px);font-weight:900;line-height:1.3}
.card{background:#fff;border:1px solid #EDF0F4;border-radius:28px;transition:transform .35s,box-shadow .35s}.card:hover{transform:translateY(-8px);box-shadow:0 24px 50px rgba(14,23,38,.1)}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px}
input{font-family:inherit;font-size:16px;min-height:54px;padding:0 18px;border-radius:16px;border:1px solid #D9E0EA;width:100%;background:#fff}
input:focus{outline:2px solid var(--blue);border-color:transparent}
.fq{display:flex;flex-wrap:wrap;gap:56px;align-items:flex-start}.fqh{flex:1 1 300px;position:sticky;top:60px}
.qa{border-radius:26px;background:#fff;border:1px solid #EDF0F4;padding:6px;transition:background .3s,border-color .3s,box-shadow .3s}
.qa[open]{background:linear-gradient(135deg,#F3F6FF,#F7F3FF);border-color:#DCE4FF;box-shadow:0 20px 44px rgba(37,84,245,.1)}
.qa summary{display:flex;align-items:center;gap:16px;padding:16px 18px;font-weight:700;font-size:17px}
.qa .nm{flex:none;width:44px;height:44px;border-radius:14px;background:#F3F5FA;color:#5E6B7C;display:flex;align-items:center;justify-content:center;font-weight:900;transition:background .3s,color .3s}
.qa[open] .nm{background:var(--blue);color:#fff}
.qa .pl{margin-right:auto;flex:none;width:36px;height:36px;border-radius:50%;border:1.5px solid #D3DAE6;display:flex;align-items:center;justify-content:center;font-size:20px;color:#26324A;transition:transform .3s,background .3s}
.qa[open] .pl{transform:rotate(45deg);background:#fff;border-color:#fff}
.qa p{margin:0;padding:0 78px 20px 24px;color:#4E5B6C}
details summary{list-style:none;cursor:pointer}details summary::-webkit-details-marker{display:none}details[open] .pl{transform:rotate(45deg)}
.glass{background:rgba(255,255,255,.55);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);border:1px solid rgba(255,255,255,.8);box-shadow:0 30px 60px rgba(14,23,38,.08)}
.ff{position:relative;margin:50px 24px 30px}
.frow{position:relative;z-index:2;display:flex;align-items:flex-end;justify-content:space-between;gap:24px}
.gwrap{position:relative;flex:none;width:440px;height:400px}
.blob{position:absolute;border-radius:50%;filter:blur(28px);opacity:.85}
.gcard{position:absolute;inset:0;filter:drop-shadow(0 30px 45px rgba(37,84,245,.18)) drop-shadow(0 4px 10px rgba(14,23,38,.06))}
.gcard .bgl{position:absolute;inset:0;clip-path:path('M44,0 H396 A44,44 0 0 1 440,44 V356 A44,44 0 0 1 396,400 H187.9 A60,60 0 0 1 127.95,341.8 A72,72 0 0 0 53.8,272.05 A60,60 0 0 1 0,212.1 V44 A44,44 0 0 1 44,0 Z');background:linear-gradient(155deg,rgba(255,255,255,.66) 0%,rgba(240,242,255,.5) 50%,rgba(226,230,255,.55) 100%);backdrop-filter:blur(34px) saturate(1.5);-webkit-backdrop-filter:blur(34px) saturate(1.5)}
.gcard .edge{position:absolute;inset:0;width:440px;height:400px;pointer-events:none}
.gcard .logo{position:absolute;left:0;top:288px;width:112px;height:112px;border-radius:50%;box-shadow:0 16px 34px rgba(20,33,92,.35)}
.rb{display:flex;flex-direction:column;align-items:center;gap:4px;font-size:11px;color:#14215C}
.rb a{width:52px;height:52px;border-radius:50%;background:rgba(255,255,255,.75);display:flex;align-items:center;justify-content:center;transition:transform .2s,background .2s}.rb a:hover{transform:translateY(-3px);background:#fff}
.wc{flex:1 1 auto;height:400px;background:#fff;border:1px solid #EEF1F6;border-radius:44px;padding:30px 34px 22px;display:flex;flex-direction:column;gap:18px;box-shadow:0 30px 60px rgba(14,23,38,.06)}
.wgrid{flex:1;min-height:0;display:grid;grid-template-columns:1.25fr 1fr 118px;gap:16px}
.map{border-radius:26px;overflow:hidden;background:#EEF2F8;border:1px solid #E6EBF2}.map iframe{width:100%;height:100%;border:0;display:block}
.vl{display:flex;flex-direction:column;justify-content:center;gap:4px}.vl a{display:flex;align-items:center;min-height:44px;padding:0 16px;border-radius:14px;color:#26324A;font-size:15px;transition:background .2s,color .2s}.vl a:before{content:"";width:6px;height:6px;border-radius:50%;background:#C7D2E6;margin-left:10px;transition:background .2s}.vl a:hover{background:#F3F6FC;color:#2554F5}.vl a:hover:before{background:#2554F5}
.enm{border:1px dashed #D3DAE6;border-radius:22px;background:#FBFCFE;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;text-align:center;font-size:12px;line-height:1.7;color:#5E6B7C}
@media (max-width:640px){.wc{height:auto!important}.wgrid{grid-template-columns:1fr 110px}.map{grid-column:1/-1;height:220px}}
.pill{display:inline-flex;align-items:center;min-height:44px;padding:0 18px;border-radius:999px;background:#F3F5FA;color:#26324A;font-size:14px;transition:background .2s}.pill:hover{background:#E6ECFF;color:#2554F5}
.cta{position:relative;overflow:hidden;border-radius:44px;background:linear-gradient(135deg,#F4F7FF 0%,#ECEFFF 60%,#F7F3FF 100%);border:1px solid #E6EBFA;padding:clamp(30px,5vw,60px);display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:36px}
.lf{display:flex;align-items:center;gap:8px;background:#fff;border-radius:999px;padding:8px;box-shadow:0 20px 40px rgba(37,84,245,.12);width:100%;max-width:640px}
.lf input{border:0;min-height:52px;border-radius:999px;background:transparent;padding:0 20px;flex:1 1 0;min-width:0}.lf input:focus{outline:none;background:#F5F7FF}
.lf .sep{width:1px;height:28px;background:#E3E8EF;flex:none}
@media (max-width:640px){.lf{flex-direction:column;border-radius:28px;align-items:stretch}.lf .sep{display:none}.lf input{background:#F5F7FF}}
@media (max-width:1000px){.frow{flex-direction:column-reverse;align-items:stretch}.gwrap{align-self:flex-end}.wc{flex:none}}
@media (max-width:520px){.gwrap{width:100%;height:400px}.gcard .bgl{clip-path:none;border-radius:40px}.gcard .edge{display:none}.gcard .logo{top:auto;bottom:-18px;left:-4px;width:90px;height:90px}}
@media (max-width:900px){.wc{padding:26px 22px}.hero{grid-template-columns:1fr;padding:160px 22px 140px;text-align:center}.hero .info{align-items:center}.tab{gap:16px;padding:10px 16px 14px}.tab .hide{display:none}.corner .hide{display:none}.corner{top:84px}.cap{display:none}.info .btn.lt{align-self:center!important}.stage{height:400px}.dev img{width:170px!important}.thumb{left:50%;transform:translateX(-50%);bottom:40px;width:80px;height:80px}}
@media (prefers-reduced-motion:reduce){.sw,.fl,.mq,.rv,.pg{animation:none!important}.dev,.card,.btn{transition:none}}
.plogo{position:absolute;top:12px;left:12px;width:38px;height:38px;border-radius:50%;box-shadow:0 8px 18px rgba(20,33,92,.25);z-index:2;display:block}</style>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php if (function_exists("wp_body_open")) wp_body_open(); ?>
<svg id="bgw" aria-hidden="true" viewBox="0 0 1600 1600" preserveAspectRatio="none"></svg>
<div class="pg" aria-hidden="true" style="position:fixed;top:0;right:0;left:0;height:3px;background:var(--blue);transform-origin:right;z-index:30"></div>
<div style="padding:0 14px">
<section class="hero" id="hero">
<svg class="sw" aria-hidden="true" viewBox="0 0 1200 660" preserveAspectRatio="none" style="position:absolute;inset:0;width:100%;height:100%" data-waves="hero"></svg>
<nav class="tab" aria-label="منوی اصلی">
<a href="#" style="display:flex;align-items:center;gap:10px;color:var(--ink);font-weight:900;font-size:18px;margin-left:12px"><span style="width:36px;height:36px"><i class="lg"></i></span>بایت پوز</a>
<a href="<?php echo esc_url(bp_url('products')); ?>">محصولات</a><a class="hide" href="<?php echo esc_url(bp_url('guide')); ?>">راهنمای خرید</a><a class="hide" href="<?php echo esc_url(bp_url('agency')); ?>">دریافت نمایندگی</a><a href="<?php echo esc_url(bp_url('contact')); ?>">تماس با ما</a>
</nav>
<div class="corner" style="right:22px"><a class="btn" href="#contact">مشاوره رایگان</a></div>
<div class="corner" style="left:22px">
<a class="ic hide" href="<?php echo esc_url(bp_url('cart')); ?>" aria-label="سبد خرید"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0E1726" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6h15l-1.5 9h-12z"></path><path d="M6 6 5 3H2"></path><circle cx="9" cy="20" r="1.4"></circle><circle cx="18" cy="20" r="1.4"></circle></svg></a>
<a class="btn" href="<?php echo esc_url(bp_url('login')); ?>">عضویت / ورود</a>
</div>
<div class="info" style="position:relative;z-index:2;display:flex;flex-direction:column;align-items:flex-start">
<span style="padding:5px 14px;border-radius:999px;background:#fff;color:var(--blue);font-size:14px;font-weight:700">ارسال به سراسر ایران</span>
<h1 style="margin:18px 0 14px;font-size:clamp(36px,4.6vw,58px);line-height:1.3;font-weight:900;letter-spacing:-1px">کارتخوان سیار،<br><span style="color:var(--blue)">همراه همیشگی</span> کسب‌وکارت</h1>
<p style="margin:0 0 26px;color:var(--mut);font-size:17px;max-width:420px">کارتخوان اندرویدی و سیم‌کارتی از برندهای معتبر، راه‌اندازی‌شده و آماده به کار، تحویل درب منزل.</p>
<a class="btn" href="#products" style="min-height:54px;padding:0 28px;font-size:16px">مشاهده محصولات ←</a>
</div>
<div class="stage" id="stage" style="z-index:2"></div>
<div style="position:relative;z-index:2;display:flex;flex-direction:column;gap:14px" class="info">
<div style="font-size:14px;color:var(--mut)" id="hType">سیار · 4G · وای‌فای</div>
<div style="font-size:30px;font-weight:900;line-height:1.3" id="hName">کارتخوان i90</div>
<a class="btn lt" id="hView" href="<?php echo esc_url(bp_url('products')); ?>" style="align-self:flex-start">مشاهده دستگاه</a>
<div class="dots" id="dots" role="tablist" aria-label="انتخاب دستگاه"></div>
</div>
<button class="thumb" id="thumb" aria-label="دستگاه بعدی"></button>
<p class="cap" style="position:absolute;bottom:22px;left:50%;transform:translateX(-50%);margin:0;font-size:13px;color:var(--mut);z-index:2;white-space:nowrap">راه‌اندازی رایگان، قبل از ارسال</p>
</section>
</div>
<div style="overflow:hidden;padding:40px 0;direction:ltr"><div class="mq" style="display:flex;width:max-content;font-size:22px;font-weight:900;color:#B5BDC8;white-space:nowrap;direction:ltr" id="brands"></div></div>
<section id="products" class="wrap" style="padding-top:20px;padding-bottom:80px">
<div class="rv" style="display:flex;flex-wrap:wrap;align-items:end;justify-content:space-between;gap:12px;margin-bottom:34px"><div><h2 class="h2">پرفروش‌ترین کارتخوان‌ها</h2><p style="margin:0;color:var(--mut)">قیمت و موجودی هر روز به‌روز می‌شود</p></div><a href="#" style="font-weight:700">همه محصولات ←</a></div>
<div class="grid" id="prods"></div>
</section>
<section id="whyus" class="wrap" style="padding-top:40px;padding-bottom:80px;display:flex;flex-wrap:wrap;gap:48px">
<div style="flex:1 1 320px;min-width:0"><div style="position:sticky;top:60px"><span style="color:var(--blue);font-weight:700">چرا از ما بخرید</span><h2 class="h2" style="margin-top:8px">خیالت راحت،<br>از سفارش تا اولین تراکنش</h2><p style="margin:0;color:var(--mut);max-width:380px">هر جای ایران باشی، دستگاه آماده به کار به دستت می‌رسد.</p></div></div>
<div style="flex:1 1 480px;min-width:0;display:flex;flex-direction:column;gap:18px" id="why"></div>
</section>
<section id="guide" style="background:rgba(246,248,251,.85)"><div class="wrap" style="padding-top:80px;padding-bottom:80px"><h2 class="h2 rv" style="margin-bottom:30px">قبل از خرید بخوانید</h2><div class="grid" id="arts"></div></div></section>
<section id="faq" class="wrap" style="padding-top:90px;padding-bottom:70px">
<div class="fq">
<div class="fqh rv">
<span style="color:var(--blue);font-weight:700">سوالات متداول</span>
<h2 class="h2" style="margin-top:8px">جواب سوال‌هات<br>همین‌جاست</h2>
<p style="margin:0 0 24px;color:var(--mut);max-width:320px">پرتکرارترین سوال‌های مشتری‌ها رو جمع کردیم. جوابت رو پیدا نکردی؟ بپرس.</p>
<a class="btn" href="#contact">سوالم رو بپرسم</a>
</div>
<div id="faqs" style="display:flex;flex-direction:column;gap:14px;flex:1 1 520px;min-width:0"></div>
</div>
</section>
<section class="wrap" style="padding-bottom:40px">
<div class="cta rv">
<div aria-hidden="true" style="position:absolute;width:320px;height:320px;border-radius:50%;background:#C9D6FF;filter:blur(60px);top:-120px;left:-60px;opacity:.7"></div>
<div style="position:relative;flex:1 1 380px;min-width:0">
<span style="display:inline-flex;align-items:center;gap:8px;padding:6px 14px;border-radius:999px;background:#fff;color:#2554F5;font-size:13px;font-weight:700"><span style="width:8px;height:8px;border-radius:50%;background:#30A46C"></span>مشاوره رایگان</span>
<h2 class="h2" style="margin:16px 0 10px">نمی‌دونی کدوم رو بخری؟</h2>
<p style="margin:0 0 26px;font-size:18px;color:#4E5B6C">با یه تماس کوتاه راهنماییت می‌کنیم؛ اسم و شماره‌ت رو بذار، ما زنگ می‌زنیم.</p>
<form id="lead" class="lf">
<input name="n" required autocomplete="name" placeholder="نام و نام خانوادگی" aria-label="نام و نام خانوادگی">
<span class="sep" aria-hidden="true"></span>
<input name="p" required inputmode="tel" autocomplete="tel" placeholder="شماره تماس" aria-label="شماره تماس" style="text-align:right">
<button class="btn" type="submit" style="min-height:52px;padding:0 30px;font-size:16px">ثبت</button>
</form>
<p id="ok" role="status" style="margin:12px 6px 0;font-weight:700;color:#1A8754;min-height:1.8em"></p>
</div>
<div aria-hidden="true" style="position:relative;flex:0 0 280px;height:240px">
<div style="position:absolute;top:10px;right:20px;width:200px;padding:16px 18px;border-radius:22px 22px 22px 6px;background:#fff;box-shadow:0 18px 40px rgba(14,23,38,.1);font-size:14px;color:#26324A">سلام، برای فروشگاهم کدوم مدل بهتره؟</div>
<div style="position:absolute;top:110px;left:0;width:220px;padding:16px 18px;border-radius:22px 22px 6px 22px;background:#2554F5;color:#fff;box-shadow:0 18px 40px rgba(37,84,245,.3);font-size:14px">سلام! چند تا سوال کوتاه می‌پرسیم و بهترین مدل رو پیشنهاد می‌دیم.</div>
<div style="position:absolute;bottom:0;right:40px;display:flex;gap:6px;padding:12px 16px;border-radius:18px;background:#fff;box-shadow:0 12px 30px rgba(14,23,38,.08)"><span style="width:8px;height:8px;border-radius:50%;background:#B5BDC8"></span><span style="width:8px;height:8px;border-radius:50%;background:#B5BDC8"></span><span style="width:8px;height:8px;border-radius:50%;background:#B5BDC8"></span></div>
</div>
</div>
</section>
<footer id="contact" class="ff">
<div class="frow">
<div class="gwrap rv">
<div class="blob" aria-hidden="true" style="width:230px;height:230px;background:#6F8CFF;top:10px;right:30px"></div>
<div class="blob" aria-hidden="true" style="width:200px;height:200px;background:#B79BFF;top:120px;left:120px;opacity:.7"></div>
<div class="blob" aria-hidden="true" style="width:160px;height:160px;background:#7FE3FF;bottom:10px;right:120px;opacity:.75"></div>
<div class="blob" aria-hidden="true" style="width:190px;height:190px;background:#9DB3FF;top:20px;left:40px;opacity:.6"></div>
<div class="gcard">
<div class="bgl"></div>
<svg class="edge" viewBox="0 0 440 400" aria-hidden="true"><defs><linearGradient id="eg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff" stop-opacity="1"/><stop offset=".6" stop-color="#fff" stop-opacity=".35"/><stop offset="1" stop-color="#fff" stop-opacity=".9"/></linearGradient></defs><path d="M44,0 H396 A44,44 0 0 1 440,44 V356 A44,44 0 0 1 396,400 H187.9 A60,60 0 0 1 127.95,341.8 A72,72 0 0 0 53.8,272.05 A60,60 0 0 1 0,212.1 V44 A44,44 0 0 1 44,0 Z" fill="none" stroke="url(#eg)" stroke-width="2"/></svg>
<div style="position:relative;height:100%;padding:34px 38px 30px 34px;display:flex;flex-direction:column">
<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
<div><div style="font-weight:900;font-size:28px;line-height:1.3;color:#0E1726">بایت پوز</div><p style="margin:6px 0 0;color:#26324A;font-size:15px;max-width:250px">فروش و راه‌اندازی کارتخوان در سراسر کشور</p></div>
<a href="<?php echo esc_url(bp_url('contact')); ?>" aria-label="تماس با ما" style="flex:none;width:52px;height:52px;border-radius:50%;background:rgba(255,255,255,.8);display:flex;align-items:center;justify-content:center"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0E1726" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M17 7 7 17M8 7h9v9"></path></svg></a>
</div>
<p style="margin:18px 0 0;color:#3B4757;font-size:13.5px;line-height:1.9;max-width:330px">کارتخوان‌های اندرویدی و سیار از برندهای معتبر، راه‌اندازی‌شده و آماده به کار، با گارانتی و پشتیبانی.</p>
<div style="display:flex;gap:16px;margin-top:12px;font-size:13px;color:#26324A"><span>✓ ارسال به سراسر ایران</span><span>✓ راه‌اندازی رایگان</span></div>
<div style="margin-top:auto;align-self:flex-start;display:flex;flex-direction:column;gap:10px">
<span style="font-size:13px;font-weight:700;letter-spacing:1.5px;direction:ltr;text-align:right;color:#14215C">Contact us</span>
<div style="display:flex;gap:12px"><div class="rb"><a href="https://wa.me/989032266206" target="_blank" rel="noopener" aria-label="واتس‌اپ"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1A8754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21l1.6-4.8A8.5 8.5 0 1 1 8 19.6z"></path><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1.2-1.4-2-1-1 .8a4 4 0 0 1-2.1-2.1l.8-1-1-2z"></path></svg></a><span>واتس‌اپ</span></div><div class="rb"><a href="https://t.me/byte_pos" target="_blank" rel="noopener" aria-label="تلگرام"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2AA3E0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 4 3 11l6 2 2 6 3-4 5 4z"></path><path d="m9 13 8-6"></path></svg></a><span>تلگرام</span></div><div class="rb"><a href="tel:09032266206" aria-label="تماس تلفنی"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#2554F5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"></path></svg></a><span>تماس</span></div></div>
</div>
</div>
<div class="logo" aria-label="لوگوی بایت پوز"><i class="lg"></i></div>
</div>
</div>
<div class="wc rv">
<h3 style="margin:0;font-size:24px;font-weight:900;line-height:1.4">از نزدیک ببین، با خیال راحت بخر</h3>
<div class="wgrid">
<div class="map"><iframe title="موقعیت فروشگاه بایت پوز روی نقشه" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=%D8%A8%D9%88%D8%A6%DB%8C%D9%86%E2%80%8C%D8%B2%D9%87%D8%B1%D8%A7%D8%8C%20%D8%AE%DB%8C%D8%A7%D8%A8%D8%A7%D9%86%20%D9%88%D9%84%DB%8C%D8%B9%D8%B5%D8%B1&z=15&output=embed"></iframe></div>
<nav class="vl" aria-label="دسترسی سریع"><a href="<?php echo esc_url(bp_url('products')); ?>">محصولات</a><a href="<?php echo esc_url(bp_url('blog')); ?>">مقالات</a><a href="<?php echo esc_url(bp_url('track')); ?>">پیگیری سفارش</a><a href="<?php echo esc_url(bp_url('warranty')); ?>">گارانتی</a><a href="<?php echo esc_url(bp_url('about')); ?>">درباره ما</a><a href="<?php echo esc_url(bp_url('terms')); ?>">قوانین</a></nav>
<div class="enm" aria-label="جای نماد اعتماد الکترونیکی"><svg width="40" height="40" viewBox="0 0 48 48" aria-hidden="true"><path d="M24 4l5.3 10.8 11.9 1.7-8.6 8.4 2 11.8L24 31.1 13.4 36.7l2-11.8-8.6-8.4 11.9-1.7z" fill="#F5B83D" stroke="#C98A12" stroke-width="2" stroke-linejoin="round"/></svg><span>جای نماد<br>اعتماد<br>الکترونیکی</span></div>
</div>
<p style="margin:0;padding-top:14px;border-top:1px solid #EEF1F6;text-align:center;font-size:13px;color:#5E6B7C">تمامی حقوق برای بایت پوز محفوظ است.</p>
</div>
</div>
</footer>
<script>
var LG='<svg viewBox="0 0 64 64" aria-hidden="true" style="width:100%;height:100%;display:block"><circle cx="32" cy="32" r="32" fill="#14215C"/><rect x="21" y="13" width="22" height="36" rx="6" fill="none" stroke="#fff" stroke-width="3.2"/><rect x="25.5" y="18" width="13" height="9" rx="2" fill="#2554F5"/><circle cx="27" cy="34" r="1.8" fill="#fff"/><circle cx="32" cy="34" r="1.8" fill="#fff"/><circle cx="37" cy="34" r="1.8" fill="#fff"/><circle cx="27" cy="40" r="1.8" fill="#fff"/><circle cx="32" cy="40" r="1.8" fill="#fff"/><circle cx="37" cy="40" r="1.8" fill="#6F8CFF"/><path d="M47 24a10 10 0 0 1 0 14M51 20a16 16 0 0 1 0 22" fill="none" stroke="#6F8CFF" stroke-width="2.6" stroke-linecap="round"/></svg>';document.querySelectorAll('.lg').forEach(function(e){e.outerHTML=LG});
var IM=<?php echo bp_images_json(); ?>;
var D=<?php echo bp_d_json(); ?>;
function dev(d){return '<img src="'+IM[d.im]+'" alt="'+d.n+'" style="display:block;width:100%;height:auto;direction:ltr">'}
var st=document.getElementById('stage'),dots=document.getElementById('dots'),th=document.getElementById('thumb'),hero=document.getElementById('hero'),cur=0,tm;
D.forEach(function(d,i){var e=document.createElement('div');e.className='dev'+(i?'':' on');e.innerHTML='<div class="fl">'+dev(d)+'</div>';st.appendChild(e);var b=document.createElement('button');b.setAttribute('aria-label',d.n);b.onclick=function(){go(i,1)};dots.appendChild(b)});
function go(i,u){cur=(i+D.length)%D.length;var d=D[cur];[].forEach.call(st.children,function(e,j){e.classList.toggle('on',j==cur)});[].forEach.call(dots.children,function(e,j){e.classList.toggle('on',j==cur)});
hero.style.background=d.bg;document.getElementById('hName').textContent=d.n;var hv=document.getElementById('hView');if(hv)hv.href='<?php echo esc_url(bp_url('product')); ?>?id='+d.im;document.getElementById('hType').textContent=d.t;th.innerHTML=dev(D[(cur+1)%D.length]);if(u){clearInterval(tm);auto()}}
var rm=matchMedia('(prefers-reduced-motion: reduce)');function auto(){if(!rm.matches)tm=setInterval(function(){go(cur+1)},3800)}
th.onclick=function(){go(cur+1,1)};go(0);auto();
function W(el,w,h,n,amp,lam,op,sw,b0,gap){var s='';for(var i=0;i<n;i++){var d='',b=b0+i*gap;for(var x=-60;x<=w+60;x+=20){d+=(d?' L':'M')+x+','+(b+amp*Math.sin(2*Math.PI*x/lam+i*.5)).toFixed(1)}s+='<path d="'+d+'" fill="none" stroke="#2554F5" stroke-opacity="'+(op+i*.02).toFixed(3)+'" stroke-width="'+sw+'"/>'}el.innerHTML=s}
var bg=document.getElementById('bgw'),bs='';for(var g=0;g<5;g++){var tmp=document.createElementNS('http://www.w3.org/2000/svg','g');W(tmp,1600,1600,6,120,1400,.07,2.6,120+g*320,22);bs+=tmp.innerHTML}bg.innerHTML=bs;
document.querySelectorAll('[data-waves]').forEach(function(e){if(e.dataset.waves=='f'){W(e,1200,620,8,70,900,.18,2,200,22);e.innerHTML=e.innerHTML.replace(/#2554F5/g,'#FFFFFF')}else W(e,1200,660,7,80,950,.12,2.4,320,20)});
document.getElementById('brands').innerHTML=Array(9).join(['PAX','Topwise','Anfu','Aisino','Tosan Techno','Castles'].map(function(b){return '<span style="padding:0 36px">'+b+'</span>'}).join(''));
document.getElementById('prods').innerHTML=D.map(function(d){return '<article class="card rv" style="padding:14px;display:flex;flex-direction:column;gap:12px"><div style="position:relative;height:230px;border-radius:22px;background:'+d.bg+';display:flex;align-items:center;justify-content:center"><span class="plogo" aria-hidden="true">'+LG+'</span><span style="position:absolute;top:12px;right:12px;padding:2px 12px;border-radius:999px;background:#fff;font-size:12px;font-weight:700;color:'+(d.s?'#1A8754':'#6B7685')+'">'+(d.s?'موجود':'ناموجود')+'</span><div style="width:100px;transform:rotate(-6deg);filter:drop-shadow(0 18px 18px rgba(14,23,38,.2))">'+dev(d)+'</div></div><div style="padding:0 6px"><div style="font-size:13px;color:#5E6B7C">'+d.t+'</div><h3 style="margin:2px 0 0;font-size:18px"><a href="'+purl(d.im)+'" style="color:inherit">'+d.n+'</a></h3></div><div style="margin-top:auto;display:flex;align-items:center;justify-content:space-between;gap:10px;padding:0 6px 4px"><span style="font-size:18px;font-weight:900">'+(d.s?d.p+' <span style="font-size:12px;color:#5E6B7C;font-weight:500">تومان</span>':'ناموجود')+'</span><a class="btn" href="#" style="min-height:44px;padding:0 16px;font-size:14px;'+(d.s?'':'background:#EEF1F5;color:#5E6B7C')+'">'+(d.s?'افزودن به سبد':'خبرم کن')+'</a></div></article>'}).join('');
document.getElementById('why').innerHTML=[['۰۱','راه‌اندازی قبل از ارسال','دستگاه را برایت فعال و تست می‌کنیم؛ فقط روشنش کن.','#EAF0FF','#0E1726'],['۰۲','ارسال به هر شهر','با پست یا تیپاکس، تا در خانه یا محل کارت.','#2554F5','#fff'],['۰۳','گارانتی و خدمات','۲۴ ماه گارانتی؛ اگه مشکلی پیش بیاد، کنارتیم.','#14215C','#fff'],['۰۴','پشتیبانی واقعی','قبل و بعد از خرید، یک شماره ثابت که جواب می‌دهد.','#F6F8FB','#0E1726']].map(function(w,i){return '<div style="position:sticky;top:'+(60+i*20)+'px;padding:32px;border-radius:28px;background:'+w[3]+';color:'+w[4]+';min-height:210px;box-shadow:0 -10px 30px rgba(14,23,38,.06)"><h3 style="margin:6px 0 10px;font-size:26px;font-weight:900">'+w[1]+'</h3><p style="margin:0;opacity:.85">'+w[2]+'</p></div>'}).join('');
document.getElementById('arts').innerHTML=[['مقایسه','فرق کارتخوان سیار با کارتخوان ثابت چیه؟','۵',1],['راهنما','کارتخوان برای پیک و دست‌فروشی؛ کدوم مدل؟','۴',2],['سوال رایج','کارتخوان سیار رو به کدوم بانک وصل کنم؟','۶',3]].map(function(a){return '<a href="'+aurl(a[3])+'" class="card rv" style="display:flex;flex-direction:column;gap:12px;min-height:200px;padding:28px;color:#0E1726"><span style="align-self:flex-start;padding:2px 12px;border-radius:999px;background:#EAF0FF;color:#2554F5;font-size:13px;font-weight:700">'+a[0]+'</span><span style="font-size:20px;font-weight:700;line-height:1.6">'+a[1]+'</span><span style="margin-top:auto;font-size:14px;color:#5E6B7C">مطالعه '+a[2]+' دقیقه</span></a>'}).join('');
document.getElementById('faqs').innerHTML=[['به شهر من هم ارسال دارید؟','بله، به تمام شهرهای ایران ارسال می‌کنیم. [زمان و روش ارسال]'],['برای خرید کارتخوان چه مدارکی لازم است؟','[مدارک لازم]'],['کارتخوان آماده به کار تحویل داده می‌شود؟','[توضیح راه‌اندازی و اتصال به بانک]'],['شرایط دریافت نمایندگی چیست؟','شرایط ساده‌ست: حداقل ۱۸ سال سن، کارت ملی و موبایل به نام خودت، یه گوشی هوشمند و گذروندن یه آموزش کوتاه رایگان. <a href="<?php echo esc_url(bp_url('agency')); ?>">درخواست نمایندگی ←</a>']].map(function(f,i){return '<details class="qa rv"'+(i?'':' open')+'><summary><span class="nm">۰'+'۱۲۳۴۵۶'[i]+'</span><span>'+f[0]+'</span><span class="pl" aria-hidden="true">+</span></summary><p>'+f[1]+'</p></details>'}).join('');
document.getElementById('lead').onsubmit=function(e){e.preventDefault();bpSend(this,'lead');document.getElementById('ok').textContent='ثبت شد! به‌زودی باهات تماس می‌گیریم.';this.reset()};
</script>
<?php wp_footer(); ?>
</body>
</html>
