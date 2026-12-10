<?php
/**
 * Header for desktop + tablet (>= 1025px)
 * Logo left, nav links center, CTA button right — single horizontal row.
 */
if (!defined('ABSPATH')) { exit; }

$wa_number = '918657467421';
$call_number = '+918657467421';
$wa_url = 'https://wa.me/' . $wa_number . '?text=' . rawurlencode('Hi, I am interested in HomeTogether apartments. Please share details.');
$call_url = 'tel:' . $call_number;
?>
<header class="ht-header ht-header-desktop-tablet" role="banner">
  <div class="ht-header-inner">
    <!-- Logo -->
    <div class="ht-logo">
      <a href="<?php echo esc_url(home_url('/')); ?>">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/images/logo.png')); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="70" height="44">
      </a>
    </div>

    <!-- Desktop Navigation -->
    <nav class="ht-nav" aria-label="Main navigation">
      <div class="elementor-nav-menu--main">
        <ul class="elementor-nav-menu">
          <?php
          // Use the dedicated desktop menu when one is assigned to that
          // location; otherwise fall back to the theme's primary menu.
          $nav_location = has_nav_menu('desktop-menu') ? 'desktop-menu' : 'menu-1';
          wp_nav_menu([
            'theme_location' => $nav_location,
            'container' => false,
            'items_wrap' => '%3$s',
            'depth' => 1,
          ]);
          ?>
        </ul>
      </div>
    </nav>

    <!-- CTA Button -->
    <div class="ht-header-cta">
      <a href="<?php echo esc_url($call_url); ?>" class="ht-cta-btn">
        <?php _e('Call Now', 'hometogether'); ?>
      </a>
    </div>
  </div>
</header>
