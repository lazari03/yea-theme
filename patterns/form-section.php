<?php
/**
 * Title: YEA Form Section
 * Slug: yea-theme/form-section
 * Categories: yea
 * Inserter: yes
 * Description: Two-column form section built for WPForms, Contact Form 7, and other embeds.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","className":"section","layout":{"type":"default"}} -->
<section class="wp-block-group section">
  <!-- wp:group {"className":"container","layout":{"type":"default"}} -->
  <div class="wp-block-group container">
    <!-- wp:group {"className":"form-section-grid","layout":{"type":"default"}} -->
    <div class="wp-block-group form-section-grid">
      <!-- wp:group {"className":"form-section-copy","layout":{"type":"default"}} -->
      <div class="wp-block-group form-section-copy">
        <!-- wp:paragraph {"className":"yea-component-kicker"} -->
        <p class="yea-component-kicker">YEA Form Section</p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading">Pair a clean form with the right context and trust signals.</h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p>This component works for contact, volunteer signup, donor interest, program applications, event registration, or partner outreach pages.</p>
        <!-- /wp:paragraph -->

        <!-- wp:list {"className":"form-trust-list"} -->
        <ul class="form-trust-list">
          <li>Works with WPForms and Contact Form 7</li>
          <li>Use this side for privacy, expectations, or response timing</li>
          <li>Swap the placeholder with any form block or shortcode</li>
        </ul>
        <!-- /wp:list -->
      </div>
      <!-- /wp:group -->

      <!-- wp:group {"className":"form-section-shell","layout":{"type":"default"}} -->
      <div class="wp-block-group form-section-shell">
        <!-- wp:heading {"level":3} -->
        <h3 class="wp-block-heading">Insert your form here</h3>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p>Use a plugin block, a shortcode block, or any custom embed. The theme already styles WPForms and Contact Form 7 to match the YEA design system.</p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"form-placeholder","layout":{"type":"default"}} -->
        <div class="wp-block-group form-placeholder">
          <!-- wp:paragraph -->
          <p>Replace this placeholder with your form block.</p>
          <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</section>
<!-- /wp:group -->
