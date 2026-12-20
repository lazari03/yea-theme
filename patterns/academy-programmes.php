<?php
/**
 * Title: YEA Academy programmes
 * Slug: yea-theme/academy-programmes
 * Categories: yea
 * Inserter: yes
 * Description: Public catalogue of Academy programmes as image cards. Place it on the Academy page under the sign-in card, or on any page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","className":"yea-academy-catalogue","layout":{"type":"default"}} -->
<section class="wp-block-group yea-academy-catalogue">
  <!-- wp:group {"className":"yea-academy-catalogue-head","layout":{"type":"default"}} -->
  <div class="wp-block-group yea-academy-catalogue-head">
    <!-- wp:heading {"level":2} -->
    <h2 class="wp-block-heading">Open programmes</h2>
    <!-- /wp:heading -->
    <!-- wp:paragraph -->
    <p>Free programmes for young people in Albania. Pick one, check the dates and apply.</p>
    <!-- /wp:paragraph -->
  </div>
  <!-- /wp:group -->
  <!-- wp:group {"className":"yea-programme-grid","layout":{"type":"default"}} -->
  <div class="wp-block-group yea-programme-grid">
    <!-- wp:group {"className":"yea-programme-card","layout":{"type":"default"}} -->
    <div class="wp-block-group yea-programme-card">
      <!-- wp:image {"sizeSlug":"large","className":"yea-programme-card-media"} -->
      <figure class="wp-block-image size-large yea-programme-card-media"><img src="" alt=""/></figure>
      <!-- /wp:image -->
      <!-- wp:paragraph {"className":"yea-programme-card-meta"} -->
      <p class="yea-programme-card-meta">Tech · Start date</p>
      <!-- /wp:paragraph -->
      <!-- wp:heading {"level":3} -->
      <h3 class="wp-block-heading"><a href="/en/yea-codeacademy/">YEA! CodeAcademy</a></h3>
      <!-- /wp:heading -->
      <!-- wp:paragraph -->
      <p>Programming, Git and GitHub, and building real projects in a team.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
    <!-- wp:group {"className":"yea-programme-card","layout":{"type":"default"}} -->
    <div class="wp-block-group yea-programme-card">
      <!-- wp:image {"sizeSlug":"large","className":"yea-programme-card-media"} -->
      <figure class="wp-block-image size-large yea-programme-card-media"><img src="" alt=""/></figure>
      <!-- /wp:image -->
      <!-- wp:paragraph {"className":"yea-programme-card-meta"} -->
      <p class="yea-programme-card-meta">Entrepreneurship · Start date</p>
      <!-- /wp:paragraph -->
      <!-- wp:heading {"level":3} -->
      <h3 class="wp-block-heading"><a href="/en/slem-academy-2/">SLEM Academy</a></h3>
      <!-- /wp:heading -->
      <!-- wp:paragraph -->
      <p>Leadership and entrepreneurship skills for secondary school students.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
    <!-- wp:group {"className":"yea-programme-card","layout":{"type":"default"}} -->
    <div class="wp-block-group yea-programme-card">
      <!-- wp:image {"sizeSlug":"large","className":"yea-programme-card-media"} -->
      <figure class="wp-block-image size-large yea-programme-card-media"><img src="" alt=""/></figure>
      <!-- /wp:image -->
      <!-- wp:paragraph {"className":"yea-programme-card-meta"} -->
      <p class="yea-programme-card-meta">Area · Start date</p>
      <!-- /wp:paragraph -->
      <!-- wp:heading {"level":3} -->
      <h3 class="wp-block-heading"><a href="#">Programme name</a></h3>
      <!-- /wp:heading -->
      <!-- wp:paragraph -->
      <p>One sentence on what students do and get.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</section>
<!-- /wp:group -->
