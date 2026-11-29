<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Keeps the WordPress editor in sync with the field names used by the old
 * "Add Property" form, so properties created here behave like imported ones.
 */
add_action('acf/save_post', function ($post_id) {
    if (!is_numeric($post_id) || get_post_type($post_id) !== 'property') return;
    if (!function_exists('get_field')) return;

    // Description 2 -> append to the post content once, like the old importer did.
    $extra = trim((string) get_field('description2', $post_id));
    if ($extra !== '') {
        $post = get_post($post_id);
        $content = (string) $post->post_content;
        if (strpos($content, $extra) === false) {
            global $wpdb;
            $wpdb->update($wpdb->posts, [
                'post_content' => $content === '' ? $extra : $content . "\n\n" . $extra,
            ], ['ID' => $post_id]);
            clean_post_cache($post_id);
        }
    }

    // SEO fields -> the meta keys used by the old site / importer.
    $seo_desc = trim((string) get_field('seo_description', $post_id));
    $seo_kw   = trim((string) get_field('seo_keywords', $post_id));
    if ($seo_desc !== '') update_post_meta($post_id, '_yoast_wpseo_metadesc', $seo_desc);
    if ($seo_kw !== '')   update_post_meta($post_id, '_yoast_wpseo_focuskw', $seo_kw);

    // BHK rows -> summary meta used by cards, filters and the details shortcode.
    $rows = get_field('bhk_details', $post_id);
    if (is_array($rows) && $rows) {
        $beds = [];
        $price = '';
        $carpet = '';
        foreach ($rows as $row) {
            $n = intval(preg_replace('/[^0-9]/', '', (string) ($row['bhk'] ?? '')));
            if ($n) $beds[] = $n;

            $pr = trim((string) ($row['price_range'] ?? ''));
            if ($pr !== '' && $price === '' && stripos($pr, 'request') === false) $price = $pr;

            $ca = trim((string) ($row['carpet_area'] ?? ''));
            if ($ca !== '' && $carpet === '' && stripos($ca, 'request') === false) $carpet = $ca;
        }
        if ($beds)   update_post_meta($post_id, 'bedrooms', max($beds));
        if ($price !== '')  update_post_meta($post_id, 'price_display', $price);
        if ($carpet !== '') update_post_meta($post_id, 'carpet_area', $carpet);

        if ($price !== '') {
            $num = 0;
            if (preg_match('/([0-9]+(?:\.[0-9]+)?)\s*(cr|crore)/i', $price, $m)) {
                $num = floatval($m[1]) * 10000000;
            } elseif (preg_match('/([0-9]+(?:\.[0-9]+)?)\s*(lac|lakh|l)\b/i', $price, $m)) {
                $num = floatval($m[1]) * 100000;
            }
            if ($num > 0) update_post_meta($post_id, 'price', $num);
        }
    }
}, 20);
