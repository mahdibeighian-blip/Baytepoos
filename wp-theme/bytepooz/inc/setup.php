<?php
if (!defined('ABSPATH')) exit;

/** Show approved reviews of a product in our design. */
function bp_render_reviews($pid) {
    $cs = get_comments(['post_id' => $pid, 'status' => 'approve', 'type' => 'review']);
    if (!$cs) {
        echo '<div class="empty"><div style="font-size:42px">💬</div><b style="color:var(--ink);font-size:18px">هنوز نظری ثبت نشده</b><p style="margin:6px 0 0">اولین نفری باش که درباره‌ی این دستگاه نظر می‌ده.</p></div>';
        return;
    }
    echo '<div style="display:flex;flex-direction:column;gap:12px">';
    foreach ($cs as $c) {
        $r = (int) get_comment_meta($c->comment_ID, 'rating', true);
        echo '<div style="padding:20px;border-radius:24px;background:#fff;border:1px solid #EDF0F4"><div style="display:flex;justify-content:space-between;gap:10px"><b>' . esc_html($c->comment_author) . '</b><span style="color:#F5B83D;letter-spacing:2px">' . str_repeat('★', $r) . '<span style="color:#D3DAE6">' . str_repeat('★', 5 - $r) . '</span></span></div><p style="margin:8px 0 0;color:#3B4757">' . esc_html($c->comment_content) . '</p><small style="color:#8A96A8">' . esc_html(get_comment_date('j F Y', $c)) . '</small></div>';
    }
    echo '</div>';
}

/** Import an image from the theme folder into the media library (once). */
function bp_import_image($file, $parent = 0) {
    $path = get_template_directory() . '/assets/img/' . $file;
    if (!file_exists($path)) return 0;
    $existing = get_posts(['post_type' => 'attachment', 'meta_key' => '_bp_src', 'meta_value' => $file, 'numberposts' => 1, 'fields' => 'ids']);
    if ($existing) return $existing[0];
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $tmp = wp_tempnam($file);
    copy($path, $tmp);
    $id = media_handle_sideload(['name' => $file, 'tmp_name' => $tmp], $parent);
    if (is_wp_error($id)) { @unlink($tmp); return 0; }
    update_post_meta($id, '_bp_src', $file);
    return $id;
}

function bp_ensure_page($slug, $title, $content = '') {
    $p = get_page_by_path($slug);
    if ($p) return $p->ID;
    return wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $content]);
}

/** Runs once when the theme is activated: creates pages, products and articles. */
function bp_setup_content() {
    if (!get_role('bp_agent')) add_role('bp_agent', 'نماینده بایت پوز', ['read' => true]);
    if (get_option('bp_setup_done')) return;
    $data = json_decode(file_get_contents(get_template_directory() . '/inc/data.json'), true);

    // pages
    $home = bp_ensure_page('home', 'خانه');
    $blog = bp_ensure_page('blog', 'مقالات');
    bp_ensure_page('buying-guide', 'راهنمای خرید');
    bp_ensure_page('agency', 'دریافت نمایندگی');
    bp_ensure_page('contact', 'تماس با ما');
    bp_ensure_page('track', 'پیگیری سفارش');
    bp_ensure_page('about', 'درباره ما', $data['about']);
    bp_ensure_page('terms', 'قوانین و حریم خصوصی', $data['terms']);
    bp_ensure_page('warranty', 'گارانتی', $data['warranty']);
    update_option('show_on_front', 'page');
    update_option('page_on_front', $home);
    update_option('page_for_posts', $blog);
    if (!get_option('permalink_structure')) update_option('permalink_structure', '/%postname%/');

    // products
    if (class_exists('WC_Product_Simple')) {
        foreach ($data['products'] as $i => $p) {
            if (get_page_by_path($p['slug'], OBJECT, 'product')) continue;
            $prod = new WC_Product_Simple();
            $prod->set_name($p['name']);
            $prod->set_slug($p['slug']);
            $prod->set_status('publish');
            $prod->set_menu_order($i);
            $prod->set_description($p['content']);
            $prod->set_short_description($p['use']);
            if ($p['price']) $prod->set_regular_price((string) $p['price']);
            $prod->set_stock_status($p['stock'] ? 'instock' : 'outofstock');
            $atts = [];
            foreach ($p['specs'] as $j => $row) {
                $a = new WC_Product_Attribute();
                $a->set_name($row[0]);
                $a->set_options([$row[1]]);
                $a->set_position($j);
                $a->set_visible(true);
                $atts[] = $a;
            }
            $prod->set_attributes($atts);
            $id = $prod->save();
            update_post_meta($id, '_bp_bg', $p['bg']);
            update_post_meta($id, '_bp_use', $p['use']);
            update_post_meta($id, '_bp_good', $p['good']);
            update_post_meta($id, '_bp_heading', $p['heading']);
            $img = bp_import_image($p['slug'] . '.png', $id);
            if ($img) { $prod = wc_get_product($id); $prod->set_image_id($img); $prod->save(); }
        }
    }

    // articles
    $ids = [];
    foreach ($data['articles'] as $a) {
        $cat = term_exists($a['cat'], 'category');
        if (!$cat) $cat = wp_insert_term($a['cat'], 'category');
        $pid = wp_insert_post(['post_type' => 'post', 'post_status' => 'publish', 'post_title' => $a['t'], 'post_excerpt' => $a['d'], 'post_content' => $a['html'], 'post_category' => [is_array($cat) ? (int) $cat['term_id'] : (int) $cat]]);
        if ($pid && !is_wp_error($pid)) {
            update_post_meta($pid, '_bp_bg', $a['bg']);
            $img = bp_import_image($a['img'] . '.png', $pid);
            if ($img) set_post_thumbnail($pid, $img);
            $ids[$a['n']] = $pid;
        }
    }
    update_option('bp_articles', $ids);
    // remove the default "Hello world" post
    $hw = get_page_by_path('hello-world', OBJECT, 'post');
    if ($hw) wp_delete_post($hw->ID, true);
    update_option('bp_setup_done', 1);
    flush_rewrite_rules();
}
