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

.ah{position:relative;max-width:820px}
.crumb{position:relative;display:flex;flex-wrap:wrap;gap:8px;font-size:14px;color:#4E5B6C;margin-bottom:16px}.crumb a{color:#4E5B6C}
.meta{position:relative;display:flex;flex-wrap:wrap;gap:16px;margin-top:16px;font-size:14px;color:#4E5B6C}
.al{display:grid;grid-template-columns:1fr 300px;gap:40px;align-items:start}
.cover{height:340px;border-radius:36px;display:flex;align-items:center;justify-content:center;margin-bottom:34px}.cover img{height:280px;width:auto;filter:drop-shadow(0 30px 30px rgba(14,23,38,.25))}
.body{font-size:18px;line-height:2.15;color:#26324A}.body h2{font-size:26px;line-height:1.5;margin:40px 0 10px;color:var(--ink)}
.body ul{padding-right:22px}.body li{margin-bottom:8px}
.cta{margin:36px 0;padding:26px;border-radius:28px;background:linear-gradient(135deg,#F4F7FF,#EFEAFF);display:flex;flex-wrap:wrap;gap:16px;align-items:center;justify-content:space-between;font-weight:700}
.toc{position:sticky;top:20px;padding:24px;border-radius:28px;background:#fff;border:1px solid #EDF0F4}
.toc a{display:block;padding:8px 0;color:#3B4757;font-size:14px;border-bottom:1px solid #F3F5F8}.toc a:hover{color:var(--blue)}
.share{display:flex;gap:10px;margin-top:30px;flex-wrap:wrap}
.more{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:18px;margin-top:20px}
.more a{padding:22px;color:var(--ink);display:flex;flex-direction:column;gap:8px}.more a:hover{transform:translateY(-6px);box-shadow:0 24px 50px rgba(14,23,38,.1)}
@media (max-width:900px){.al{grid-template-columns:1fr}.toc{position:static;order:-1}.cover{height:240px}.cover img{height:200px}.body{font-size:17px}}
</style>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php if (function_exists("wp_body_open")) wp_body_open(); ?>
<svg id="bgw" aria-hidden="true" viewBox="0 0 1600 1600" preserveAspectRatio="none"></svg>
<div class="page">
<section class="hero" style="padding-bottom:44px">
<div class="blob" aria-hidden="true" style="width:340px;height:340px;background:#C4D2FF;top:-80px;right:-60px"></div>
<nav class="tab" aria-label="منوی اصلی"><a href="<?php echo esc_url(home_url('/')); ?>" style="display:flex;align-items:center;gap:10px;color:var(--ink);font-weight:900;font-size:18px;margin-left:12px"><span style="width:36px;height:36px;display:block"><i class="lg"></i></span>بایت پوز</a><a class="" href="<?php echo esc_url(bp_url('products')); ?>">محصولات</a><a class="hide" href="<?php echo esc_url(bp_url('guide')); ?>">راهنمای خرید</a><a class="hide" href="<?php echo esc_url(bp_url('agency')); ?>">دریافت نمایندگی</a><a class="" href="<?php echo esc_url(bp_url('contact')); ?>">تماس با ما</a></nav><div class="corner" style="right:22px"><a class="btn hide" href="<?php echo esc_url(bp_url('contact')); ?>">مشاوره رایگان</a></div><div class="corner" style="left:22px"><a class="ic" href="<?php echo esc_url(bp_url('cart')); ?>" aria-label="سبد خرید"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0E1726" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 3H2"/><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/></svg><span class="badge" id="cb"></span></a><a class="btn" href="<?php echo esc_url(bp_url('login')); ?>">عضویت / ورود</a></div>
<div class="ah"><nav class="crumb" aria-label="مسیر"><a href="<?php echo esc_url(home_url('/')); ?>">خانه</a><span>/</span><a href="<?php echo esc_url(bp_url('blog')); ?>">مقالات</a></nav><span class="kick" id="ac"></span><h1 class="h1" id="at" style="font-size:clamp(30px,4vw,46px)"></h1><div class="meta"><span>✍️ تیم بایت پوز</span><span id="am"></span><span>📅 <?php echo esc_html(get_the_date('j F Y')); ?></span></div></div>
</section>
<main class="wrap" style="padding-top:44px"><div class="al">
<article><div class="cover" id="cv"></div><div class="body" id="bd"></div>
<div class="share"><span style="align-self:center;font-weight:700">اشتراک‌گذاری:</span><a class="btn lt" id="sh1" target="_blank" rel="noopener">تلگرام</a><a class="btn lt" id="sh2" target="_blank" rel="noopener">واتس‌اپ</a><button class="btn lt" type="button" id="cp">کپی لینک</button></div></article>
<aside class="toc" aria-label="فهرست مطالب"><b style="display:block;margin-bottom:8px">در این مقاله</b><div id="tc"></div><a class="btn" href="<?php echo esc_url(bp_url('guide')); ?>" style="margin-top:18px;width:100%;border-bottom:0;color:#fff">کدوم کارتخوان به کارم میاد؟</a></aside>
</div>
<h2 class="h2" style="margin-top:70px">مقاله‌های دیگه</h2><div class="more" id="mr"></div></main>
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

var ARTS=<?php echo wp_json_encode(bp_articles_json(), JSON_UNESCAPED_UNICODE); ?>;
var a=<?php echo wp_json_encode(array_merge(bp_article_data(get_post()), ['html' => apply_filters('the_content', get_post_field('post_content', get_the_ID()))]), JSON_UNESCAPED_UNICODE); ?>;

document.getElementById('ac').textContent=a.cat;document.getElementById('at').textContent=a.t;document.getElementById('am').textContent='⏱ مطالعه '+faNum(a.min)+' دقیقه';
var cv=document.getElementById('cv');cv.style.background=a.bg;cv.innerHTML=a.img?'<img src="'+a.img+'" alt="">':'';if(!a.img)cv.style.display='none';
var h=0,toc='';var bd=document.getElementById('bd');bd.innerHTML=a.html;bd.querySelectorAll('h2').forEach(function(x){h++;x.id='s'+h;toc+='<a href="#s'+h+'">'+x.textContent+'</a>'});
document.getElementById('tc').innerHTML=toc;
var u=encodeURIComponent(location.href);document.getElementById('sh1').href='https://t.me/share/url?url='+u;document.getElementById('sh2').href='https://wa.me/?text='+u;
document.getElementById('cp').onclick=function(){var b=this;try{navigator.clipboard.writeText(location.href).then(function(){b.textContent='کپی شد ✓'})}catch(e){}};
document.getElementById('mr').innerHTML=ARTS.filter(function(x){return x.id!=a.id}).map(function(x){return '<a class="card" href="'+x.url+'"><span style="align-self:flex-start;padding:3px 12px;border-radius:999px;background:#EAF0FF;color:#2554F5;font-size:13px;font-weight:700">'+x.cat+'</span><b style="font-size:18px;line-height:1.6">'+x.t+'</b><span style="font-size:14px;color:#5E6B7C">مطالعه '+faNum(x.min)+' دقیقه</span></a>'}).join('');
var sc=document.createElement('script');sc.type='application/ld+json';sc.textContent=JSON.stringify({"@context":"https://schema.org","@type":"Article","headline":a.t,"description":a.d,"author":{"@type":"Organization","name":"بایت پوز"}});document.head.appendChild(sc);
</script>
<?php wp_footer(); ?>
</body>
</html>
