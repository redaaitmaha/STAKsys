#!/usr/bin/env python3
"""Make tools/render-contact-preview.php render the theme's REAL footer.php.

The preview used to hand-write its footer, so it could not show the bug the
user hit (six pages with no link anywhere). It now renders kuvajmo/footer.php
through the preview shim, against a tiny fake page store built from the
content.txt parse — i.e. what a visitor actually sees.

Usage:  python patch-preview-footer.py
"""
import io
import sys

PATH = "C:/hranan/tools/render-contact-preview.php"

STUBS = r"""/* WordPress šimovi potrebni da se footer.php teme iscrta (nema WP-a ovde). */
class WP_Post {
	public $ID = 0;
	public $post_type = 'page';
	public $post_name = '';
	public $post_title = '';
	public $post_status = 'publish';
}
class WP_Widget {
	public function __construct( $id_base = '', $name = '', $widget_options = array() ) {}
	public function get_field_id( $field ) { return 'w-' . $field; }
	public function get_field_name( $field ) { return 'w-' . $field; }
}
function add_filter() { return true; }
function get_bloginfo( $show = '' ) { return 'Kuvajmo'; }
function has_nav_menu( $location ) { return false; /* pregled: grana bez dodeljenog menija u podnožju */ }
function wp_nav_menu( $args = array() ) {}
function is_active_sidebar( $id ) { return false; }
function dynamic_sidebar( $id ) { return false; }
function wp_footer() { return true; }
function get_the_title( $post = null ) { return is_object( $post ) ? $post->post_title : (string) $post; }
function get_permalink( $post = null ) { return 'https://kuvajmo.example.test/' . ( is_object( $post ) ? $post->post_name : '' ) . '/'; }
function get_post( $post = null ) {
	if ( $post instanceof WP_Post ) {
		return $post;
	}
	if ( is_numeric( $post ) && isset( $GLOBALS['km_prev_posts'][ (int) $post ] ) ) {
		return $GLOBALS['km_prev_posts'][ (int) $post ];
	}
	return null;
}
function get_page_by_path( $slug, $return = OBJECT, $type = 'page' ) {
	foreach ( (array) $GLOBALS['km_prev_posts'] as $km_post ) {
		if ( $km_post->post_name === $slug ) {
			return $km_post;
		}
	}
	return null;
}
function get_post_meta( $id, $key, $single = false ) {
	return isset( $GLOBALS['km_prev_meta'][ (int) $id ][ $key ] ) ? $GLOBALS['km_prev_meta'][ (int) $id ][ $key ] : '';
}
function get_posts( $args = array() ) {
	$types  = (array) ( isset( $args['post_type'] ) ? $args['post_type'] : 'post' );
	$number = isset( $args['numberposts'] ) ? (int) $args['numberposts'] : 5;
	$out    = array();
	foreach ( (array) $GLOBALS['km_prev_posts'] as $km_post ) {
		if ( ! in_array( $km_post->post_type, $types, true ) ) {
			continue;
		}
		if ( isset( $args['post_status'] ) && 'any' !== $args['post_status'] && $km_post->post_status !== $args['post_status'] ) {
			continue;
		}
		if ( isset( $args['meta_key'] ) && empty( $GLOBALS['km_prev_meta'][ $km_post->ID ][ $args['meta_key'] ] ) ) {
			continue;
		}
		$out[] = $km_post;
	}
	usort( $out, function ( $a, $b ) { return strcmp( $a->post_title, $b->post_title ); } );
	return array_slice( $out, 0, $number );
}

"""

STORE = r"""/*
 * Lažna baza stranica samo za podnožje: svaka stranica iz content.txt dobija
 * ID i marker `_kuvajmo_content_key` — isto što seed upiše u WordPress.
 */
$GLOBALS['km_prev_posts'] = array();
$GLOBALS['km_prev_meta']  = array();
$km_pid = 100;
foreach ( $km_pages as $km_slug => $km_page ) {
	$km_post              = new WP_Post();
	$km_post->ID          = $km_pid;
	$km_post->post_name   = $km_slug;
	$km_post->post_title  = $km_page['title'];
	$km_post->post_type   = 'page';
	$km_post->post_status = 'publish';

	$GLOBALS['km_prev_posts'][ $km_pid ] = $km_post;
	$GLOBALS['km_prev_meta'][ $km_pid ]  = array( '_kuvajmo_content_key' => $km_slug );
	$km_pid++;
}

/* Podnožje: iscrtava PRAVI footer.php teme (kolona „Pravno“). */
ob_start();
require get_template_directory() . '/footer.php';
$km_footer_html = ob_get_clean();

"""


def main():
    with io.open(PATH, encoding="utf-8") as fh:
        text = fh.read()

    steps = [
        ("/* ------------------------------ pravi kod teme ------------------------------ */",
         STUBS + "/* ------------------------------ pravi kod teme ------------------------------ */"),
        ("""require get_template_directory() . '/inc/seed.php';
require get_template_directory() . '/inc/contact-form.php';""",
         "require get_template_directory() . '/functions.php';"),
        # footer render + fake store, right after the page parse
        ("ob_start();\nrequire get_template_directory() . '/template-parts/contact-form.php';\n$km_form = ob_get_clean();\n",
         "ob_start();\nrequire get_template_directory() . '/template-parts/contact-form.php';\n$km_form = ob_get_clean();\n\n"
         + STORE),
        # drop the old hand-written footer link builder
        ("$km_footer_links = '';\nforeach ( $km_pages as $km_page ) {\n\t$km_footer_links .= '      <li><a href=\"#\">' . esc_html( $km_page['title'] ) . \"</a></li>\\n\";\n}\n\n",
         ""),
        # use the rendered footer
        ("""<footer class="foot">
  <div class="foot-top">
    <div class="fbrand-col">
      <div class="fbrand">Kuvajmo</div>
      <p class="ftag">Recepti, priče i mali saveti za lepše dane u kuhinji.</p>
    </div>
    <div>
      <div class="widget-title">Stranice</div>
      <ul>
' . $km_footer_links . '      </ul>
    </div>
  </div>
  <div class="foot-bottom"><div class="fb-in"><span>© 2026 Kuvajmo</span><span>Pregled kontakt stranice</span></div></div>
</footer>
</body>
</html>
';""",
         "' . $km_footer_html . '</body>\n</html>\n';"),
    ]

    for old, new in steps:
        if old in text:
            text = text.replace(old, new, 1)
        elif new and new in text:
            print("skip (already applied): %s" % old.splitlines()[0][:56])
        else:
            sys.exit("anchor not found: %s" % old.splitlines()[0][:90])

    with io.open(PATH, "w", encoding="utf-8", newline="\n") as fh:
        fh.write(text)

    print("OK  preview now renders the real footer.php against a fake page store")


if __name__ == "__main__":
    main()
