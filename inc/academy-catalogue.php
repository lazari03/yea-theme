<?php
/**
 * Public Academy programme catalogue.
 *
 * Lists the yea-academy plugin's programmes (post type `yea_course`, grouped by
 * `yea_course_sector`) as image cards, each linking to its public programme page.
 * A course's slug is `yac-<page slug>`, which is how the card finds its page.
 *
 * Shown automatically under the sign-in card on the Academy page, so visitors can
 * browse before they have an account, and available anywhere as the
 * [yea_academy_programmes] shortcode.
 *
 * @package YEA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Find the public page for a course.
 *
 * @param WP_Post $course Course post.
 * @return string Permalink, or '' when no page matches.
 */
function yea_academy_course_page_url( $course ) {
	$slug = preg_replace( '/^yac-/', '', $course->post_name );
	$parts = explode( '-', $slug );
	// Try the full slug, then drop leading words (a child page such as "fiziomobil").
	while ( $parts ) {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'name'           => implode( '-', $parts ),
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'no_found_rows'  => true,
				'fields'         => 'ids',
			)
		);
		if ( $pages ) {
			return get_permalink( $pages[0] );
		}
		array_shift( $parts );
	}
	return '';
}

/**
 * Render the catalogue.
 *
 * @return string
 */
function yea_academy_catalogue_html() {
	if ( ! post_type_exists( 'yea_course' ) ) {
		return '';
	}

	$courses = get_posts(
		array(
			'post_type'      => 'yea_course',
			'post_status'    => 'publish',
			'posts_per_page' => 60,
			'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			'no_found_rows'  => true,
		)
	);
	if ( ! $courses ) {
		return '';
	}

	$sectors = taxonomy_exists( 'yea_course_sector' ) ? get_terms(
		array(
			'taxonomy'   => 'yea_course_sector',
			'hide_empty' => true,
		)
	) : array();
	if ( is_wp_error( $sectors ) ) {
		$sectors = array();
	}

	ob_start();
	?>
	<section class="yea-academy-catalogue" id="programmes" aria-labelledby="yea-programmes-title" data-yea-catalogue>
		<div class="yea-academy-catalogue-head">
			<h2 id="yea-programmes-title"><?php echo esc_html( yea_text( 'yea_catalogue_title' ) ); ?></h2>
			<?php if ( $yea_intro = yea_text( 'yea_catalogue_intro' ) ) : ?><p><?php echo esc_html( $yea_intro ); ?></p><?php endif; ?>
		</div>
		<?php if ( count( $sectors ) > 1 ) : ?>
			<div class="yea-catalogue-filters" role="group" aria-label="<?php esc_attr_e( 'Filter by area', 'yea-theme' ); ?>" hidden>
				<button type="button" aria-pressed="true" data-sector=""><?php echo esc_html( yea_text( 'yea_catalogue_all' ) ); ?></button>
				<?php foreach ( $sectors as $sector ) : ?>
					<button type="button" aria-pressed="false" data-sector="<?php echo esc_attr( $sector->slug ); ?>"><?php echo esc_html( $sector->name ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<div class="yea-programme-grid">
			<?php
			foreach ( $courses as $course ) :
				$url    = yea_academy_course_page_url( $course );
				$terms  = get_the_terms( $course, 'yea_course_sector' );
				$term   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
				$text   = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $course ) ), 18 );
				// Cards use the branded title tile, not the course photo (stock photos are not wanted here).
				$img    = '';
				$title  = get_the_title( $course );
				?>
				<article class="yea-programme-card" data-sector="<?php echo esc_attr( $term ? $term->slug : '' ); ?>">
					<?php
					$heading = '<h3>' . ( $url ? '<a href="' . esc_url( $url ) . '">' : '' ) . esc_html( $title ) . ( $url ? '</a>' : '' ) . '</h3>';
					?>
					<div class="yea-programme-card-media<?php echo $img ? '' : ' is-empty'; ?>">
						<?php
						// Without a photo the title sits on the tinted tile, so it is not repeated below.
						echo $img ? $img : $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above / core markup.
						?>
					</div>
					<?php if ( $term ) : ?>
						<p class="yea-programme-card-meta"><?php echo esc_html( $term->name ); ?></p>
					<?php endif; ?>
					<?php
					if ( $img ) {
						echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
					}
					?>
					<?php if ( $text ) : ?>
						<p><?php echo esc_html( $text ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'yea_academy_programmes', 'yea_academy_catalogue_html' );

/**
 * Add the catalogue under the Academy sign-in card and point the card's
 * "Explore programmes" link at it instead of the general projects list.
 *
 * @param string $content Rendered content.
 * @return string
 */
function yea_academy_append_catalogue( $content ) {
	if ( ! is_singular( 'page' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	if ( false === strpos( $content, 'yac-auth-layout' ) || false !== strpos( $content, 'yea-academy-catalogue' ) ) {
		return $content;
	}
	$catalogue = yea_academy_catalogue_html();
	if ( '' === $catalogue ) {
		return $content;
	}
	$content = preg_replace(
		'#(<div class="yac-auth-story">.*?<a href=")[^"]*(")#s',
		'${1}#programmes${2}',
		$content,
		1
	);
	wp_enqueue_script( 'yea-academy-catalogue' );
	return $content . $catalogue;
}
add_filter( 'the_content', 'yea_academy_append_catalogue', 99 );

/**
 * Same for pages that place the shortcode themselves.
 *
 * @return void
 */
function yea_academy_catalogue_register_script() {
	wp_register_script(
		'yea-academy-catalogue',
		get_theme_file_uri( 'js/academy-catalogue.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	if ( is_singular() && has_shortcode( (string) get_post_field( 'post_content', get_queried_object_id() ), 'yea_academy_programmes' ) ) {
		wp_enqueue_script( 'yea-academy-catalogue' );
	}
}
add_action( 'wp_enqueue_scripts', 'yea_academy_catalogue_register_script' );
