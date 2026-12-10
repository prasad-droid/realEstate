<?php
/**
 * Property landing page.
 *
 * One dynamic template renders every published property from its ACF fields.
 * The template is forced from functions.php so it takes priority over the
 * Elementor "HT Single Property" template.
 *
 * @package HomeTogether
 */

if (!defined('ABSPATH')) {
    exit;
}

/* -------------------------------------------------------------------------
 * Small helpers used by the landing template.
 * ---------------------------------------------------------------------- */
if (!function_exists('ht_lp_get')) {
    function ht_lp_get($key, $id, $default = '') {
        $value = null;
        if (function_exists('get_field')) {
            $value = get_field($key, $id);
        }
        if ($value === null || $value === '' || $value === false) {
            $value = get_post_meta($id, $key, true);
        }
        if ($value === '' || $value === null || $value === false) {
            return $default;
        }
        return $value;
    }
}

if (!function_exists('ht_lp_image_url')) {
    function ht_lp_image_url($value, $size = 'large') {
        if (is_array($value)) {
            if (isset($value['ID'])) {
                $value = $value['ID'];
            } elseif (isset($value['id'])) {
                $value = $value['id'];
            } elseif (isset($value[0])) {
                $value = $value[0];
            } else {
                $value = 0;
            }
        }
        if (is_numeric($value)) {
            $url = wp_get_attachment_image_url((int) $value, $size);
            return $url ?: '';
        }
        if (is_string($value) && $value !== '') {
            return $value;
        }
        return '';
    }
}

if (!function_exists('ht_lp_list')) {
    function ht_lp_list($value) {
        if (is_array($value)) {
            return array_values(array_filter(array_map('trim', $value)));
        }
        if (!is_string($value) || trim($value) === '') {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\n|,/', $value))));
    }
}

if (!function_exists('ht_lp_price_fallback')) {
    function ht_lp_price_fallback($price) {
        $price = (float) $price;
        if ($price <= 0) {
            return '';
        }
        if ($price >= 10000000) {
            return '₹ ' . rtrim(rtrim(number_format($price / 10000000, 2, '.', ''), '0'), '.') . ' Cr';
        }
        if ($price >= 100000) {
            return '₹ ' . rtrim(rtrim(number_format($price / 100000, 2, '.', ''), '0'), '.') . ' Lacs';
        }
        return '₹ ' . number_format_i18n($price);
    }
}

if (!function_exists('ht_lp_amenity_icon')) {
    function ht_lp_amenity_icon($name) {
        $n = strtolower($name);
        $open = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
        $close = '</svg>';

        if (strpos($n, 'pool') !== false) {
            return $open . '<path d="M2 16c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2 2-2 4-2"/><path d="M2 20c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2 2-2 4-2"/><path d="M7 12V6a3 3 0 0 1 6 0v6"/>' . $close;
        }
        if (strpos($n, 'lift') !== false || strpos($n, 'elevator') !== false) {
            return $open . '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M12 7v6"/><path d="m9 10 3-3 3 3"/>' . $close;
        }
        if (strpos($n, 'park') !== false) {
            return $open . '<rect x="3" y="3" width="18" height="18" rx="4"/><path d="M9 17V7h4a3 3 0 0 1 0 6H9"/>' . $close;
        }
        if (strpos($n, 'power') !== false) {
            return $open . '<path d="M13 2 4 14h6l-1 8 9-12h-6l1-8Z"/>' . $close;
        }
        if (strpos($n, 'security') !== false || strpos($n, 'cctv') !== false) {
            return $open . '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/>' . $close;
        }
        if (strpos($n, 'gym') !== false || strpos($n, 'fitness') !== false) {
            return $open . '<path d="M6 7v10M18 7v10M3 10v4M21 10v4M6 12h12"/>' . $close;
        }
        if (strpos($n, 'garden') !== false || strpos($n, 'park') !== false || strpos($n, 'green') !== false) {
            return $open . '<path d="M12 21V11"/><path d="M12 11C12 7 9 5 5 5c0 4 3 6 7 6Z"/><path d="M12 15c0-3 2.5-5 6-5 0 3.5-2.5 5-6 5Z"/>' . $close;
        }
        if (strpos($n, 'club') !== false) {
            return $open . '<path d="M3 21h18"/><path d="M5 21V8l7-4 7 4v13"/><path d="M9 21v-6h6v6"/>' . $close;
        }
        if (strpos($n, 'play') !== false) {
            return $open . '<circle cx="12" cy="12" r="9"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><path d="M9 9h.01M15 9h.01"/>' . $close;
        }
        if (strpos($n, 'gas') !== false) {
            return $open . '<path d="M12 3c2 3 4 5 4 8a4 4 0 0 1-8 0c0-3 2-5 4-8Z"/><path d="M10 14c.5 1 1.2 1.5 2 1.5s1.5-.5 2-1.5"/>' . $close;
        }
        if (strpos($n, 'rain') !== false) {
            return $open . '<path d="M12 3c3 4 5 6 5 9a5 5 0 0 1-10 0c0-3 2-5 5-9Z"/>' . $close;
        }
        return $open . '<path d="m5 13 4 4L19 7"/>' . $close;
    }
}

if (!function_exists('ht_lp_lead_form')) {
    /**
     * Reuse the existing lead pipeline (ht_contact_action=contact).
     * The handler stores the lead in wp_ht_leads and redirects to
     * redirect_to with ?contact=success.
     */
    function ht_lp_lead_form($id, $suffix = 'hero', $status = '') {
        $nonce = wp_create_nonce('ht_contact');
        $title = get_the_title($id);
        $developer = ht_lp_get('developer_name', $id);
        $redirect = get_permalink($id) . '#enquire';
        $uid = 'htLp' . preg_replace('/[^a-z0-9]/i', '', $suffix);
        $show_notice = ($suffix === 'footer');
        $privacy = function_exists('get_privacy_policy_url') ? get_privacy_policy_url() : '';
        ?>
        <form class="ht-lp-form" method="post" action="<?php echo esc_url(get_permalink($id)); ?>">
            <?php if ($show_notice && $status === 'success'): ?>
                <p class="ht-lp-form-notice is-success">Thank you! We received your enquiry. Our team will contact you shortly.</p>
            <?php elseif ($show_notice && $status === 'invalid'): ?>
                <p class="ht-lp-form-notice is-error">Something went wrong. Please try again.</p>
            <?php endif; ?>

            <input type="hidden" name="ht_contact_action" value="contact">
            <input type="hidden" name="ht_contact_nonce" value="<?php echo esc_attr($nonce); ?>">
            <input type="hidden" name="redirect_to" value="<?php echo esc_attr($redirect); ?>">
            <input type="hidden" name="project_name" value="<?php echo esc_attr($title); ?>">
            <input type="hidden" name="developer_name" value="<?php echo esc_attr($developer); ?>">
            <input type="hidden" name="message" value="<?php echo esc_attr('Interested in ' . $title . ' — landing page enquiry.'); ?>">

            <div class="ht-lp-field">
                <label for="<?php echo esc_attr($uid); ?>Name">Full Name</label>
                <input id="<?php echo esc_attr($uid); ?>Name" name="name" type="text" required placeholder="Your name" autocomplete="name">
            </div>
            <div class="ht-lp-field">
                <label for="<?php echo esc_attr($uid); ?>Phone">Mobile Number</label>
                <div class="ht-lp-phone">
                    <span aria-hidden="true">+91</span>
                    <input id="<?php echo esc_attr($uid); ?>Phone" name="phone" type="tel" required placeholder="98765 43210" autocomplete="tel" inputmode="tel">
                </div>
            </div>
            <div class="ht-lp-field">
                <label for="<?php echo esc_attr($uid); ?>Email">Email <span>(optional)</span></label>
                <input id="<?php echo esc_attr($uid); ?>Email" name="email" type="email" placeholder="you@example.com" autocomplete="email">
            </div>

            <label class="ht-lp-consent">
                <input type="checkbox" name="consent" value="yes" required>
                <span>I agree to be contacted about <?php echo esc_html($title); ?> via call, SMS, WhatsApp &amp; email<?php if ($privacy): ?> (<a href="<?php echo esc_url($privacy); ?>" target="_blank" rel="noopener">Privacy Policy</a>)<?php endif; ?>.</span>
            </label>

            <button type="submit" class="ht-lp-btn ht-lp-btn-primary ht-lp-form-submit">Get It Now</button>
            <p class="ht-lp-form-note">We respect your privacy. Your details are safe with us.</p>
        </form>
        <?php
    }
}

get_header();

while (have_posts()) :
    the_post();

    $id = get_the_ID();
    $title = get_the_title($id);

    $developer = ht_lp_get('developer_name', $id);
    $location = ht_lp_get('location', $id);
    $address = ht_lp_get('address', $id);
    $price = ht_lp_get('price', $id);
    $price_display = ht_lp_get('price_display', $id);
    if (!$price_display) {
        $price_display = ht_lp_price_fallback($price);
    }

    $bedrooms = ht_lp_get('bedrooms', $id);
    $bathrooms = ht_lp_get('bathrooms', $id);
    $carpet_area = ht_lp_get('carpet_area', $id);
    $builtup_area = ht_lp_get('builtup_area', $id);
    $rera_number = ht_lp_get('rera_number', $id);
    $brochure_url = ht_lp_get('brochure_url', $id);
    $virtual_tour_url = ht_lp_get('virtual_tour_url', $id);

    $city_terms = get_the_terms($id, 'city');
    $city = ($city_terms && !is_wp_error($city_terms)) ? implode(', ', wp_list_pluck($city_terms, 'name')) : '';
    $status_terms = get_the_terms($id, 'property_status');
    $status = ($status_terms && !is_wp_error($status_terms)) ? implode(', ', wp_list_pluck($status_terms, 'name')) : '';
    $type_terms = get_the_terms($id, 'property_type');
    $type = ($type_terms && !is_wp_error($type_terms)) ? implode(', ', wp_list_pluck($type_terms, 'name')) : ht_lp_get('type_of_property', $id);

    $phone_raw = ht_lp_get('contact_phone', $id);
    $phone_digits = preg_replace('/[^0-9]/', '', (string) $phone_raw);
    if (!$phone_digits) {
        $phone_digits = '918657467421';
    }
    $phone_href = 'tel:+' . $phone_digits;
    $phone_display = '+' . $phone_digits;

    $whatsapp_raw = ht_lp_get('whatsapp_number', $id);
    $whatsapp_digits = preg_replace('/[^0-9]/', '', (string) $whatsapp_raw);
    if (!$whatsapp_digits) {
        $whatsapp_digits = $phone_digits;
    }
    $whatsapp_href = 'https://wa.me/' . $whatsapp_digits . '?text=' . rawurlencode('Hi, I am interested in ' . $title . '. Please share details.');

    $booking_status = ht_lp_get('booking_status', $id, 'Booking Open');
    $rating = ht_lp_get('rating_value', $id);
    $review_count = ht_lp_get('review_count', $id);
    $rating_source = ht_lp_get('rating_source', $id, 'Google');
    $verified = ht_lp_get('verified', $id);

    $land_parcel = ht_lp_get('land_parcel', $id);
    $storeys = ht_lp_get('storeys', $id);
    $total_floors = ht_lp_get('total_floors', $id);
    $floors = $storeys ?: $total_floors;
    $possession = ht_lp_get('possession_date', $id);
    if (!$possession) {
        $possession = $status;
    }
    $payment_plan = ht_lp_get('payment_plan', $id);

    /* Gallery ------------------------------------------------------------ */
    $gallery_raw = function_exists('get_field') ? get_field('gallery', $id) : get_post_meta($id, 'gallery', true);
    $gallery_ids = [];
    if (is_array($gallery_raw)) {
        foreach ($gallery_raw as $g) {
            if (is_array($g)) {
                $g = $g['ID'] ?? $g['id'] ?? 0;
            }
            $g = (int) $g;
            if ($g) {
                $gallery_ids[] = $g;
            }
        }
    }
    $gallery_ids = array_values(array_unique(array_filter($gallery_ids)));

    /* Hero image --------------------------------------------------------- */
    $hero_image = ht_lp_image_url(ht_lp_get('landing_hero_image', $id), 'full');
    if (!$hero_image) {
        $hero_image = get_the_post_thumbnail_url($id, 'full');
    }
    if (!$hero_image && $gallery_ids) {
        $hero_image = wp_get_attachment_image_url($gallery_ids[0], 'full');
    }
    if (!$hero_image) {
        $hero_image = ht_lp_image_url(ht_lp_get('developer_landing_image', $id), 'full');
    }

    /* BHK / pricing rows -------------------------------------------------- */
    $bhk_raw = function_exists('get_field') ? get_field('bhk_details', $id) : get_post_meta($id, 'bhk_details', true);
    $bhk_rows = [];
    if (is_array($bhk_raw)) {
        foreach ($bhk_raw as $row) {
            if (!is_array($row)) {
                continue;
            }
            $bhk = trim((string) ($row['bhk'] ?? ''));
            $range = trim((string) ($row['price_range'] ?? ''));
            $area = trim((string) ($row['carpet_area'] ?? ''));
            if ($bhk || $range || $area) {
                $bhk_rows[] = ['bhk' => $bhk, 'price_range' => $range, 'carpet_area' => $area];
            }
        }
    }
    if (!$bhk_rows) {
        $bhk_rows[] = [
            'bhk' => $bedrooms ? $bedrooms . ' BHK' : 'Configuration',
            'price_range' => $price_display ?: 'Price on request',
            'carpet_area' => $carpet_area ?: 'On request',
        ];
    }
    $config_labels = array_values(array_unique(array_filter(array_map(static function ($row) {
        return $row['bhk'] ?? '';
    }, $bhk_rows))));
    $config_text = $config_labels ? implode(', ', $config_labels) : '';

    /* Hero stats --------------------------------------------------------- */
    $stats = [];
    $custom_stats = function_exists('get_field') ? get_field('landing_stats', $id) : get_post_meta($id, 'landing_stats', true);
    if (is_array($custom_stats)) {
        foreach ($custom_stats as $stat) {
            $label = trim((string) ($stat['label'] ?? ''));
            $value = trim((string) ($stat['value'] ?? ''));
            if ($label && $value) {
                $stats[] = ['label' => $label, 'value' => $value];
            }
        }
    }
    if (!$stats) {
        if ($land_parcel) {
            $stats[] = ['label' => 'Land Parcel', 'value' => $land_parcel];
        }
        if ($floors) {
            $stats[] = ['label' => 'Floors', 'value' => $floors];
        }
        if ($possession) {
            $stats[] = ['label' => 'Possession', 'value' => $possession];
        }
        if ($config_text) {
            $stats[] = ['label' => 'Configurations', 'value' => $config_text];
        }
        if ($payment_plan) {
            $stats[] = ['label' => 'Payment Plan', 'value' => $payment_plan];
        }
    }
    if (!$stats) {
        if ($location || $city) {
            $stats[] = ['label' => 'Location', 'value' => $location ?: $city];
        }
        if ($type) {
            $stats[] = ['label' => 'Type', 'value' => $type];
        }
        if ($status) {
            $stats[] = ['label' => 'Status', 'value' => $status];
        }
    }
    $stats = array_slice($stats, 0, 4);

    /* Plans / costing ---------------------------------------------------- */
    $master_plan = ht_lp_image_url(ht_lp_get('master_plan_image', $id), 'full');
    $costing_image = ht_lp_image_url(ht_lp_get('complete_costing_image', $id), 'full');
    $location_map_image = ht_lp_image_url(ht_lp_get('location_map_image', $id), 'full');
    $floor_plans = [];
    for ($i = 1; $i <= 3; $i++) {
        $url = ht_lp_image_url(ht_lp_get('floor_plan_image' . $i, $id), 'full');
        if ($url) {
            $floor_plans[] = [
                'url' => $url,
                'label' => $bhk_rows[$i - 1]['bhk'] ?? ('Floor Plan ' . $i),
                'area' => $bhk_rows[$i - 1]['carpet_area'] ?? '',
            ];
        }
    }

    /* Amenities ---------------------------------------------------------- */
    $amenities = ht_lp_list(ht_lp_get('amenities', $id));
    $amenity_cards = [];
    $landing_amenities = function_exists('get_field') ? get_field('landing_amenities', $id) : get_post_meta($id, 'landing_amenities', true);
    if (is_array($landing_amenities)) {
        foreach ($landing_amenities as $amenity) {
            $name = trim((string) ($amenity['amenity_name'] ?? ''));
            $image = ht_lp_image_url($amenity['amenity_image'] ?? '', 'medium');
            if ($name || $image) {
                $amenity_cards[] = ['name' => $name ?: 'Amenity', 'image' => $image];
            }
        }
    }
    if (!$amenity_cards) {
        foreach ($amenities as $amenity) {
            $amenity_cards[] = ['name' => $amenity, 'image' => ''];
        }
    }

    /* Gallery ------------------------------------------------------------ */
    $gallery_images = [];
    foreach ($gallery_ids as $gid) {
        $url = wp_get_attachment_image_url($gid, 'large');
        if ($url) {
            $gallery_images[] = [
                'url' => $url,
                'full' => wp_get_attachment_image_url($gid, 'full') ?: $url,
                'alt' => get_post_meta($gid, '_wp_attachment_image_alt', true) ?: $title,
            ];
        }
    }
    if (!$gallery_images) {
        $fallbacks = array_filter([$hero_image, $master_plan, $costing_image, $location_map_image]);
        foreach ($floor_plans as $fp) {
            $fallbacks[] = $fp['url'];
        }
        foreach ($amenity_cards as $ac) {
            if ($ac['image']) {
                $fallbacks[] = $ac['image'];
            }
        }
        foreach (array_values(array_unique(array_filter($fallbacks))) as $url) {
            $gallery_images[] = ['url' => $url, 'full' => $url, 'alt' => $title];
        }
    }
    $gallery_images = array_slice($gallery_images, 0, 12);

    /* Connectivity ------------------------------------------------------- */
    $connectivity = [];
    $connectivity_rows = function_exists('get_field') ? get_field('connectivity', $id) : get_post_meta($id, 'connectivity', true);
    if (is_array($connectivity_rows)) {
        foreach ($connectivity_rows as $row) {
            $place = trim((string) ($row['place'] ?? ''));
            $time = trim((string) ($row['time'] ?? ''));
            if ($place) {
                $connectivity[] = ['place' => $place, 'time' => $time];
            }
        }
    }

    /* RERA --------------------------------------------------------------- */
    $rera_rows = [];
    $rera_details = function_exists('get_field') ? get_field('rera_details', $id) : get_post_meta($id, 'rera_details', true);
    if (is_array($rera_details)) {
        foreach ($rera_details as $row) {
            $number = trim((string) ($row['rera_number'] ?? ''));
            $qr = ht_lp_image_url($row['qr_code'] ?? '', 'medium');
            if ($number || $qr) {
                $rera_rows[] = [
                    'label' => trim((string) ($row['label'] ?? '')) ?: 'RERA Registration',
                    'number' => $number,
                    'qr' => $qr,
                ];
            }
        }
    }
    if (!$rera_rows && $rera_number) {
        $rera_rows[] = ['label' => 'RERA Registration', 'number' => $rera_number, 'qr' => ''];
    }

    /* Developer ---------------------------------------------------------- */
    $developer_logo = ht_lp_image_url(ht_lp_get('developer_logo', $id), 'medium');
    $developer_image = ht_lp_image_url(ht_lp_get('developer_landing_image', $id), 'large');
    if (!$developer_image) {
        $developer_image = $developer_logo;
    }
    if (!$developer_image && $gallery_images) {
        $developer_image = $gallery_images[0]['url'];
    }
    $developer_about = ht_lp_get('developer_about', $id);
    if (!$developer_about) {
        $developer_about = $developer
            ? $developer . ' is a reputed real-estate developer with a focus on quality construction, thoughtful design, and timely delivery.'
            : 'This project is developed by a reputed real-estate team focused on quality construction, thoughtful design, and timely delivery.';
    }
    $developer_established = ht_lp_get('developer_established', $id);
    $developer_delivered = ht_lp_get('developer_delivered', $id);

    /* Overview ----------------------------------------------------------- */
    $content_html = '';
    $raw_content = get_the_content();
    if (trim(wp_strip_all_tags($raw_content)) !== '') {
        $content_html .= apply_filters('the_content', $raw_content);
    }
    $description2 = ht_lp_get('description2', $id);
    if ($description2) {
        $content_html .= wpautop(wp_kses_post($description2));
    }
    $project_info = ht_lp_get('project_info', $id);
    if ($project_info) {
        $content_html .= wpautop(wp_kses_post($project_info));
    }
    if (!$content_html) {
        $where = $address ?: ($location ?: $city);
        $who = $developer ?: 'a reputed developer';
        $what = $type ?: 'residential';
        $content_html = '<p>' . esc_html($title) . ' is a ' . esc_html($what) . ' project by ' . esc_html($who) . ($where ? ', located at ' . esc_html($where) : '') . '. The project offers ' . esc_html($config_text ?: 'well-planned homes') . ' with a focus on comfortable living, everyday convenience, and long-term value.</p>';
        $content_html .= '<p>Explore the price list, floor plans, amenities, location advantages, and project updates on this page. Share your details to receive the latest availability, offers, and a personalised site-visit schedule.</p>';
    }

    /* FAQ ---------------------------------------------------------------- */
    $faqs = [];
    $faq_rows = function_exists('get_field') ? get_field('faqs', $id) : get_post_meta($id, 'faqs', true);
    if (is_array($faq_rows)) {
        foreach ($faq_rows as $row) {
            $question = trim((string) ($row['question'] ?? ''));
            $answer = trim((string) ($row['answer'] ?? ''));
            if ($question && $answer) {
                $faqs[] = ['q' => $question, 'a' => $answer];
            }
        }
    }
    if (!$faqs) {
        if ($price_display) {
            $faqs[] = ['q' => 'What is the starting price of ' . $title . '?', 'a' => 'The starting price is ' . $price_display . '. Prices vary by configuration, floor, and view. Please contact us for the latest price list and offers.'];
        }
        if ($location || $address) {
            $faqs[] = ['q' => 'Where is ' . $title . ' located?', 'a' => $title . ' is located at ' . ($address ?: ($location ?: $city)) . '. Our team can share the exact location, site-visit route, and nearby landmarks.'];
        }
        if ($config_text) {
            $faqs[] = ['q' => 'What configurations are available at ' . $title . '?', 'a' => 'The project offers ' . $config_text . '. Please contact us for current availability and carpet-area details.'];
        }
        if ($amenities) {
            $faqs[] = ['q' => 'What amenities does ' . $title . ' offer?', 'a' => 'Key amenities include ' . implode(', ', array_slice($amenities, 0, 6)) . '. Contact us for the complete amenities list.'];
        }
        if ($possession) {
            $faqs[] = ['q' => 'What is the possession timeline?', 'a' => 'The indicated possession is ' . $possession . '. Please confirm the latest construction update and RERA timelines with our team.'];
        }
        if ($rera_number) {
            $faqs[] = ['q' => 'Is ' . $title . ' RERA registered?', 'a' => 'The RERA registration number is ' . $rera_number . '. You can also review the registration details on your state RERA portal.'];
        }
    }

    /* Location / map ----------------------------------------------------- */
    $map_query = $address ?: trim($location . ' ' . $city);
    $map_embed = ht_lp_get('map_embed_url', $id);
    if (!$map_embed && $map_query) {
        $map_embed = 'https://maps.google.com/maps?q=' . rawurlencode($map_query) . '&z=14&output=embed';
    }
    $directions_url = $map_query ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($map_query) : '';
    $map_link = $location_map_image ?: $directions_url;

    /* Virtual tour ------------------------------------------------------- */
    $tour_image = ht_lp_image_url(ht_lp_get('virtual_tour_image', $id), 'large');
    if (!$tour_image && $gallery_images) {
        $tour_image = $gallery_images[0]['url'];
    }

    /* Disclaimers -------------------------------------------------------- */
    $landing_disclaimer = ht_lp_get('landing_disclaimer', $id);
    if (!$landing_disclaimer) {
        $landing_disclaimer = 'The information on this page is for general informational purposes only and does not constitute an offer, invitation, or contract. Prices, plans, specifications, amenities, and availability are indicative and subject to change without notice. Images are for representation only. Please verify all project details, approvals, and RERA registrations directly with the developer and the relevant authorities.';
    }

    $contact_status = isset($_GET['contact']) ? sanitize_text_field(wp_unslash($_GET['contact'])) : '';

    $snapshot = [];
    if ($developer) {
        $snapshot['Developer'] = $developer;
    }
    if ($location || $city) {
        $snapshot['Location'] = $location ?: $city;
    }
    if ($type) {
        $snapshot['Property Type'] = $type;
    }
    if ($config_text) {
        $snapshot['Configurations'] = $config_text;
    }
    if ($carpet_area) {
        $snapshot['Carpet Area'] = $carpet_area;
    }
    if ($builtup_area) {
        $snapshot['Built-up Area'] = $builtup_area;
    }
    if ($possession) {
        $snapshot['Possession'] = $possession;
    }
    if ($status) {
        $snapshot['Status'] = $status;
    }
    if ($rera_number) {
        $snapshot['RERA'] = $rera_number;
    }
    ?>

    <main id="content" class="ht-lp">
        <section id="home" class="ht-lp-hero"<?php if ($hero_image): ?> style="background-image:linear-gradient(90deg, rgba(9,21,44,.96) 0%, rgba(14,32,64,.88) 48%, rgba(14,32,64,.52) 100%), url('<?php echo esc_url($hero_image); ?>');"<?php endif; ?>>
            <div class="ht-lp-hero-inner">
                <div class="ht-lp-hero-copy">
                    <?php if ($booking_status): ?>
                        <span class="ht-lp-badge"><?php echo esc_html($booking_status); ?></span>
                    <?php endif; ?>

                    <h1><?php echo esc_html($title); ?></h1>

                    <?php if ($developer): ?>
                        <p class="ht-lp-by">by <strong><?php echo esc_html($developer); ?></strong></p>
                    <?php endif; ?>

                    <div class="ht-lp-meta">
                        <?php if ($location || $city): ?>
                            <span class="ht-lp-meta-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                <?php echo esc_html($location ?: $city); ?>
                            </span>
                        <?php endif; ?>
                        <?php if ($rating): ?>
                            <span class="ht-lp-meta-item ht-lp-rating">
                                <span class="ht-lp-stars" aria-hidden="true">★★★★★</span>
                                <?php echo esc_html($rating); ?> <?php echo esc_html($rating_source); ?>
                                <?php if ($review_count): ?><span class="ht-lp-review-count">(<?php echo esc_html($review_count); ?> reviews)</span><?php endif; ?>
                            </span>
                        <?php elseif ($verified): ?>
                            <span class="ht-lp-meta-item ht-lp-verified">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 13 4 4L19 7"/></svg>
                                Verified Listing
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if ($stats): ?>
                        <div class="ht-lp-stats">
                            <?php foreach ($stats as $stat): ?>
                                <div class="ht-lp-stat">
                                    <span><?php echo esc_html($stat['label']); ?></span>
                                    <strong><?php echo esc_html($stat['value']); ?></strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($payment_plan || $possession || $status): ?>
                        <div class="ht-lp-terms">
                            <?php if ($payment_plan): ?><span><?php echo esc_html($payment_plan); ?></span><?php endif; ?>
                            <?php if ($possession): ?><span>Possession: <?php echo esc_html($possession); ?></span><?php endif; ?>
                            <?php if ($status): ?><span><?php echo esc_html($status); ?></span><?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="ht-lp-price-box">
                        <span>Luxurious <?php echo esc_html($config_text ?: 'Homes'); ?> Starts At</span>
                        <strong><?php echo esc_html($price_display ?: 'Price on request'); ?></strong>
                        <?php if ($config_text): ?><em><?php echo esc_html($config_text); ?></em><?php endif; ?>
                    </div>

                    <div class="ht-lp-actions">
                        <a href="#enquire" class="ht-lp-btn ht-lp-btn-primary">Get Best Quote</a>
                        <?php if ($brochure_url): ?>
                            <a href="<?php echo esc_url($brochure_url); ?>" class="ht-lp-btn ht-lp-btn-ghost" target="_blank" rel="noopener noreferrer">Download Brochure</a>
                        <?php else: ?>
                            <a href="#enquire" class="ht-lp-btn ht-lp-btn-ghost">Download Brochure</a>
                        <?php endif; ?>
                        <a href="<?php echo esc_url($phone_href); ?>" class="ht-lp-btn ht-lp-btn-ghost">Call Now</a>
                    </div>
                </div>

                <div class="ht-lp-hero-form">
                    <div class="ht-lp-form-card">
                        <p class="ht-lp-form-kicker">Get The Best Quote</p>
                        <h2>Enquire about <?php echo esc_html($title); ?></h2>
                        <p class="ht-lp-form-sub">Share your details and our team will send the latest price list, floor plans, and offers.</p>
                        <?php ht_lp_lead_form($id, 'hero', $contact_status); ?>
                    </div>
                </div>
            </div>
        </section>

        <nav class="ht-lp-nav" id="htLpNav" aria-label="Project sections">
            <div class="ht-lp-nav-inner">
                <a href="#home" class="is-active">Home</a>
                <a href="#overview">Overview</a>
                <a href="#pricing">Price</a>
                <a href="#floor-plans">Floor Plan</a>
                <a href="#amenities">Amenities</a>
                <a href="#gallery">Gallery</a>
                <a href="#location">Location</a>
                <a href="#virtual-tour">Virtual Tour</a>
                <a href="#faq">FAQ</a>
                <a href="#enquire" class="ht-lp-nav-cta">Enquire</a>
            </div>
        </nav>

        <section id="overview" class="ht-lp-section">
            <div class="ht-lp-wrap ht-lp-overview">
                <div class="ht-lp-copy">
                    <span class="ht-lp-eyebrow">Welcome</span>
                    <h2>About <?php echo esc_html($title); ?></h2>
                    <?php echo $content_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </div>

                <?php if ($snapshot): ?>
                    <aside class="ht-lp-snapshot">
                        <h3>Project Snapshot</h3>
                        <dl>
                            <?php foreach ($snapshot as $label => $value): ?>
                                <div>
                                    <dt><?php echo esc_html($label); ?></dt>
                                    <dd><?php echo esc_html($value); ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                        <a href="#enquire" class="ht-lp-btn ht-lp-btn-primary">Get Project Details</a>
                    </aside>
                <?php endif; ?>
            </div>
        </section>

        <section id="pricing" class="ht-lp-section ht-lp-section-soft">
            <div class="ht-lp-wrap">
                <div class="ht-lp-head">
                    <span class="ht-lp-eyebrow">Price</span>
                    <h2>Price &amp; Carpet Area</h2>
                    <p>Choose from the available configurations at <?php echo esc_html($title); ?>. Contact us for the latest price list, payment plans, and offers.</p>
                </div>

                <div class="ht-lp-table-wrap">
                    <table class="ht-lp-table">
                        <thead>
                            <tr>
                                <th>Configuration</th>
                                <th>Carpet Area</th>
                                <th>Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bhk_rows as $row): ?>
                                <tr>
                                    <td data-label="Configuration"><strong><?php echo esc_html($row['bhk'] ?: 'Configuration'); ?></strong></td>
                                    <td data-label="Carpet Area"><?php echo esc_html($row['carpet_area'] ?: 'On request'); ?></td>
                                    <td data-label="Price"><strong class="ht-lp-price"><?php echo esc_html($row['price_range'] ?: 'Price on request'); ?></strong></td>
                                    <td data-label="Action"><a href="#enquire" class="ht-lp-link">Get Price Breakup</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="ht-lp-pricing-foot">
                    <?php if ($costing_image): ?>
                        <button type="button" class="ht-lp-costing" data-lightbox-item data-full="<?php echo esc_url($costing_image); ?>">
                            <img src="<?php echo esc_url($costing_image); ?>" alt="<?php echo esc_attr($title . ' complete costing'); ?>" loading="lazy">
                            <span>View Complete Costing</span>
                        </button>
                    <?php endif; ?>
                    <div class="ht-lp-pricing-cta">
                        <div>
                            <strong>Need the exact price?</strong>
                            <p>Get the current price list, floor-wise availability, and payment plan from our team.</p>
                        </div>
                        <div class="ht-lp-actions">
                            <a href="#enquire" class="ht-lp-btn ht-lp-btn-primary">Get Exact Price</a>
                            <a href="<?php echo esc_url($phone_href); ?>" class="ht-lp-btn ht-lp-btn-ghost">Call Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="floor-plans" class="ht-lp-section">
            <div class="ht-lp-wrap">
                <div class="ht-lp-head">
                    <span class="ht-lp-eyebrow">Site &amp; Floor Plan</span>
                    <h2>Master Plan &amp; Floor Plans</h2>
                    <p>Review the project layout and apartment floor plans. Request the detailed plans for your preferred configuration.</p>
                </div>

                <?php if ($master_plan || $floor_plans): ?>
                    <div class="ht-lp-plan-grid">
                        <?php if ($master_plan): ?>
                            <article class="ht-lp-plan-card">
                                <button type="button" class="ht-lp-plan-media" data-lightbox-item data-full="<?php echo esc_url($master_plan); ?>" aria-label="View master plan">
                                    <img src="<?php echo esc_url($master_plan); ?>" alt="<?php echo esc_attr($title . ' master plan'); ?>" loading="lazy">
                                </button>
                                <div class="ht-lp-plan-body">
                                    <h3>Master Plan</h3>
                                    <p>Project layout, towers, open spaces, and amenities.</p>
                                    <div class="ht-lp-plan-actions">
                                        <a href="<?php echo esc_url($master_plan); ?>" target="_blank" rel="noopener noreferrer">View Master Plan</a>
                                        <a href="#enquire">Get Details</a>
                                    </div>
                                </div>
                            </article>
                        <?php endif; ?>

                        <?php foreach ($floor_plans as $plan): ?>
                            <article class="ht-lp-plan-card">
                                <button type="button" class="ht-lp-plan-media" data-lightbox-item data-full="<?php echo esc_url($plan['url']); ?>" aria-label="View floor plan">
                                    <img src="<?php echo esc_url($plan['url']); ?>" alt="<?php echo esc_attr($title . ' ' . $plan['label'] . ' floor plan'); ?>" loading="lazy">
                                </button>
                                <div class="ht-lp-plan-body">
                                    <h3><?php echo esc_html($plan['label']); ?></h3>
                                    <?php if ($plan['area']): ?><p>Carpet area: <?php echo esc_html($plan['area']); ?></p><?php endif; ?>
                                    <div class="ht-lp-plan-actions">
                                        <a href="<?php echo esc_url($plan['url']); ?>" target="_blank" rel="noopener noreferrer">View Plan</a>
                                        <a href="#enquire">Get Details</a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="ht-lp-empty">
                        <h3>Floor plans are available on request</h3>
                        <p>Share your preferred configuration and our team will send the latest master plan and floor plans.</p>
                        <a href="#enquire" class="ht-lp-btn ht-lp-btn-primary">Request Floor Plans</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="amenities" class="ht-lp-section ht-lp-section-soft">
            <div class="ht-lp-wrap">
                <div class="ht-lp-head">
                    <span class="ht-lp-eyebrow">Amenities</span>
                    <h2>Lifestyle Amenities</h2>
                    <p>Everything you need for comfortable, convenient, and connected living at <?php echo esc_html($title); ?>.</p>
                </div>

                <?php if ($amenity_cards): ?>
                    <div class="ht-lp-amenities">
                        <?php foreach ($amenity_cards as $amenity): ?>
                            <div class="ht-lp-amenity">
                                <?php if ($amenity['image']): ?>
                                    <span class="ht-lp-amenity-media"><img src="<?php echo esc_url($amenity['image']); ?>" alt="<?php echo esc_attr($amenity['name']); ?>" loading="lazy"></span>
                                <?php else: ?>
                                    <span class="ht-lp-amenity-icon"><?php echo ht_lp_amenity_icon($amenity['name']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                                <?php endif; ?>
                                <span><?php echo esc_html($amenity['name']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="ht-lp-empty">
                        <h3>Amenities details available on request</h3>
                        <p>Contact our team for the complete amenities list and project highlights.</p>
                        <a href="#enquire" class="ht-lp-btn ht-lp-btn-primary">Get Amenities List</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="gallery" class="ht-lp-section">
            <div class="ht-lp-wrap">
                <div class="ht-lp-head">
                    <span class="ht-lp-eyebrow">Gallery</span>
                    <h2>Project Gallery</h2>
                    <p>Explore project images, plans, and lifestyle glimpses.</p>
                </div>

                <?php if ($gallery_images): ?>
                    <div class="ht-lp-gallery">
                        <?php foreach ($gallery_images as $index => $image): ?>
                            <button type="button" class="ht-lp-gallery-item" data-lightbox-item data-full="<?php echo esc_url($image['full']); ?>" aria-label="View gallery image <?php echo esc_attr($index + 1); ?>">
                                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" loading="lazy">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="ht-lp-empty">
                        <h3>Project images available on request</h3>
                        <p>Contact us for the latest project photographs, plans, and site-visit assistance.</p>
                        <a href="#enquire" class="ht-lp-btn ht-lp-btn-primary">Request Images</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="location" class="ht-lp-section ht-lp-section-soft">
            <div class="ht-lp-wrap">
                <div class="ht-lp-head">
                    <span class="ht-lp-eyebrow">Location</span>
                    <h2>Location &amp; Connectivity</h2>
                    <p><?php echo esc_html($title); ?> is well connected to schools, hospitals, shopping, business hubs, and transport.</p>
                </div>

                <div class="ht-lp-location">
                    <div class="ht-lp-map">
                        <?php if ($map_embed): ?>
                            <iframe src="<?php echo esc_url($map_embed); ?>" title="<?php echo esc_attr($title . ' location map'); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                        <?php elseif ($location_map_image): ?>
                            <img src="<?php echo esc_url($location_map_image); ?>" alt="<?php echo esc_attr($title . ' location map'); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="ht-lp-empty ht-lp-empty-small">
                                <h3>Location map available on request</h3>
                                <a href="#enquire" class="ht-lp-btn ht-lp-btn-primary">Get Location Details</a>
                            </div>
                        <?php endif; ?>
                        <?php if ($map_link): ?>
                            <div class="ht-lp-map-actions">
                                <a href="<?php echo esc_url($map_link); ?>" target="_blank" rel="noopener noreferrer">Open Location Map</a>
                                <a href="#enquire">Request Site Visit</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="ht-lp-location-info">
                        <h3>Address</h3>
                        <p class="ht-lp-address"><?php echo nl2br(esc_html($address ?: trim($location . ', ' . $city, ', '))); ?></p>

                        <?php if ($connectivity): ?>
                            <h3>Connectivity</h3>
                            <ul class="ht-lp-connectivity">
                                <?php foreach ($connectivity as $row): ?>
                                    <li>
                                        <span><?php echo esc_html($row['place']); ?></span>
                                        <?php if ($row['time']): ?><strong><?php echo esc_html($row['time']); ?></strong><?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <div class="ht-lp-location-actions">
                            <a href="<?php echo esc_url($phone_href); ?>" class="ht-lp-btn ht-lp-btn-primary">Call for Site Visit</a>
                            <a href="<?php echo esc_url($whatsapp_href); ?>" class="ht-lp-btn ht-lp-btn-whatsapp" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                        </div>

                        <?php if ($location_map_image): ?>
                            <a class="ht-lp-text-link" href="<?php echo esc_url($location_map_image); ?>" target="_blank" rel="noopener noreferrer">Download Location Map</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <section id="virtual-tour" class="ht-lp-section">
            <div class="ht-lp-wrap ht-lp-tour<?php echo $tour_image ? '' : ' ht-lp-tour-no-media'; ?>">
                <div class="ht-lp-tour-copy">
                    <span class="ht-lp-eyebrow">Virtual Site Visit</span>
                    <h2>Explore <?php echo esc_html($title); ?> from anywhere</h2>
                    <p>Take a virtual tour of the project or request a guided site visit at a time that works for you.</p>
                    <div class="ht-lp-actions">
                        <?php if ($virtual_tour_url): ?>
                            <a href="<?php echo esc_url($virtual_tour_url); ?>" class="ht-lp-btn ht-lp-btn-primary" target="_blank" rel="noopener noreferrer">Start Virtual Tour</a>
                        <?php else: ?>
                            <a href="#enquire" class="ht-lp-btn ht-lp-btn-primary">Request Virtual Site Visit</a>
                        <?php endif; ?>
                        <a href="<?php echo esc_url($phone_href); ?>" class="ht-lp-btn ht-lp-btn-ghost">Call Now</a>
                    </div>
                </div>
                <?php if ($tour_image): ?>
                    <div class="ht-lp-tour-media">
                        <img src="<?php echo esc_url($tour_image); ?>" alt="<?php echo esc_attr($title . ' virtual tour preview'); ?>" loading="lazy">
                        <?php if ($virtual_tour_url): ?>
                            <a href="<?php echo esc_url($virtual_tour_url); ?>" class="ht-lp-tour-play" target="_blank" rel="noopener noreferrer" aria-label="Start virtual tour">
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7L8 5Z"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="developer" class="ht-lp-section ht-lp-section-soft">
            <div class="ht-lp-wrap ht-lp-developer<?php echo ($developer_image || $developer_logo) ? '' : ' ht-lp-developer-no-media'; ?>">
                <?php if ($developer_image || $developer_logo): ?>
                    <div class="ht-lp-developer-media">
                        <?php if ($developer_image): ?>
                            <img src="<?php echo esc_url($developer_image); ?>" alt="<?php echo esc_attr($developer ?: 'Developer'); ?>" loading="lazy">
                        <?php endif; ?>
                        <?php if ($developer_logo): ?>
                            <span class="ht-lp-dev-logo"><img src="<?php echo esc_url($developer_logo); ?>" alt="<?php echo esc_attr($developer ?: 'Developer logo'); ?>" loading="lazy"></span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="ht-lp-developer-copy">
                    <span class="ht-lp-eyebrow">Developer</span>
                    <h2>About <?php echo esc_html($developer ?: 'the Developer'); ?></h2>
                    <p><?php echo nl2br(esc_html($developer_about)); ?></p>

                    <?php if ($developer_established || $developer_delivered): ?>
                        <div class="ht-lp-dev-stats">
                            <?php if ($developer_established): ?>
                                <div><span>Established</span><strong><?php echo esc_html($developer_established); ?></strong></div>
                            <?php endif; ?>
                            <?php if ($developer_delivered): ?>
                                <div><span>Delivered</span><strong><?php echo esc_html($developer_delivered); ?></strong></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <a href="#enquire" class="ht-lp-btn ht-lp-btn-primary">Connect with Developer</a>
                </div>
            </div>
        </section>

        <section id="rera" class="ht-lp-section">
            <div class="ht-lp-wrap">
                <div class="ht-lp-head">
                    <span class="ht-lp-eyebrow">RERA</span>
                    <h2>RERA Registration</h2>
                    <p>Project registration details for your reference. Please verify the latest information on the official RERA portal.</p>
                </div>

                <?php if ($rera_rows): ?>
                    <div class="ht-lp-rera-grid">
                        <?php foreach ($rera_rows as $rera): ?>
                            <div class="ht-lp-rera-card">
                                <?php if ($rera['qr']): ?>
                                    <img src="<?php echo esc_url($rera['qr']); ?>" alt="<?php echo esc_attr(($rera['label'] ?: 'RERA') . ' QR code'); ?>" loading="lazy">
                                <?php endif; ?>
                                <div>
                                    <span><?php echo esc_html($rera['label']); ?></span>
                                    <strong><?php echo esc_html($rera['number'] ?: 'Available on request'); ?></strong>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="ht-lp-empty ht-lp-empty-small">
                        <h3>RERA details available on request</h3>
                        <p>Contact our team for the latest registration numbers and project approvals.</p>
                        <a href="#enquire" class="ht-lp-btn ht-lp-btn-primary">Get RERA Details</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="faq" class="ht-lp-section ht-lp-section-soft">
            <div class="ht-lp-wrap ht-lp-faq-wrap">
                <div class="ht-lp-head">
                    <span class="ht-lp-eyebrow">FAQ</span>
                    <h2>Frequently Asked Questions</h2>
                    <p>Quick answers about <?php echo esc_html($title); ?>. Contact us if you need anything else.</p>
                </div>

                <?php if ($faqs): ?>
                    <div class="ht-lp-faqs">
                        <?php foreach ($faqs as $faq): ?>
                            <details class="ht-lp-faq">
                                <summary><?php echo esc_html($faq['q']); ?></summary>
                                <div><?php echo wpautop(wp_kses_post($faq['a'])); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                            </details>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="enquire" class="ht-lp-section ht-lp-enquire">
            <div class="ht-lp-wrap ht-lp-enquire-grid">
                <div class="ht-lp-enquire-copy">
                    <span class="ht-lp-eyebrow">Get The Best Quote</span>
                    <h2>Interested in <?php echo esc_html($title); ?>?</h2>
                    <p>Get the latest price list, floor plans, availability, and exclusive offers. Our team will help you shortlist the right home and schedule a site visit.</p>
                    <ul class="ht-lp-checks">
                        <li>Current price list and payment plans</li>
                        <li>Floor-wise availability and offers</li>
                        <li>Site visit assistance and project updates</li>
                    </ul>
                    <div class="ht-lp-actions">
                        <a href="<?php echo esc_url($phone_href); ?>" class="ht-lp-btn ht-lp-btn-primary">Call <?php echo esc_html($phone_display); ?></a>
                        <a href="<?php echo esc_url($whatsapp_href); ?>" class="ht-lp-btn ht-lp-btn-whatsapp" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                    </div>
                </div>

                <div class="ht-lp-form-card ht-lp-form-card-footer">
                    <p class="ht-lp-form-kicker">Get The Best Quote</p>
                    <h2>Request a Call Back</h2>
                    <?php ht_lp_lead_form($id, 'footer', $contact_status); ?>
                </div>
            </div>
        </section>

        <section class="ht-lp-disclaimer-section">
            <div class="ht-lp-wrap">
                <h2>Disclaimer</h2>
                <p><?php echo nl2br(esc_html($landing_disclaimer)); ?></p>
            </div>
        </section>
    </main>

    <div class="ht-lp-sticky-cta" aria-label="Quick actions">
        <a href="<?php echo esc_url($phone_href); ?>" class="ht-lp-sticky-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2Z"/></svg>
            Call
        </a>
        <a href="#floor-plans" class="ht-lp-sticky-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
            Floor Plan
        </a>
        <?php if ($brochure_url): ?>
            <a href="<?php echo esc_url($brochure_url); ?>" class="ht-lp-sticky-btn" target="_blank" rel="noopener noreferrer">
        <?php else: ?>
            <a href="#enquire" class="ht-lp-sticky-btn">
        <?php endif; ?>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M5 21h14"/></svg>
            Brochure
        </a>
    </div>

    <div class="ht-lp-lightbox" id="htLpLightbox" aria-hidden="true">
        <button type="button" class="ht-lp-lightbox-close" aria-label="Close image">&times;</button>
        <img src="" alt="">
    </div>

    <?php
endwhile;

get_footer();
