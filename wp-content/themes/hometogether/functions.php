<?php
if (!defined('ABSPATH')) { exit; }

define('HT_VERSION', '3.2.0');
define('HT_PATH', get_stylesheet_directory());
define('HT_URI', get_stylesheet_directory_uri());

require_once HT_PATH . '/inc/cpt-property.php';
require_once HT_PATH . '/inc/acf-property.php';
require_once HT_PATH . '/inc/property-legacy-sync.php';
require_once HT_PATH . '/inc/admin-leads.php';

// Fallback SEO tags for the old website's SEO fields (used when no SEO plugin is active).
add_action('wp_head', function () {
    if (!is_singular('property')) return;
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION')) return;
    $id = get_the_ID();
    $desc = get_post_meta($id, '_yoast_wpseo_metadesc', true);
    $kw   = get_post_meta($id, '_yoast_wpseo_focuskw', true);
    if ($desc) echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    if ($kw)   echo '<meta name="keywords" content="' . esc_attr($kw) . '">' . "\n";
}, 5);

add_action('wp_enqueue_scripts', function () {
    $parent = wp_get_theme('hello-elementor');
    wp_enqueue_style('hello-elementor', get_template_directory_uri() . '/style.min.css', [], $parent ? $parent->get('Version') : null);
    wp_enqueue_style('hometogether', get_stylesheet_uri(), ['hello-elementor'], HT_VERSION);
    wp_enqueue_style('ht-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap', [], null);
    wp_enqueue_script('ht-emi-calculator', get_stylesheet_directory_uri() . '/js/emi-calculator.js', [], HT_VERSION, true);
    if (is_singular('property')) {
        wp_enqueue_style('ht-property-landing', get_stylesheet_directory_uri() . '/css/property-landing.css', ['hometogether'], HT_VERSION);
        wp_enqueue_script('ht-property-landing', get_stylesheet_directory_uri() . '/js/property-landing.js', [], HT_VERSION, true);
    }
}, 20);

add_action('after_setup_theme', function () {
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    register_nav_menus([
        'menu-1' => __('Primary Menu', 'hometogether'),
        'desktop-menu' => __('Desktop Menu', 'hometogether'),
        'footer' => __('Footer Menu', 'hometogether'),
    ]);
    add_image_size('ht-card', 720, 480, true);
});

add_action('after_switch_theme', function () { flush_rewrite_rules(); });

/**
 * Auto-create Privacy Policy and Terms & Conditions pages on theme activation
 * if they do not already exist. Uses the custom page templates.
 */
add_action('after_switch_theme', function () {
    $pages = [
        [
            'title'       => 'Privacy Policy',
            'slug'        => 'privacy-policy',
            'template'    => 'page-privacy-policy.php',
            'excerpt'     => 'Our privacy policy explaining how we collect, use, and protect your information.',
        ],
        [
            'title'       => 'Terms and Conditions',
            'slug'        => 'terms-conditions',
            'template'    => 'page-terms-conditions.php',
            'excerpt'     => 'Terms and conditions governing the use of our website and services.',
        ],
    ];

    foreach ($pages as $page) {
        $existing = get_page_by_path($page['slug']);
        if ($existing) continue;

        $page_id = wp_insert_post([
            'post_title'   => $page['title'],
            'post_name'    => $page['slug'],
            'post_content' => '',
            'post_excerpt' => $page['excerpt'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_author'  => 1,
        ]);

        if ($page_id && !is_wp_error($page_id)) {
            update_post_meta($page_id, '_wp_page_template', $page['template']);
        }
    }
}, 15);

/**
 * Force the dynamic property landing page for every published property.
 * Elementor's Theme Builder also filters template_include; priority 99 wins.
 */
add_filter('template_include', function ($template) {
    if (is_singular('property')) {
        $landing = get_stylesheet_directory() . '/single-property.php';
        if (file_exists($landing)) {
            return $landing;
        }
    }
    return $template;
}, 99);

add_action('wp_footer', function () {
    $wa_number = '918657467421';
    $call_number = '+918657467421';
    $wa_url = 'https://wa.me/' . $wa_number . '?text=' . rawurlencode('Hi, I am interested in HomeTogether apartments. Please share details.');
    $call_url = 'tel:' . $call_number;
    ?>
    <div class="ht-float-wrap" aria-label="Quick contact actions">
        <a href="<?php echo esc_url($wa_url); ?>" class="ht-float-action ht-float-whatsapp" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" data-tip="WhatsApp">
            <span class="ht-float-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.96L0 24l6.3-1.65a11.86 11.86 0 0 0 5.76 1.47h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.44ZM12.07 21.8h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.64-.24-.37a9.86 9.86 0 0 1-1.51-5.28c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.98 2.9a9.82 9.82 0 0 1 2.9 6.99c0 5.45-4.44 9.9-9.89 9.9Zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.66.15-.2.3-.76.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.79-1.48-1.76-1.65-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.44-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.6-.91-2.2-.24-.57-.48-.5-.66-.5h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.87 1.22 3.07.15.2 2.1 3.2 5.08 4.49.71.3 1.27.49 1.7.62.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/></svg>
            </span>
        </a>
        <a href="<?php echo esc_url($call_url); ?>" class="ht-float-action ht-float-call" aria-label="Phone" data-tip="Phone">
            <span class="ht-float-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2Z"/></svg>
            </span>
        </a>
    </div>
    <script>
    (function(){
        var h = document.querySelector('.ht-site-header') || document.querySelector('.ht-header');
        var f = document.querySelector('.ht-site-footer') || document.querySelector('.elementor-location-footer');
        var b = document.body;
        if(h) h.classList.add('ht-site-header');
        if(f) f.classList.add('ht-site-footer');
        if (b.classList.contains('page-id-7') || b.classList.contains('post-type-archive-property') || b.classList.contains('single-property')) {
            b.classList.add('ht-header-overlay');
        }
        if(!h) return;
        var onScroll = function(){ h.classList.toggle('scrolled', window.scrollY > 24); };
        window.addEventListener('scroll', onScroll, {passive:true});
        onScroll();

        /* ----- Mobile header: toggle offcanvas menu ----- */
        var mobileHeader = document.querySelector('.ht-header-mobile');
        if(!mobileHeader) return;
        var toggle = mobileHeader.querySelector('.elementor-menu-toggle');
        var nav = mobileHeader.querySelector('#htMobileNav');
        var closeBtn = mobileHeader.querySelector('.ht-mobile-close');
        var overlay = document.createElement('div');
        overlay.className = 'ht-mobile-overlay';
        document.body.appendChild(overlay);

        function openMobileMenu() {
            mobileHeader.classList.add('ht-mobile-menu-open');
            nav.setAttribute('hidden', 'false');
            nav.classList.add('open');
            toggle.setAttribute('aria-expanded', 'true');
            overlay.classList.add('open');
            document.body.classList.add('ht-mobile-menu-open');
        }
        function closeMobileMenu() {
            mobileHeader.classList.remove('ht-mobile-menu-open');
            nav.setAttribute('hidden', 'true');
            nav.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
            overlay.classList.remove('open');
            document.body.classList.remove('ht-mobile-menu-open');
        }
        toggle.addEventListener('click', function(e){
            e.preventDefault();
            e.stopPropagation();
            if(nav.classList.contains('open')) closeMobileMenu();
            else openMobileMenu();
        });
        closeBtn.addEventListener('click', closeMobileMenu);
        overlay.addEventListener('click', closeMobileMenu);
        document.addEventListener('keydown', function(e){
            if(e.key === 'Escape' && nav.classList.contains('open')) closeMobileMenu();
        });
    })();
    </script>
    <?php
});

/**
 * Output two separate headers: desktop+tablet and mobile-only.
 * CSS media queries control which one is visible.
 */
add_action('wp_body_open', function () {
    require_once HT_PATH . '/inc/header-desktop-tablet.php';
    require_once HT_PATH . '/inc/header-mobile.php';
});

add_action('init', function () {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['ht_contact_action'])) return;
    $action = sanitize_text_field($_POST['ht_contact_action']);
    if ($action !== 'contact') return;
    if (!isset($_POST['ht_contact_nonce']) || !wp_verify_nonce($_POST['ht_contact_nonce'], 'ht_contact')) {
        wp_safe_redirect(add_query_arg('contact', 'invalid', wp_get_referer() ?: home_url('/contact-us/')));
        exit;
    }
    $name = sanitize_text_field($_POST['name'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $phone = sanitize_text_field($_POST['phone'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');
    $project = sanitize_text_field($_POST['project_name'] ?? '');
    $developer = sanitize_text_field($_POST['developer_name'] ?? '');

    global $wpdb;
    $table = $wpdb->prefix . 'ht_leads';
    $wpdb->query("CREATE TABLE IF NOT EXISTS $table (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(190), email VARCHAR(190), phone VARCHAR(50), message TEXT, project_name VARCHAR(190), developer_name VARCHAR(190), created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");
    $wpdb->insert($table, compact('name','email','phone','message') + ['project_name'=>$project,'developer_name'=>$developer]);

    $to = get_option('admin_email');
    $subject = 'New Enquiry - Homestogether';
    $body = "Name: $name\nEmail: $email\nPhone: $phone\nProject: $project\nDeveloper: $developer\n\nMessage:\n$message";
    wp_mail($to, $subject, $body);

    $redirect = wp_get_referer() ?: home_url('/contact-us/');
    if (!empty($_POST['redirect_to'])) {
        $maybe = esc_url_raw(wp_unslash($_POST['redirect_to']));
        $validated = wp_validate_redirect($maybe, '');
        if ($validated) $redirect = $validated;
    }
    wp_safe_redirect(add_query_arg('contact', 'success', $redirect));
    exit;
});

add_action('pre_get_posts', function ($q) {
    if (is_admin() || !$q->is_main_query()) return;
    if (!$q->is_post_type_archive('property') && !$q->is_tax(['city','property_type','property_status','furnishing','listing_type','property_category','locality'])) return;
    $q->set('post_type', 'property');

    $tax_map = [
        'city' => 'city',
        'property_status' => 'property_status',
        'furnishing' => 'furnishing',
        'property_type' => 'property_type',
    ];
    $tax_query = (array) $q->get('tax_query');
    foreach ($tax_map as $param => $tax) {
        if (!empty($_GET[$param])) {
            $tax_query[] = [
                'taxonomy' => $tax,
                'field' => 'slug',
                'terms' => sanitize_text_field(wp_unslash($_GET[$param])),
            ];
        }
    }
    if (!empty($tax_query)) $q->set('tax_query', $tax_query);

    $meta_query = (array) $q->get('meta_query');
    if (!empty($_GET['bedrooms'])) {
        $meta_query[] = ['key' => 'bedrooms', 'value' => intval($_GET['bedrooms']), 'compare' => '='];
    }
    if (!empty($_GET['developer'])) {
        $meta_query[] = ['key' => 'developer_name', 'value' => sanitize_text_field(wp_unslash($_GET['developer'])), 'compare' => 'LIKE'];
    }
    if (!empty($_GET['min_price'])) {
        $meta_query[] = ['key' => 'price', 'value' => intval($_GET['min_price']), 'compare' => '>=', 'type' => 'NUMERIC'];
    }
    if (!empty($_GET['max_price'])) {
        $meta_query[] = ['key' => 'price', 'value' => intval($_GET['max_price']), 'compare' => '<=', 'type' => 'NUMERIC'];
    }
    if (!empty($meta_query)) $q->set('meta_query', $meta_query);
});

// These read the queried property directly, so they work inside Elementor's Single template.
add_shortcode("ht_property_title", function() {
    $id = get_queried_object_id();
    if (!$id || get_post_type($id) !== "property") {
        global $post;
        $id = $post ? $post->ID : 0;
    }
    if (!$id) return "";
    return '<h1 class="ht-single-title">'.esc_html(get_the_title($id)).'</h1>';
});

add_shortcode("ht_property_image", function() {
    $id = get_queried_object_id();
    if (!$id || get_post_type($id) !== "property") {
        global $post;
        $id = $post ? $post->ID : 0;
    }
    if (!$id) return "";
    $url = get_the_post_thumbnail_url($id, "large");
    if (!$url) return "";
    return '<img class="ht-single-image" src="'.esc_url($url).'" alt="'.esc_attr(get_the_title($id)).'" loading="lazy">';
});

add_shortcode("ht_property_details", function() {
    if (!is_singular("property")) return "";
    $id = get_the_ID();
    $configs = [];
    if (function_exists("get_field")) {
        $rows = get_field("bhk_details", $id);
        if (is_array($rows)) {
            foreach ($rows as $row) {
                $parts = array_filter(array_map("trim", [
                    (string) ($row["bhk"] ?? ""),
                    (string) ($row["price_range"] ?? ""),
                    (string) ($row["carpet_area"] ?? ""),
                ]));
                if ($parts) $configs[] = implode(" — ", $parts);
            }
        }
    }
    $fields = [
        "Developer" => get_post_meta($id,"developer_name",true),
        "Location" => get_post_meta($id,"location",true),
        "Type" => get_post_meta($id,"type_of_property",true),
        "Price" => get_post_meta($id,"price_display",true),
        "BHK" => get_post_meta($id,"bedrooms",true) ? get_post_meta($id,"bedrooms",true)." BHK" : "",
        "Carpet Area" => get_post_meta($id,"carpet_area",true),
        "Configurations" => $configs ? implode("; ", $configs) : "",
        "Status" => "",
        "RERA" => get_post_meta($id,"rera_number",true),
    ];
    $terms = get_the_terms($id,"property_status");
    if ($terms && !is_wp_error($terms)) $fields["Status"] = implode(", ", wp_list_pluck($terms,"name"));
    $html = '<div class="ht-details-grid">';
    foreach ($fields as $k => $v) {
        if (!$v) continue;
        $html .= '<div class="ht-detail-card"><span>' . esc_html($k) . '</span><strong>' . esc_html($v) . '</strong></div>';
    }
    $html .= '</div>';
    return $html;
});

add_shortcode("ht_property_amenities", function() {
    if (!is_singular("property")) return "";
    $id = get_the_ID();
    $amenities = get_post_meta($id,"amenities",true);
    if (is_array($amenities)) $items = $amenities;
    else $items = array_filter(array_map("trim", preg_split("/\r\n|\n|,/", (string)$amenities)));
    if (!$items) return '<p style="color:var(--ht-muted);">Contact us for amenities details.</p>';
    $html = '<div class="ht-amenities-grid">';
    foreach ($items as $a) { $html .= '<div class="ht-amenity">&#8226; ' . esc_html($a) . '</div>'; }
    $html .= '</div>';
    return $html;
});

add_shortcode("ht_property_gallery", function() {
    if (!is_singular("property")) return "";
    $id = get_the_ID();
    $gallery = get_post_meta($id,"gallery",true);
    $ids = [];
    if (is_array($gallery)) { foreach($gallery as $g){ $ids[] = is_array($g)?($g["ID"]??0):$g; } }
    if (function_exists("get_field")) {
        foreach (["developer_logo","developer_landing_image","complete_costing_image","master_plan_image","floor_plan_image1","floor_plan_image2","floor_plan_image3"] as $key) {
            $img = get_field($key, $id);
            if (is_array($img)) $img = $img["ID"] ?? 0;
            if ($img) $ids[] = $img;
        }
    }
    $ids = array_values(array_unique(array_filter(array_map("intval",$ids))));
    if (!$ids) return "";
    $html = '<div class="ht-gallery-grid">';
    foreach ($ids as $gid) {
        $url = wp_get_attachment_image_url($gid, 'large');
        if (!$url) continue;
        $html .= '<img class="ht-gallery-img" src="' . esc_url($url) . '" alt="" loading="lazy">';
    }
    $html .= '</div>';
    return $html;
});

/**
 * Featured / Premium property card sections (plain grid, no carousel).
 * Usage: [ht_property_section type="featured"] or [ht_property_section type="premium"]
 *
 * Shows the first `initial` (default 6) properties, then reveals the rest in
 * batches of `step` (default 6) via a "Load More" button.
 *
 * Filtering is strict: the "Show Apartment In" field must exactly match the
 * section type. Properties set to "both" are excluded from both sections.
 * The legacy "Featured Listing" true/false field is ignored here.
 */
add_shortcode("ht_property_section", function ($atts) {
    $atts = shortcode_atts([
        "type"     => "featured",
        "heading"  => "",
        "per_page" => -1,
        "initial"  => 6,
        "step"     => 6,
    ], $atts, "ht_property_section");

    $type = sanitize_key($atts["type"]);
    if (!in_array($type, ["featured", "premium"], true)) {
        $type = "featured";
    }
    $heading = $atts["heading"] ?: ($type === "premium" ? "Premium Properties" : "Featured Properties");
    $limit = intval($atts["per_page"]);
    if ($limit === 0) {
        $limit = -1;
    }
    $initial = max(1, intval($atts["initial"]));
    $step    = max(1, intval($atts["step"]));

    $q = new WP_Query([
        "post_type"      => "property",
        "post_status"    => "publish",
        "posts_per_page" => $limit,
        "meta_query"     => [
            [
                "key"     => "apartment_display",
                "value"   => $type,
                "compare" => "=",
            ],
        ],
        "orderby"        => "date",
        "order"          => "DESC",
    ]);

    if (!$q->have_posts()) {
        return "";
    }

    $total = (int) $q->post_count;

    ob_start();
    ?>
    <section class="ht-property-section ht-property-section-<?php echo esc_attr($type); ?>" aria-label="<?php echo esc_attr($heading); ?>" data-ht-initial="<?php echo esc_attr($initial); ?>" data-ht-step="<?php echo esc_attr($step); ?>">
        <div class="ht-property-wrap">
            <div class="ht-property-head">
                <h2 class="ht-property-title"><?php echo esc_html($heading); ?></h2>
            </div>
            <div class="ht-property-grid">
                <?php $index = 0;
                while ($q->have_posts()) : $q->the_post();
                    $index++;
                    $is_hidden = $index > $initial;
                    $id = get_the_ID();
                    $image = get_the_post_thumbnail_url($id, "ht-card");
                    if (!$image) {
                        $image = get_the_post_thumbnail_url($id, "large");
                    }
                    $developer = get_post_meta($id, "developer_name", true);
                    $location = get_post_meta($id, "location", true);
                    $price = get_post_meta($id, "price_display", true);
                    $link = get_permalink($id);
                ?>
                <article class="ht-prop-card<?php echo $is_hidden ? ' ht-prop-card--hidden' : ''; ?>">
                    <a class="ht-prop-card-link" href="<?php echo esc_url($link); ?>">
                        <?php if ($image): ?>
                            <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr(get_the_title($id)); ?>" loading="lazy">
                        <?php endif; ?>
                        <div class="ht-prop-card-body">
                            <h3><?php echo esc_html(get_the_title($id)); ?></h3>
                            <?php if ($developer): ?><p class="ht-prop-meta"><strong>Developer:</strong> <?php echo esc_html($developer); ?></p><?php endif; ?>
                            <?php if ($location): ?><p class="ht-prop-meta"><strong>Location:</strong> <?php echo esc_html($location); ?></p><?php endif; ?>
                            <?php if ($price): ?><p class="ht-prop-price"><?php echo esc_html($price); ?></p><?php endif; ?>
                        </div>
                    </a>
                    <div class="ht-prop-card-actions">
                        <a class="ht-btn ht-prop-details" href="<?php echo esc_url($link); ?>">More Details</a>
                        <a class="ht-btn ht-prop-enquire" href="<?php echo esc_url(home_url("/contact-us/")); ?>">Enquire Now</a>
                    </div>
                </article>
                <?php endwhile;
                wp_reset_postdata(); ?>
            </div>
            <?php if ($total > $initial): ?>
            <div class="ht-property-more-wrap">
                <button type="button" class="ht-btn ht-property-load-more">Load More</button>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
    return ob_get_clean();
});

/**
 * "Load More" behavior for [ht_property_section] grids.
 * Reveals hidden cards in batches of the section's step size.
 */
add_action("wp_footer", function () {
    ?>
    <script>
    (function () {
      document.addEventListener("click", function (e) {
        var btn = e.target.closest(".ht-property-load-more");
        if (!btn) return;
        var section = btn.closest(".ht-property-section");
        if (!section) return;
        var step = parseInt(section.getAttribute("data-ht-step"), 10) || 6;
        var hidden = section.querySelectorAll(".ht-prop-card--hidden");
        for (var i = 0; i < hidden.length && i < step; i++) {
          hidden[i].classList.remove("ht-prop-card--hidden");
        }
        if (!section.querySelector(".ht-prop-card--hidden")) {
          var wrap = btn.closest(".ht-property-more-wrap");
          if (wrap) wrap.style.display = "none";
        }
      });
    })();
    </script>
    <?php
});

add_action("wp_footer", function () {
    ?>
    <script>
    (function(){
      var els = document.querySelectorAll(".elementor-section, .elementor-widget-container > .elementor-heading-title, .elementor-widget-text-editor, .elementor-widget-image, .elementor-widget-button, .elementor-widget-shortcode");
      els.forEach(function(el){ if(!el.closest(".elementor-location-header") && !el.closest(".elementor-location-footer")) el.classList.add("ht-reveal"); });
      if(!("IntersectionObserver" in window)){ els.forEach(function(el){ el.classList.add("ht-in"); }); return; }
      var io = new IntersectionObserver(function(entries){
        entries.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add("ht-in"); io.unobserve(e.target); } });
      }, {threshold:0.12});
      document.querySelectorAll(".ht-reveal").forEach(function(el){ io.observe(el); });
    })();
    </script>
    <?php
}, 99);

add_action("wp_footer", function () {
    if (is_admin()) return;
    $nonce = wp_create_nonce("ht_contact");
    $status = isset($_GET["contact"]) ? sanitize_text_field(wp_unslash($_GET["contact"])) : "";
    ?>
    <div class="ht-lead-modal" id="htLeadModal" aria-hidden="true">
      <div class="ht-lead-dialog" role="dialog" aria-modal="true" aria-labelledby="htLeadTitle">
        <button type="button" class="ht-lead-close" id="htLeadClose" aria-label="Close">&times;</button>
        <div class="ht-lead-head">
          <h3 id="htLeadTitle">Get Apartment Details</h3>
          <p>Share your details and our team will help you with the right apartment options.</p>
        </div>
        <div class="ht-lead-body">
          <?php if ($status === "success"): ?><p style="background:#ecfdf3;color:#166534;padding:10px 12px;border-radius:10px;margin:0 0 14px;font-size:14px;">Thank you! We received your enquiry.</p><?php endif; ?>
          <?php if ($status === "invalid"): ?><p style="background:#fef2f2;color:#991b1b;padding:10px 12px;border-radius:10px;margin:0 0 14px;font-size:14px;">Please try again.</p><?php endif; ?>
          <form method="post" action="" id="htLeadForm">
            <input type="hidden" name="ht_contact_action" value="contact">
            <input type="hidden" name="ht_contact_nonce" value="<?php echo esc_attr($nonce); ?>">
            <input type="hidden" name="redirect_to" id="htLeadRedirect" value="">
            <input type="hidden" name="project_name" id="htLeadProject" value="">
            <div class="ht-lead-grid">
              <div><label for="htLeadName">Full Name</label><input id="htLeadName" name="name" type="text" required placeholder="Your name"></div>
              <div><label for="htLeadPhone">Phone Number</label><input id="htLeadPhone" name="phone" type="tel" required placeholder="+91 ..."></div>
              <div class="full"><label for="htLeadEmail">Email</label><input id="htLeadEmail" name="email" type="email" placeholder="you@example.com"></div>
              <div class="full"><label for="htLeadMsg">Requirement</label><textarea id="htLeadMsg" name="message" placeholder="Tell us what you are looking for..."></textarea></div>
            </div>
            <div style="margin-top:14px"><button type="submit" class="ht-lead-submit">Get Details</button></div>
            <div style="margin-top:14px;padding-top:14px;border-top:1px dashed #E4E9EF;">
              <p style="margin:0 0 10px;font-size:13px;color:#6B7A8C;text-align:center;">Prefer speaking with us directly? Choose an option:</p>
              <div class="ht-lead-actions">
                <a class="ht-btn ht-btn-primary ht-lead-action-btn" href="tel:+918657467421">Call Now</a>
                <a class="ht-btn ht-btn-whatsapp ht-lead-action-btn" href="<?php echo esc_url('https://wa.me/918657467421?text=' . rawurlencode('Hi, I am interested in HomeTogether apartments. Please share details.')); ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
              </div>
            </div>
            <p class="ht-lead-note">We respect your privacy. Your details are safe with us.</p>
          </form>
        </div>
      </div>
    </div>
    <script>
    (function(){
      // The Contact Us page has a nonce baked into its saved Elementor HTML; refresh it.
      var freshNonce = "<?php echo esc_js($nonce); ?>";
      document.querySelectorAll('input[name="ht_contact_nonce"]').forEach(function(f){ f.value = freshNonce; });

      var modal=document.getElementById("htLeadModal");
      if(!modal) return;
      var closeBtn=document.getElementById("htLeadClose");
      var redirect=document.getElementById("htLeadRedirect");
      var project=document.getElementById("htLeadProject");
      function openModal(href,title){
        redirect.value=href||window.location.href;
        project.value=title||"";
        modal.classList.add("is-open");
        modal.setAttribute("aria-hidden","false");
      }
      function closeModal(){
        modal.classList.remove("is-open");
        modal.setAttribute("aria-hidden","true");
        redirect.value=""; project.value="";
      }
      closeBtn.addEventListener("click", closeModal);
      modal.addEventListener("click", function(e){ if(e.target===modal) closeModal(); });
      document.addEventListener("keydown", function(e){ if(e.key==="Escape") closeModal(); });

      document.addEventListener("click", function(e){
        var a=e.target.closest("a");
        if(!a) return;
        if(a.classList.contains("ht-prop-details")) return;
        var href=a.getAttribute("href")||"";
        if(href.indexOf("/property/")!==-1 || a.closest(".ht-property-card") || a.closest(".property-card")){
          e.preventDefault();
          var card=a.closest("article") || a.closest(".ht-property-card") || a.closest(".property-card") || a.closest(".elementor-widget");
          var titleEl=card ? card.querySelector("h2,h3,.elementor-heading-title") : null;
          openModal(href, titleEl ? titleEl.textContent.trim() : "");
        }
      }, true);

      var params=new URLSearchParams(window.location.search);
      var isPropertyLanding=document.body.classList.contains("single-property");
      if(!isPropertyLanding && (params.get("contact")==="success" || params.get("contact")==="invalid")){ openModal(window.location.pathname, ""); }
    })();
    </script>
    <?php
}, 99);

/**
 * Mobile/tablet offcanvas navigation for the Elementor header.
 */
add_action('wp_footer', function () {
    if (is_admin()) return;
    ?>
    <script>
    (function () {
      /* The Elementor header has been replaced by two custom headers
         (desktop+tablet and mobile). Skip the old offcanvas logic when
         the Elementor location header is hidden. */
      var elHeader = document.querySelector('.elementor-location-header');
      if (elHeader && window.getComputedStyle(elHeader).display === 'none') return;

      var toggle = document.querySelector('.elementor-location-header .elementor-menu-toggle');
      var panel = document.querySelector('.elementor-location-header .elementor-nav-menu--dropdown');
      if (!toggle || !panel) return;

      var overlay = document.createElement('div');
      overlay.className = 'ht-offcanvas-overlay';
      overlay.setAttribute('aria-hidden', 'true');
      document.body.appendChild(overlay);

      var closeBtn = document.createElement('button');
      closeBtn.type = 'button';
      closeBtn.className = 'ht-offcanvas-close';
      closeBtn.setAttribute('aria-label', 'Close menu');
      closeBtn.innerHTML = '&times;';
      panel.insertBefore(closeBtn, panel.firstChild);

      function isMobile() { return window.innerWidth <= 1024; }

      function openMenu() {
        document.body.classList.add('ht-offcanvas-open');
        toggle.classList.add('elementor-active');
        toggle.setAttribute('aria-expanded', 'true');
        panel.setAttribute('aria-hidden', 'false');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        closeBtn.focus();
      }

      function closeMenu() {
        document.body.classList.remove('ht-offcanvas-open');
        toggle.classList.remove('elementor-active');
        toggle.setAttribute('aria-expanded', 'false');
        panel.setAttribute('aria-hidden', 'true');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
      }

      toggle.addEventListener('click', function (e) {
        if (!isMobile()) return;
        e.preventDefault();
        e.stopImmediatePropagation();
        if (document.body.classList.contains('ht-offcanvas-open')) closeMenu();
        else openMenu();
      }, true);

      overlay.addEventListener('click', closeMenu);

      /* Delegated so it keeps working even if Elementor re-renders the nav container. */
      document.addEventListener('click', function (e) {
        if (!e.target.closest('.ht-offcanvas-close')) return;
        e.preventDefault();
        closeMenu();
      }, true);
      document.addEventListener('touchend', function (e) {
        if (!e.target.closest('.ht-offcanvas-close')) return;
        e.preventDefault();
        closeMenu();
      }, { capture: true, passive: false });

      panel.addEventListener('click', function (e) {
        var link = e.target.closest('a');
        if (!link || e.defaultPrevented) return;
        e.preventDefault();
        closeMenu();
        window.setTimeout(function () { window.location.href = link.href; }, 250);
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && document.body.classList.contains('ht-offcanvas-open')) {
          closeMenu();
          toggle.focus();
        }
      });

      window.addEventListener('resize', function () {
        if (!isMobile() && document.body.classList.contains('ht-offcanvas-open')) closeMenu();
      });

      panel.setAttribute('aria-hidden', 'true');
    })();
    </script>
    <?php
}, 100);

/**
 * Fabric curtain page preloader.
 */
add_action('wp_footer', function () {
    if (is_admin()) return;
    $logo = esc_url(content_url('/uploads/2026/11/ht-logo-white.png'));
    ?>
    <div class="ht-curtain" id="htCurtain" aria-hidden="true">
        <div class="ht-curtain-panel ht-curtain-left"></div>
        <div class="ht-curtain-panel ht-curtain-right"></div>
        <div class="ht-curtain-brand">
            <img src="<?php echo $logo; ?>" alt="Homestogether">
            <span class="ht-curtain-rule"></span>
        </div>
    </div>
    <script>
    (function () {
      var curtain = document.getElementById('htCurtain');
      if (!curtain) return;
      document.body.classList.add('ht-loading');

      var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      function finish() {
        curtain.classList.add('is-hidden');
        document.body.classList.remove('ht-loading');
      }
      function openCurtain() {
        if (curtain.classList.contains('is-opening')) return;
        curtain.classList.add('is-opening');
        window.setTimeout(finish, 900);
      }
      if (reduced) { finish(); return; }

      var started = false;
      function start() {
        if (started) return;
        started = true;
        window.requestAnimationFrame(openCurtain);
      }
      if (document.readyState === 'complete') start();
      else window.addEventListener('load', start);
      window.setTimeout(start, 2500);
    })();
    </script>
    <?php
}, 101);
