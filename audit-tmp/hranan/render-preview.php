<?php
/**
 * Kuvajmo — statični pregled CELOG sajta (bez WordPressa).
 *
 * Iscrtava PRAVI kod teme: `header.php` (sa pravim menijem iz `inc/seed.php`),
 * `front-page.php`, `page.php` i `footer.php`, za svih 8 stranica iz
 * `kuvajmo/content.txt`. Služi da se pre postavljanja na WordPress vidi da je
 * svaka stranica dostupna — u navigaciji, u podnožju i preko „Prethodna/Sledeća“.
 *
 * Pokretanje:  /c/xampp/php/php.exe tools/render-preview.php
 * Izlaz:       kuvajmo-preview/index.html + kuvajmo-preview/<slug>.html
 *              (otvoriti iz korena projekta: kuvajmo-preview/index.html)
 *
 * Nije zamena za test na pravom WordPressu: baza je lažna, pa su liste
 * recepata prazne i `Recepti` (arhiva iz dodatka) ne postoji.
 *
 * @package Kuvajmo
 */

error_reporting( E_ALL );
ini_set( 'display_errors', '1' );

define( 'KM_ROOT', dirname( __DIR__ ) );
define( 'KM_THEME_DIR', KM_ROOT . '/kuvajmo' );
define( 'KM_OUT_DIR', KM_ROOT . '/kuvajmo-preview' );
define( 'KM_SITE', 'https://kuvajmo.example.test' );
define( 'KM_ASSETS', '../kuvajmo' ); // stranice pregleda su u /kuvajmo-preview/
define( 'ABSPATH', KM_ROOT . '/' );

/* =====================================================================
   1. WordPress šimovi — samo ono što temi treba da se iscrta
   ===================================================================== */

/* --- prevod i escape --- */
function __( $text, $domain = 'default' ) { return $text; }
function _e( $text, $domain = 'default' ) { echo $text; }
function _x( $text, $context, $domain = 'default' ) { return $text; }
function _n( $single, $plural, $number, $domain = 'default' ) { return ( 1 === (int) $number ) ? $single : $plural; }
function esc_html( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_html__( $text, $domain = 'default' ) { return esc_html( $text ); }
function esc_html_e( $text, $domain = 'default' ) { echo esc_html( $text ); }
function esc_attr( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_attr__( $text, $domain = 'default' ) { return esc_attr( $text ); }
function esc_attr_e( $text, $domain = 'default' ) { echo esc_attr( $text ); }
function esc_textarea( $text ) { return esc_html( $text ); }
function esc_url( $url ) { return htmlspecialchars( (string) $url, ENT_QUOTES, 'UTF-8' ); }
function esc_js( $text ) { return esc_attr( $text ); }
function wp_kses_post( $html ) { return (string) $html; }
function wp_strip_all_tags( $text ) { return trim( strip_tags( (string) $text ) ); }
function wp_trim_words( $text, $num = 55, $more = null ) {
	$words = preg_split( '/\s+/u', (string) $text, -1, PREG_SPLIT_NO_EMPTY );
	if ( count( $words ) <= $num ) {
		return implode( ' ', $words );
	}
	return implode( ' ', array_slice( $words, 0, $num ) ) . '…';
}
function antispambot( $email ) { return $email; }

/* --- kuke --- */
$GLOBALS['km_hooks']   = array();
$GLOBALS['km_styles']  = array();
$GLOBALS['km_scripts'] = array();
$GLOBALS['km_current_page'] = null;
$GLOBALS['km_loop_post']    = null;
$GLOBALS['km_loop_done']    = true;
$GLOBALS['km_localized']    = array();
function add_action( $tag, $cb, $priority = 10, $args = 1 ) { $GLOBALS['km_hooks'][ $tag ][] = $cb; return true; }
function add_filter( $tag, $cb, $priority = 10, $args = 1 ) { $GLOBALS['km_hooks'][ $tag ][] = $cb; return true; }
function apply_filters( $tag, $value ) { return $value; }
function remove_action( $tag, $cb, $priority = 10 ) { return true; }
function remove_filter( $tag, $cb, $priority = 10 ) { return true; }
function has_action( $tag, $cb = false ) { return false; }
function did_action( $tag ) { return 0; }
function wp_dequeue_style( $handle ) {}
function wp_dequeue_script( $handle ) {}
function wp_deregister_script( $handle ) {}
function wp_deregister_style( $handle ) {}
function add_shortcode( $tag, $cb ) { return true; }
function do_action( $tag ) {
	foreach ( (array) ( isset( $GLOBALS['km_hooks'][ $tag ] ) ? $GLOBALS['km_hooks'][ $tag ] : array() ) as $km_cb ) {
		if ( is_callable( $km_cb ) ) {
			call_user_func( $km_cb );
		}
	}
}
function wp_enqueue_style( $handle, $src = '', $deps = array(), $ver = null ) { if ( $src ) { $GLOBALS['km_styles'][] = $src; } }
function wp_enqueue_script( $handle, $src = '', $deps = array(), $ver = null, $footer = false ) { if ( $src ) { $GLOBALS['km_scripts'][] = $src; } }
function wp_add_inline_style() {}
function wp_localize_script( $handle, $name, $data = array() ) {
	$GLOBALS['km_localized'][ $name ] = $data;
}
function wp_script_is() { return false; }
function wp_get_theme() { return new stdClass(); }
function is_admin() { return false; }
function wp_doing_ajax() { return false; }
function is_customize_preview() { return false; }
function is_feed() { return false; }
function is_robots() { return false; }
function wp_is_mobile() { return false; }

/* --- putanje i URL-ovi (lokalni, da linkovi pregleda rade) --- */
function get_template_directory() { return KM_THEME_DIR; }
function get_stylesheet_directory() { return KM_THEME_DIR; }
function get_template_directory_uri() { return 'kuvajmo'; }
function get_stylesheet_uri() { return 'kuvajmo/style.css'; }
function admin_url( $path = '' ) { return KM_SITE . '/wp-admin/' . ltrim( (string) $path, '/' ); }
function get_site_url() { return KM_SITE; }
function trailingslashit( $value ) { return rtrim( (string) $value, '/' ) . '/'; }
function untrailingslashit( $value ) { return rtrim( (string) $value, '/' ); }

/**
 * Putanja sajta -> lokalni fajl pregleda (`null` kada u pregledu ne postoji).
 */
function km_preview_local( $path ) {
	$path = '/' . ltrim( (string) $path, '/' );
	if ( '/' === $path ) {
		return 'index.html';
	}
	if ( preg_match( '#^/([a-z0-9-]+)/$#', $path, $m ) && isset( $GLOBALS['km_pages_by_slug'][ $m[1] ] ) ) {
		return $m[1] . '.html';
	}
	return null;
}

function home_url( $path = '' ) {
	$local = km_preview_local( $path );
	return ( null !== $local ) ? $local : KM_SITE . '/' . ltrim( (string) $path, '/' );
}
function get_permalink( $post = null ) {
	$post = get_post( $post );
	return $post ? $post->post_name . '.html' : home_url( '/' );
}
function the_permalink( $post = null ) { echo esc_url( get_permalink( $post ) ); }

/* --- post i petlja --- */
class WP_Post {
	public $ID = 0;
	public $post_type = 'page';
	public $post_name = '';
	public $post_title = '';
	public $post_content = '';
	public $post_excerpt = '';
	public $post_status = 'publish';
	public $post_author = 1;
}

class WP_Query {
	public function __construct( $args = array() ) {}
	public function have_posts() { return false; }
	public function the_post() {}
	public function rewind_posts() {}
}

class WP_Widget {
	public function __construct( $id_base = '', $name = '', $widget_options = array() ) {}
	public function get_field_id( $field ) { return 'w-' . $field; }
	public function get_field_name( $field ) { return 'w-' . $field; }
}

function get_post( $post = null ) {
	if ( $post instanceof WP_Post ) {
		return $post;
	}
	if ( is_numeric( $post ) && isset( $GLOBALS['km_posts'][ (int) $post ] ) ) {
		return $GLOBALS['km_posts'][ (int) $post ];
	}
	return isset( $GLOBALS['post'] ) ? $GLOBALS['post'] : null;
}
function get_the_ID() { return $GLOBALS['post'] ? $GLOBALS['post']->ID : 0; }
function the_ID() { echo (int) get_the_ID(); }
function get_the_title( $post = null ) { $post = get_post( $post ); return $post ? $post->post_title : ''; }
function the_title() { echo esc_html( get_the_title() ); }
function get_the_content( $more = null ) { return $GLOBALS['post'] ? $GLOBALS['post']->post_content : ''; }
function the_content() { echo get_the_content(); }
function get_the_excerpt( $post = null ) { $post = get_post( $post ); return $post ? $post->post_excerpt : ''; }
function get_the_modified_date( $format = '' ) { return '8. oktobar 2026.'; }
function get_the_date( $format = '' ) { return '8. oktobar 2026.'; }
function post_class( $class = '' ) { echo 'class="' . esc_attr( trim( 'page hentry ' . $class ) ) . '"'; }
function body_class( $class = '' ) {
	$post = get_post();
	$slug = $post ? $post->post_name : 'home';
	echo 'class="' . esc_attr( trim( 'page page-id-' . (int) get_the_ID() . ' page-' . $slug . ' ' . $class ) ) . '"';
}
function is_page() { return null !== $GLOBALS['km_current_page']; }
function is_singular() { return is_page(); }
function is_front_page() { return null === $GLOBALS['km_current_page']; }
function is_home() { return is_front_page(); }
function is_search() { return false; }
function is_404() { return false; }
function is_active_sidebar( $id ) { return false; }
function dynamic_sidebar( $id ) { return false; }
function have_posts() {
	if ( ! empty( $GLOBALS['km_loop_done'] ) ) {
		return false;
	}
	return (bool) $GLOBALS['km_loop_post'];
}
function the_post() {
	$GLOBALS['post']         = $GLOBALS['km_loop_post'];
	$GLOBALS['km_loop_done'] = true;
}
function setup_postdata( $post ) { $GLOBALS['post'] = $post; return true; }
function wp_reset_postdata() { return true; }
function get_query_var( $var ) { return ( 'page' === $var ) ? 1 : ''; }
function has_post_thumbnail( $post = null ) { return false; }
function get_post_thumbnail_id( $post = null ) { return 0; }
function wp_get_attachment_image( $id, $size = '', $icon = false, $attr = array() ) { return ''; }
function get_post_field( $field, $post = null ) { $post = get_post( $post ); return $post ? $post->$field : ''; }
function get_the_author_meta( $field, $user_id = 0 ) { return 'Kuvajmo'; }
function get_author_posts_url( $id ) { return '#'; }
function get_avatar() { return ''; }
function get_comments_number( $post = null ) { return 0; }
function comments_open( $post = null ) { return false; }
function get_the_category( $post = null ) { return array(); }
function get_the_tags( $post = null ) { return array(); }
function get_post_type_archive_link( $type ) { return '#'; }
function get_term_link( $term ) { return '#'; }
function post_type_exists( $type ) { return false; }
function taxonomy_exists( $tax ) { return false; }
function is_wp_error( $thing ) { return $thing instanceof WP_Error; }
function get_terms( $args = array() ) { return array(); }
function get_category_link( $id ) { return '#'; }

class WP_Error {
	public function get_error_message() { return ''; }
}

/* --- meta, opcije, korisnici --- */
function get_post_meta( $id, $key = '', $single = false ) {
	if ( isset( $GLOBALS['km_meta'][ (int) $id ][ $key ] ) ) {
		return $GLOBALS['km_meta'][ (int) $id ][ $key ];
	}
	return ( false === $single ) ? array() : '';
}
function update_post_meta() { return true; }
function get_option( $key, $default = false ) {
	if ( 'sticky_posts' === $key ) {
		return array();
	}
	return $default;
}
function update_option() { return true; }
function get_theme_mod( $key, $default = '' ) { return $default; }
function set_theme_mod() { return true; }
function current_user_can( $cap ) { return false; }
function is_user_logged_in() { return false; }
function register_nav_menus( $locations = array() ) {
	$GLOBALS['km_nav_locations'] = array_merge(
		isset( $GLOBALS['km_nav_locations'] ) ? $GLOBALS['km_nav_locations'] : array(),
		$locations
	);
	return true;
}
function load_theme_textdomain() { return true; }
function load_child_theme_textdomain() { return true; }
function add_theme_support() { return true; }
function set_post_thumbnail_size() {}
function add_image_size() {}
function wp_get_nav_menu_object( $name ) { return null; }
function wp_get_nav_menu_items( $id ) { return array(); }

/* --- meniji: pravi podaci iz `inc/seed.php`, iscrtani kao u WordPressu --- */
function has_nav_menu( $location ) { return ! empty( $GLOBALS['km_menus'][ $location ] ); }

function wp_nav_menu( $args = array() ) {
	$location = isset( $args['theme_location'] ) ? $args['theme_location'] : '';
	$items    = isset( $GLOBALS['km_menus'][ $location ] ) ? $GLOBALS['km_menus'][ $location ] : array();

	if ( ! $items ) {
		if ( ! empty( $args['fallback_cb'] ) && is_callable( $args['fallback_cb'] ) ) {
			call_user_func( $args['fallback_cb'], $args );
		}
		return;
	}

	$current = $GLOBALS['km_current_page'];
	$menu_class = isset( $args['menu_class'] ) ? $args['menu_class'] : '';
	$wrap       = isset( $args['items_wrap'] ) ? $args['items_wrap'] : '<ul id="%1$s" class="%2$s">%3$s</ul>';
	$classes    = trim( 'menu ' . $menu_class );
	$li         = '';

	foreach ( $items as $item ) {
		/* WP obeleži i prilagođene stavke koje vode na trenutnu stranicu. */
		$is_current = ( $current ? $item['slug'] === $current : 'index.html' === $item['href'] );
		$class      = 'menu-item menu-item-type-' . $item['wp_type'] . ( $is_current ? ' current-menu-item' : '' );
		$title      = '';
		$href       = $item['href'];

		if ( 0 === strpos( $href, KM_SITE ) ) {
			/* Stranica koja u ovom pregledu ne postoji (npr. arhiva „Recepti“). */
			$href  = '#';
			$title = ' title="' . esc_attr__( 'Arhiva postoji samo na WordPressu — nije deo ovog pregleda', 'kuvajmo' ) . '"';
			$class .= ' km-preview-off';
		}

		$li .= '<li class="' . esc_attr( $class ) . '"><a href="' . esc_url( $href ) . '"' . $title
			. ( $is_current ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['title'] ) . '</a></li>';
	}

	printf(
		$wrap,
		'menu-' . esc_attr( $location ),
		esc_attr( $classes ),
		$li
	);
}

/* --- tema: šabloni --- */
function get_header( $name = null ) { require KM_THEME_DIR . '/header.php'; }
function get_footer( $name = null ) { require KM_THEME_DIR . '/footer.php'; }
function get_sidebar( $name = null ) { require KM_THEME_DIR . '/sidebar.php'; }
function get_template_part( $slug, $name = '' ) {
	foreach ( array( $slug . ( $name ? '-' . $name : '' ), $slug ) as $km_file ) {
		$km_path = KM_THEME_DIR . '/' . $km_file . '.php';
		if ( file_exists( $km_path ) ) {
			require $km_path;
			return;
		}
	}
}
function language_attributes() { echo 'lang="sr-Latn"'; }
function bloginfo( $show = '' ) {
	if ( 'charset' === $show ) {
		echo 'UTF-8';
	} else {
		echo esc_html( get_bloginfo( $show ) );
	}
}
function get_bloginfo( $show = '' ) { return 'Kuvajmo'; }
function has_custom_logo() { return false; }
function get_search_query() { return ''; }
function get_search_form() { return ''; }
function get_privacy_policy_url() { return home_url( '/politika-privatnosti/' ); }
function wp_head() {
	$km_title = $GLOBALS['km_current_page'] ? get_the_title() : 'Naslovna';
	echo "\t<title>" . esc_html( $km_title ) . " &mdash; Kuvajmo</title>\n";
	echo "\t<!-- Pregled: pravi style.css + lokalni fontovi teme -->\n";
	echo "\t<link rel=\"stylesheet\" href=\"" . esc_url( KM_ASSETS . '/style.css' ) . "\">\n";
	echo "\t<link rel=\"stylesheet\" href=\"" . esc_url( KM_ASSETS . '/assets/fonts/fonts.css' ) . "\">\n";
	/* Tema enqueue-uje isti style.css — preskočimo duplikat. */
	foreach ( (array) $GLOBALS['km_styles'] as $km_src ) {
		$km_rel = preg_replace( '#^https?://[^/]+/#', '', (string) $km_src );
		if ( 'kuvajmo/style.css' === $km_rel ) {
			continue;
		}
		echo "\t<link rel=\"stylesheet\" href=\"" . esc_url( KM_ASSETS . '/' . ltrim( str_replace( 'kuvajmo/', '', $km_rel ), '/' ) ) . "\">\n";
	}
	echo "\t<style>\n"
		. "\t.km-preview-note{position:sticky;top:0;z-index:9999;display:flex;gap:.6rem;flex-wrap:wrap;\n"
		. "\t\talign-items:center;justify-content:space-between;padding:.5rem .9rem;font:600 .78rem/1.4 system-ui,sans-serif;\n"
		. "\t\tbackground:#18181b;color:#fafafa}\n"
		. "\t.km-preview-note a{color:#fca982;text-decoration:underline}\n"
		. "\t.km-preview-note .km-pv-links{display:flex;gap:.55rem;flex-wrap:wrap}\n"
		. "\t.km-preview-note .km-pv-links a{color:#e4e4e7;text-decoration:none;border-bottom:1px dotted #71717a}\n"
		. "\t.km-preview-note .km-pv-links a.here{color:#fff;border-bottom-color:#e85416}\n"
		. "\ta.km-preview-off{border-bottom:1px dotted currentColor;opacity:.72}\n"
		. "\t</style>\n";
}
function wp_footer() {
	foreach ( (array) ( isset( $GLOBALS['km_localized'] ) ? $GLOBALS['km_localized'] : array() ) as $km_name => $km_data ) {
		echo '<script>var ' . esc_js( $km_name ) . ' = ' . wp_json_encode( $km_data ) . ";</script>\n";
	}
	foreach ( (array) $GLOBALS['km_scripts'] as $km_src ) {
		$km_rel = preg_replace( '#^https?://[^/]+/#', '', (string) $km_src );
		echo '<script src="' . esc_url( KM_ASSETS . '/' . str_replace( 'kuvajmo/', '', $km_rel ) ) . '"></script>' . "\n";
	}
}
function wp_body_open() {}
function wp_nonce_field( $action = -1, $name = '_wpnonce', $referer = true, $echo = true ) {
	$html = sprintf( '<input type="hidden" name="%s" value="preview-nonce-0000">', esc_attr( $name ) );
	if ( $echo ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	return $html;
}
function wp_die( $message = '' ) { throw new RuntimeException( 'wp_die: ' . $message ); }
function wp_safe_redirect( $url ) { return true; }
function get_search_form_fallback() { return ''; }
function sanitize_key( $key ) { return preg_replace( '/[^a-z0-9_-]/', '', strtolower( (string) $key ) ); }
function wp_unslash( $value ) { return is_string( $value ) ? stripslashes( $value ) : $value; }
function is_email( $email ) { return (bool) filter_var( (string) $email, FILTER_VALIDATE_EMAIL ); }
function absint( $value ) { return abs( (int) $value ); }
function wp_parse_args( $args, $defaults = array() ) { return array_merge( (array) $defaults, (array) $args ); }
function shortcode_exists( $tag ) { return false; }
function do_shortcode( $content ) { return $content; }
function wp_json_encode( $data ) { return json_encode( $data, JSON_UNESCAPED_UNICODE ); }

function remove_accents_shim( $text ) {
	return strtr(
		(string) $text,
		array(
			'č' => 'c', 'ć' => 'c', 'š' => 's', 'ž' => 'z', 'đ' => 'd',
			'Č' => 'C', 'Ć' => 'C', 'Š' => 'S', 'Ž' => 'Z', 'Đ' => 'D',
		)
	);
}
function sanitize_title( $title, $fallback_title = '', $context = 'save' ) {
	return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( remove_accents_shim( $title ) ) ), '-' );
}

function get_page_by_path( $slug, $return = null, $type = 'page' ) {
	foreach ( (array) $GLOBALS['km_posts'] as $km_post ) {
		if ( $km_post->post_name === $slug && $km_post->post_type === $type ) {
			return $km_post;
		}
	}
	return null;
}
function get_posts( $args = array() ) {
	$types  = (array) ( isset( $args['post_type'] ) ? $args['post_type'] : 'post' );
	$number = isset( $args['numberposts'] ) ? (int) $args['numberposts'] : 5;
	$out    = array();
	foreach ( (array) $GLOBALS['km_posts'] as $km_post ) {
		if ( ! in_array( $km_post->post_type, $types, true ) ) {
			continue;
		}
		if ( isset( $args['post_status'] ) && 'any' !== $args['post_status'] && $km_post->post_status !== $args['post_status'] ) {
			continue;
		}
		$out[] = $km_post;
	}
	usort( $out, 'km_sort_by_title' );
	return array_slice( $out, 0, $number );
}
function km_sort_by_title( $a, $b ) { return strcmp( $a->post_title, $b->post_title ); }

/* =====================================================================
   2. PRAVI KOD TEME — lažna baza, pravi šabloni
   ===================================================================== */

require KM_THEME_DIR . '/functions.php';

/* Tema sama enqueue-uje style.css i theme.js — pustimo taj pravi kod. */
do_action( 'wp_enqueue_scripts' );

/* Stranice iz `content.txt` = jedini izvor sadržaja i slugova. */
$km_content_pages          = kuvajmo_content_pages();
$GLOBALS['km_pages_by_slug'] = array();
$GLOBALS['km_posts']         = array();
$GLOBALS['km_meta']          = array();

$km_id = 100;
foreach ( $km_content_pages as $km_slug => $km_page ) {
	$km_post                = new WP_Post();
	$km_post->ID            = $km_id;
	$km_post->post_name     = $km_slug;
	$km_post->post_title    = $km_page['title'];
	$km_post->post_content  = $km_page['content'];
	$km_post->post_excerpt  = '';
	$GLOBALS['km_posts'][ $km_id ]                  = $km_post;
	$GLOBALS['km_meta'][ $km_id ]                   = array( '_kuvajmo_content_key' => $km_slug );
	$GLOBALS['km_pages_by_slug'][ $km_slug ]        = $km_post;
	$km_id++;
}

/* Meniji: isti izvor koji seed upisuje u WordPress (`kuvajmo_menu_items`). */
$GLOBALS['km_menus'] = array();
foreach ( kuvajmo_menu_items() as $km_location => $km_items ) {
	foreach ( $km_items as $km_item ) {
		$km_slug = '';
		if ( 'page' === $km_item['type'] && isset( $GLOBALS['km_pages_by_slug'][ $km_item['page_slug'] ] ) ) {
			$km_page_obj = $GLOBALS['km_pages_by_slug'][ $km_item['page_slug'] ];
			$km_href     = $km_page_obj->post_name . '.html';
			$km_slug     = $km_page_obj->post_name;
			$km_wp_type  = 'post_type';
		} else {
			$km_href    = $km_item['url'];
			$km_wp_type = 'custom';
		}
		$GLOBALS['km_menus'][ $km_location ][] = array(
			'title'   => $km_item['title'],
			'href'    => $km_href,
			'slug'    => $km_slug,
			'wp_type' => $km_wp_type,
		);
	}
}

/**
 * Iscrtava jedan šablon u HTML string.
 *
 * @param string      $template Relativna putanja šablona u temi.
 * @param WP_Post|null $page    Stranica koja se prikazuje (null = naslovna).
 * @return string
 */
function km_render( $template, $page = null ) {
	$GLOBALS['km_current_page'] = $page ? $page->post_name : null;
	$GLOBALS['km_loop_post']    = $page;
	$GLOBALS['km_loop_done']    = false;
	$GLOBALS['post']            = $page;

	ob_start();
	require KM_THEME_DIR . '/' . $template;
	return ob_get_clean();
}

/** Traka pregleda: svi fajlovi pregleda na jednom mestu. */
function km_preview_note( $current ) {
	$links = '<a class="' . ( null === $current ? 'here' : '' ) . '" href="index.html">Naslovna</a>';
	foreach ( array_keys( $GLOBALS['km_pages_by_slug'] ) as $km_slug ) {
		$title  = $GLOBALS['km_pages_by_slug'][ $km_slug ]->post_title;
		$links .= '<a class="' . ( $current === $km_slug ? 'here' : '' ) . '" href="' . esc_url( $km_slug . '.html' ) . '">'
			. esc_html( $title ) . '</a>';
	}
	return '<div class="km-preview-note"><span>Pregled šablona &middot; nije WordPress &middot; baza je lažna</span>'
		. '<nav class="km-pv-links" aria-label="Stranice u pregledu">' . $links . '</nav></div>';
}

/** Ubaci traku pregleda odmah posle <body ...>. */
function km_inject_note( $html, $current ) {
	$pos = strpos( $html, '<body' );
	$end = ( false === $pos ) ? false : strpos( $html, '>', $pos );
	if ( false === $end ) {
		return $html;
	}
	return substr( $html, 0, $end + 1 ) . "\n" . km_preview_note( $current ) . substr( $html, $end + 1 );
}

if ( ! is_dir( KM_OUT_DIR ) ) {
	mkdir( KM_OUT_DIR, 0777, true );
}

$km_written = array();

/* Naslovna (pravi `front-page.php`; liste recepata su prazne bez baze). */
file_put_contents( KM_OUT_DIR . '/index.html', km_inject_note( km_render( 'front-page.php' ), null ) );
$km_written[] = 'index.html';

/* Svaka stranica iz content.txt kroz pravi `page.php`. */
foreach ( $km_content_pages as $km_slug => $km_page ) {
	$km_html = km_render( 'page.php', $GLOBALS['km_pages_by_slug'][ $km_slug ] );

	/* Kontakt: prikaži i sva tri ispisa poruka (isti kod, drugi status u URL-u). */
	if ( 'kontakt' === $km_slug ) {
		$km_demo = '';
		foreach ( array( 'ok', 'nevalidno', 'previse' ) as $km_status ) {
			$_GET['kuvajmo_kontakt'] = $km_status;
			$km_demo                .= kuvajmo_contact_notice() . "\n";
		}
		unset( $_GET['kuvajmo_kontakt'] );
		$km_demo_block = '<section class="page-wrap" style="padding-top:0"><h2 class="cf-title" style="font-size:1.2rem">'
			. esc_html__( 'Pregled ispisa poruka (demo, nije deo teme)', 'kuvajmo' ) . '</h2>'
			. '<p class="cf-lead">' . esc_html__( 'Isti kod kao u formi, samo sa različitim statusom u URL-u.', 'kuvajmo' ) . '</p>'
			. $km_demo . '</section>';
		$km_html       = str_replace( '<footer class="foot"', $km_demo_block . '<footer class="foot"', $km_html );
	}

	$km_out = KM_OUT_DIR . '/' . $km_slug . '.html';
	file_put_contents( $km_out, km_inject_note( $km_html, $km_slug ) );
	$km_written[] = $km_slug . '.html';
}

echo 'OK  ' . KM_OUT_DIR . "\n";
echo '    fajlova: ' . count( $km_written ) . ' -> ' . implode( ', ', $km_written ) . "\n";
echo '    meni (primary): ' . count( $GLOBALS['km_menus']['primary'] ) . ' stavki, '
	. 'meni (footer): ' . count( $GLOBALS['km_menus']['footer'] ) . " stavki\n";
echo '    stilova iz teme: ' . count( $GLOBALS['km_styles'] ) . ', skripti: ' . count( $GLOBALS['km_scripts'] ) . "\n";
