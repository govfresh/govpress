<?php
/**
 * Accessibility settings and helpers: the "Keep AAA contrast" setting,
 * color contrast math, and built-in breadcrumbs.
 *
 * @package GovPress
 */

/**
 * Contrast a color must reach against its background for WCAG AAA (1.4.6).
 */
define( 'GOVPRESS_AAA_CONTRAST', 7 );

/**
 * Relative luminance of a hex color, as WCAG defines it.
 *
 * @param string $hex Color like #1a4480 or #fff.
 * @return float|null Luminance from 0 to 1, or null for a bad color.
 */
function govpress_luminance( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( ! preg_match( '/^[0-9a-fA-F]{6}$/', $hex ) ) {
		return null;
	}
	$rgb = array();
	foreach ( array( 0, 2, 4 ) as $i ) {
		$c     = hexdec( substr( $hex, $i, 2 ) ) / 255;
		$rgb[] = ( $c <= 0.03928 ) ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
	}
	return 0.2126 * $rgb[0] + 0.7152 * $rgb[1] + 0.0722 * $rgb[2];
}

/**
 * Contrast ratio between two hex colors, from 1 to 21.
 *
 * @param string $a First color.
 * @param string $b Second color.
 * @return float|null Ratio, or null if either color is bad.
 */
function govpress_contrast_ratio( $a, $b ) {
	$la = govpress_luminance( $a );
	$lb = govpress_luminance( $b );
	if ( null === $la || null === $lb ) {
		return null;
	}
	return ( max( $la, $lb ) + 0.05 ) / ( min( $la, $lb ) + 0.05 );
}

/**
 * Whether a color reaches AAA contrast against every background given.
 *
 * @param string   $color       Color to check.
 * @param string[] $backgrounds Colors it sits on.
 * @return bool
 */
function govpress_meets_aaa( $color, $backgrounds ) {
	foreach ( $backgrounds as $background ) {
		$ratio = govpress_contrast_ratio( $color, $background );
		if ( null === $ratio || $ratio < GOVPRESS_AAA_CONTRAST ) {
			return false;
		}
	}
	return true;
}

/**
 * Light-mode backgrounds that text and links sit on: the content surface,
 * the page background token, and the site's Background Color setting.
 *
 * @return string[]
 */
function govpress_light_backgrounds() {
	$backgrounds = array( '#ffffff', '#f8f8f8' );
	$custom      = get_background_color();
	if ( $custom ) {
		$backgrounds[] = '#' . ltrim( $custom, '#' );
	}
	return array_unique( $backgrounds );
}

/**
 * Whether "Keep AAA contrast" is on. When on, Customizer colors that fall
 * below 7:1 are ignored and the theme's own colors are used instead.
 *
 * On by default. Sites that already had custom colors when this setting
 * arrived have it turned off once (see govpress_aaa_contrast_upgrade()),
 * so updating the theme never changes how they look.
 *
 * @return bool
 */
function govpress_aaa_contrast() {
	$options = get_option( 'govpress', array() );
	if ( is_array( $options ) && isset( $options['aaa_contrast'] ) ) {
		return (bool) $options['aaa_contrast'];
	}
	return true;
}

/**
 * One-time upgrade step: if this site already set its own colors before the
 * "Keep AAA contrast" setting existed, turn the setting off for it.
 *
 * @return void
 */
function govpress_aaa_contrast_upgrade() {
	if ( get_option( 'govpress_aaa_contrast_checked' ) ) {
		return;
	}

	$options = get_option( 'govpress', array() );
	if ( ! is_array( $options ) ) {
		$options = array();
	}

	// Old default values don't count as a site's own choice: sites still on
	// the old defaults move to the new ones.
	$old_defaults = array(
		'primary_color'       => '#005ea2',
		'primary_link_color'  => '#005ea2',
		'primary_link_hover'  => '#005ea2',
		'header_taglinecolor' => '#1c1d1f',
	);
	$has_custom   = false;
	foreach ( $old_defaults as $key => $old_default ) {
		if ( ! empty( $options[ $key ] ) && strtolower( $options[ $key ] ) !== $old_default ) {
			$has_custom = true;
		}
	}
	$title_color = get_theme_mod( 'header_textcolor' );
	if ( $title_color && 'blank' !== $title_color && ! in_array( strtolower( $title_color ), array( '005ea2', '1a4480' ), true ) ) {
		$has_custom = true;
	}

	if ( $has_custom && ! isset( $options['aaa_contrast'] ) ) {
		$options['aaa_contrast'] = false;
		update_option( 'govpress', $options );
	}

	update_option( 'govpress_aaa_contrast_checked', 1 );
}
add_action( 'init', 'govpress_aaa_contrast_upgrade' );

/**
 * Sanitize a checkbox value.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function govpress_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Add the Accessibility section to the Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 * @return void
 */
function govpress_accessibility_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'govpress_accessibility', array(
		'title'    => __( 'Accessibility', 'govpress' ),
		'priority' => 55,
	) );

	$wp_customize->add_setting( 'govpress[aaa_contrast]', array(
		'default'           => true,
		'type'              => 'option',
		'sanitize_callback' => 'govpress_sanitize_checkbox',
	) );

	$wp_customize->add_control( 'govpress_aaa_contrast', array(
		'label'       => __( 'Keep AAA contrast', 'govpress' ),
		'description' => __( 'When on, any color you pick under Colors that is too faint to read easily (less than 7:1 contrast) is not used, and GovPress uses its own color instead.', 'govpress' ),
		'section'     => 'govpress_accessibility',
		'settings'    => 'govpress[aaa_contrast]',
		'type'        => 'checkbox',
	) );

	$wp_customize->add_setting( 'govpress[breadcrumbs]', array(
		'default'           => false,
		'type'              => 'option',
		'sanitize_callback' => 'govpress_sanitize_checkbox',
	) );

	$wp_customize->add_control( 'govpress_breadcrumbs', array(
		'label'       => __( 'Show breadcrumbs', 'govpress' ),
		'description' => __( 'Shows a trail of links above posts, pages, archives and search results, like Home / About / Contact, so visitors can see where they are.', 'govpress' ),
		'section'     => 'govpress_accessibility',
		'settings'    => 'govpress[breadcrumbs]',
		'type'        => 'checkbox',
	) );
}
add_action( 'customize_register', 'govpress_accessibility_customize_register', 20 );

/**
 * Load the script that warns about low-contrast colors in the Customizer.
 *
 * @return void
 */
function govpress_customize_controls_js() {
	wp_enqueue_script( 'govpress-customize-contrast', get_template_directory_uri() . '/js/customize-contrast.js', array( 'customize-controls' ), GOVPRESS_VERSION, true );
	wp_localize_script( 'govpress-customize-contrast', 'govpressContrast', array(
		'backgrounds' => govpress_light_backgrounds(),
		'min'         => GOVPRESS_AAA_CONTRAST,
		/* translators: %s: contrast ratio, like 4.5. */
		'onWhite'     => __( 'White text on this color has a contrast of %s:1.', 'govpress' ),
		/* translators: %s: contrast ratio, like 4.5. */
		'onPage'      => __( 'This color has a contrast of %s:1 against the page.', 'govpress' ),
		'needs'       => __( 'Easy reading (WCAG AAA) needs 7:1.', 'govpress' ),
		'fallback'    => __( 'Because "Keep AAA contrast" is on, GovPress will use its own color instead.', 'govpress' ),
		'aaFail'      => __( 'It is also below the 4.5:1 minimum (WCAG AA).', 'govpress' ),
	) );
}
add_action( 'customize_controls_enqueue_scripts', 'govpress_customize_controls_js' );

/**
 * Whether built-in breadcrumbs are turned on.
 *
 * @return bool
 */
function govpress_breadcrumbs_enabled() {
	$options = get_option( 'govpress', array() );
	return is_array( $options ) && ! empty( $options['breadcrumbs'] );
}

/**
 * The breadcrumb trail for the current page, from Home to here.
 *
 * Used for the on-page breadcrumbs and the BreadcrumbList structured data.
 *
 * @return array[] Items with 'name' and 'url' (the last item has no 'url').
 */
function govpress_breadcrumb_items() {
	$items = array(
		array(
			'name' => __( 'Home', 'govpress' ),
			'url'  => home_url( '/' ),
		),
	);

	if ( is_singular() ) {
		$post = get_queried_object();

		if ( is_singular( 'post' ) ) {
			$posts_page = (int) get_option( 'page_for_posts' );
			if ( $posts_page ) {
				$items[] = array(
					'name' => get_the_title( $posts_page ),
					'url'  => get_permalink( $posts_page ),
				);
			}
			$categories = get_the_category( $post->ID );
			if ( ! empty( $categories ) ) {
				$items[] = array(
					'name' => $categories[0]->name,
					'url'  => get_category_link( $categories[0] ),
				);
			}
		} elseif ( is_post_type_hierarchical( get_post_type( $post ) ) ) {
			foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor ) {
				$items[] = array(
					'name' => get_the_title( $ancestor ),
					'url'  => get_permalink( $ancestor ),
				);
			}
		}

		$items[] = array( 'name' => get_the_title( $post ) );
	} elseif ( is_home() && ! is_front_page() ) {
		$items[] = array( 'name' => get_the_title( (int) get_option( 'page_for_posts' ) ) );
	} elseif ( is_search() ) {
		/* translators: %s: what the visitor searched for. */
		$items[] = array( 'name' => sprintf( __( 'Search results for "%s"', 'govpress' ), get_search_query() ) );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term && is_taxonomy_hierarchical( $term->taxonomy ) ) {
			foreach ( array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) ) as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, $term->taxonomy );
				$items[]  = array(
					'name' => $ancestor->name,
					'url'  => get_term_link( $ancestor ),
				);
			}
		}
		$items[] = array( 'name' => single_term_title( '', false ) );
	} elseif ( is_archive() ) {
		$items[] = array( 'name' => wp_strip_all_tags( get_the_archive_title() ) );
	}

	return apply_filters( 'govpress_breadcrumb_items', $items );
}

/**
 * Print the built-in breadcrumbs, if they are turned on.
 *
 * Skipped on the front page and on 404 pages, where there is no trail.
 *
 * @return void
 */
function govpress_breadcrumbs() {
	if ( ! govpress_breadcrumbs_enabled() || is_front_page() || is_404() ) {
		return;
	}

	$items = govpress_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}

	$last = count( $items ) - 1;
	echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'govpress' ) . '"><ol>';
	foreach ( $items as $i => $item ) {
		echo '<li>';
		if ( $i === $last ) {
			echo '<span aria-current="page">' . esc_html( $item['name'] ) . '</span>';
		} else {
			echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['name'] ) . '</a>';
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}

/**
 * Print Yoast SEO's breadcrumbs, unless the built-in ones are on.
 *
 * @return void
 */
function govpress_yoast_breadcrumbs() {
	if ( govpress_breadcrumbs_enabled() || ! function_exists( 'yoast_breadcrumb' ) ) {
		return;
	}
	yoast_breadcrumb( '<div class="breadcrumb">', '</div>' );
}

/**
 * Give each Search block its own landmark name, taken from its label, so a
 * page with more than one search form (for example the hero and the
 * sidebar) can tell them apart (1.3.6).
 *
 * @param string $content Block HTML.
 * @param array  $block   Block data.
 * @return string
 */
function govpress_search_block_label( $content, $block ) {
	if ( false !== strpos( $content, 'aria-label=' ) && preg_match( '/<form[^>]*aria-label=/', $content ) ) {
		return $content;
	}
	$label = isset( $block['attrs']['label'] ) ? wp_strip_all_tags( $block['attrs']['label'] ) : __( 'Search', 'govpress' );
	if ( '' === trim( $label ) ) {
		return $content;
	}
	return preg_replace( '/<form /', '<form aria-label="' . esc_attr( $label ) . '" ', $content, 1 );
}
add_filter( 'render_block_core/search', 'govpress_search_block_label', 10, 2 );
