<?php
/**
 * BytePooz theme functions
 */
if (!defined('ABSPATH')) exit;
define('BP_VER', '1.0.0');

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('html5', ['comment-form', 'comment-list', 'search-form', 'gallery', 'caption', 'script', 'style']);
});

/* ---------- URLs ---------- */
function bp_page_url($slug) {
    $p = get_page_by_path($slug);
    return $p ? get_permalink($p) : home_url('/' . $slug . '/');
}
function bp_url($key) {
    switch ($key) {
        case 'home': return home_url('/');
        case 'products': return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
        case 'cart': return function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
        case 'checkout': return function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/checkout/');
        case 'login':
        case 'account':
        case 'order': return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : home_url('/my-account/');
        case 'guide': return bp_page_url('buying-guide');
        case 'blog':
            $pp = get_option('page_for_posts');
            return $pp ? get_permalink($pp) : home_url('/blog/');
        case 'product': return bp_url('products');
        case 'article': return bp_url('blog');
        case '404': return home_url('/');
        default: return bp_page_url($key);
    }
}
function bp_aurl($n) {
    $ids = get_option('bp_articles', []);
    return (isset($ids[$n]) && get_post($ids[$n])) ? get_permalink($ids[$n]) : bp_url('blog');
}
function bp_fa($s) { return strtr((string)$s, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']); }

/* ---------- Products as JS data ---------- */
function bp_products() {
    static $cache = null;
    if ($cache !== null) return $cache;
    $cache = [];
    if (!function_exists('wc_get_products')) return $cache;
    $bgs = ['#EAF0FF', '#EEF0F4', '#F1EEFF', '#E7F6EE', '#FFF1E4', '#E9F5FB'];
    $list = wc_get_products(['status' => 'publish', 'limit' => 60, 'orderby' => 'menu_order', 'order' => 'ASC']);
    foreach ($list as $i => $p) {
        $img = wp_get_attachment_image_url($p->get_image_id(), 'large');
        $cache[] = [
            'id'  => $p->get_slug(),
            'wcid'=> $p->get_id(),
            'n'   => $p->get_name(),
            't'   => get_post_meta($p->get_id(), '_bp_type', true) ?: 'سیار · 4G · وای‌فای',
            'p'   => (int) $p->get_price(),
            's'   => $p->is_in_stock() ? 1 : 0,
            'bg'  => get_post_meta($p->get_id(), '_bp_bg', true) ?: $bgs[$i % count($bgs)],
            'u'   => get_post_meta($p->get_id(), '_bp_use', true) ?: wp_strip_all_tags($p->get_short_description()),
            'url' => get_permalink($p->get_id()),
            'add' => add_query_arg('add-to-cart', $p->get_id(), wc_get_cart_url()),
            'img' => $img ?: '',
        ];
    }
    return $cache;
}
function bp_products_json() { return wp_json_encode(bp_products(), JSON_UNESCAPED_UNICODE); }
function bp_images_json() {
    $m = [];
    foreach (bp_products() as $p) $m[$p['id']] = $p['img'];
    return wp_json_encode((object) $m, JSON_UNESCAPED_UNICODE);
}
function bp_d_json() {
    $d = [];
    foreach (bp_products() as $p) {
        $d[] = ['n' => $p['n'], 't' => $p['t'], 'p' => $p['p'] ? bp_fa(number_format($p['p'])) : 'تماس بگیرید', 's' => $p['s'], 'im' => $p['id'], 'bg' => $p['bg'], 'url' => $p['url']];
    }
    return wp_json_encode($d, JSON_UNESCAPED_UNICODE);
}
function bp_urls_json() {
    $u = [];
    foreach (bp_products() as $p) $u[$p['id']] = $p['url'];
    return wp_json_encode((object) $u, JSON_UNESCAPED_UNICODE);
}
function bp_articles_json() {
    $out = [];
    $bgs = ['#EAF0FF', '#EEF0F4', '#E7F6EE', '#F1EEFF', '#FFF1E4'];
    $q = get_posts(['post_type' => 'post', 'numberposts' => 30, 'post_status' => 'publish']);
    foreach ($q as $i => $p) $out[] = bp_article_data($p, $bgs[$i % count($bgs)]);
    return $out;
}
function bp_article_data($p, $bg = '#EAF0FF') {
    $cats = get_the_category($p->ID);
    $words = count(preg_split('/\s+/u', wp_strip_all_tags($p->post_content)));
    return [
        'id' => $p->ID,
        'cat' => $cats ? $cats[0]->name : 'مقاله',
        'min' => max(2, (int) round($words / 180)),
        'img' => get_the_post_thumbnail_url($p->ID, 'large') ?: '',
        'bg' => get_post_meta($p->ID, '_bp_bg', true) ?: $bg,
        't' => get_the_title($p),
        'd' => wp_strip_all_tags(get_the_excerpt($p)),
        'url' => get_permalink($p),
        'date' => get_the_date('j F Y', $p),
    ];
}

/* ---------- Head extras ---------- */
add_action('wp_head', function () {
    $n = (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
    echo '<script>window.BPC=' . (int) $n . ';window.BPAJAX=' . wp_json_encode(admin_url('admin-ajax.php')) . ';window.BPN=' . wp_json_encode(wp_create_nonce('bp_form')) . ';window.PURL=' . bp_urls_json() . ';window.AURL=' . wp_json_encode([1 => bp_aurl(1), 2 => bp_aurl(2), 3 => bp_aurl(3)]) . ';function purl(k){return (window.PURL&&PURL[k])||' . wp_json_encode(bp_url('products')) . '}function aurl(k){return (window.AURL&&AURL[k])||' . wp_json_encode(bp_url('blog')) . '}';
    echo 'function bpSend(f,type){try{var d=new FormData();d.append("action","bp_form");d.append("nonce",BPN);d.append("type",type||f.id);f.querySelectorAll("input,select,textarea").forEach(function(i){if(!i.id&&!i.name)return;if((i.type=="radio"||i.type=="checkbox")&&!i.checked)return;var l=i.labels&&i.labels[0]?i.labels[0].textContent:(i.getAttribute("aria-label")||i.placeholder||i.name||i.id);d.append("f["+l.trim()+"]",i.type=="radio"?(i.labels&&i.labels[0]?i.labels[0].textContent:i.value):i.value)});fetch(BPAJAX,{method:"POST",body:d,credentials:"same-origin"})}catch(e){}}</script>' . "\n";
}, 1);

/* hide WP admin bar spacing issues on our full-page templates */
add_filter('show_admin_bar', function ($s) { return current_user_can('manage_options') ? $s : false; });

/* ---------- Requests (forms) ---------- */
add_action('init', function () {
    register_post_type('bp_request', [
        'labels' => ['name' => 'درخواست‌ها', 'singular_name' => 'درخواست', 'menu_name' => 'درخواست‌های سایت'],
        'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-email-alt', 'supports' => ['title', 'editor'],
        'capability_type' => 'post', 'map_meta_cap' => true,
    ]);
    register_post_status('wc-bp-shipped', [
        'label' => 'ارسال شد', 'public' => true, 'show_in_admin_status_list' => true, 'show_in_admin_all_list' => true,
        'label_count' => _n_noop('ارسال شد <span class="count">(%s)</span>', 'ارسال شد <span class="count">(%s)</span>'),
    ]);
});
add_filter('wc_order_statuses', function ($s) {
    $o = [];
    foreach ($s as $k => $v) { $o[$k] = $v; if ($k === 'wc-processing') $o['wc-bp-shipped'] = 'ارسال شد'; }
    return $o;
});
function bp_form_handler() {
    if (!wp_verify_nonce($_POST['nonce'] ?? '', 'bp_form')) wp_send_json_error('bad nonce', 403);
    $types = ['af' => 'درخواست نمایندگی', 'cf' => 'پیام تماس با ما', 'lead' => 'درخواست مشاوره'];
    $type = sanitize_key($_POST['type'] ?? '');
    $label = $types[$type] ?? 'فرم سایت';
    $fields = (array) ($_POST['f'] ?? []);
    $lines = [];
    $name = '';
    foreach ($fields as $k => $v) {
        $k = sanitize_text_field(wp_unslash($k)); $v = sanitize_textarea_field(wp_unslash($v));
        if ($v === '') continue;
        if (!$name && mb_strpos($k, 'نام') !== false) $name = $v;
        $lines[] = $k . ': ' . $v;
    }
    if (!$lines) wp_send_json_error('empty', 400);
    // simple rate limit per IP
    $ip = sanitize_text_field($_SERVER['REMOTE_ADDR'] ?? '');
    $key = 'bp_rl_' . md5($ip);
    $c = (int) get_transient($key);
    if ($c > 8) wp_send_json_error('too many', 429);
    set_transient($key, $c + 1, HOUR_IN_SECONDS);
    $id = wp_insert_post(['post_type' => 'bp_request', 'post_status' => 'private', 'post_title' => $label . ($name ? ' — ' . $name : ''), 'post_content' => implode("\n", $lines)]);
    wp_mail(get_option('admin_email'), '[بایت پوز] ' . $label, implode("\n", $lines));
    wp_send_json_success(['id' => $id]);
}
add_action('wp_ajax_bp_form', 'bp_form_handler');
add_action('wp_ajax_nopriv_bp_form', 'bp_form_handler');

/* ---------- Order tracking ---------- */
function bp_track_handler() {
    if (!function_exists('wc_get_order')) wp_send_json_error('no wc', 400);
    $q = preg_replace('/\D/', '', strtr(sanitize_text_field(wp_unslash($_POST['q'] ?? '')), ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9']));
    $order = null;
    if (preg_match('/^09\d{9}$/', $q)) {
        $o = wc_get_orders(['billing_phone' => $q, 'limit' => 1, 'orderby' => 'date', 'order' => 'DESC']);
        $order = $o ? $o[0] : null;
    } elseif ($q !== '') {
        $order = wc_get_order((int) $q);
    }
    if (!$order) wp_send_json_error('not found', 404);
    $st = $order->get_status();
    $step = ['pending' => 0, 'on-hold' => 0, 'processing' => 1, 'bp-shipped' => 2, 'completed' => 3][$st] ?? 0;
    $fmt = function ($d) { return $d ? wp_date('j F · H:i', $d->getTimestamp()) : ''; };
    wp_send_json_success([
        'num' => (string) $order->get_order_number(),
        'step' => $step,
        'status' => wc_get_order_status_name($st),
        'd1' => $fmt($order->get_date_created()),
        'd2' => $fmt($order->get_date_paid()),
        'd3' => $st === 'bp-shipped' || $st === 'completed' ? $fmt($order->get_date_modified()) : '',
        'd4' => $fmt($order->get_date_completed()),
        'code' => (string) $order->get_meta('_bp_tracking_code'),
    ]);
}
add_action('wp_ajax_bp_track', 'bp_track_handler');
add_action('wp_ajax_nopriv_bp_track', 'bp_track_handler');

/* tracking code field in order admin */
add_action('woocommerce_admin_order_data_after_shipping_address', function ($order) {
    echo '<p><label for="_bp_tracking_code"><b>کد رهگیری پستی:</b></label><br><input type="text" id="_bp_tracking_code" name="_bp_tracking_code" value="' . esc_attr($order->get_meta('_bp_tracking_code')) . '" style="width:100%"></p>';
});
add_action('woocommerce_process_shop_order_meta', function ($id) {
    if (isset($_POST['_bp_tracking_code'])) {
        $o = wc_get_order($id); $o->update_meta_data('_bp_tracking_code', sanitize_text_field(wp_unslash($_POST['_bp_tracking_code']))); $o->save();
    }
});

/* ---------- Agent role badge ---------- */
add_action('woocommerce_account_content', function () {
    $u = wp_get_current_user();
    if ($u && in_array('bp_agent', (array) $u->roles, true)) {
        echo '<div class="bp-agent-badge">نماینده‌ی بایت پوز</div>';
    }
}, 1);

/* ---------- Product extra fields in admin ---------- */
add_action('woocommerce_product_options_general_product_data', function () {
    woocommerce_wp_text_input(['id' => '_bp_type', 'label' => 'برچسب کوتاه (مثل: سیار · 4G · وای‌فای)']);
    woocommerce_wp_text_input(['id' => '_bp_use', 'label' => 'مناسب برای (یک خط)']);
    woocommerce_wp_text_input(['id' => '_bp_good', 'label' => 'مناسب برای — فهرست (با کاما جدا کنید)']);
    woocommerce_wp_text_input(['id' => '_bp_bg', 'label' => 'رنگ پس‌زمینه عکس (مثلاً #EAF0FF)']);
});
add_action('woocommerce_process_product_meta', function ($id) {
    foreach (['_bp_type', '_bp_use', '_bp_good', '_bp_bg'] as $k) {
        if (isset($_POST[$k])) update_post_meta($id, $k, sanitize_text_field(wp_unslash($_POST[$k])));
    }
});

/* use our template for single product, shop and cart redirect */
add_filter('template_include', function ($t) {
    if (function_exists('is_product') && is_product()) return get_template_directory() . '/single-product.php';
    if (function_exists('is_shop') && (is_shop() || is_product_category())) return get_template_directory() . '/archive-product.php';
    return $t;
}, 99);
add_filter('woocommerce_add_to_cart_redirect', function () { return wc_get_cart_url(); });

/* reviews: allow without login, rating required */
add_filter('woocommerce_product_review_comment_form_args', function ($a) { return $a; });

/* ---------- Setup on activation ---------- */
require_once get_template_directory() . '/inc/setup.php';
add_action('after_switch_theme', 'bp_setup_content');
