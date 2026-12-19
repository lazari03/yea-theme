<?php
/**
 * Title: Contact Details Grid
 * Slug: yea-theme/contact-details
 * Categories: yea
 * Inserter: yes
 * Description: Contact information cards and a simple contact-form placeholder panel.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"className":"contact-layout","layout":{"type":"default"}} -->
<div class="wp-block-group contact-layout">
  <!-- wp:group {"className":"contact-details","layout":{"type":"default"}} -->
  <div class="wp-block-group contact-details">
    <!-- wp:group {"className":"contact-card","layout":{"type":"default"}} -->
    <div class="wp-block-group contact-card">
      <!-- wp:heading {"level":3} -->
      <h3 class="wp-block-heading">Email</h3>
      <!-- /wp:heading -->
      <!-- wp:paragraph -->
      <p><a href="mailto:hello@yea.al">hello@yea.al</a></p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"contact-card","layout":{"type":"default"}} -->
    <div class="wp-block-group contact-card">
      <!-- wp:heading {"level":3} -->
      <h3 class="wp-block-heading">Phone</h3>
      <!-- /wp:heading -->
      <!-- wp:paragraph -->
      <p><a href="tel:+355000000000">+355 00 000 0000</a></p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"contact-card","layout":{"type":"default"}} -->
    <div class="wp-block-group contact-card">
      <!-- wp:heading {"level":3} -->
      <h3 class="wp-block-heading">Location</h3>
      <!-- /wp:heading -->
      <!-- wp:paragraph -->
      <p>Tirana, Albania</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"contact-card","layout":{"type":"default"}} -->
    <div class="wp-block-group contact-card">
      <!-- wp:heading {"level":3} -->
      <h3 class="wp-block-heading">Hours</h3>
      <!-- /wp:heading -->
      <!-- wp:paragraph -->
      <p>Monday to Friday, 09:00 to 17:00</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->

  <!-- wp:group {"className":"contact-form-shell","layout":{"type":"default"}} -->
  <div class="wp-block-group contact-form-shell">
    <!-- wp:heading {"level":3} -->
    <h3 class="wp-block-heading">Send us a message</h3>
    <!-- /wp:heading -->
    <!-- wp:paragraph -->
    <p>Insert your preferred contact form block or shortcode here. This area is meant for WPForms, Gravity Forms, Contact Form 7, or a custom embed.</p>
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
