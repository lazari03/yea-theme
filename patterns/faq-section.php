<?php
/**
 * Title: YEA FAQ
 * Slug: yea-theme/faq-section
 * Categories: yea
 * Inserter: yes
 * Description: FAQ grid using the YEA accordion style on native Gutenberg details blocks.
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
        <!-- wp:paragraph {"className":"yea-component-kicker"} -->
        <p class="yea-component-kicker">YEA FAQ</p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading">Give visitors answers before they have to ask.</h2>
        <!-- /wp:heading -->
      </div>
      <!-- /wp:group -->

      <!-- wp:paragraph -->
      <p>Use this for application questions, donor explanations, event details, or partner onboarding. Every item stays editable as a normal Gutenberg block.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"faq-grid","layout":{"type":"default"}} -->
    <div class="wp-block-group faq-grid">
      <!-- wp:details {"className":"is-style-yea-accordion"} -->
      <details class="wp-block-details is-style-yea-accordion"><summary>How do students join YEA activities?</summary><!-- wp:paragraph -->
      <p>Replace this with your actual sign-up flow, eligibility, or program application process.</p>
      <!-- /wp:paragraph --></details>
      <!-- /wp:details -->

      <!-- wp:details {"className":"is-style-yea-accordion"} -->
      <details class="wp-block-details is-style-yea-accordion"><summary>Can schools partner with YEA directly?</summary><!-- wp:paragraph -->
      <p>Explain how institutions collaborate, what support YEA provides, and how school partnerships are structured.</p>
      <!-- /wp:paragraph --></details>
      <!-- /wp:details -->

      <!-- wp:details {"className":"is-style-yea-accordion"} -->
      <details class="wp-block-details is-style-yea-accordion"><summary>Do donors receive reports and impact summaries?</summary><!-- wp:paragraph -->
      <p>Use this space for your reporting rhythm, transparency standards, and the type of updates funders receive.</p>
      <!-- /wp:paragraph --></details>
      <!-- /wp:details -->

      <!-- wp:details {"className":"is-style-yea-accordion"} -->
      <details class="wp-block-details is-style-yea-accordion"><summary>Can this section be used outside the homepage?</summary><!-- wp:paragraph -->
      <p>Yes. Insert this component on About, Programs, Contact, Donors, or campaign pages and edit it like any other block pattern.</p>
      <!-- /wp:paragraph --></details>
      <!-- /wp:details -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</section>
<!-- /wp:group -->
