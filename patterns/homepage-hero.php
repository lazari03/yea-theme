<?php
/**
 * Title: Homepage Hero
 * Slug: yea-theme/homepage-hero
 * Categories: yea
 * Inserter: yes
 * Description: A hero section matching the YEA homepage style.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","className":"hero","layout":{"type":"default"}} -->
<section class="wp-block-group hero">
  <!-- wp:columns {"className":"container hero-grid hero-columns"} -->
  <div class="wp-block-columns container hero-grid hero-columns">
    <!-- wp:column {"width":"52%","className":"hero-copy-column"} -->
    <div class="wp-block-column hero-copy-column" style="flex-basis:52%">
      <!-- wp:group {"className":"hero-content","layout":{"type":"default"}} -->
      <div class="wp-block-group hero-content">
        <!-- wp:paragraph {"className":"eyebrow"} -->
        <p class="eyebrow">Young entrepreneurs across Albania</p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":1} -->
        <h1 class="wp-block-heading">Belong to something ambitious.</h1>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p>YEA is where students, founders, schools, and partners come together to build ideas, grow skills, launch initiatives, and create visible impact across Albania.</p>
        <!-- /wp:paragraph -->

        <!-- wp:buttons {"className":"hero-actions"} -->
        <div class="wp-block-buttons hero-actions">
          <!-- wp:button -->
          <div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#join">Join the Community</a></div>
          <!-- /wp:button -->

          <!-- wp:button {"className":"is-style-outline"} -->
          <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#impact">See Our Impact</a></div>
          <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->

        <!-- wp:group {"className":"mini-proof","layout":{"type":"default"}} -->
        <div class="wp-block-group mini-proof">
          <!-- wp:group {"layout":{"type":"default"}} -->
          <div class="wp-block-group">
            <!-- wp:paragraph -->
            <p><strong>700+</strong> young people engaged</p>
            <!-- /wp:paragraph -->
          </div>
          <!-- /wp:group -->

          <!-- wp:group {"layout":{"type":"default"}} -->
          <div class="wp-block-group">
            <!-- wp:paragraph -->
            <p><strong>25+</strong> schools &amp; partners</p>
            <!-- /wp:paragraph -->
          </div>
          <!-- /wp:group -->

          <!-- wp:group {"layout":{"type":"default"}} -->
          <div class="wp-block-group">
            <!-- wp:paragraph -->
            <p><strong>EU-backed</strong> programs &amp; visibility</p>
            <!-- /wp:paragraph -->
          </div>
          <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"width":"48%","className":"hero-visual-column"} -->
    <div class="wp-block-column hero-visual-column" style="flex-basis:48%">
      <!-- wp:group {"className":"hero-visual","layout":{"type":"default"}} -->
      <div class="wp-block-group hero-visual">
        <!-- wp:group {"className":"hero-badge","layout":{"type":"default"}} -->
        <div class="wp-block-group hero-badge">
          <!-- wp:heading {"level":3} -->
          <h3 class="wp-block-heading">Community first</h3>
          <!-- /wp:heading -->

          <!-- wp:paragraph -->
          <p>Warm enough for students. Serious enough for institutions.</p>
          <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hero-card-lg"} -->
        <figure class="wp-block-image size-full hero-card-lg"><img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&amp;fit=crop&amp;w=1200&amp;q=80" alt="Students working together"/></figure>
        <!-- /wp:image -->

        <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hero-card-sm"} -->
        <figure class="wp-block-image size-full hero-card-sm"><img src="https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&amp;fit=crop&amp;w=900&amp;q=80" alt="Students presenting an idea"/></figure>
        <!-- /wp:image -->

        <!-- wp:group {"className":"floating-chip","layout":{"type":"default"}} -->
        <div class="wp-block-group floating-chip">
          <!-- wp:paragraph -->
          <p>Trusted by schools, partners, and donors</p>
          <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->
  </div>
  <!-- /wp:columns -->
</section>
<!-- /wp:group -->
