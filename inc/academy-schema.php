<?php
/**
 * Academy programme markup for search engines.
 *
 * A page built with the "YEA Programme facts" pattern gets schema.org Course JSON-LD,
 * and one with the "YEA Programme FAQ" pattern gets FAQPage JSON-LD. Everything is
 * read from the blocks editors already fill in, so there is nothing extra to maintain.
 * Values still showing the pattern's placeholder text are left out.
 *
 * @package YEA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Placeholder values shipped in the facts pattern.
 *
 * @return string[]
 */
function yea_programme_fact_placeholders() {
	return array( 'Ages, e.g. 15–19', 'Start date', 'Weeks · hours a week', 'City or online', 'Free or price', 'Albanian, English', 'Deadline', 'Number of places' );
}

/**
 * Placeholder answers shipped in the FAQ pattern.
 *
 * @return string[]
 */
function yea_programme_faq_placeholders() {
	return array( 'Write the cost, or say it is free and what is included.', 'Say whether students bring their own or YEA! provides one.', 'Describe the starting level you expect.', 'Explain the application steps and when people hear back.', 'Name a person and an email address.' );
}

/**
 * Plain text of an HTML fragment.
 *
 * @param string $html Fragment.
 * @return string
 */
function yea_schema_text( $html ) {
	return trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) ) );
}

/**
 * Read the label => value pairs from a facts strip.
 *
 * @param string $content Post content.
 * @return array<string,string>
 */
function yea_programme_facts( $content ) {
	$facts = array();
	if ( ! preg_match_all( '#<p class="yea-fact-label">(.*?)</p>.*?<p class="yea-fact-value">(.*?)</p>#su', $content, $m, PREG_SET_ORDER ) ) {
		return $facts;
	}
	$placeholders = yea_programme_fact_placeholders();
	foreach ( $m as $pair ) {
		$label = strtolower( yea_schema_text( $pair[1] ) );
		$value = yea_schema_text( $pair[2] );
		if ( '' !== $label && '' !== $value && ! in_array( $value, $placeholders, true ) ) {
			$facts[ $label ] = $value;
		}
	}
	return $facts;
}

/**
 * First fact whose label contains one of the given words.
 *
 * @param array<string,string> $facts Facts.
 * @param string[]             $words Label words.
 * @return string
 */
function yea_programme_fact( $facts, $words ) {
	foreach ( $facts as $label => $value ) {
		foreach ( $words as $word ) {
			if ( false !== strpos( $label, $word ) ) {
				return $value;
			}
		}
	}
	return '';
}

/**
 * The yea-academy course behind a programme page (course slug = "yac-" + page slug).
 *
 * @param WP_Post $post Page.
 * @return WP_Post|null
 */
function yea_programme_course_post( $post ) {
	if ( ! post_type_exists( 'yea_course' ) || '' === $post->post_name ) {
		return null;
	}
	$found = get_posts(
		array(
			'post_type'      => 'yea_course',
			'name'           => 'yac-' . $post->post_name,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'no_found_rows'  => true,
		)
	);
	return $found ? $found[0] : null;
}

/**
 * Build the Course object for a programme page.
 *
 * @param WP_Post $post Page.
 * @return array|null
 */
function yea_programme_course_schema( $post ) {
	$content = (string) $post->post_content;
	$course_post = yea_programme_course_post( $post );
	if ( false === strpos( $content, 'yea-programme-facts' ) && ! $course_post ) {
		return null;
	}

	$facts       = yea_programme_facts( $content );
	$description = has_excerpt( $post ) ? get_the_excerpt( $post ) : '';
	if ( '' === $description && $course_post && has_excerpt( $course_post ) ) {
		$description = yea_schema_text( get_the_excerpt( $course_post ) );
	}
	if ( '' === $description && preg_match( '#<p class="yea-programme-lead">(.*?)</p>#su', $content, $lead ) ) {
		$description = yea_schema_text( $lead[1] );
	}
	if ( '' === $description || 'One or two sentences: what the programme is, who it is for and what students leave with.' === $description ) {
		$description = get_bloginfo( 'description' );
	}

	$course = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Course',
		'name'        => get_the_title( $post ),
		'description' => $description,
		'url'         => get_permalink( $post ),
		'provider'    => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
		),
	);

	$language = yea_programme_fact( $facts, array( 'language', 'gjuha', 'sprache' ) );
	if ( '' !== $language ) {
		$course['inLanguage'] = $language;
	}

	$cost = yea_programme_fact( $facts, array( 'cost', 'price', 'kosto', 'preis' ) );
	if ( '' !== $cost ) {
		$free             = (bool) preg_match( '/\b(free|falas|kostenlos)\b/iu', $cost );
		$amount           = $free ? '0' : preg_replace( '/[^0-9.]/', '', $cost );
		$course['offers'] = array_filter(
			array(
				'@type'         => 'Offer',
				'category'      => $free ? 'Free' : 'Paid',
				'price'         => '' !== $amount ? $amount : null,
				'priceCurrency' => '' !== $amount ? ( preg_match( '/€|eur/iu', $cost ) ? 'EUR' : 'ALL' ) : null,
			),
			static function ( $v ) {
				return null !== $v;
			}
		);
	}

	$instance = array( '@type' => 'CourseInstance' );
	$where    = yea_programme_fact( $facts, array( 'where', 'location', 'vendndodhja', 'ort' ) );
	if ( '' !== $where ) {
		$instance['courseMode'] = preg_match( '/online/iu', $where ) ? ( preg_match( '/\+|,|and|dhe|und/iu', $where ) ? 'Blended' : 'Online' ) : 'Onsite';
		$instance['location']   = $where;
	}
	$start = yea_programme_fact( $facts, array( 'start', 'fillon', 'beginn' ) );
	if ( '' !== $start && false !== strtotime( $start ) ) {
		$instance['startDate'] = gmdate( 'Y-m-d', strtotime( $start ) );
	}
	$duration = yea_programme_fact( $facts, array( 'duration', 'kohëzgjatja', 'dauer' ) );
	if ( '' !== $duration && preg_match( '/(\d+)\s*(weeks?|javë|wochen?)/iu', $duration, $w ) ) {
		$instance['courseSchedule'] = array(
			'@type'           => 'Schedule',
			'repeatFrequency' => 'Weekly',
			'repeatCount'     => (int) $w[1],
		);
	}
	if ( count( $instance ) > 1 ) {
		$course['hasCourseInstance'] = $instance;
	}

	return $course;
}

/**
 * Build the FAQPage object from the programme FAQ accordion.
 *
 * @param WP_Post $post Page.
 * @return array|null
 */
function yea_programme_faq_schema( $post ) {
	$content = (string) $post->post_content;
	if ( false === strpos( $content, 'yea-programme-faq' ) ) {
		return null;
	}
	if ( ! preg_match_all( '#<summary>(.*?)</summary>(.*?)</details>#su', $content, $m, PREG_SET_ORDER ) ) {
		return null;
	}
	$items = array();
	foreach ( $m as $qa ) {
		$question = yea_schema_text( $qa[1] );
		$answer   = yea_schema_text( $qa[2] );
		if ( '' === $question || '' === $answer || in_array( $answer, yea_programme_faq_placeholders(), true ) ) {
			continue;
		}
		$items[] = array(
			'@type'          => 'Question',
			'name'           => $question,
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $answer,
			),
		);
	}
	if ( ! $items ) {
		return null;
	}
	return array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $items,
	);
}

/**
 * Print the JSON-LD on programme pages.
 *
 * @return void
 */
function yea_print_programme_schema() {
	if ( ! is_singular( 'page' ) ) {
		return;
	}
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post ) {
		return;
	}
	foreach ( array( yea_programme_course_schema( $post ), yea_programme_faq_schema( $post ) ) as $data ) {
		if ( $data ) {
			echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
		}
	}
}
add_action( 'wp_head', 'yea_print_programme_schema', 30 );
