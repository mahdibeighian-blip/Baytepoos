<?php if (!defined('ABSPATH')) exit;
global $product;
$bp_id = get_the_ID(); $wp = wc_get_product($bp_id); $bp_slug = $wp ? $wp->get_slug() : '';
$good = array_filter(array_map('trim', explode(',', (string) get_post_meta($bp_id, '_bp_good', true))));
$bp_desc = [$bp_slug => ['h' => get_post_meta($bp_id, '_bp_heading', true) ?: get_the_title($bp_id), 'brand' => '', 'html' => apply_filters('the_content', get_post_field('post_content', $bp_id)), 'good' => array_values($good)]];
$rows = [];
if ($wp) foreach ($wp->get_attributes() as $att) { $rows[] = [wc_attribute_label($att->get_name()), $att->is_taxonomy() ? implode('، ', wc_get_product_terms($bp_id, $att->get_name(), ['fields' => 'names'])) : implode('، ', $att->get_options())]; }
$bp_specs = [$bp_slug => $rows];
?>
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

.crumb{position:relative;display:flex;flex-wrap:wrap;gap:8px;font-size:14px;color:#4E5B6C}.crumb a{color:#4E5B6C}.crumb a:hover{color:var(--blue)}
.pg{display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start;margin-top:-20px}
.gal{position:sticky;top:20px}
.gmain{position:relative;height:520px;border-radius:40px;display:flex;align-items:center;justify-content:center;overflow:hidden;cursor:zoom-in}
.gmain img{height:420px;width:auto;filter:drop-shadow(0 40px 40px rgba(14,23,38,.28));transition:transform .5s}
.gmain:hover img{transform:scale(1.12) rotate(-3deg)}
.gmain .st{position:absolute;top:20px;right:20px;padding:4px 14px;border-radius:999px;background:#fff;font-size:13px;font-weight:700}
.feats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:12px}
.feats div{padding:16px;border-radius:24px;background:#F7F9FD;text-align:center;font-size:13px;color:#3B4757}.feats b{display:block;font-size:20px;color:var(--ink)}
.info h1{margin:10px 0 6px;font-size:clamp(28px,3.4vw,40px);font-weight:900;line-height:1.35}
.tags{display:flex;flex-wrap:wrap;gap:8px;margin:14px 0 20px}.tags span{padding:6px 14px;border-radius:999px;background:#EAF0FF;color:var(--blue);font-size:13px;font-weight:700}
.price{font-size:32px;font-weight:900}
.buy{display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin:22px 0}
.qty{display:inline-flex;align-items:center;border:1.5px solid var(--line);border-radius:999px;padding:4px}
.qty button{width:44px;height:44px;border:0;border-radius:50%;background:#F3F5FA;font:inherit;font-size:20px;cursor:pointer}.qty span{min-width:40px;text-align:center;font-weight:700}
.big{min-height:56px;padding:0 30px;font-size:16px;font-weight:700}
.trust{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:8px}
.trust div{display:flex;gap:10px;align-items:center;padding:14px;border-radius:20px;border:1px solid #EDF0F4;font-size:13px;color:#3B4757}
.trust i{font-style:normal;font-size:22px}
.tabs{display:flex;gap:6px;background:#F1F4F9;border-radius:999px;padding:6px;width:max-content;max-width:100%;overflow-x:auto;margin:70px 0 24px}
.tabs button{min-height:46px;padding:0 22px;border:0;border-radius:999px;background:none;font:inherit;font-size:15px;font-weight:700;color:var(--mut);cursor:pointer;white-space:nowrap}
.tabs button[aria-selected=true]{background:#fff;color:var(--ink);box-shadow:0 6px 18px rgba(14,23,38,.08)}
.tp{display:none;animation:rv .4s both}.tp.on{display:block}
.desc{max-width:780px;font-size:17px;line-height:2.1;color:#26324A}.desc h2{font-size:26px;line-height:1.5;margin:0 0 12px}
.good{display:flex;flex-wrap:wrap;gap:10px;margin-top:20px}.good span{padding:10px 18px;border-radius:18px;background:#F0FAF5;color:#17663F;font-size:14px}
.spec{width:100%;max-width:780px;border-collapse:separate;border-spacing:0;border:1px solid #EDF0F4;border-radius:26px;overflow:hidden}
.spec th,.spec td{padding:16px 20px;text-align:right;border-bottom:1px solid #F0F2F6}.spec th{width:38%;background:#F7F9FD;font-weight:700;color:#3B4757}.spec tr:last-child th,.spec tr:last-child td{border-bottom:0}
.rev{display:grid;grid-template-columns:1fr 1.2fr;gap:30px;max-width:1000px}
.empty{padding:40px 26px;border-radius:30px;border:1px dashed #D3DAE6;text-align:center;color:var(--mut)}
.stars{display:flex;gap:4px;direction:ltr;justify-content:flex-end}.stars button{border:0;background:none;font-size:30px;color:#D3DAE6;cursor:pointer;padding:0 2px;min-width:44px;min-height:44px}.stars button.on{color:#F5B83D}
.rel{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:18px;margin-top:24px}
.rel a{display:flex;flex-direction:column;gap:8px;padding:14px;color:var(--ink)}.rel a:hover{transform:translateY(-6px);box-shadow:0 24px 50px rgba(14,23,38,.1)}
.rel .ri{height:200px;border-radius:22px;display:flex;align-items:center;justify-content:center}.rel .ri img{height:160px;width:auto}
.mbar{display:none}
@media (max-width:900px){.pg{grid-template-columns:1fr;margin-top:0}.gal{position:static}.gmain{height:380px}.gmain img{height:300px}.rev{grid-template-columns:1fr}.trust{grid-template-columns:1fr}
.mbar{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:40;align-items:center;justify-content:space-between;gap:12px;padding:12px 16px;background:rgba(255,255,255,.92);backdrop-filter:blur(16px);border-top:1px solid #EDF0F4}body{padding-bottom:80px}}
.toast{position:fixed;bottom:24px;left:50%;transform:translate(-50%,120px);opacity:0;visibility:hidden;white-space:nowrap;background:var(--ink);color:#fff;padding:12px 20px;border-radius:999px;display:flex;gap:14px;align-items:center;transition:transform .4s;z-index:50;font-size:14px}
.toast.on{transform:translate(-50%,0);opacity:1;visibility:visible}.toast a{color:#9DB3FF;font-weight:700}
@media (max-width:900px){.toast{bottom:90px}}
</style>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php if (function_exists("wp_body_open")) wp_body_open(); ?>
<svg id="bgw" aria-hidden="true" viewBox="0 0 1600 1600" preserveAspectRatio="none"></svg>
<div class="page">
<section class="hero" style="padding-bottom:44px">
<div class="blob" aria-hidden="true" style="width:340px;height:340px;background:#C4D2FF;top:-80px;right:-60px"></div>
<nav class="tab" aria-label="منوی اصلی"><a href="<?php echo esc_url(home_url('/')); ?>" style="display:flex;align-items:center;gap:10px;color:var(--ink);font-weight:900;font-size:18px;margin-left:12px"><span style="width:36px;height:36px;display:block"><i class="lg"></i></span>بایت پوز</a><a class=" cur" href="<?php echo esc_url(bp_url('products')); ?>" aria-current="page">محصولات</a><a class="hide" href="<?php echo esc_url(bp_url('guide')); ?>">راهنمای خرید</a><a class="hide" href="<?php echo esc_url(bp_url('agency')); ?>">دریافت نمایندگی</a><a class="" href="<?php echo esc_url(bp_url('contact')); ?>">تماس با ما</a></nav><div class="corner" style="right:22px"><a class="btn hide" href="<?php echo esc_url(bp_url('contact')); ?>">مشاوره رایگان</a></div><div class="corner" style="left:22px"><a class="ic" href="<?php echo esc_url(bp_url('cart')); ?>" aria-label="سبد خرید"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0E1726" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 3H2"/><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/></svg><span class="badge" id="cb"></span></a><a class="btn" href="<?php echo esc_url(bp_url('login')); ?>">عضویت / ورود</a></div>
<nav class="crumb" aria-label="مسیر"><a href="<?php echo esc_url(home_url('/')); ?>">خانه</a><span>/</span><a href="<?php echo esc_url(bp_url('products')); ?>">محصولات</a><span>/</span><span id="cr"></span></nav>
</section>
<main class="wrap" style="padding-top:50px">
<div class="pg">
<div class="gal"><div class="gmain" id="gm"><span class="st" id="st"></span></div>
<div class="feats"><div><b>4G</b>اینترنت سیم‌کارت</div><div><b>وای‌فای</b>اتصال بی‌سیم</div><div><b>NFC</b>پرداخت بدون تماس</div></div></div>
<div class="info">
<span class="kick" style="margin:0" id="ty"></span>
<h1 id="nm"></h1>
<p style="margin:0;color:var(--mut);font-size:17px" id="hl"></p>
<div class="tags"><span>✓ راه‌اندازی رایگان</span><span>✓ ارسال به سراسر ایران</span><span>✓ آماده به کار</span></div>
<div class="price" id="pr"></div>
<div class="buy" id="buy"></div>
<a href="<?php echo esc_url(bp_url('contact')); ?>" style="font-weight:700">نمی‌دونی این مدل به کارت میاد؟ مشاوره رایگان بگیر ←</a>
<div class="trust" style="margin-top:22px"><div><i>🚚</i>ارسال به همه‌ی شهرها</div><a href="<?php echo esc_url(bp_url('warranty')); ?>" style="display:flex;gap:10px;align-items:center;padding:14px;border-radius:20px;border:1px solid #EDF0F4;font-size:13px;color:#3B4757"><i style="font-style:normal;font-size:22px">🛡️</i>۲۴ ماه گارانتی</a><div><i>🔒</i>پرداخت امن</div></div>
</div>
</div>
<div class="tabs" role="tablist"><button role="tab" aria-selected="true" data-t="0">توضیحات</button><button role="tab" aria-selected="false" data-t="1">مشخصات فنی</button><button role="tab" aria-selected="false" data-t="2">نظرات</button></div>
<section class="tp on" id="t0"><div class="desc" id="ds"></div></section>
<section class="tp" id="t1"><table class="spec" id="sp"></table></section>
<section class="tp" id="t2"><div class="rev">
<?php bp_render_reviews($bp_id); ?>
<form id="rf" method="post" action="<?php echo esc_url(site_url('/wp-comments-post.php')); ?>" novalidate style="display:flex;flex-direction:column;gap:14px;padding:26px;border-radius:30px;background:#fff;border:1px solid #EDF0F4">
<b style="font-size:18px">نظرت رو بنویس</b>
<div class="f"><span class="lb">امتیازت</span><div class="stars" id="stars" role="radiogroup" aria-label="امتیاز"></div></div>
<input type="hidden" name="comment_post_ID" value="<?php echo (int) $bp_id; ?>"><input type="hidden" name="rating" id="rv" value=""><input type="hidden" name="comment_parent" value="0"><?php wp_comment_form_unfiltered_html_nonce(); ?><div class="f"><label for="rn">نام</label><input id="rn" name="author" autocomplete="name" placeholder="اسمت"></div><div class="f"><label for="rm">ایمیل یا موبایل</label><input id="rm" name="email" placeholder="منتشر نمی‌شه"></div>
<div class="f"><label for="rt">نظرت</label><textarea id="rt" name="comment" maxlength="600" placeholder="تجربه‌ت از این دستگاه…"></textarea></div>
<p class="err" id="re" role="alert"></p>
<button class="btn" type="submit" style="min-height:52px;border-radius:16px">ثبت نظر</button>
<p style="margin:0;font-size:12px;color:#8A96A8">نظرها بعد از بررسی نمایش داده می‌شن.</p>
</form></div></section>
<h2 class="h2" style="margin-top:80px">دستگاه‌های دیگه</h2>
<div class="rel" id="rl"></div>
</main>
<div class="mbar" id="mb"></div>
<div class="toast" id="to" role="status"><span>به سبد خرید اضافه شد</span><a href="<?php echo esc_url(bp_url('cart')); ?>">دیدن سبد ←</a></div>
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

var DESC=<?php echo wp_json_encode($bp_desc, JSON_UNESCAPED_UNICODE); ?>;var SPECS=<?php echo wp_json_encode($bp_specs, JSON_UNESCAPED_UNICODE); ?>;
var id=<?php echo wp_json_encode($bp_slug); ?>,p=P.filter(function(x){return x.id==id})[0]||P[0],d=DESC[p.id],q=1;
document.title=p.n+' | خرید کارتخوان سیار | بایت پوز';
document.getElementById('cr').textContent=p.n;document.getElementById('nm').textContent=p.n;document.getElementById('ty').textContent=p.t;document.getElementById('hl').textContent='مناسب: '+p.u;
var gm=document.getElementById('gm');gm.style.background=p.bg;gm.insertAdjacentHTML('beforeend',lb()+img(p.id));
var st=document.getElementById('st');st.textContent=p.s?'موجود':'ناموجود';st.style.color=p.s?'#1A8754':'#6B7685';
document.getElementById('pr').innerHTML=p.s?price(p.p):'<span style="color:#6B7685;font-size:24px">فعلاً ناموجود</span>';
function buyHTML(){return p.s?'<div class="qty" role="group" aria-label="تعداد"><button type="button" data-d="1" aria-label="یکی بیشتر">+</button><span id="qv">'+faNum(q)+'</span><button type="button" data-d="-1" aria-label="یکی کمتر">−</button></div><button class="btn big" type="button" data-add>افزودن به سبد خرید</button>':'<button class="btn big lt" type="button" data-notify>موجود شد خبرم کن</button>'}
document.getElementById('buy').innerHTML=buyHTML();
document.getElementById('mb').innerHTML='<div><div style="font-size:12px;color:#5E6B7C">'+p.n+'</div><b>'+(p.s?price(p.p):'ناموجود')+'</b></div>'+(p.s?'<button class="btn" type="button" data-add>افزودن به سبد</button>':'<button class="btn lt" type="button" data-notify>خبرم کن</button>');
var tt;document.body.addEventListener('click',function(e){var b=e.target.closest('[data-d]');if(b){q=Math.max(1,Math.min(10,q+ +b.dataset.d));document.getElementById('qv').textContent=faNum(q)}
if(e.target.closest('[data-add]')){location.href=p.add+'&quantity='+q;return;var t=document.getElementById('to');t.classList.add('on');clearTimeout(tt);tt=setTimeout(function(){t.classList.remove('on')},2600)}
if(e.target.closest('[data-notify]')){var n=e.target.closest('[data-notify]');n.textContent='ثبت شد؛ موجود شد خبرت می‌کنیم ✓';n.disabled=true}});
document.getElementById('ds').innerHTML='<h2>'+d.h+'</h2>'+d.html+(d.good.length?'<b>مناسب برای:</b><div class="good">'+d.good.map(function(x){return '<span>✓ '+x+'</span>'}).join('')+'</div>':'');
document.getElementById('sp').innerHTML='<tbody>'+SPECS[p.id].map(function(r){return '<tr><th scope="row">'+r[0]+'</th><td>'+r[1]+'</td></tr>'}).join('')+'</tbody>';
document.querySelectorAll('.tabs button').forEach(function(b){b.onclick=function(){document.querySelectorAll('.tabs button').forEach(function(x){x.setAttribute('aria-selected',x==b)});document.querySelectorAll('.tp').forEach(function(x,i){x.classList.toggle('on',i==b.dataset.t)})}});
var rate=0,sr=document.getElementById('stars');for(var i=1;i<=5;i++)sr.insertAdjacentHTML('beforeend','<button type="button" role="radio" aria-checked="false" aria-label="'+faNum(i)+' ستاره" data-s="'+i+'">★</button>');
sr.onclick=function(e){var b=e.target.closest('[data-s]');if(!b)return;rate=+b.dataset.s;document.getElementById('rv').value=rate;sr.querySelectorAll('button').forEach(function(x){x.classList.toggle('on',+x.dataset.s<=rate);x.setAttribute('aria-checked',x==b)})};
document.getElementById('rf').onsubmit=function(e){e.preventDefault();var er=document.getElementById('re');if(!rate){er.textContent='یه امتیاز انتخاب کن';return}if(document.getElementById('rt').value.trim().length<5){er.textContent='نظرت رو کمی کامل‌تر بنویس';return}var em=document.getElementById('rm');if(em.value&&em.value.indexOf('@')<0){em.value=fa2en(em.value).replace(/\D/g,'')+'@mobile.bytepooz.ir'}if(!em.value){em.value='guest@bytepooz.ir'}this.submit()};
document.getElementById('rl').innerHTML=P.filter(function(x){return x.id!=p.id}).map(function(x){return '<a class="card" href="'+purl(x.id)+'"><div class="ri" style="background:'+x.bg+'">'+img(x.id)+'</div><b style="padding:0 6px">'+x.n+'</b><span style="padding:0 6px 4px;font-weight:900">'+(x.s?price(x.p):'<span style="color:#6B7685">ناموجود</span>')+'</span></a>'}).join('');
var ld={"@context":"https://schema.org","@type":"Product","name":p.n,"description":d.h,"brand":{"@type":"Brand","name":d.brand},"offers":{"@type":"Offer","priceCurrency":"IRR","price":p.p?String(p.p*10):undefined,"availability":p.s?"https://schema.org/InStock":"https://schema.org/OutOfStock"}};
var sc=document.createElement('script');sc.type='application/ld+json';sc.textContent=JSON.stringify(ld);document.head.appendChild(sc);
</script>
<?php wp_footer(); ?>
</body>
</html>
