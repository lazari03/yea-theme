<?php
/**
 * Title: Page Starter
 * Slug: yea-theme/page-starter
 * Categories: yea-pages, yea
 * Inserter: yes
 * Description: A flexible starter layout for standard internal pages.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","className":"section","layout":{"type":"default"}} -->
<section class="wp-block-group section">
  <!-- wp:group {"className":"container","layout":{"type":"default"}} -->
  <div class="wp-block-group container">
    <!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
    <div class="wp-block-group section-head">
      <!-- wp:group {"layout":{"type":"default"}} -->
      <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading">Build this page section by section.</h2>
        <!-- /wp:heading -->
      </div>
      <!-- /wp:group -->

      <!-- wp:paragraph -->
      <p>Use this starter for About, Programs, Donors, Partners, or campaign pages, then replace every block with your real content.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:columns {"className":"page-starter-columns"} -->
    <div class="wp-block-columns page-starter-columns">
      <!-- wp:column -->
      <div class="wp-block-column">
        <!-- wp:paragraph -->
        <p>Add your main narrative here. Explain what the page is about, who it is for, and what action you want the visitor to take.</p>
        <!-- /wp:paragraph -->

        <!-- wp:list -->
        <ul>
          <li>Introduce the page goal clearly</li>
          <li>Add supporting details or proof points</li>
          <li>Link to relevant programs, reports, or forms</li>
        </ul>
        <!-- /wp:list -->
      </div>
      <!-- /wp:column -->

      <!-- wp:column -->
      <div class="wp-block-column">
        <!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
        <figure class="wp-block-image size-large"><img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&amp;fit=crop&amp;w=1200&amp;q=80" alt="Replace with your page image"/></figure>
        <!-- /wp:image -->
      </div>
      <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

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
</section>
<!-- /wp:group -->
