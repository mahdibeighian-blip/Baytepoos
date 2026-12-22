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

.tk{max-width:720px;margin:0 auto;position:relative}
.box{position:relative;border-radius:34px;background:#fff;box-shadow:0 30px 60px rgba(37,84,245,.14);overflow:hidden;transition:height .5s}
.fm{display:flex;gap:10px;padding:10px;transition:opacity .35s,transform .35s}
.fm input{flex:1;min-width:0;min-height:58px;border:0;border-radius:24px;background:#F5F7FB;padding:0 20px;font:inherit;font-size:16px}
.fm input:focus{outline:2px solid var(--blue)}
.box.go .fm{opacity:0;transform:scale(.9);position:absolute;inset:0;pointer-events:none}
.scene{display:none;position:relative;height:190px;background:linear-gradient(180deg,#EAF0FF 0%,#F4F7FF 62%,#D9DFEA 62%,#D9DFEA 100%)}
.box.go .scene{display:block;animation:rv .4s both}
.scene .sky span{position:absolute;height:14px;border-radius:999px;background:#fff;opacity:.9;animation:cl 6s linear infinite}
@keyframes cl{from{transform:translateX(-140px)}to{transform:translateX(900px)}}
.scene .road{position:absolute;left:0;right:0;bottom:30px;height:4px;background:repeating-linear-gradient(90deg,#fff 0 40px,transparent 40px 80px);animation:rd .45s linear infinite}
@keyframes rd{from{background-position:0 0}to{background-position:80px 0}}
.van{position:absolute;bottom:20px;left:50%;width:200px;transform:translateX(-50%)}
.van .vb{animation:bob .35s ease-in-out infinite alternate}@keyframes bob{to{transform:translateY(-2px)}}
.van .wh{animation:spin .5s linear infinite reverse}@keyframes spin{to{transform:rotate(360deg)}}
.van .smoke circle{animation:sm 1s ease-out infinite}.van .smoke circle:nth-child(2){animation-delay:.2s}.van .smoke circle:nth-child(3){animation-delay:.4s}
@keyframes sm{from{opacity:.9;transform:translateX(0)}to{opacity:0;transform:translateX(20px)}}
.scene .msg{position:absolute;top:18px;left:0;right:0;text-align:center;font-weight:700;color:#14215C}
.box.done .road,.box.done .wh,.box.done .vb,.box.done .smoke circle{animation-play-state:paused}
.box.done .smoke{display:none}
.st{display:none;margin-top:34px}.st.on{display:block;animation:rv .5s both}
.steps{display:flex;flex-direction:column;margin-top:20px}
.steps div{position:relative;display:flex;gap:16px;padding-bottom:28px;animation:rv .5s both}
.steps div:nth-child(2){animation-delay:.15s}.steps div:nth-child(3){animation-delay:.3s}.steps div:nth-child(4){animation-delay:.45s}
.steps div:before{content:"";position:absolute;right:21px;top:44px;bottom:0;width:2px;background:#E3E8EF}
.steps div:last-child:before{display:none}
.steps i{flex:none;width:44px;height:44px;border-radius:50%;background:#EEF1F6;display:flex;align-items:center;justify-content:center;font-style:normal;font-size:18px;position:relative;z-index:1}
.steps div.done i{background:#1A8754;color:#fff}.steps div.done:before{background:#1A8754}
.steps div.now i{background:var(--blue);color:#fff;box-shadow:0 0 0 6px rgba(37,84,245,.15)}
.steps b{display:block;font-size:17px}.steps span{font-size:14px;color:var(--mut)}
.again{border:0;background:none;color:var(--blue);font:inherit;font-weight:700;cursor:pointer;min-height:44px}
@media (max-width:520px){.fm{flex-direction:column}.van{width:160px}}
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
<div class="tk" style="text-align:center"><h1 class="h1">پیگیری <span>سفارش</span></h1><p class="lead" style="margin:10px auto 26px">شماره سفارش یا شماره موبایلت رو بزن تا ببینی سفارشت کجاست.</p><div class="box" id="bx"><form class="fm" id="tf" novalidate><input id="tq" inputmode="text" placeholder="شماره سفارش یا شماره موبایل" aria-label="شماره سفارش یا شماره موبایل"><button class="btn" type="submit" style="min-height:58px;border-radius:24px;padding:0 30px;font-size:16px">پیگیری</button></form><div class="scene" aria-hidden="true"><div class="sky"><span style="width:70px;top:40px;animation-delay:-1s"></span><span style="width:110px;top:80px;animation-delay:-4s"></span></div><div class="msg" id="sm">در حال پیدا کردن سفارشت…</div><div class="road"></div><svg class="van" viewBox="0 0 220 120" aria-hidden="true"><g class="vb">
<path d="M40 30 H150 a12 12 0 0 1 12 12 V92 H24 V62 L40 30z" fill="#fff" stroke="#14215C" stroke-width="3"/>
<path d="M24 62 L40 30 H70 V62z" fill="#DCE6FF" stroke="#14215C" stroke-width="3"/>
<rect x="70" y="30" width="92" height="62" rx="4" fill="#2554F5"/>
<rect x="70" y="72" width="92" height="8" fill="#F5B83D"/>
<text x="116" y="60" text-anchor="middle" font-size="15" font-weight="900" fill="#fff" font-family="Vazirmatn,Tahoma">بایت پوز</text>
<circle cx="30" cy="70" r="3" fill="#F5B83D"/>
<path d="M14 92 H176" stroke="#14215C" stroke-width="3" stroke-linecap="round"/>
</g>
<g class="wh" style="transform-origin:52px 96px"><circle cx="52" cy="96" r="14" fill="#0E1726"/><circle cx="52" cy="96" r="5" fill="#D3DAE6"/><path d="M52 84v24M40 96h24" stroke="#5E6B7C" stroke-width="2"/></g>
<g class="wh" style="transform-origin:140px 96px"><circle cx="140" cy="96" r="14" fill="#0E1726"/><circle cx="140" cy="96" r="5" fill="#D3DAE6"/><path d="M140 84v24M128 96h24" stroke="#5E6B7C" stroke-width="2"/></g>
<g class="smoke"><circle cx="178" cy="86" r="5" fill="#C9D3E6"/><circle cx="192" cy="80" r="7" fill="#DCE3EF"/><circle cx="208" cy="72" r="9" fill="#E8EDF5"/></g>
</svg></div></div><p class="err" id="te" role="alert" style="margin-top:10px"></p></div>
</section>
<main class="wrap"><div class="tk"><section class="st" id="res" aria-live="polite">
<div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;align-items:center"><h2 class="h2" style="margin:0">سفارش <span id="rn" style="direction:ltr;unicode-bidi:embed"></span></h2><span style="padding:6px 14px;border-radius:999px;background:#EAF0FF;color:var(--blue);font-weight:700;font-size:14px">در راهه 🚚</span></div>
<div class="steps"><div class="done"><i>✓</i><p style="margin:0"><b>سفارش ثبت شد</b><span id="d1"></span></p></div><div class="done"><i>✓</i><p style="margin:0"><b>راه‌اندازی و تست دستگاه</b><span id="d2"></span></p></div><div class="now"><i>🚚</i><p style="margin:0"><b>تحویل به پست</b><span id="d3"></span></p></div><div><i>🏠</i><p style="margin:0"><b>تحویل به تو</b><span id="d4"></span></p></div></div>

<button class="again" type="button" id="ag">↺ پیگیری یه سفارش دیگه</button>
</section></div></main>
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

var q=new URLSearchParams(location.search).get('n');if(q)document.getElementById('tq').value='BP-'+q;
function fd(h){var d=new Date(Date.now()-h*3600e3);try{return d.toLocaleDateString('fa-IR',{month:'long',day:'numeric'})+' · ساعت '+d.toLocaleTimeString('fa-IR',{hour:'2-digit',minute:'2-digit'})}catch(e){return ''}}
var bx=document.getElementById('bx');
document.getElementById('tf').onsubmit=function(e){e.preventDefault();var v=fa2en(document.getElementById('tq').value).replace(/\D/g,''),er=document.getElementById('te');
var phone=/^09\d{9}$/.test(v);if(!phone&&v.length<4){er.textContent='شماره سفارش یا موبایل رو درست وارد کن';return}
er.textContent='';document.getElementById('res').classList.remove('on');bx.classList.remove('done');bx.classList.add('go');document.getElementById('sm').textContent='در حال پیدا کردن سفارشت…';
var t0=Date.now(),fd=new FormData();fd.append('action','bp_track');fd.append('q',v);
fetch(BPAJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(j){setTimeout(function(){
if(!j.success){bx.classList.remove('go');er.textContent='سفارشی با این مشخصات پیدا نشد';return}
var o=j.data,sd=document.querySelectorAll('#res .steps>div');bx.classList.add('done');document.getElementById('sm').textContent=o.step>=3?'سفارشت تحویل داده شد 🎉':'پیدا شد! وضعیت: '+o.status;
document.getElementById('rn').textContent='BP-'+faNum(o.num);sd.forEach(function(x,i){x.className=i<o.step||o.step==3?'done':i==o.step?'now':''});
document.getElementById('d1').textContent=o.d1;document.getElementById('d2').textContent=o.d2||(o.step>=1?'':'در انتظار');document.getElementById('d3').textContent=o.code?('کد رهگیری: '+o.code+' · '+o.d3):(o.d3||'در انتظار');
document.querySelector('#res .h2+span').textContent=o.status;document.getElementById('res').classList.add('on')},Math.max(0,2600-(Date.now()-t0)))}).catch(function(){bx.classList.remove('go');er.textContent='خطا در ارتباط؛ دوباره امتحان کن'})};
document.getElementById('ag').onclick=function(){bx.classList.remove('go','done');document.getElementById('res').classList.remove('on');document.getElementById('tq').value='';document.getElementById('tq').focus();scrollTo({top:0,behavior:'smooth'})};
</script>
<?php wp_footer(); ?>
</body>
</html>
