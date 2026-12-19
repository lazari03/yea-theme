<?php
/**
 * Title: YEA Testimonial Card
 * Slug: yea-theme/testimonial-card
 * Categories: yea
 * Inserter: yes
 * Description: Premium testimonial card with editable portrait, quote, name, and role.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"className":"testimonial-card-premium","layout":{"type":"default"}} -->
<div class="wp-block-group testimonial-card-premium">
  <!-- wp:paragraph {"className":"yea-component-kicker"} -->
  <p class="yea-component-kicker">YEA Testimonial</p>
  <!-- /wp:paragraph -->

  <!-- wp:quote {"className":"is-style-yea-testimonial"} -->
  <blockquote class="wp-block-quote is-style-yea-testimonial"><!-- wp:paragraph -->
  <p>YEA made the leap from idea to action feel real. I found people who challenged me, supported me, and helped me build with more confidence.</p>
  <!-- /wp:paragraph --></blockquote>
  <!-- /wp:quote -->

  <!-- wp:group {"className":"testimonial-meta","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
  <div class="wp-block-group testimonial-meta">
    <!-- wp:image {"width":"64px","height":"64px","sizeSlug":"thumbnail","linkDestination":"none"} -->
    <figure class="wp-block-image size-thumbnail is-resized"><img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&amp;fit=crop&amp;w=200&amp;q=80" alt="Testimonial portrait" style="width:64px;height:64px"/></figure>
    <!-- /wp:image -->

    <!-- wp:group {"layout":{"type":"default"}} -->
    <div class="wp-block-group">
      <!-- wp:heading {"level":3,"fontSize":"medium"} -->
      <h3 class="wp-block-heading has-medium-font-size">Elira Hoxha</h3>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"className":"testimonial-role"} -->
      <p class="testimonial-role">Program alumna and youth founder</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</div>
<!-- /wp:group -->
