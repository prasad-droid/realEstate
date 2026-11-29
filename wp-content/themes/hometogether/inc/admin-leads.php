<?php
if (!defined('ABSPATH')) { exit; }

function ht_leads_table() {
    global $wpdb;
    return $wpdb->prefix . 'ht_leads';
}

add_action('init', function () {
    global $wpdb;
    $table = ht_leads_table();
    $wpdb->query("CREATE TABLE IF NOT EXISTS $table (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(190),
        email VARCHAR(190),
        phone VARCHAR(50),
        message TEXT,
        project_name VARCHAR(190),
        developer_name VARCHAR(190),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
});

add_action('admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=property',
        'Enquiries',
        'Enquiries',
        'manage_options',
        'ht-leads',
        'ht_leads_page'
    );
});

// CSV download is handled before admin headers are sent.
add_action('admin_init', function () {
    if (empty($_GET['page']) || $_GET['page'] !== 'ht-leads' || empty($_GET['ht_export'])) return;
    if (!current_user_can('manage_options')) return;
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'ht_export_leads')) return;

    global $wpdb;
    $rows = $wpdb->get_results("SELECT * FROM " . ht_leads_table() . " ORDER BY created_at DESC", ARRAY_A);

    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="homestogether-enquiries-' . gmdate('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Date', 'Name', 'Email', 'Phone', 'Project', 'Developer', 'Message']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['created_at'], $r['name'], $r['email'], $r['phone'], $r['project_name'], $r['developer_name'], $r['message']]);
    }
    fclose($out);
    exit;
});

function ht_leads_page() {
    global $wpdb;
    $table = ht_leads_table();

    if (!empty($_GET['ht_delete']) && isset($_GET['_wpnonce'])
        && wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'ht_delete_lead')) {
        $wpdb->delete($table, ['id' => intval($_GET['ht_delete'])], ['%d']);
        echo '<div class="notice notice-success"><p>Enquiry deleted.</p></div>';
    }

    $search = isset($_GET['ht_search']) ? sanitize_text_field(wp_unslash($_GET['ht_search'])) : '';
    $where = '';
    $args = [];
    if ($search !== '') {
        $like = '%' . $wpdb->esc_like($search) . '%';
        $where = "WHERE name LIKE %s OR email LIKE %s OR phone LIKE %s OR project_name LIKE %s";
        $args = [$like, $like, $like, $like];
    }
    $sql = "SELECT * FROM $table $where ORDER BY created_at DESC";
    $rows = $args ? $wpdb->get_results($wpdb->prepare($sql, $args), ARRAY_A) : $wpdb->get_results($sql, ARRAY_A);
    $total = (int) $wpdb->get_var("SELECT COUNT(*) FROM $table");
    ?>
    <div class="wrap">
        <h1>Enquiries</h1>
        <p>All submissions from the popup and the Contact Us form are saved here. A copy is also emailed to <?php echo esc_html(get_option('admin_email')); ?>.</p>

        <form method="get" style="margin:14px 0;">
            <input type="hidden" name="page" value="ht-leads">
            <input type="search" name="ht_search" value="<?php echo esc_attr($search); ?>" placeholder="Search name, email, phone or project">
            <button class="button">Search</button>
            <a class="button" href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=ht-leads&ht_export=1'), 'ht_export_leads')); ?>">Download CSV</a>
        </form>

        <table class="widefat striped">
            <thead>
                <tr>
                    <th style="width:140px;">Date</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Project</th>
                    <th>Developer</th>
                    <th>Message</th>
                    <th style="width:70px;">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="8">No enquiries yet. Total saved: <?php echo esc_html($total); ?>.</td></tr>
            <?php else: foreach ($rows as $r): ?>
                <tr>
                    <td><?php echo esc_html($r['created_at']); ?></td>
                    <td><?php echo esc_html($r['name']); ?></td>
                    <td><a href="mailto:<?php echo esc_attr($r['email']); ?>"><?php echo esc_html($r['email']); ?></a></td>
                    <td><?php echo esc_html($r['phone']); ?></td>
                    <td><?php echo esc_html($r['project_name']); ?></td>
                    <td><?php echo esc_html($r['developer_name']); ?></td>
                    <td><?php echo esc_html(wp_trim_words($r['message'], 30)); ?></td>
                    <td><a class="button-link deletelink" href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=ht-leads&ht_delete=' . intval($r['id'])), 'ht_delete_lead')); ?>" onclick="return confirm('Delete this enquiry?');">Delete</a></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
        <p><small>Total saved: <?php echo esc_html($total); ?></small></p>
    </div>
    <?php
}
