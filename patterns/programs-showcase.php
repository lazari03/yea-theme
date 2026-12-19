<?php
/**
 * Title: Programs Showcase
 * Slug: yea-theme/programs-showcase
 * Categories: yea
 * Inserter: yes
 * Description: Three program cards matching the homepage program section.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","anchor":"programs","className":"section","layout":{"type":"default"}} -->
<section id="programs" class="wp-block-group section">
  <!-- wp:group {"className":"container","layout":{"type":"default"}} -->
  <div class="wp-block-group container">
    <!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
    <div class="wp-block-group section-head">
      <!-- wp:group {"layout":{"type":"default"}} -->
      <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading">Programs people actually want to join.</h2>
        <!-- /wp:heading -->
      </div>
      <!-- /wp:group -->

      <!-- wp:paragraph -->
      <p>These cards should drive action. Keep them simple, visual, and outcome-based.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"program-grid","layout":{"type":"default"}} -->
    <div class="wp-block-group program-grid">
      <!-- wp:cover {"url":"https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1200&q=80","dimRatio":50,"minHeight":310,"minHeightUnit":"px","className":"program-card program-card--linked"} -->
      <div class="wp-block-cover program-card program-card--linked" style="min-height:310px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-50 has-background-dim"></span><img class="wp-block-cover__image-background" alt="Startup workshop" src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&amp;fit=crop&amp;w=1200&amp;q=80" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
        <!-- wp:paragraph {"className":"tag"} -->
        <p class="tag">Startup mindset</p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":3} -->
        <h3 class="wp-block-heading"><a href="/yea-after-school/">Build and launch ideas</a></h3>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p>Workshops, entrepreneurial thinking, and real project execution for ambitious young people.</p>
        <!-- /wp:paragraph -->
      </div></div>
      <!-- /wp:cover -->

      <!-- wp:cover {"url":"https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80","dimRatio":50,"minHeight":310,"minHeightUnit":"px","className":"program-card program-card--linked"} -->
      <div class="wp-block-cover program-card program-card--linked" style="min-height:310px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-50 has-background-dim"></span><img class="wp-block-cover__image-background" alt="Exchange program" src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&amp;fit=crop&amp;w=1200&amp;q=80" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
        <!-- wp:paragraph {"className":"tag"} -->
        <p class="tag">European exposure</p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":3} -->
        <h3 class="wp-block-heading"><a href="/erasmusplus/">Erasmus+ and exchanges</a></h3>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p>Open doors beyond Albania through mobility, collaboration, and cross-border learning.</p>
        <!-- /wp:paragraph -->
      </div></div>
      <!-- /wp:cover -->

      <!-- wp:cover {"url":"https://images.unsplash.com/photo-1515169067868-5387ec356754?auto=format&fit=crop&w=1200&q=80","dimRatio":50,"minHeight":310,"minHeightUnit":"px","className":"program-card program-card--linked"} -->
      <div class="wp-block-cover program-card program-card--linked" style="min-height:310px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-50 has-background-dim"></span><img class="wp-block-cover__image-background" alt="Awards and competitions" src="https://images.unsplash.com/photo-1515169067868-5387ec356754?auto=format&amp;fit=crop&amp;w=1200&amp;q=80" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
        <!-- wp:paragraph {"className":"tag"} -->
        <p class="tag">Recognition</p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":3} -->
        <h3 class="wp-block-heading"><a href="/awards/">Challenges and awards</a></h3>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p>Competitions and public-stage moments that turn participation into momentum.</p>
        <!-- /wp:paragraph -->
      </div></div>
      <!-- /wp:cover -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</section>
<!-- /wp:group -->
