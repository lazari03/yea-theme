<?php
/**
 * Title: YEA Programme page
 * Slug: yea-theme/programme-page
 * Categories: yea-pages
 * Inserter: yes
 * Description: Starter for an Academy programme page: facts strip, lead, photo, outcomes, how it works, alumni quote and FAQ. The plugin adds the Get involved band after it.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:pattern {"slug":"yea-theme/programme-facts"} /-->

<!-- wp:paragraph {"className":"yea-programme-lead"} -->
<p class="yea-programme-lead">One or two sentences: what the programme is, who it is for and what students leave with.</p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"large","className":"yea-programme-photo"} -->
<figure class="wp-block-image size-large yea-programme-photo"><img src="" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:pattern {"slug":"yea-theme/programme-outcomes"} /-->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">How it works</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Describe a typical week and the final project in about 100 words.</p>
<!-- /wp:paragraph -->

<!-- wp:pattern {"slug":"yea-theme/testimonial-card"} /-->

<!-- wp:pattern {"slug":"yea-theme/programme-faq"} /-->
