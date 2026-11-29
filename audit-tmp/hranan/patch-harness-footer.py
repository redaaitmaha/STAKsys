#!/usr/bin/env python3
"""Teach the seed harness to also verify the footer (the reported UX bug).

The harness already exercised the seed. It did not exercise the footer, which
is where the live site was broken: kuvajmo_footer_pages() looked up English
slugs that do not exist, so the „Pravno“ column silently vanished and six
pages had no link anywhere.

This patch:
  * makes the fake store return real WP_Post objects (the theme helpers use
    `instanceof WP_Post`)
  * adds the WP API the theme needs at load/render time: WP_Widget, add_filter,
    get_post, has_nav_menu, wp_nav_menu, get_bloginfo, get_permalink,
    is_active_sidebar, dynamic_sidebar, wp_footer, esc_html_e
  * teaches get_posts() about meta_key / numberposts / post_name__in (the
    footer query uses them)
  * loads the real functions.php (which pulls inc/*) instead of inc/seed.php
  * asserts: footer page map == content.txt pages, the page helpers behave,
    and footer.php actually renders links to all 8 pages (with and without an
    assigned footer menu)

Usage:  python patch-harness-footer.py
"""
import io
import sys

PATH = "C:/hranan/tools/test-seed-shim.php"

STUBS = """
/* --------------------- lažni WP_Post / WP_Widget + delovi API-ja --------------------- */

class WP_Post {
	public $ID = 0;
	public $post_type = 'post';
	public $post_name = '';
	public $post_title = '';
	public $post_content = '';
	public $post_excerpt = '';
	public $post_status = 'draft';
	public $post_author = 1;
}

class WP_Widget {
	public function __construct( $id_base = '', $name = '', $widget_options = array() ) {}
	public function get_field_id( $field ) { return 'w-' . $field; }
	public function get_field_name( $field ) { return 'w-' . $field; }
}

function add_filter() { return true; }

function get_post( $post = null ) {
	if ( $post instanceof WP_Post ) {
		return $post;
	}
	if ( is_numeric( $post ) ) {
		return isset( $GLOBALS['km_posts'][ (int) $post ] ) ? $GLOBALS['km_posts'][ (int) $post ] : null;
	}
	return isset( $GLOBALS['post'] ) ? $GLOBALS['post'] : null;
}

function has_nav_menu( $location ) {
	$locations = isset( $GLOBALS['km_mods']['nav_menu_locations'] ) ? (array) $GLOBALS['km_mods']['nav_menu_locations'] : array();
	return ! empty( $locations[ $location ] );
}

function wp_nav_menu( $args = array() ) {
	$location  = isset( $args['theme_location'] ) ? $args['theme_location'] : '';
	$locations = isset( $GLOBALS['km_mods']['nav_menu_locations'] ) ? (array) $GLOBALS['km_mods']['nav_menu_locations'] : array();

	if ( $location && ! empty( $locations[ $location ] ) ) {
		echo '<ul>';
		foreach ( (array) wp_get_nav_menu_items( (int) $locations[ $location ] ) as $item ) {
			echo '<li><a href="#">' . $item->title . '</a></li>';
		}
		echo '</ul>';
		return;
	}

	if ( ! empty( $args['fallback_cb'] ) && is_callable( $args['fallback_cb'] ) ) {
		call_user_func( $args['fallback_cb'] );
	}
}

function get_bloginfo( $show = '' ) { return 'Kuvajmo'; }

function get_permalink( $post = null ) {
	$post = get_post( $post );
	return 'https://kuvajmo.example.test/' . ( $post ? $post->post_name : '' ) . '/';
}

function is_active_sidebar( $id ) { return false; }
function dynamic_sidebar( $id ) { return false; }
function wp_footer() { return true; }
function esc_html_e( $text, $domain = 'default' ) { echo esc_html( $text ); }

"""

OLD_GET_POSTS = """function get_posts( $args = array() ) {
\t$type   = isset( $args['post_type'] ) ? $args['post_type'] : 'post';
\t$status = isset( $args['post_status'] ) ? $args['post_status'] : 'publish';
\t$number = isset( $args['posts_per_page'] ) ? (int) $args['posts_per_page'] : 5;
\t$out    = array();
\tforeach ( $GLOBALS['km_posts'] as $post ) {
\t\tif ( $post->post_type === $type && ( 'any' === $status || $post->post_status === $status ) ) {
\t\t\t$out[] = $post;
\t\t}
\t}
\t// orderby title support (dovoljno za placeholder sken).
\tif ( isset( $args['orderby'] ) && 'title' === $args['orderby'] ) {
\t\tusort( $out, function ( $a, $b ) { return strcmp( $a->post_title, $b->post_title ); } );
\t}
\treturn array_slice( $out, 0, $number );
}"""

NEW_GET_POSTS = """function get_posts( $args = array() ) {
\t$type   = isset( $args['post_type'] ) ? $args['post_type'] : 'post';
\t$status = isset( $args['post_status'] ) ? $args['post_status'] : 'publish';
\t$types  = (array) $type;

\tif ( isset( $args['numberposts'] ) ) {
\t\t$number = (int) $args['numberposts'];
\t} elseif ( isset( $args['posts_per_page'] ) ) {
\t\t$number = (int) $args['posts_per_page'];
\t} else {
\t\t$number = 5;
\t}

\t$out = array();
\tforeach ( $GLOBALS['km_posts'] as $post ) {
\t\tif ( ! in_array( $post->post_type, $types, true ) ) {
\t\t\tcontinue;
\t\t}
\t\tif ( 'any' !== $status && $post->post_status !== $status ) {
\t\t\tcontinue;
\t\t}
\t\tif ( isset( $args['post_name__in'] ) && ! in_array( $post->post_name, (array) $args['post_name__in'], true ) ) {
\t\t\tcontinue;
\t\t}
\t\tif ( isset( $args['meta_key'] ) ) {
\t\t\t$meta = isset( $GLOBALS['km_meta'][ $post->ID ][ $args['meta_key'] ] ) ? $GLOBALS['km_meta'][ $post->ID ][ $args['meta_key'] ] : '';
\t\t\tif ( '' === (string) $meta ) {
\t\t\t\tcontinue;
\t\t\t}
\t\t}
\t\t$out[] = $post;
\t}

\t// orderby title support (dovoljno za placeholder sken i podnožje).
\tif ( isset( $args['orderby'] ) && false !== strpos( (string) $args['orderby'], 'title' ) ) {
\t\tusort( $out, function ( $a, $b ) { return strcmp( $a->post_title, $b->post_title ); } );
\t}

\treturn array_slice( $out, 0, $number );
}"""

FOOTER_TESTS = """/* ------------- Podnožje: svaka stranica iz content.txt mora imati link ------------- */

$km_expected = $golden['order'];
$km_found    = array_keys( kuvajmo_footer_pages() );
sort( $km_expected );
sort( $km_found );
if ( $km_expected !== $km_found ) {
\t$fail[] = 'footer pages differ from content.txt: ' . implode( ', ', $km_found );
}

$km_kontakt = get_page_by_path( 'kontakt', OBJECT, 'page' );
if ( ! $km_kontakt ) {
\t$fail[] = 'kontakt page missing for helper checks';
} else {
\tif ( 'kontakt' !== kuvajmo_page_content_key( $km_kontakt ) ) {
\t\t$fail[] = 'kuvajmo_page_content_key() wrong for kontakt';
\t}
\tif ( ! kuvajmo_is_static_page( $km_kontakt ) ) {
\t\t$fail[] = 'kuvajmo_is_static_page() false for a content.txt page';
\t}
\tif ( ! kuvajmo_is_contact_page( $km_kontakt ) ) {
\t\t$fail[] = 'kuvajmo_is_contact_page() false for kontakt';
\t}
\tif ( kuvajmo_is_contact_page( get_page_by_path( 'o-nama', OBJECT, 'page' ) ) ) {
\t\t$fail[] = 'kuvajmo_is_contact_page() true for o-nama';
\t}
}

$km_plain_id   = wp_insert_post( array(
\t'post_type'   => 'page',
\t'post_name'   => 'bez-markera',
\t'post_title'  => 'Bez markera',
\t'post_status' => 'publish',
) );
$km_plain_page = get_page_by_path( 'bez-markera', OBJECT, 'page' );
if ( kuvajmo_is_static_page( $km_plain_page ) || kuvajmo_is_contact_page( $km_plain_page ) ) {
\t$fail[] = 'page without the content key must not be static/contact';
}
if ( '' !== kuvajmo_page_content_key( $km_plain_page ) ) {
\t$fail[] = 'page without the content key returned a key';
}
wp_delete_post( $km_plain_id, true );

/* (a) bez dodeljenog menija u podnožju: kolona „Pravno“ izlistava stranice iz content.txt */
$GLOBALS['km_mods']['nav_menu_locations'] = array();
ob_start();
require dirname( __DIR__ ) . '/kuvajmo/footer.php';
$km_footer_fallback = ob_get_clean();

if ( false === strpos( $km_footer_fallback, 'Pravno' ) ) {
\t$fail[] = 'footer „Pravno“ column missing when no menu is assigned';
}

$km_linked = 0;
foreach ( $golden['pages'] as $km_page ) {
\tif ( false !== strpos( $km_footer_fallback, '>' . $km_page['title'] . '</a>' ) ) {
\t\t$km_linked++;
\t}
}
if ( $km_linked !== count( $golden['pages'] ) ) {
\t$fail[] = 'footer links only ' . $km_linked . ' of ' . count( $golden['pages'] ) . ' pages from content.txt';
}

/* (b) sa dodeljenim menijem: kolona prikazuje stavke tog menija */
$GLOBALS['km_mods']['nav_menu_locations'] = array( 'footer' => $footer_id );
ob_start();
require dirname( __DIR__ ) . '/kuvajmo/footer.php';
$km_footer_with_menu = ob_get_clean();

if ( false === strpos( $km_footer_with_menu, 'Podešavanja kolačića' ) ) {
\t$fail[] = 'footer menu items are not rendered when the location is assigned';
}
if ( false === strpos( $km_footer_with_menu, 'Autorska prava i izvori slika' ) ) {
\t$fail[] = 'footer menu lost a page item';
}

echo "\\nfooter: bez menija -> {$km_linked} linkova ka stranicama iz content.txt; sa menijem -> stavke menija „Footer Menu“\\n";

"""


def main():
    with io.open(PATH, encoding="utf-8") as fh:
        text = fh.read()

    steps = [
        # real object type, like WordPress
        ("\t$post              = new stdClass();", "\t$post              = new WP_Post();"),
        # stubs the theme needs at load/render time (before the first use)
        ("/* ------------------------------- poste / sadržaj ------------------------------ */",
         STUBS + "/* ------------------------------- poste / sadržaj ------------------------------ */"),
        (OLD_GET_POSTS, NEW_GET_POSTS),
        # load the theme the way WordPress does: functions.php pulls inc/*
        ("require dirname( __DIR__ ) . '/kuvajmo/inc/seed.php';",
         "require dirname( __DIR__ ) . '/kuvajmo/functions.php';"),
        # the new assertions
        ("/* Rezultat. */", FOOTER_TESTS + "/* Rezultat. */"),
    ]

    for old, new in steps:
        if old in text:
            text = text.replace(old, new, 1)
        else:
            sys.exit("anchor not found: %s" % old.splitlines()[0][:90])

    with io.open(PATH, "w", encoding="utf-8", newline="\n") as fh:
        fh.write(text)

    print("OK  harness extended (WP_Post/WP_Widget stubs, meta_key, functions.php, footer tests)")


if __name__ == "__main__":
    main()
