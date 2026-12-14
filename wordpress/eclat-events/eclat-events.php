<?php
/**
 * Plugin Name: Éclat Events
 * Description: Események (champagne-kóstolók, rendezvények) kezelése és megjelenítése. Shortcode: [eclat_events]
 * Version:     1.4.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: eclat-events
 */

defined( 'ABSPATH' ) || exit;

const ECLAT_EVENTS_VERSION = '1.4.0';
const ECLAT_EVENTS_TYPE    = 'eclat_event';

/* -------------------------------------------------------------------------
 * Strings: Hungarian / French / English. Admin screens follow the user's locale (HU or EN);
 * the front end follows the visitor's language (Polylang) or the setting.
 * ---------------------------------------------------------------------- */

function eclat_events_t( $key, $admin = false ) {
	static $strings = array(
		'menu'       => array( 'Események', 'Events' ),
		'singular'   => array( 'Esemény', 'Event' ),
		'add_new'    => array( 'Új esemény', 'Add new event' ),
		'edit'       => array( 'Esemény szerkesztése', 'Edit event' ),
		'all'        => array( 'Összes esemény', 'All events' ),
		'not_found'  => array( 'Nincs esemény.', 'No events found.' ),
		'box'        => array( 'Esemény adatai', 'Event details' ),
		'date'       => array( 'Dátum', 'Date' ),
		'time_start' => array( 'Kezdés', 'Starts' ),
		'time_end'   => array( 'Vége (nem kötelező)', 'Ends (optional)' ),
		'venue'      => array( 'Helyszín neve', 'Venue' ),
		'address'    => array( 'Cím', 'Address' ),
		'url'        => array( 'Jelentkezési link', 'Registration link' ),
		'url_help'   => array( 'Pl. a Facebook-esemény vagy a szervező oldala.', 'E.g. the Facebook event or the organiser’s page.' ),
		'cta_label'  => array( 'Gomb felirata (nem kötelező)', 'Button label (optional)' ),
		'hint'       => array( 'Kép: „Kiemelt kép”. Rövid leírás: „Kivonat”. Részletes leírás: a fő szövegmező. A lezajlott események a dátum alapján maguktól a „Korábbi események” közé kerülnek.', 'Image: “Featured image”. Short description: “Excerpt”. Full description: main content. Past events move to “Past events” automatically, based on their date.' ),
		'status'     => array( 'Státusz', 'Status' ),
		'upcoming'   => array( 'Közelgő', 'Upcoming' ),
		'past_badge' => array( 'Lezajlott', 'Past' ),
		'details'    => array( 'Részletek', 'Details' ),
		'register'   => array( 'Jelentkezés', 'Register' ),
		'past'       => array( 'Korábbi események', 'Past events' ),
		'empty'      => array( 'Jelenleg nincs meghirdetett közelgő esemény.', 'There are no upcoming events at the moment.' ),
		'back'       => array( 'Vissza az eseményekhez', 'Back to events' ),
		'where'      => array( 'Helyszín', 'Where' ),
		'is_past'    => array( 'Ez az esemény már lezajlott.', 'This event has already taken place.' ),
		'price'      => array( 'Belépő (nem kötelező)', 'Admission (optional)' ),
		'admission'  => array( 'Belépő', 'Admission' ),
		'settings'   => array( 'Beállítások', 'Settings' ),
		'lang'       => array( 'Az eseményoldal nyelve', 'Language of the events page' ),
		'lang_auto'  => array( 'Automatikus (a webhely nyelve)', 'Automatic (site language)' ),
		'usage'      => array( 'Az eseménylistát a [eclat_events] shortcode jeleníti meg bármelyik oldalon (Divi: Szöveg vagy Kód modul).', 'The [eclat_events] shortcode shows the event list on any page (Divi: Text or Code module).' ),
	);
	// Front-end texts in French (admin screens stay Hungarian / English).
	static $fr = array(
		'details'   => 'Détails',
		'register'  => 'Inscription',
		'past'      => 'Événements passés',
		'empty'     => 'Aucun événement à venir pour le moment.',
		'back'      => 'Retour aux événements',
		'where'     => 'Lieu',
		'is_past'   => 'Cet événement a déjà eu lieu.',
		'admission' => 'Entrée',
	);
	if ( ! isset( $strings[ $key ] ) ) {
		return $key;
	}
	if ( $admin ) {
		return $strings[ $key ][ 0 === strpos( get_user_locale(), 'hu' ) ? 0 : 1 ];
	}
	$lang = eclat_events_lang();
	if ( 'fr' === $lang && isset( $fr[ $key ] ) ) {
		return $fr[ $key ];
	}
	return $strings[ $key ][ 'hu' === $lang ? 0 : 1 ];
}

/**
 * Front-end language: 'hu', 'fr' or 'en'. On “Automatic” it is the visitor's Polylang language;
 * event pages (not translated) get it from the ?ee_lang= the event list adds to its links.
 */
function eclat_events_lang() {
	$setting = get_option( 'eclat_events_lang', 'auto' );
	if ( 'auto' !== $setting ) {
		return $setting;
	}
	if ( isset( $_GET['ee_lang'] ) && is_singular( ECLAT_EVENTS_TYPE ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- display only.
		$lang = sanitize_key( wp_unslash( $_GET['ee_lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( in_array( $lang, array( 'hu', 'fr', 'en' ), true ) ) {
			return $lang;
		}
	}
	$locale = function_exists( 'pll_current_language' ) && pll_current_language() ? pll_current_language() : get_locale();
	foreach ( array( 'hu', 'fr' ) as $lang ) {
		if ( 0 === strpos( $locale, $lang ) ) {
			return $lang;
		}
	}
	return 'en';
}

function eclat_events_is_hu() {
	return 'hu' === eclat_events_lang();
}

/** Event link that keeps the visitor's language on the (untranslated) event page. */
function eclat_events_link( $post_id ) {
	$link = get_permalink( $post_id );
	$lang = eclat_events_lang();
	return 'en' === $lang ? $link : add_query_arg( 'ee_lang', $lang, $link );
}

/** Date text in the front-end language: “2027. január 5., kedd” / “Tuesday, 5 January 2027” (without weekday when $weekday is false). */
function eclat_events_date_text( $ts, $weekday = true ) {
	if ( eclat_events_is_hu() ) {
		$months = array( 'január', 'február', 'március', 'április', 'május', 'június', 'július', 'augusztus', 'szeptember', 'október', 'november', 'december' );
		$days   = array( 'vasárnap', 'hétfő', 'kedd', 'szerda', 'csütörtök', 'péntek', 'szombat' );
		$text   = gmdate( 'Y', $ts ) . '. ' . $months[ (int) gmdate( 'n', $ts ) - 1 ] . ' ' . gmdate( 'j', $ts ) . '.';
		return $weekday ? $text . ', ' . $days[ (int) gmdate( 'w', $ts ) ] : $text;
	}
	if ( 'fr' === eclat_events_lang() ) {
		$months = array( 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre' );
		$days   = array( 'dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi' );
		$day    = gmdate( 'j', $ts );
		$text   = ( '1' === $day ? '1er' : $day ) . ' ' . $months[ (int) gmdate( 'n', $ts ) - 1 ] . ' ' . gmdate( 'Y', $ts );
		return $weekday ? $days[ (int) gmdate( 'w', $ts ) ] . ' ' . $text : $text;
	}
	return gmdate( $weekday ? 'l, j F Y' : 'j F Y', $ts );
}

/* -------------------------------------------------------------------------
 * Post type
 * ---------------------------------------------------------------------- */

function eclat_events_register() {
	register_post_type(
		ECLAT_EVENTS_TYPE,
		array(
			'labels'        => array(
				'name'          => eclat_events_t( 'menu', true ),
				'singular_name' => eclat_events_t( 'singular', true ),
				'add_new'       => eclat_events_t( 'add_new', true ),
				'add_new_item'  => eclat_events_t( 'add_new', true ),
				'edit_item'     => eclat_events_t( 'edit', true ),
				'all_items'     => eclat_events_t( 'all', true ),
				'not_found'     => eclat_events_t( 'not_found', true ),
			),
			'public'        => true,
			'has_archive'   => false, // The list lives on a normal page via [eclat_events].
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-calendar-alt',
			'menu_position' => 20,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
			'rewrite'       => array( 'slug' => 'esemeny', 'with_front' => false ),
		)
	);
}
add_action( 'init', 'eclat_events_register' );

register_activation_hook(
	__FILE__,
	function () {
		eclat_events_register();
		flush_rewrite_rules();
	}
);
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

/* -------------------------------------------------------------------------
 * Event data (meta)
 * ---------------------------------------------------------------------- */

function eclat_events_fields() {
	return array(
		'date'       => 'date',
		'time_start' => 'time',
		'time_end'   => 'time',
		'venue'      => 'text',
		'address'    => 'text',
		'price'      => 'text',
		'url'        => 'url',
		'cta_label'  => 'text',
	);
}

// Expose the event fields in the REST API / block editor (edit rights required to write).
add_action(
	'init',
	function () {
		foreach ( array_keys( eclat_events_fields() ) as $key ) {
			register_post_meta(
				ECLAT_EVENTS_TYPE,
				'_eclat_event_' . $key,
				array(
					'type'              => 'string',
					'single'            => true,
					'show_in_rest'      => true,
					'sanitize_callback' => 'sanitize_text_field',
					'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
						return current_user_can( 'edit_post', $post_id );
					},
				)
			);
		}
	}
);

function eclat_events_get( $post_id, $key ) {
	return (string) get_post_meta( $post_id, '_eclat_event_' . $key, true );
}

function eclat_events_today() {
	return current_time( 'Y-m-d' );
}

function eclat_events_is_past( $post_id ) {
	$date = eclat_events_get( $post_id, 'date' );
	return $date && $date < eclat_events_today();
}

add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'eclat_event_details', eclat_events_t( 'box', true ), 'eclat_events_meta_box', ECLAT_EVENTS_TYPE, 'normal', 'high' );
	}
);

function eclat_events_meta_box( $post ) {
	wp_nonce_field( 'eclat_event_save', 'eclat_event_nonce' );
	echo '<p style="color:#646970">' . esc_html( eclat_events_t( 'hint', true ) ) . '</p>';
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( eclat_events_fields() as $key => $type ) {
		$id    = 'eclat_event_' . $key;
		$value = eclat_events_get( $post->ID, $key );
		$class = 'text' === $type || 'url' === $type ? 'regular-text' : '';
		printf(
			'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="%3$s" id="%1$s" name="%1$s" value="%4$s" class="%5$s"%6$s>%7$s</td></tr>',
			esc_attr( $id ),
			esc_html( eclat_events_t( $key, true ) ),
			esc_attr( $type ),
			esc_attr( $value ),
			esc_attr( $class ),
			'date' === $key ? ' required' : '',
			'url' === $key ? '<p class="description">' . esc_html( eclat_events_t( 'url_help', true ) ) . '</p>' : ''
		);
	}
	echo '</tbody></table>';
}

add_action(
	'save_post_' . ECLAT_EVENTS_TYPE,
	function ( $post_id ) {
		if ( ! isset( $_POST['eclat_event_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['eclat_event_nonce'] ), 'eclat_event_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( eclat_events_fields() as $key => $type ) {
			$raw = isset( $_POST[ 'eclat_event_' . $key ] ) ? trim( wp_unslash( $_POST[ 'eclat_event_' . $key ] ) ) : '';
			switch ( $type ) {
				case 'date':
					$value = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : '';
					break;
				case 'time':
					$value = preg_match( '/^\d{2}:\d{2}$/', $raw ) ? $raw : '';
					break;
				case 'url':
					$value = esc_url_raw( $raw );
					break;
				default:
					$value = sanitize_text_field( $raw );
			}
			update_post_meta( $post_id, '_eclat_event_' . $key, $value );
		}
	}
);

/* -------------------------------------------------------------------------
 * Admin list: date / venue / status columns, sorted by event date
 * ---------------------------------------------------------------------- */

add_filter(
	'manage_' . ECLAT_EVENTS_TYPE . '_posts_columns',
	function ( $cols ) {
		unset( $cols['date'] );
		$cols['eclat_date']   = eclat_events_t( 'date', true );
		$cols['eclat_venue']  = eclat_events_t( 'where', true );
		$cols['eclat_status'] = eclat_events_t( 'status', true );
		return $cols;
	}
);

add_action(
	'manage_' . ECLAT_EVENTS_TYPE . '_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'eclat_date' === $col ) {
			echo esc_html( eclat_events_format_when( $post_id, false ) );
		} elseif ( 'eclat_venue' === $col ) {
			echo esc_html( eclat_events_get( $post_id, 'venue' ) );
		} elseif ( 'eclat_status' === $col ) {
			echo esc_html( eclat_events_t( eclat_events_is_past( $post_id ) ? 'past_badge' : 'upcoming', true ) );
		}
	},
	10,
	2
);

add_filter(
	'manage_edit-' . ECLAT_EVENTS_TYPE . '_sortable_columns',
	function ( $cols ) {
		$cols['eclat_date'] = 'eclat_date';
		return $cols;
	}
);

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() || ! $q->is_main_query() || ECLAT_EVENTS_TYPE !== $q->get( 'post_type' ) ) {
			return;
		}
		$orderby = $q->get( 'orderby' );
		if ( ! $orderby || 'eclat_date' === $orderby ) {
			$q->set( 'meta_key', '_eclat_event_date' );
			$q->set( 'orderby', 'meta_value' );
			$q->set( 'order', $q->get( 'order' ) ? $q->get( 'order' ) : 'DESC' );
		}
	}
);

/* -------------------------------------------------------------------------
 * Formatting helpers
 * ---------------------------------------------------------------------- */

function eclat_events_timestamp( $post_id ) {
	$date = eclat_events_get( $post_id, 'date' );
	return $date ? strtotime( $date . ' 12:00:00 UTC' ) : 0;
}

function eclat_events_format_when( $post_id, $weekday = true, $sep = ', ' ) {
	$ts = eclat_events_timestamp( $post_id );
	if ( ! $ts ) {
		return '';
	}
	$out   = eclat_events_date_text( $ts, $weekday );
	$start = eclat_events_get( $post_id, 'time_start' );
	$end   = eclat_events_get( $post_id, 'time_end' );
	if ( $start ) {
		$out .= $sep . $start . ( $end ? '–' . $end : '' );
	}
	return $out;
}

function eclat_events_excerpt( $post ) {
	return has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 32 );
}

function eclat_events_page_url() {
	$url = '';
	foreach ( array( 'events', 'esemenyek', 'evenements', 'upcoming-events' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			// Polylang (used on eclatwinetour.com): link to the events page in the visitor's language.
			$id  = function_exists( 'pll_get_post' ) ? pll_get_post( $page->ID, eclat_events_lang() ) : 0;
			$url = get_permalink( $id ? $id : $page );
			break;
		}
	}
	return apply_filters( 'eclat_events_page_url', $url );
}

function eclat_events_cta( $post_id, $class = 'eclat-ev__btn' ) {
	$url = eclat_events_get( $post_id, 'url' );
	if ( ! $url || eclat_events_is_past( $post_id ) ) {
		return '';
	}
	$label = eclat_events_get( $post_id, 'cta_label' );
	return sprintf(
		'<a class="%s" href="%s" target="_blank" rel="noopener">%s<span class="screen-reader-text"> (%s)</span></a>',
		esc_attr( $class ),
		esc_url( $url ),
		esc_html( $label ? $label : eclat_events_t( 'register' ) ),
		esc_html( get_the_title( $post_id ) )
	);
}

/* -------------------------------------------------------------------------
 * Shortcode: [eclat_events title="" subtitle="" past="yes" past_limit="6" limit="-1"]
 * ---------------------------------------------------------------------- */

function eclat_events_query( $past, $limit ) {
	return new WP_Query(
		array(
			'post_type'      => ECLAT_EVENTS_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => (int) $limit,
			'meta_key'       => '_eclat_event_date',
			'orderby'        => 'meta_value',
			'order'          => $past ? 'DESC' : 'ASC',
			'no_found_rows'  => true,
			'meta_query'     => array(
				array(
					'key'     => '_eclat_event_date',
					'value'   => eclat_events_today(),
					'compare' => $past ? '<' : '>=',
					'type'    => 'CHAR', // ISO dates compare correctly as strings.
				),
			),
		)
	);
}

/** Venue / address / admission lines shared by the list and the single page. */
function eclat_events_facts( $post_id ) {
	$venue = eclat_events_get( $post_id, 'venue' );
	$addr  = eclat_events_get( $post_id, 'address' );
	$price = eclat_events_get( $post_id, 'price' );
	$out   = '';
	if ( $venue || $addr ) {
		$out .= '<li><span class="eclat-ev__label">' . esc_html( eclat_events_t( 'where' ) ) . '</span> ' . esc_html( implode( ', ', array_filter( array( $venue, $addr ) ) ) ) . '</li>';
	}
	if ( $price ) {
		$out .= '<li><span class="eclat-ev__label">' . esc_html( eclat_events_t( 'admission' ) ) . '</span> ' . esc_html( $price ) . '</li>';
	}
	return $out ? '<ul class="eclat-ev__facts">' . $out . '</ul>' : '';
}

/**
 * A plain (non-Divi-Builder) page whose content holds the shortcode: the plugin
 * then lays the page out itself (full width, image header like "My Services").
 */
function eclat_events_is_listing_page() {
	if ( ! is_page() ) {
		return false;
	}
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post || ! has_shortcode( $post->post_content, 'eclat_events' ) ) {
		return false;
	}
	return ! ( function_exists( 'et_pb_is_pagebuilder_used' ) && et_pb_is_pagebuilder_used( $post->ID ) );
}

// Divi: no (empty) sidebar column on the events pages.
add_filter(
	'body_class',
	function ( $classes ) {
		$listing = eclat_events_is_listing_page();
		if ( ! $listing && ! is_singular( ECLAT_EVENTS_TYPE ) ) {
			return $classes;
		}
		$classes   = array_diff( $classes, array( 'et_right_sidebar', 'et_left_sidebar', 'et_no_sidebar' ) );
		$classes[] = 'et_full_width_page';
		$classes[] = $listing ? 'eclat-events-page' : 'eclat-events-single';
		return $classes;
	},
	99
);

add_shortcode(
	'eclat_events',
	function ( $atts ) {
		$atts = shortcode_atts(
			array(
				'limit'      => -1,
				'past'       => 'yes',
				'past_limit' => 6,
				'title'      => '',
				'subtitle'   => '',
				'hero'       => 'auto',
			),
			$atts,
			'eclat_events'
		);
		wp_enqueue_style( 'eclat-events' );

		ob_start();
		echo '<div class="eclat-ev">';

		$hero = 'yes' === $atts['hero'] || ( 'auto' === $atts['hero'] && eclat_events_is_listing_page() );
		if ( $hero ) {
			$page_id = get_queried_object_id();
			// The page's featured image, or the bundled vineyard terrace photo.
			$image   = get_the_post_thumbnail_url( $page_id, 'full' );
			$image   = $image ? $image : plugins_url( 'assets/hero.jpg', __FILE__ );
			$heading = $atts['title'] ? $atts['title'] : get_the_title( $page_id );
			echo '<header class="eclat-ev__hero" style="--ee-hero:url(&quot;' . esc_url( $image ) . '&quot;)"><div class="eclat-ev__hero-inner">';
			echo '<h1 class="eclat-ev__hero-title">' . esc_html( $heading ) . '</h1>';
			if ( $atts['subtitle'] ) {
				echo '<span class="eclat-ev__hero-rule" aria-hidden="true"></span><p class="eclat-ev__hero-sub">' . esc_html( $atts['subtitle'] ) . '</p>';
			}
			echo '</div></header>';
			$atts['title']    = '';
			$atts['subtitle'] = '';
		}

		if ( $atts['title'] || $atts['subtitle'] ) {
			echo '<header class="eclat-ev__intro">';
			if ( $atts['title'] ) {
				echo '<h2 class="eclat-ev__heading">' . esc_html( $atts['title'] ) . '</h2>';
			}
			if ( $atts['subtitle'] ) {
				echo '<p class="eclat-ev__subheading">' . esc_html( $atts['subtitle'] ) . '</p>';
			}
			echo '</header>';
		}

		$upcoming = eclat_events_query( false, $atts['limit'] );
		if ( $upcoming->have_posts() ) {
			echo '<ol class="eclat-ev__list">';
			foreach ( $upcoming->posts as $post ) {
				$id    = $post->ID;
				$link  = eclat_events_link( $id );
				$title = get_the_title( $id );
				echo '<li class="eclat-ev__item">';
				echo '<div class="eclat-ev__body">';
				echo '<h3 class="eclat-ev__title"><a href="' . esc_url( $link ) . '">' . esc_html( $title ) . '</a></h3>';
				if ( eclat_events_timestamp( $id ) ) {
					echo '<p class="eclat-ev__when"><time datetime="' . esc_attr( eclat_events_get( $id, 'date' ) ) . '">' . esc_html( eclat_events_format_when( $id, true, ' · ' ) ) . '</time></p>';
				}
				echo eclat_events_facts( $id ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
				echo '<p class="eclat-ev__excerpt">' . esc_html( eclat_events_excerpt( $post ) ) . '</p>';
				echo '<p class="eclat-ev__actions">';
				echo eclat_events_cta( $id ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
				echo '<a class="eclat-ev__btn eclat-ev__btn--ghost" href="' . esc_url( $link ) . '">' . esc_html( eclat_events_t( 'details' ) ) . '<span class="screen-reader-text">: ' . esc_html( $title ) . '</span></a>';
				echo '</p></div>';
				if ( has_post_thumbnail( $id ) ) {
					echo '<div class="eclat-ev__media"><a href="' . esc_url( $link ) . '" tabindex="-1" aria-hidden="true">';
					echo get_the_post_thumbnail( $id, 'large', array( 'class' => 'eclat-ev__img', 'alt' => '', 'sizes' => '(min-width: 980px) 510px, 100vw' ) );
					echo '</a></div>';
				}
				echo '</li>';
			}
			echo '</ol>';
		} else {
			echo '<p class="eclat-ev__empty">' . esc_html( eclat_events_t( 'empty' ) ) . '</p>';
		}

		if ( 'yes' === $atts['past'] ) {
			$past = eclat_events_query( true, $atts['past_limit'] );
			if ( $past->have_posts() ) {
				echo '<section class="eclat-ev__past"><h2 class="eclat-ev__heading">' . esc_html( eclat_events_t( 'past' ) ) . '</h2><ul>';
				foreach ( $past->posts as $post ) {
					$venue = eclat_events_get( $post->ID, 'venue' );
					printf(
						'<li><span class="eclat-ev__past-date">%s</span><a href="%s">%s</a>%s</li>',
						esc_html( eclat_events_date_text( eclat_events_timestamp( $post->ID ), false ) ),
						esc_url( eclat_events_link( $post->ID ) ),
						esc_html( get_the_title( $post ) ),
						$venue ? '<span class="eclat-ev__past-venue">' . esc_html( $venue ) . '</span>' : ''
					);
				}
				echo '</ul></section>';
			}
		}

		echo '</div>';
		return ob_get_clean();
	}
);

/* -------------------------------------------------------------------------
 * Single event page: details panel + registration, added around the content
 * ---------------------------------------------------------------------- */

add_filter(
	'the_content',
	function ( $content ) {
		if ( ! is_singular( ECLAT_EVENTS_TYPE ) || ! is_main_query() || get_the_ID() !== get_queried_object_id() ) {
			return $content;
		}
		$id = get_the_ID();

		$panel = '<aside class="eclat-ev-single">';
		if ( eclat_events_timestamp( $id ) ) {
			$panel .= '<p class="eclat-ev__when">' . esc_html( eclat_events_format_when( $id, true, ' · ' ) ) . '</p>';
		}
		$panel .= eclat_events_facts( $id );
		$panel .= eclat_events_is_past( $id )
			? '<p class="eclat-ev-single__note">' . esc_html( eclat_events_t( 'is_past' ) ) . '</p>'
			: '<p class="eclat-ev__actions">' . eclat_events_cta( $id ) . '</p>';
		$panel .= '</aside>';

		$footer = '';
		$back   = eclat_events_page_url();
		if ( $back ) {
			$footer = '<p class="eclat-ev-single__back"><a href="' . esc_url( $back ) . '">← ' . esc_html( eclat_events_t( 'back' ) ) . '</a></p>';
		}
		$cta = eclat_events_cta( $id );
		if ( $cta ) {
			$footer = '<p class="eclat-ev-single__cta">' . $cta . '</p>' . $footer;
		}

		return $panel . $content . $footer;
	},
	20
);

/* -------------------------------------------------------------------------
 * Assets + structured data (schema.org/Event for search engines)
 * ---------------------------------------------------------------------- */

add_action(
	'wp_enqueue_scripts',
	function () {
		// Parisienne (script headings) and Noto Sans (buttons), as on eclatwinetour.com.
		wp_register_style( 'eclat-events-font', 'https://fonts.googleapis.com/css2?family=Noto+Sans:wght@700&family=Parisienne&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_register_style( 'eclat-events', plugins_url( 'assets/eclat-events.css', __FILE__ ), array( 'eclat-events-font' ), ECLAT_EVENTS_VERSION );
		$post = get_post();
		if ( is_singular( ECLAT_EVENTS_TYPE ) || ( is_singular() && $post && has_shortcode( $post->post_content, 'eclat_events' ) ) ) {
			wp_enqueue_style( 'eclat-events' );
		}
	}
);

add_action(
	'wp_head',
	function () {
		if ( ! is_singular( ECLAT_EVENTS_TYPE ) ) {
			return;
		}
		$id   = get_queried_object_id();
		$date = eclat_events_get( $id, 'date' );
		if ( ! $date ) {
			return;
		}
		$start = eclat_events_get( $id, 'time_start' );
		$end   = eclat_events_get( $id, 'time_end' );
		$tz    = wp_timezone();
		$data  = array(
			'@context'            => 'https://schema.org',
			'@type'               => 'Event',
			'name'                => get_the_title( $id ),
			'startDate'           => $start ? ( new DateTime( "$date $start", $tz ) )->format( 'c' ) : $date,
			'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
			'eventStatus'         => 'https://schema.org/EventScheduled',
			'url'                 => get_permalink( $id ),
			'description'         => eclat_events_excerpt( get_post( $id ) ),
		);
		if ( $start && $end ) {
			$data['endDate'] = ( new DateTime( "$date $end", $tz ) )->format( 'c' );
		}
		$venue = eclat_events_get( $id, 'venue' );
		$addr  = eclat_events_get( $id, 'address' );
		if ( $venue || $addr ) {
			$data['location'] = array_filter(
				array(
					'@type'   => 'Place',
					'name'    => $venue ? $venue : $addr,
					'address' => $addr,
				)
			);
		}
		if ( has_post_thumbnail( $id ) ) {
			$data['image'] = get_the_post_thumbnail_url( $id, 'large' );
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
	}
);

/* -------------------------------------------------------------------------
 * Events › Settings: language of the public events page
 * ---------------------------------------------------------------------- */

add_action(
	'admin_init',
	function () {
		register_setting(
			'eclat_events',
			'eclat_events_lang',
			array(
				'default'           => 'auto',
				'sanitize_callback' => function ( $v ) {
					return in_array( $v, array( 'auto', 'hu', 'fr', 'en' ), true ) ? $v : 'auto';
				},
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'edit.php?post_type=' . ECLAT_EVENTS_TYPE,
			eclat_events_t( 'settings', true ),
			eclat_events_t( 'settings', true ),
			'manage_options',
			'eclat-events-settings',
			function () {
				$lang = get_option( 'eclat_events_lang', 'auto' );
				echo '<div class="wrap"><h1>' . esc_html( eclat_events_t( 'menu', true ) . ' – ' . eclat_events_t( 'settings', true ) ) . '</h1>';
				settings_errors();
				echo '<form method="post" action="options.php">';
				settings_fields( 'eclat_events' );
				echo '<table class="form-table" role="presentation"><tr><th scope="row"><label for="eclat_events_lang">' . esc_html( eclat_events_t( 'lang', true ) ) . '</label></th><td><select id="eclat_events_lang" name="eclat_events_lang">';
				foreach ( array( 'auto' => eclat_events_t( 'lang_auto', true ), 'hu' => 'Magyar', 'fr' => 'Français', 'en' => 'English' ) as $value => $label ) {
					printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( $lang, $value, false ), esc_html( $label ) );
				}
				echo '</select></td></tr></table>';
				echo '<p class="description">' . esc_html( eclat_events_t( 'usage', true ) ) . '</p>';
				submit_button();
				echo '</form></div>';
			}
		);
	}
);

/* -------------------------------------------------------------------------
 * Polylang (free) has no REST support: let editors read/set a page's language
 * and link its translations, so the events pages can be set up remotely.
 * PUT /wp/v2/pages/<id>  { "eclat_pll": { "lang": "hu", "translations": { "en": 1, "hu": 2 } } }
 * ---------------------------------------------------------------------- */

add_action(
	'rest_api_init',
	function () {
		if ( ! function_exists( 'pll_set_post_language' ) || ! function_exists( 'pll_save_post_translations' ) ) {
			return;
		}
		register_rest_field(
			'page',
			'eclat_pll',
			array(
				'get_callback'    => function ( $page ) {
					return array(
						'lang'         => pll_get_post_language( $page['id'] ),
						'translations' => pll_get_post_translations( $page['id'] ),
					);
				},
				'update_callback' => function ( $value, $post ) {
					if ( ! is_array( $value ) ) {
						return true;
					}
					if ( ! empty( $value['lang'] ) ) {
						pll_set_post_language( $post->ID, sanitize_key( $value['lang'] ) );
					}
					if ( ! empty( $value['translations'] ) && is_array( $value['translations'] ) ) {
						$ids = array();
						foreach ( $value['translations'] as $lang => $id ) {
							$id = absint( $id );
							if ( $id && current_user_can( 'edit_post', $id ) ) {
								$ids[ sanitize_key( $lang ) ] = $id;
							}
						}
						pll_save_post_translations( $ids );
					}
					return true;
				},
				'schema'          => array(
					'type'    => 'object',
					'context' => array( 'edit' ),
				),
			)
		);
	}
);
