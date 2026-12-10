<?php
if (!defined('ABSPATH')) {
    require_once 'C:/xampp/htdocs/realEstate/wp-load.php';
}

$raw = $wpdb->get_var("SELECT meta_value FROM wp_postmeta WHERE post_id=7 AND meta_key='_elementor_data'");
$data = json_decode($raw, true);
if (!is_array($data)) { echo "bad json\n"; exit(1); }

function ht_walk2($els, $depth) {
    foreach ($els as $el) {
        $id = $el['id'] ?? '?';
        $type = $el['elType'] ?? '?';
        $wt = isset($el['widgetType']) ? '/' . $el['widgetType'] : '';
        $cls = $el['settings']['css_classes'] ?? $el['settings']['_css_classes'] ?? '';
        $cls = $cls ? " [$cls]" : '';
        $extra = '';
        if (isset($el['settings']['shortcode'])) $extra = ' SHORTCODE=' . $el['settings']['shortcode'];
        if (isset($el['settings']['title'])) $extra .= ' title="' . mb_substr(strip_tags($el['settings']['title']), 0, 50) . '"';
        echo str_repeat('  ', $depth) . "- $id $type$wt$cls$extra\n";
        if (!empty($el['elements'])) ht_walk2($el['elements'], $depth + 1);
    }
}
echo "== HOME PAGE STRUCTURE ==\n";
ht_walk2($data, 0);

echo "\n== PROPERTIES: display meta ==\n";
$rows = $wpdb->get_results("SELECT p.ID, p.post_title,
    MAX(CASE WHEN m1.meta_key='apartment_display' THEN m1.meta_value END) AS display,
    MAX(CASE WHEN m2.meta_key='featured' THEN m2.meta_value END) AS featured
    FROM wp_posts p
    LEFT JOIN wp_postmeta m1 ON m1.post_id=p.ID
    LEFT JOIN wp_postmeta m2 ON m2.post_id=p.ID
    WHERE p.post_type='property' AND p.post_status='publish'
    GROUP BY p.ID ORDER BY p.ID");
foreach ($rows as $r) {
    echo "[{$r->ID}] display=" . ($r->display ?: '-') . " featured=" . ($r->featured ?: '-') . " | {$r->post_title}\n";
}
echo "total=" . count($rows) . "\n";
exit;
