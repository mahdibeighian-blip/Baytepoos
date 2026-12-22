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

.quiz{position:relative;margin-top:36px;border-radius:36px;background:rgba(255,255,255,.7);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,.95);padding:clamp(22px,4vw,40px);box-shadow:0 30px 60px rgba(37,84,245,.1);max-width:860px}
.qs{display:none;animation:rv .45s both}.qs.on{display:block}
.qs h2{margin:0 0 16px;font-size:22px}
.opts{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px}
.opts button{min-height:64px;border-radius:20px;border:1.5px solid var(--line);background:#fff;font:inherit;font-size:15px;font-weight:500;color:var(--ink);cursor:pointer;text-align:right;padding:12px 18px;display:flex;align-items:center;gap:10px;transition:all .25s}
.opts button:hover{border-color:var(--blue);background:#F5F8FF;transform:translateY(-2px)}
.opts button span{font-size:22px}
.qp{display:flex;gap:6px;margin-bottom:18px}.qp i{flex:1;height:6px;border-radius:999px;background:#E3E8EF;transition:background .3s}.qp i.on{background:var(--blue)}
.res{display:none;align-items:center;gap:24px;animation:rv .5s both}.res.on{display:flex}
.res .im{flex:none;width:150px;height:180px;border-radius:26px;display:flex;align-items:center;justify-content:center}.res .im img{height:150px;width:auto;filter:drop-shadow(0 14px 14px rgba(14,23,38,.2))}
.tbl{overflow-x:auto;border-radius:30px;border:1px solid #EDF0F4;background:#fff;margin-top:24px}
table{width:100%;border-collapse:collapse;min-width:640px;font-size:15px}
th,td{padding:16px 18px;text-align:center;border-bottom:1px solid #F0F2F6}th{background:#F7F9FD;font-weight:700}
td:first-child,th:first-child{text-align:right;font-weight:700;color:#26324A}
tbody tr:last-child td{border-bottom:0}
.th-img img{height:80px;width:auto;margin:0 auto 6px}
.arts{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;margin-top:24px}
.arts a{display:flex;flex-direction:column;gap:10px;min-height:190px;padding:26px;color:var(--ink)}.arts a:hover{transform:translateY(-6px);box-shadow:0 24px 50px rgba(14,23,38,.1)}
.tips{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin-top:24px}
.tips div{padding:24px;border-radius:28px;background:#F7F9FD}.tips b{display:block;margin-bottom:4px;font-size:17px}.tips p{margin:0;color:var(--mut);font-size:14px}
@media (max-width:640px){.res{flex-direction:column;text-align:center}}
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
<nav class="tab" aria-label="منوی اصلی"><a href="<?php echo esc_url(home_url('/')); ?>" style="display:flex;align-items:center;gap:10px;color:var(--ink);font-weight:900;font-size:18px;margin-left:12px"><span style="width:36px;height:36px;display:block"><i class="lg"></i></span>بایت پوز</a><a class="" href="<?php echo esc_url(bp_url('products')); ?>">محصولات</a><a class="hide cur" href="<?php echo esc_url(bp_url('guide')); ?>" aria-current="page">راهنمای خرید</a><a class="hide" href="<?php echo esc_url(bp_url('agency')); ?>">دریافت نمایندگی</a><a class="" href="<?php echo esc_url(bp_url('contact')); ?>">تماس با ما</a></nav><div class="corner" style="right:22px"><a class="btn hide" href="<?php echo esc_url(bp_url('contact')); ?>">مشاوره رایگان</a></div><div class="corner" style="left:22px"><a class="ic" href="<?php echo esc_url(bp_url('cart')); ?>" aria-label="سبد خرید"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0E1726" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 3H2"/><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/></svg><span class="badge" id="cb"></span></a><a class="btn" href="<?php echo esc_url(bp_url('login')); ?>">عضویت / ورود</a></div>
<span class="kick">راهنمای خرید</span>
<h1 class="h1">کدوم کارتخوان<br><span>به کارت میاد؟</span></h1>
<p class="lead">به سه تا سوال کوتاه جواب بده تا مناسب‌ترین دستگاه رو بهت پیشنهاد بدیم.</p>
<div class="quiz" id="quiz">
<div class="qp" aria-hidden="true"><i class="on"></i><i></i><i></i></div>
<div class="qs on" data-s="0"><h2>کجا بیشتر ازش استفاده می‌کنی؟</h2><div class="opts"><button data-v="shop"><span>🏪</span>تو مغازه، پشت پیشخوان</button><button data-v="move"><span>🛵</span>بیرون، سیار و در حرکت</button><button data-v="both"><span>🔁</span>هر دو</button></div></div>
<div class="qs" data-s="1"><h2>اینترنت محل کارت چطوره؟</h2><div class="opts"><button data-v="wifi"><span>📶</span>وای‌فای دارم</button><button data-v="sim"><span>📱</span>فقط سیم‌کارت</button><button data-v="idk"><span>🤷</span>مطمئن نیستم</button></div></div>
<div class="qs" data-s="2"><h2>صفحه‌ی دستگاه چطور باشه؟</h2><div class="opts"><button data-v="key"><span>🔢</span>دکمه‌ای، ساده و محکم</button><button data-v="touch"><span>👆</span>لمسی، مثل گوشی</button><button data-v="any"><span>✨</span>فرقی نداره</button></div></div>
<div class="res" id="res" role="status"></div>
</div>
</section>
<main class="wrap">
<h2 class="h2 rv">مقایسه‌ی سریع دستگاه‌ها</h2>
<div class="tbl rv"><table id="tb"></table></div>
<h2 class="h2 rv" style="margin-top:70px">قبل از خرید بدون</h2>
<div class="tips">
<div class="rv"><b>راه‌اندازی با ماست</b><p>دستگاه رو فعال و تست‌شده تحویل می‌گیری.</p></div>
<div class="rv"><b>اتصال به حساب بانکی</b><p>[توضیح اتصال دستگاه به حساب و مدارک لازم]</p></div>
<div class="rv"><b>۲۴ ماه گارانتی</b><p>همه‌ی دستگاه‌ها ۲۴ ماه گارانتی دارن. <a href="<?php echo esc_url(bp_url('warranty')); ?>">شرایط گارانتی ←</a></p></div>
<div class="rv"><b>سیم‌کارت دستگاه</b><p>هر سیم‌کارتی داخل دستگاه بذاری کار می‌کنه؛ لازم نیست به نام پذیرنده باشه.</p></div>
</div>
<h2 class="h2 rv" style="margin-top:70px">مقاله‌های آموزشی</h2>
<div class="arts">
<a href="<?php echo esc_url(bp_aurl(1)); ?>" class="card rv"><span style="align-self:flex-start;padding:2px 12px;border-radius:999px;background:#EAF0FF;color:#2554F5;font-size:13px;font-weight:700">مقایسه</span><span style="font-size:19px;font-weight:700;line-height:1.6">فرق کارتخوان سیار با کارتخوان ثابت چیه؟</span><span style="margin-top:auto;font-size:14px;color:#5E6B7C">مطالعه ۵ دقیقه</span></a>
<a href="<?php echo esc_url(bp_aurl(2)); ?>" class="card rv"><span style="align-self:flex-start;padding:2px 12px;border-radius:999px;background:#EAF0FF;color:#2554F5;font-size:13px;font-weight:700">راهنما</span><span style="font-size:19px;font-weight:700;line-height:1.6">کارتخوان برای پیک و دست‌فروشی؛ کدوم مدل؟</span><span style="margin-top:auto;font-size:14px;color:#5E6B7C">مطالعه ۴ دقیقه</span></a>
<a href="<?php echo esc_url(bp_aurl(3)); ?>" class="card rv"><span style="align-self:flex-start;padding:2px 12px;border-radius:999px;background:#EAF0FF;color:#2554F5;font-size:13px;font-weight:700">سوال رایج</span><span style="font-size:19px;font-weight:700;line-height:1.6">کارتخوان سیار رو به کدوم بانک وصل کنم؟</span><span style="margin-top:auto;font-size:14px;color:#5E6B7C">مطالعه ۶ دقیقه</span></a>
</div>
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


document.getElementById('tb').innerHTML='<thead><tr><th scope="col">ویژگی</th>'+P.map(function(p){return '<th scope="col" class="th-img">'+img(p.id)+p.n.replace('کارتخوان ','')+'</th>'}).join('')+'</tr></thead><tbody>'+
[['نوع',function(){return 'سیار'}],['اینترنت 4G',function(){return '✓'}],['وای‌فای',function(){return '✓'}],['صفحه',function(p){return p.id=='m3p'?'لمسی':'دکمه‌ای'}],['مناسب برای',function(p){return '<span style="font-size:13px">'+p.u+'</span>'}],['قیمت',function(p){return p.s?price(p.p):'<span style="color:#6B7685">ناموجود</span>'}]].map(function(r){return '<tr><td>'+r[0]+'</td>'+P.map(function(p){return '<td>'+r[1](p)+'</td>'}).join('')+'</tr>'}).join('')+'</tbody>';
var A=[],steps=document.querySelectorAll('.qs'),bars=document.querySelectorAll('.qp i');
document.getElementById('quiz').onclick=function(e){var b=e.target.closest('.opts button');if(!b)return;var s=+b.closest('.qs').dataset.s;A[s]=b.dataset.v;steps[s].classList.remove('on');
if(s<2){steps[s+1].classList.add('on');bars[s+1].classList.add('on');return}
var id=A[2]=='touch'?'m3p':A[0]=='move'?'i80':A[0]=='shop'&&A[1]=='wifi'?'v77':'i90';var p=P.filter(function(x){return x.id==id})[0]||P[0];
if(!p.s&&id=='m3p')p=P[0];
var r=document.getElementById('res');r.innerHTML='<div class="im" style="background:'+p.bg+'">'+img(p.id)+'</div><div><div style="color:var(--blue);font-weight:700;font-size:14px">پیشنهاد ما برای تو</div><h2 style="margin:2px 0 6px;font-size:28px;font-weight:900">'+p.n+'</h2><p style="margin:0 0 16px;color:var(--mut)">'+p.t+' · مناسب '+p.u+'</p><div style="display:flex;flex-wrap:wrap;gap:10px"><a class="btn" href="'+purl(p.id)+'">دیدن دستگاه</a><button class="btn lt" type="button" id="rq">دوباره امتحان کن</button></div></div>';r.classList.add('on');
document.getElementById('rq').onclick=function(){r.classList.remove('on');A=[];bars.forEach(function(x,i){x.classList.toggle('on',i==0)});steps[0].classList.add('on')}};
</script>
<?php wp_footer(); ?>
</body>
</html>
