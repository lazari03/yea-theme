<?php
/**
 * Title: YEA CTA Banner
 * Slug: yea-theme/cta-banner
 * Categories: yea
 * Inserter: yes
 * Description: Premium CTA banner with editable actions and supporting badges.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","className":"section","layout":{"type":"default"}} -->
<section class="wp-block-group section">
  <!-- wp:group {"className":"container","layout":{"type":"default"}} -->
  <div class="wp-block-group container">
    <!-- wp:group {"className":"cta-band cta-banner-premium","layout":{"type":"default"}} -->
    <div class="wp-block-group cta-band cta-banner-premium">
      <!-- wp:group {"layout":{"type":"default"}} -->
      <div class="wp-block-group">
        <!-- wp:paragraph {"className":"yea-component-kicker"} -->
        <p class="yea-component-kicker">YEA CTA Banner</p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading">Move visitors toward one clear next step.</h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p>Use this at the end of program pages, donor pages, applications, reports, or campaign landing pages to keep momentum high.</p>
        <!-- /wp:paragraph -->
      </div>
      <!-- /wp:group -->

      <!-- wp:group {"className":"cta-badge-row","layout":{"type":"flex","flexWrap":"wrap"}} -->
      <div class="wp-block-group cta-badge-row">
        <!-- wp:paragraph -->
        <p>Community-led</p>
        <!-- /wp:paragraph -->

        <!-- wp:paragraph -->
        <p>Institution-ready</p>
        <!-- /wp:paragraph -->

        <!-- wp:paragraph -->
        <p>Built for Gutenberg</p>
        <!-- /wp:paragraph -->
      </div>
      <!-- /wp:group -->

      <!-- wp:buttons -->
      <div class="wp-block-buttons">
        <!-- wp:button -->
        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Primary action</a></div>
        <!-- /wp:button -->

        <!-- wp:button {"className":"is-style-outline"} -->
        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">Secondary action</a></div>
        <!-- /wp:button -->
      </div>
      <!-- /wp:buttons -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</section>
<!-- /wp:group -->
