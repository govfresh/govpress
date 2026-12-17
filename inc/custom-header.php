<?php
/**
 * Setup the WordPress core custom header feature.
 *
 * @uses govpress_header_style()
 * @uses govpress_admin_header_style()
 * @uses govpress_admin_header_image()
 *
 * @package GovPress
 */
function govpress_custom_header_setup() {
	add_theme_support( 'custom-header', apply_filters( 'govpress_custom_header_args', array(
		'default-image'          => '',
		'default-text-color'     => '1a4480',
		'width'                  => 1160,
		'height'                 => 250,
		'flex-width'             => true,
		'flex-height'            => true,
		'wp-head-callback'       => 'govpress_header_style',
		'admin-head-callback'    => 'govpress_admin_header_style',
		'admin-preview-callback' => 'govpress_admin_header_image',
	) ) );
}
add_action( 'after_setup_theme', 'govpress_custom_header_setup' );

/**
 * Extra attributes for the site title link.
 *
 * When the title and tagline are hidden and a logo already links to the
 * homepage, the hidden title link is taken out of the tab order, so keyboard
 * focus never lands on something that can't be seen. Screen readers still
 * read the title.
 *
 * @return string Attributes to print inside the site title's <a> tag.
 */
function govpress_site_title_link_attributes() {
	if ( 'blank' === get_header_textcolor() && has_custom_logo() ) {
		return ' tabindex="-1"';
	}
	return '';
}

if ( ! function_exists( 'govpress_header_style' ) ) :
/**
 * Styles the header image and text displayed on the blog
 *
 * @see govpress_custom_header_setup().
 */
function govpress_header_style() {
	$header_text_color = get_header_textcolor();

	// If default option is set for text, let's bail.
	if ( '1a4480' === $header_text_color ) {
		return;
	}

	// With "Keep AAA contrast" on, skip a title color that is too faint.
	if ( 'blank' !== $header_text_color && govpress_aaa_contrast() && ! govpress_meets_aaa( '#' . $header_text_color, govpress_light_backgrounds() ) ) {
		return;
	}

	// If we get this far, we have custom styles. Let's do this.
	?>
	<style type="text/css">
	<?php
		// Has the text been hidden?
		if ( 'blank' === $header_text_color ) :
	?>
		.site-title,
		.site-description {
			position: absolute !important;
			width: 1px;
			height: 1px;
			overflow: hidden;
			clip: rect(1px, 1px, 1px, 1px);
			clip-path: inset(50%);
			white-space: nowrap;
		}
		/* With no logo, the hidden title is the only link home: show it when it has keyboard focus. */
		.site-title:focus-within {
			position: static !important;
			width: auto;
			height: auto;
			overflow: visible;
			clip: auto;
			clip-path: none;
			white-space: normal;
		}
	<?php
		// If the user has set a custom color for the text use that
		else :
	?>
		/* Light mode only: dark mode keeps the theme's own readable link color. */
		@media (prefers-color-scheme: light) {
			.site-title a {
				color: #<?php echo sanitize_hex_color_no_hash( $header_text_color ); ?>;
			}
		}
	<?php endif; ?>
	</style>
	<?php
}
endif; // govpress_header_style

if ( ! function_exists( 'govpress_admin_header_style' ) ) :
/**
 * Styles the header image displayed on the Appearance > Header admin panel.
 *
 * @see govpress_custom_header_setup().
 */
function govpress_admin_header_style() {
?>
	<style type="text/css">
		.appearance_page_custom-header #headimg {
			border: none;
		}
	</style>
<?php
}
endif; // govpress_admin_header_style

if ( ! function_exists( 'govpress_admin_header_image' ) ) :
/**
 * Custom header image markup displayed on the Appearance > Header admin panel.
 *
 * @see govpress_custom_header_setup().
 */
function govpress_admin_header_image() {
	$style = sprintf( ' style="color:#%s;"', get_header_textcolor() );
?>
	<div id="headimg">
		<h1 class="displaying-header-text"><a id="name"<?php echo $style; ?> onclick="return false;" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
		<div class="displaying-header-text" id="desc"<?php echo $style; ?>><?php bloginfo( 'description' ); ?></div>
		<?php if ( get_header_image() ) : ?>
		<img src="<?php header_image(); ?>" alt="">
		<?php endif; ?>
	</div>
<?php
}
endif; // govpress_admin_header_image
