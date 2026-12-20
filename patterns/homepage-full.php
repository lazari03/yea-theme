<?php
/**
 * Title: Homepage Full Layout
 * Slug: yea-theme/homepage-full
 * Categories: yea
 * Inserter: yes
 * Description: Full editable homepage layout for the static front page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"className":"ambient-bg","layout":{"type":"default"}} -->
<div class="wp-block-group ambient-bg"></div>
<!-- /wp:group -->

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
          <!-- wp:paragraph -->
          <p><strong>Community first</strong><br><span>Warm enough for students. Serious enough for institutions.</span></p>
          <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hero-card-lg"} -->
        <figure class="wp-block-image size-full hero-card-lg"><img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&amp;fit=crop&amp;w=1200&amp;q=80" alt="Students working together"></figure>
        <!-- /wp:image -->

        <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hero-card-sm"} -->
        <figure class="wp-block-image size-full hero-card-sm"><img src="https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&amp;fit=crop&amp;w=900&amp;q=80" alt="Students presenting"></figure>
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

<!-- wp:group {"tagName":"section","anchor":"impact","className":"section soft","layout":{"type":"default"}} -->
<section id="impact" class="wp-block-group section soft">
  <!-- wp:group {"className":"container","layout":{"type":"default"}} -->
  <div class="wp-block-group container">
    <!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
    <div class="wp-block-group section-head">
      <!-- wp:group {"layout":{"type":"default"}} -->
      <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading">Visible impact, not vague claims.</h2>
        <!-- /wp:heading -->
      </div>
      <!-- /wp:group -->

      <!-- wp:paragraph -->
      <p>This section is where donors and institutional partners get confidence fast. Use real numbers here, not generic NGO language.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"impact-grid","layout":{"type":"default"}} -->
    <div class="wp-block-group impact-grid">
      <!-- wp:group {"className":"impact-card","layout":{"type":"default"}} -->
      <div class="wp-block-group impact-card">
        <!-- wp:paragraph -->
        <p><strong>780+</strong><span>students trained and involved in programs</span></p>
        <!-- /wp:paragraph -->
      </div>
      <!-- /wp:group -->
      <!-- wp:group {"className":"impact-card","layout":{"type":"default"}} -->
      <div class="wp-block-group impact-card">
        <!-- wp:paragraph -->
        <p><strong>25+</strong><span>schools and ecosystem partners engaged</span></p>
        <!-- /wp:paragraph -->
      </div>
      <!-- /wp:group -->
      <!-- wp:group {"className":"impact-card","layout":{"type":"default"}} -->
      <div class="wp-block-group impact-card">
        <!-- wp:paragraph -->
        <p><strong>100+</strong><span>projects, competitions, and startup ideas activated</span></p>
        <!-- /wp:paragraph -->
      </div>
      <!-- /wp:group -->
      <!-- wp:group {"className":"impact-card","layout":{"type":"default"}} -->
      <div class="wp-block-group impact-card">
        <!-- wp:paragraph -->
        <p><strong>EU</strong><span>supported opportunities, exchanges, and visibility</span></p>
        <!-- /wp:paragraph -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</section>
<!-- /wp:group -->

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

<!-- wp:group {"tagName":"section","anchor":"community","className":"section soft","layout":{"type":"default"}} -->
<section id="community" class="wp-block-group section soft">
  <!-- wp:group {"className":"container","layout":{"type":"default"}} -->
  <div class="wp-block-group container">
    <!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
    <div class="wp-block-group section-head">
      <!-- wp:group {"layout":{"type":"default"}} -->
      <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading">A community that feels real.</h2>
        <!-- /wp:heading -->
      </div>
      <!-- /wp:group -->

      <!-- wp:paragraph -->
      <p>This is the emotional center of the website. Replace stock images with your own event photos.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"community-grid","layout":{"type":"default"}} -->
    <div class="wp-block-group community-grid">
      <!-- wp:group {"className":"mosaic","layout":{"type":"default"}} -->
      <div class="wp-block-group mosaic">
        <!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
        <figure class="wp-block-image size-large"><img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" alt="Community event"/></figure>
        <!-- /wp:image -->
        <!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
        <figure class="wp-block-image size-large"><img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" alt="Students networking"/></figure>
        <!-- /wp:image -->
        <!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
        <figure class="wp-block-image size-large"><img src="https://images.unsplash.com/photo-1529390079861-591de354faf5?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" alt="Team collaboration"/></figure>
        <!-- /wp:image -->
        <!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
        <figure class="wp-block-image size-large"><img src="https://images.unsplash.com/photo-1515165562835-c4c8d3f4cfeb?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" alt="Community portrait"/></figure>
        <!-- /wp:image -->
        <!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
        <figure class="wp-block-image size-large"><img src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" alt="Networking crowd"/></figure>
        <!-- /wp:image -->
        <!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
        <figure class="wp-block-image size-large"><img src="https://images.unsplash.com/photo-1528605248644-14dd04022da1?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" alt="Young professionals"/></figure>
        <!-- /wp:image -->
      </div>
      <!-- /wp:group -->

      <!-- wp:group {"className":"community-copy","layout":{"type":"default"}} -->
      <div class="wp-block-group community-copy">
        <!-- wp:group {"layout":{"type":"default"}} -->
        <div class="wp-block-group">
          <!-- wp:heading {"level":3} -->
          <h3 class="wp-block-heading">Belonging is the product.</h3>
          <!-- /wp:heading -->
          <!-- wp:paragraph -->
          <p>People join because they want skills, but they stay because they find peers, mentors, visibility, and momentum.</p>
          <!-- /wp:paragraph -->

          <!-- wp:group {"className":"community-points","layout":{"type":"default"}} -->
          <div class="wp-block-group community-points">
            <!-- wp:paragraph {"className":"community-point"} -->
            <p class="community-point">Students find ambitious people like themselves</p>
            <!-- /wp:paragraph -->
            <!-- wp:paragraph {"className":"community-point"} -->
            <p class="community-point">Schools see structured, youth-centered impact</p>
            <!-- /wp:paragraph -->
            <!-- wp:paragraph {"className":"community-point"} -->
            <p class="community-point">Partners see credible execution and reach</p>
            <!-- /wp:paragraph -->
          </div>
          <!-- /wp:group -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"quote-card","layout":{"type":"default"}} -->
        <div class="wp-block-group quote-card">
          <!-- wp:paragraph -->
          <p>"YEA gave me the confidence to stop waiting and actually build something."</p>
          <!-- /wp:paragraph -->
          <!-- wp:paragraph -->
          <p><strong>Featured member story</strong></p>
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

<!-- wp:group {"tagName":"section","className":"section","layout":{"type":"default"}} -->
<section class="wp-block-group section">
  <!-- wp:group {"className":"container","layout":{"type":"default"}} -->
  <div class="wp-block-group container">
    <!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
    <div class="wp-block-group section-head">
      <!-- wp:group {"layout":{"type":"default"}} -->
      <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading">Partners and institutional trust.</h2>
        <!-- /wp:heading -->
      </div>
      <!-- /wp:group -->

      <!-- wp:paragraph -->
      <p>Keep this clean. Donors scan logos fast. They do not want visual chaos here.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"logos","layout":{"type":"default"}} -->
    <div class="wp-block-group logos">
      <!-- wp:group {"className":"logo-box","layout":{"type":"constrained"}} -->
      <div class="wp-block-group logo-box"><p>European Union</p></div>
      <!-- /wp:group -->
      <!-- wp:group {"className":"logo-box","layout":{"type":"constrained"}} -->
      <div class="wp-block-group logo-box"><p>Schools</p></div>
      <!-- /wp:group -->
      <!-- wp:group {"className":"logo-box","layout":{"type":"constrained"}} -->
      <div class="wp-block-group logo-box"><p>Municipalities</p></div>
      <!-- /wp:group -->
      <!-- wp:group {"className":"logo-box","layout":{"type":"constrained"}} -->
      <div class="wp-block-group logo-box"><p>Sponsors</p></div>
      <!-- /wp:group -->
      <!-- wp:group {"className":"logo-box","layout":{"type":"constrained"}} -->
      <div class="wp-block-group logo-box"><p>Media Partners</p></div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"transparency","className":"section soft","layout":{"type":"default"}} -->
<section id="transparency" class="wp-block-group section soft">
  <!-- wp:group {"className":"container","layout":{"type":"default"}} -->
  <div class="wp-block-group container">
    <!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
    <div class="wp-block-group section-head">
      <!-- wp:group {"layout":{"type":"default"}} -->
      <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading">Transparency donors can verify.</h2>
        <!-- /wp:heading -->
      </div>
      <!-- /wp:group -->

      <!-- wp:paragraph -->
      <p>Most NGO sites bury this. You should make it visible and easy to scan.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"transparency-grid","layout":{"type":"default"}} -->
    <div class="wp-block-group transparency-grid">
      <!-- wp:group {"className":"report-card","layout":{"type":"default"}} -->
      <div class="wp-block-group report-card">
        <!-- wp:heading {"level":3} -->
        <h3 class="wp-block-heading">Reports and documents</h3>
        <!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p>Add your actual PDFs, annual reports, program overviews, and donor-facing summaries here.</p>
        <!-- /wp:paragraph -->
        <!-- wp:group {"className":"report-list","layout":{"type":"default"}} -->
        <div class="wp-block-group report-list">
          <!-- wp:group {"className":"report-item","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center","flexWrap":"nowrap"}} -->
          <div class="wp-block-group report-item"><p>Annual Report 2025</p><p>PDF</p></div>
          <!-- /wp:group -->
          <!-- wp:group {"className":"report-item","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center","flexWrap":"nowrap"}} -->
          <div class="wp-block-group report-item"><p>Impact Summary</p><p>PDF</p></div>
          <!-- /wp:group -->
          <!-- wp:group {"className":"report-item","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center","flexWrap":"nowrap"}} -->
          <div class="wp-block-group report-item"><p>Programs Overview</p><p>PDF</p></div>
          <!-- /wp:group -->
          <!-- wp:group {"className":"report-item","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center","flexWrap":"nowrap"}} -->
          <div class="wp-block-group report-item"><p>Partnership Deck</p><p>PDF</p></div>
          <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->

      <!-- wp:group {"className":"stats-panel","layout":{"type":"default"}} -->
      <div class="wp-block-group stats-panel">
        <!-- wp:heading {"level":3} -->
        <h3 class="wp-block-heading">Why this layout works</h3>
        <!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p>It balances youth energy with institutional clarity. That is the whole job.</p>
        <!-- /wp:paragraph -->
        <!-- wp:group {"className":"stats-stack","layout":{"type":"default"}} -->
        <div class="wp-block-group stats-stack">
          <!-- wp:group {"className":"stats-row","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center","flexWrap":"nowrap"}} -->
          <div class="wp-block-group stats-row"><p>Community feeling</p><p><strong>High</strong></p></div>
          <!-- /wp:group -->
          <!-- wp:group {"className":"stats-row","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center","flexWrap":"nowrap"}} -->
          <div class="wp-block-group stats-row"><p>Donor confidence</p><p><strong>High</strong></p></div>
          <!-- /wp:group -->
          <!-- wp:group {"className":"stats-row","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center","flexWrap":"nowrap"}} -->
          <div class="wp-block-group stats-row"><p>Content clarity</p><p><strong>Strong</strong></p></div>
          <!-- /wp:group -->
          <!-- wp:group {"className":"stats-row","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center","flexWrap":"nowrap"}} -->
          <div class="wp-block-group stats-row"><p>WordPress fit</p><p><strong>Gutenberg</strong></p></div>
          <!-- /wp:group -->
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

<!-- wp:group {"tagName":"section","anchor":"join","className":"section","layout":{"type":"default"}} -->
<section id="join" class="wp-block-group section">
  <!-- wp:group {"className":"container","layout":{"type":"default"}} -->
  <div class="wp-block-group container">
    <!-- wp:group {"className":"cta-band","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center","flexWrap":"wrap"}} -->
    <div class="wp-block-group cta-band">
      <!-- wp:group {"layout":{"type":"default"}} -->
      <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading">Ready to join or partner with YEA?</h2>
        <!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p>Connect with YEA to volunteer, share an idea, or build a partnership.</p>
        <!-- /wp:paragraph -->
      </div>
      <!-- /wp:group -->

      <!-- wp:buttons -->
      <div class="wp-block-buttons">
        <!-- wp:button -->
        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/be-a-volunteer/')); ?>">Join the Community</a></div>
        <!-- /wp:button -->
        <!-- wp:button {"className":"is-style-outline"} -->
        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/contact-2/')); ?>">Partner With Us</a></div>
        <!-- /wp:button -->
      </div>
      <!-- /wp:buttons -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</section>
<!-- /wp:group -->
