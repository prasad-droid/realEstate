<?php
/**
 * Header for mobile only (<= 1024px)
 * Logo left, hamburger menu toggle right — opens offcanvas navigation.
 */
if (!defined('ABSPATH')) { exit; }

$call_number = '+918657467421';
$call_url = 'tel:' . $call_number;
?>
<header class="ht-header ht-header-mobile" role="banner">
  <div class="ht-header-inner">
    <!-- Logo -->
    <div class="ht-logo">
      <a href="<?php echo esc_url(home_url('/')); ?>">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/images/logo.png')); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="61" height="38">
      </a>
    </div>

    <!-- Mobile Hamburger Toggle -->
    <button class="elementor-menu-toggle ht-mobile-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="htMobileNav">
      <span class="ht-toggle-bar"></span>
      <span class="ht-toggle-bar"></span>
      <span class="ht-toggle-bar"></span>
    </button>
  </div>

  <!-- Mobile Offcanvas Navigation -->
  <nav id="htMobileNav" class="ht-nav-mobile-offcanvas" role="navigation" aria-label="Mobile navigation" hidden>
    <button class="ht-mobile-close" type="button" aria-label="Close menu">&times;</button>
    <ul class="ht-mobile-menu">
      <?php
      echo wp_nav_menu([
        'theme_location' => 'menu-1',
        'container' => false,
        'items_wrap' => '%3$s',
        'depth' => 1,
        'echo' => true,
      ]);
      ?>
      <li class="menu-item"><a href="<?php echo esc_url(home_url('/emi-calculator/')); ?>">EMI Calculator</a></li>
      <li class="menu-item"><a href="<?php echo esc_url(home_url('/home-loan/')); ?>">Home Loan</a></li>
    </ul>
    <div class="ht-mobile-cta">
      <a href="<?php echo esc_url($call_url); ?>" class="ht-cta-btn ht-cta-btn-mobile"><?php _e('Call Now', 'hometogether'); ?></a>
    </div>
  </nav>
</header>
